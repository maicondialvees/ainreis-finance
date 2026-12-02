<?php

// Inicia a sessão de forma segura
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Carrega .env localmente (no Railway as variáveis vêm direto do sistema)
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0) continue;
        $parts = explode('=', $line, 2);
        if (count($parts) === 2) {
            $name = trim($parts[0]);
            $value = trim($parts[1], " \t\n\r\0\x0B\"'");
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
            putenv("$name=$value");
        }
    }
}

// Garante que variáveis do Railway ($_SERVER) também estejam acessíveis via $_ENV e getenv()
foreach ($_SERVER as $key => $val) {
    if (is_string($val) && !isset($_ENV[$key])) {
        $_ENV[$key] = $val;
        putenv("$key=$val");
    }
}

require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\AuthController;
use App\Repositories\TransactionRepository;
use App\Repositories\CategoryRepository;
use App\Models\Transaction;
use App\Services\GeminiService;

try {
    // 2. Auto-inicialização e migração segura do banco de dados
    $initDbScript = __DIR__ . '/../init_db.php';
    if (file_exists($initDbScript)) {
        require_once $initDbScript;
    }

    $auth = new AuthController();

    // 3. Processa Logout
    if (isset($_GET['action']) && $_GET['action'] === 'logout') {
        $auth->logout();
    }

    // 4. Inicia Login com Google OAuth
    if (isset($_GET['action']) && $_GET['action'] === 'google_login') {
        if (AuthController::isGoogleEnabled()) {
            header('Location: ' . $auth->getGoogleAuthUrl());
            exit;
        }
    }

    $error = null;
    $success = null;
    $activeTab = 'login';

    // 5. Processa Retorno (Callback) do Google OAuth
    if (isset($_GET['action']) && $_GET['action'] === 'google_callback') {
        if (isset($_GET['error'])) {
            $error = 'Acesso com Google cancelado ou não autorizado.';
        } else {
            $error = $auth->handleGoogleCallback($_GET['code'] ?? '', $_GET['state'] ?? '');
            if (!$error) {
                header('Location: index.php');
                exit;
            }
        }
    }

    // 6. Processa Login Tradicional
    if (isset($_GET['action']) && $_GET['action'] === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $error = $auth->login($_POST['email'] ?? '', $_POST['password'] ?? '');
        if (!$error) {
            header('Location: index.php');
            exit;
        }
    }

    // 7. Processa Cadastro com Confirmação de Senha
    if (isset($_GET['action']) && $_GET['action'] === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $activeTab = 'register';
        $error = $auth->register(
            $_POST['name'] ?? '',
            $_POST['email'] ?? '',
            $_POST['password'] ?? '',
            $_POST['password_confirm'] ?? null
        );
        if (!$error) {
            header('Location: index.php');
            exit;
        }
    }

    // 8. Protege o sistema: se não estiver logado, exibe a tela de acesso mobile-first
    if (!AuthController::check()) {
        $googleEnabled = AuthController::isGoogleEnabled();
        require __DIR__ . '/../views/auth/index.php';
        exit;
    }

    // =========================================================================
    // ÁREA LOGADA
    // =========================================================================
    $userId = AuthController::userId();

    // 9. Rota da IA (Análise de documentos/comprovantes)
    if (isset($_POST['action']) && $_POST['action'] === 'scan_image') {
        header('Content-Type: application/json; charset=utf-8');
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $tempFile = $_FILES['image']['tmp_name'];
            $aiService = new GeminiService();
            $result = $aiService->analyzeReceipt($tempFile);
            echo json_encode($result);
            exit;
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Nenhum arquivo válido foi enviado.']);
            exit;
        }
    }

    $transactionRepo = new TransactionRepository();
    $categoryRepo = new CategoryRepository();

    // 10. Excluir lançamento
    if (isset($_GET['delete'])) {
        $transactionRepo->delete((int)$_GET['delete'], $userId);
        header('Location: index.php');
        exit;
    }

    // 11. Editar lançamento
    $editingTransaction = null;
    if (isset($_GET['edit'])) {
        $editingTransaction = $transactionRepo->find((int)$_GET['edit'], $userId);
    }

    // 12. Salvar edição
    if (isset($_POST['update'])) {
        $transaction = new Transaction(
            (int)$_POST['id'],
            trim($_POST['description'] ?? ''),
            (float)str_replace(',', '.', $_POST['amount'] ?? '0'),
            $_POST['type'] ?? 'expense',
            !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null,
            $_POST['transaction_date'] ?? date('Y-m-d')
        );
        $transactionRepo->update($transaction, $userId);
        header('Location: index.php');
        exit;
    }

    // 13. Adicionar novo lançamento
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['description']) && !isset($_POST['update']) && !isset($_POST['action'])) {
        $transaction = new Transaction(
            null,
            trim($_POST['description']),
            (float)str_replace(',', '.', $_POST['amount'] ?? '0'),
            $_POST['type'] ?? 'expense',
            !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null,
            $_POST['transaction_date'] ?? date('Y-m-d')
        );
        $transactionRepo->create($transaction, $userId);
        header('Location: index.php');
        exit;
    }

    // 14. Filtros e Busca de Dados
    $filterMonth = $_GET['month'] ?? null;
    $transactions = $transactionRepo->all($userId, $filterMonth);
    $categories = $categoryRepo->all();
    $summary = $transactionRepo->getSummary($userId, $filterMonth);

    // 15. Cálculos para o Dashboard e Gráficos
    $totalExpense = $summary['expense'] ?? 0;
    $essentialExpense = 0;
    $nonEssentialExpense = 0;

    foreach ($transactions as $t) {
        if ($t->type === 'expense') {
            $isEssential = true;
            foreach ($categories as $cat) {
                if ($cat->id == $t->category_id) {
                    $isEssential = $cat->is_essential;
                    break;
                }
            }

            if ($isEssential) $essentialExpense += $t->amount;
            else $nonEssentialExpense += $t->amount;
        }
    }

    $essentialPercent = $totalExpense > 0 ? round(($essentialExpense / $totalExpense) * 100) : 0;
    $nonEssentialPercent = $totalExpense > 0 ? round(($nonEssentialExpense / $totalExpense) * 100) : 0;

    $chartData = [];
    foreach ($transactions as $t) {
        if ($t->type === 'expense') {
            $catName = 'Sem Categoria';
            foreach ($categories as $cat) {
                if ($cat->id == $t->category_id) {
                    $catName = $cat->name;
                    break;
                }
            }
            if (!isset($chartData[$catName])) $chartData[$catName] = 0;
            $chartData[$catName] += $t->amount;
        }
    }

    $groupedTransactions = [];
    $meses = [
        'January' => 'Janeiro', 'February' => 'Fevereiro', 'March' => 'Março',
        'April' => 'Abril', 'May' => 'Maio', 'June' => 'Junho',
        'July' => 'Julho', 'August' => 'Agosto', 'September' => 'Setembro',
        'October' => 'Outubro', 'November' => 'Novembro', 'December' => 'Dezembro'
    ];
    foreach ($transactions as $t) {
        $mes = date('F', strtotime($t->transaction_date));
        $ano = date('Y', strtotime($t->transaction_date));
        $chave = ($meses[$mes] ?? $mes) . ' de ' . $ano;
        $groupedTransactions[$chave][] = $t;
    }

    // 16. Carrega a View Principal
    require __DIR__ . '/../views/transactions/index.php';

} catch (\Throwable $e) {
    error_log('[AINREIS ERROR] ' . $e->getMessage() . ' em ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    echo '<div style="font-family:sans-serif;background:#09090b;color:#fafafa;padding:24px;min-height:100vh;">';
    echo '<h2 style="color:#ef4444;margin-bottom:8px;">Erro interno no servidor</h2>';
    echo '<p style="color:#a1a1aa;font-size:14px;">' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '</div>';
}