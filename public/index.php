<?php

// Inicia a sessão para o sistema de login
session_start();

// Força a leitura manual do .env
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        $parts = explode('=', $line, 2);
        if (count($parts) === 2) {
            $name = trim($parts[0]);
            $value = trim($parts[1], " \t\n\r\0\x0B\"'");
            $_ENV[$name] = $value;
            putenv("$name=$value");
        }
    }
}

require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\AuthController;
use App\Repositories\TransactionRepository;
use App\Repositories\CategoryRepository;
use App\Models\Transaction;
use App\Services\GeminiService;

$auth = new AuthController();

// 1. Processa Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $auth->logout();
}

// 2. Processa Login
$error = null;
$activeTab = 'login';

if (isset($_GET['action']) && $_GET['action'] === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = $auth->login($_POST['email'], $_POST['password']);
    if (!$error) {
        header('Location: index.php');
        exit;
    }
}

// 3. Processa Cadastro
if (isset($_GET['action']) && $_GET['action'] === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $activeTab = 'register';
    $error = $auth->register($_POST['name'], $_POST['email'], $_POST['password']);
    if (!$error) {
        header('Location: index.php');
        exit;
    }
}

// 4. Protege o sistema: se não estiver logado, mostra a tela de login
if (!AuthController::check()) {
    require __DIR__ . '/../views/auth/index.php';
    exit;
}

// A PARTIR DAQUI, O USUÁRIO ESTÁ LOGADO
$userId = AuthController::userId();

// 5. Rota da IA
if (isset($_POST['action']) && $_POST['action'] === 'scan_image') {
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $tempFile = $_FILES['image']['tmp_name'];
        $aiService = new GeminiService();
        $result = $aiService->analyzeReceipt($tempFile);
        
        header('Content-Type: application/json');
        echo json_encode($result);
        exit;
    } else {
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Nenhuma imagem enviada.']);
        exit;
    }
}

$transactionRepo = new TransactionRepository();
$categoryRepo = new CategoryRepository();

// 6. Excluir transação
if (isset($_GET['delete'])) {
    $transactionRepo->delete((int)$_GET['delete'], $userId);
    header('Location: index.php');
    exit;
}

// 7. Editar transação
$editingTransaction = null;
if (isset($_GET['edit'])) {
    $editingTransaction = $transactionRepo->find((int)$_GET['edit'], $userId);
}

// 8. Salvar edição
if (isset($_POST['update'])) {
    $transaction = new Transaction(
        (int)$_POST['id'],
        trim($_POST['description']),
        (float)str_replace(',', '.', $_POST['amount']),
        $_POST['type'],
        !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null,
        $_POST['transaction_date'] ?? date('Y-m-d')
    );
    $transactionRepo->update($transaction, $userId);
    header('Location: index.php');
    exit;
}

// 9. Adicionar nova transação
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['description']) && !isset($_POST['update']) && !isset($_POST['action'])) {
    $transaction = new Transaction(
        null,
        trim($_POST['description']),
        (float)str_replace(',', '.', $_POST['amount']),
        $_POST['type'],
        !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null,
        $_POST['transaction_date'] ?? date('Y-m-d')
    );
    $transactionRepo->create($transaction, $userId);
    header('Location: index.php');
    exit;
}

// 10. Filtros e Busca de Dados
$filterMonth = $_GET['month'] ?? null; 
$transactions = $transactionRepo->all($userId, $filterMonth);
$categories = $categoryRepo->all();
$summary = $transactionRepo->getSummary($userId, $filterMonth);

// 11. Cálculos para o Dashboard e Gráficos
$totalExpense = $summary['expense'];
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
foreach ($transactions as $t) {
    $meses = [
        'January' => 'Janeiro', 'February' => 'Fevereiro', 'March' => 'Março',
        'April' => 'Abril', 'May' => 'Maio', 'June' => 'Junho',
        'July' => 'Julho', 'August' => 'Agosto', 'September' => 'Setembro',
        'October' => 'Outubro', 'November' => 'Novembro', 'December' => 'Dezembro'
    ];
    $mes = date('F', strtotime($t->transaction_date));
    $ano = date('Y', strtotime($t->transaction_date));
    $chave = $meses[$mes] . ' de ' . $ano;
    $groupedTransactions[$chave][] = $t;
}

// 12. Carrega a View
require __DIR__ . '/../views/transactions/index.php';