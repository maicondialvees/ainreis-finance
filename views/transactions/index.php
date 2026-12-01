<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AinReis Finance</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-base: #0a0a0a;
            --bg-surface: #121212;
            --bg-elevated: #1e1e1e;
            --border-color: #2a2a2a;
            --text-primary: #ededed;
            --text-secondary: #a1a1a1;
            --accent-blue: #58a6ff;
            --accent-red: #ef4444;
            --success: #10b981;
            --warning: #f59e0b;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-primary);
            display: flex;
            justify-content: center;
            min-height: 100vh;
            padding: 40px 20px;
            background-image: radial-gradient(circle at top right, rgba(88, 166, 255, 0.05), transparent 40%),
                              radial-gradient(circle at bottom left, rgba(239, 68, 68, 0.05), transparent 40%);
        }

        .container {
            width: 100%;
            max-width: 900px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 20px;
        }

        .logo-area { display: flex; align-items: center; gap: 15px; }
        .logo-area img { width: 50px; height: 50px; border-radius: 50%; box-shadow: 0 4px 10px rgba(0,0,0,0.5); }
        .logo-area h1 {
            font-size: 1.8rem; font-weight: 700; letter-spacing: -0.05em;
            background: linear-gradient(to right, #fff, #a1a1a1);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }

        /* --- FILTROS --- */
        .filter-bar {
            display: flex; background-color: var(--bg-surface); padding: 6px;
            border-radius: 12px; border: 1px solid var(--border-color); gap: 5px; margin-bottom: -10px;
        }
        .filter-btn {
            flex: 1; text-align: center; padding: 10px; font-size: 0.85rem; font-weight: 600;
            color: var(--text-secondary); text-decoration: none; border-radius: 8px; transition: all 0.2s ease;
        }
        .filter-btn:hover { color: var(--text-primary); background-color: rgba(255, 255, 255, 0.03); }
        .filter-btn.active { background-color: var(--bg-elevated); color: var(--text-primary); box-shadow: 0 2px 10px rgba(0,0,0,0.2); }

        /* --- RESUMO FINANCEIRO --- */
        .summary-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .summary-card {
            background: var(--bg-surface); border: 1px solid var(--border-color);
            padding: 20px; border-radius: 12px; display: flex; flex-direction: column; gap: 10px;
        }
        .summary-card span { font-size: 0.85rem; color: var(--text-secondary); font-weight: 500; }
        .summary-card h3 { font-size: 1.6rem; font-weight: 700; }
        .text-income { color: var(--success); }
        .text-expense { color: var(--accent-red); }
        .text-balance { color: var(--accent-blue); }

        /* --- PAINEL DE ESSENCIALIDADE --- */
        .essential-panel {
            background: var(--bg-surface); border: 1px solid var(--border-color);
            border-radius: 16px; padding: 25px 30px;
        }
        .essential-header {
            display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 0.9rem; font-weight: 600;
        }
        .bar-container {
            width: 100%; height: 12px; background: var(--bg-elevated); border-radius: 6px; overflow: hidden; display: flex;
        }
        .bar-essential { height: 100%; background: var(--success); transition: width 0.8s ease; }
        .bar-non-essential { height: 100%; background: var(--warning); transition: width 0.8s ease; }
        .essential-legend {
            display: flex; justify-content: space-between; margin-top: 12px; font-size: 0.8rem; color: var(--text-secondary);
        }
        .legend-item { display: flex; align-items: center; gap: 8px; }
        .dot { width: 10px; height: 10px; border-radius: 50%; }

        /* --- GRÁFICO --- */
        .chart-container {
            background: var(--bg-surface); border: 1px solid var(--border-color);
            border-radius: 16px; padding: 30px; display: flex; flex-direction: column; align-items: center;
        }
        .chart-wrapper {
            width: 100%; max-width: 400px; position: relative;
        }

        /* --- CARDS GERAIS --- */
        .card { background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: 16px; padding: 30px; transition: all 0.3s ease; }
        .card.editing { border-color: var(--accent-blue); box-shadow: 0 0 20px rgba(88, 166, 255, 0.1); }
        h2 { font-size: 1.2rem; font-weight: 600; margin-bottom: 20px; }

        /* --- FORMULÁRIO --- */
        .form-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1.5fr; gap: 15px; align-items: end; }
        .input-group { display: flex; flex-direction: column; gap: 8px; }
        label { font-size: 0.85rem; color: var(--text-secondary); font-weight: 500; }
        input, select {
            width: 100%; padding: 12px 16px; background-color: var(--bg-elevated);
            border: 1px solid var(--border-color); border-radius: 8px; color: var(--text-primary);
            font-size: 0.95rem; font-family: inherit; outline: none; transition: 0.2s;
        }
        input:focus, select:focus { border-color: var(--accent-blue); }
        button[type="submit"] {
            padding: 12px 20px; background: var(--accent-blue); color: #000; border: none;
            border-radius: 8px; font-size: 0.95rem; font-weight: 600; cursor: pointer; transition: 0.2s;
        }
        button[type="submit"]:hover { background: #4a8cd6; transform: translateY(-2px); }
        .btn-cancel {
            background: transparent; color: var(--text-secondary); border: 1px solid var(--border-color);
            padding: 12px 20px; border-radius: 8px; font-size: 0.95rem; text-decoration: none;
            margin-right: 10px; transition: 0.2s;
        }
        .btn-cancel:hover { background: var(--bg-elevated); color: var(--text-primary); }

        /* --- LISTA DE TRANSAÇÕES --- */
        .month-group { margin-bottom: 30px; }
        .month-title {
            font-size: 1rem; font-weight: 600; color: var(--text-secondary);
            margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid var(--border-color);
            text-transform: uppercase; letter-spacing: 0.05em;
        }
        .transaction-list { display: flex; flex-direction: column; gap: 10px; }
        .transaction-item {
            display: flex; justify-content: space-between; align-items: center;
            padding: 15px 20px; background: var(--bg-elevated); border: 1px solid var(--border-color);
            border-radius: 10px; transition: 0.2s;
        }
        .transaction-item:hover { border-color: #3a3a3a; }
        .trans-info { display: flex; flex-direction: column; gap: 5px; }
        .trans-desc { font-weight: 500; font-size: 1rem; }
        .trans-meta { font-size: 0.8rem; color: var(--text-secondary); display: flex; gap: 15px; align-items: center; }
        .trans-amount { font-size: 1.1rem; font-weight: 700; }
        .amount-income { color: var(--success); }
        .amount-expense { color: var(--accent-red); }
        .empty-state { text-align: center; color: var(--text-secondary); padding: 30px; }

        /* --- TAGS --- */
        .tag-essential {
            background: rgba(16, 185, 129, 0.1); color: var(--success);
            padding: 2px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: 600; text-transform: uppercase;
        }
        .tag-non-essential {
            background: rgba(245, 158, 11, 0.1); color: var(--warning);
            padding: 2px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: 600; text-transform: uppercase;
        }

        /* --- AÇÕES --- */
        .actions { display: flex; gap: 8px; }
        .btn-icon {
            display: flex; align-items: center; justify-content: center;
            width: 32px; height: 32px; border-radius: 8px; transition: 0.2s; text-decoration: none;
        }
        .btn-edit { background: rgba(88, 166, 255, 0.1); color: var(--accent-blue); border: 1px solid rgba(88, 166, 255, 0.2); }
        .btn-edit:hover { background: var(--accent-blue); color: #000; border-color: var(--accent-blue); transform: scale(1.05); }
        .btn-delete { background: rgba(239, 68, 68, 0.1); color: var(--accent-red); border: 1px solid rgba(239, 68, 68, 0.2); }
        .btn-delete:hover { background: var(--accent-red); color: white; border-color: var(--accent-red); transform: scale(1.05); }

        /* --- FAB --- */
        .fab {
            position: fixed; bottom: 30px; right: 30px; display: flex; align-items: center; gap: 10px;
            padding: 16px 24px; background: linear-gradient(135deg, #58a6ff, #1f6feb); color: white;
            border: none; border-radius: 50px; font-size: 1rem; font-weight: 600; cursor: pointer;
            box-shadow: 0 10px 25px rgba(88, 166, 255, 0.4); transition: all 0.3s ease; z-index: 1000;
        }
        .fab:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(88, 166, 255, 0.6); }
        .fab svg { width: 22px; height: 22px; }

        /* --- MODAL --- */
        .modal-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.8); backdrop-filter: blur(5px); z-index: 2000;
            justify-content: center; align-items: center;
        }
        .modal-content {
            background: var(--bg-surface); border: 1px solid var(--border-color);
            padding: 40px; border-radius: 16px; width: 100%; max-width: 500px; text-align: center;
        }
        .upload-area {
            background: var(--bg-elevated); border: 1px dashed var(--border-color);
            padding: 40px; border-radius: 12px; width: 100%; cursor: pointer;
            color: var(--text-primary); margin-bottom: 20px; transition: 0.2s;
        }
        .upload-area:hover { border-color: var(--accent-blue); }
    </style>
</head>
<body>

    <div class="container">
        <header>
            <div class="logo-area">
                <img src="logo.png" alt="AinReis Logo">
                <h1>AinReis Finance</h1>
            </div>
            <span style="color: var(--text-secondary); font-size: 0.9rem;"><?= date('d/m/Y') ?></span>
        </header>

        <!-- BARRA DE FILTROS -->
        <div class="filter-bar">
            <?php 
            $currentMonth = date('Y-m');
            $lastMonth = date('Y-m', strtotime('-1 month'));
            ?>
            <a href="index.php" class="filter-btn <?= $filterMonth === null ? 'active' : '' ?>">Todas</a>
            <a href="?month=<?= $currentMonth ?>" class="filter-btn <?= $filterMonth === $currentMonth ? 'active' : '' ?>">Este Mês</a>
            <a href="?month=<?= $lastMonth ?>" class="filter-btn <?= $filterMonth === $lastMonth ? 'active' : '' ?>">Mês Passado</a>
        </div>

        <!-- Resumo Financeiro -->
        <div class="summary-grid">
            <div class="summary-card">
                <span>Receitas</span>
                <h3 class="text-income">R$ <?= number_format($summary['income'], 2, ',', '.') ?></h3>
            </div>
            <div class="summary-card">
                <span>Despesas</span>
                <h3 class="text-expense">R$ <?= number_format($summary['expense'], 2, ',', '.') ?></h3>
            </div>
            <div class="summary-card">
                <span>Saldo Atual</span>
                <h3 class="text-balance">R$ <?= number_format($summary['balance'], 2, ',', '.') ?></h3>
            </div>
        </div>

        <!-- PAINEL DE ESSENCIALIDADE -->
        <?php if ($totalExpense > 0): ?>
        <div class="essential-panel">
            <div class="essential-header">
                <span>Raio-X dos Gastos</span>
                <span>Essencial <?= $essentialPercent ?>% | Não Essencial <?= $nonEssentialPercent ?>%</span>
            </div>
            <div class="bar-container">
                <div class="bar-essential" style="width: <?= $essentialPercent ?>%;"></div>
                <div class="bar-non-essential" style="width: <?= $nonEssentialPercent ?>%;"></div>
            </div>
            <div class="essential-legend">
                <div class="legend-item">
                    <span class="dot" style="background: var(--success);"></span>
                    Essencial: R$ <?= number_format($essentialExpense, 2, ',', '.') ?>
                </div>
                <div class="legend-item">
                    <span class="dot" style="background: var(--warning);"></span>
                    Não Essencial: R$ <?= number_format($nonEssentialExpense, 2, ',', '.') ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- GRÁFICO DE GASTOS POR CATEGORIA -->
        <?php if (!empty($chartData)): ?>
        <div class="chart-container">
            <h2 style="align-self: flex-start; margin-bottom: 20px;">Gastos por Categoria</h2>
            <div class="chart-wrapper">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
        <?php endif; ?>

        <!-- Formulário de Adicionar/Editar Transação -->
        <div class="card <?= $editingTransaction ? 'editing' : '' ?>">
            <h2><?= $editingTransaction ? '✏️ Editar Transação' : 'Nova Transação' ?></h2>
            
            <form method="POST">
                <?php if ($editingTransaction): ?>
                    <input type="hidden" name="id" value="<?= $editingTransaction->id ?>">
                    <input type="hidden" name="update" value="1">
                <?php endif; ?>

                <div class="form-grid">
                    <div class="input-group">
                        <label>Descrição</label>
                        <input type="text" name="description" placeholder="Ex: Conta de Luz" required 
                               value="<?= $editingTransaction ? htmlspecialchars($editingTransaction->description) : '' ?>">
                    </div>
                    
                    <div class="input-group">
                        <label>Valor (R$)</label>
                        <input type="text" name="amount" placeholder="0,00" required 
                               value="<?= $editingTransaction ? number_format($editingTransaction->amount, 2, ',', '') : '' ?>">
                    </div>

                    <div class="input-group">
                        <label>Tipo</label>
                        <select name="type" required>
                            <option value="expense" <?= $editingTransaction && $editingTransaction->type === 'expense' ? 'selected' : '' ?>>Despesa</option>
                            <option value="income" <?= $editingTransaction && $editingTransaction->type === 'income' ? 'selected' : '' ?>>Receita</option>
                        </select>
                    </div>

                    <div class="input-group">
                        <label>Categoria</label>
                        <select name="category_id">
                            <option value="">Sem categoria</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat->id ?>" <?= $editingTransaction && $editingTransaction->category_id == $cat->id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat->name) ?> 
                                    <?= $cat->type === 'expense' ? ($cat->is_essential ? '(Essencial)' : '(Não Essencial)') : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <input type="hidden" name="transaction_date" value="<?= $editingTransaction ? $editingTransaction->transaction_date : date('Y-m-d') ?>">
                
                <div style="margin-top: 15px; text-align: right;">
                    <?php if ($editingTransaction): ?>
                        <a href="index.php" class="btn-cancel">Cancelar</a>
                        <button type="submit">Salvar Alterações</button>
                    <?php else: ?>
                        <button type="submit">Adicionar Transação</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Lista de Transações (Agrupada por Mês) -->
        <div class="card">
            <h2>Extrato de Transações</h2>
            
            <?php if (empty($groupedTransactions)): ?>
                <div class="empty-state">
                    <p>Nenhuma transação encontrada para este filtro.</p>
                </div>
            <?php else: ?>
                <?php foreach ($groupedTransactions as $monthYear => $transactions): ?>
                    <div class="month-group">
                        <div class="month-title"><?= $monthYear ?></div>
                        
                        <div class="transaction-list">
                            <?php foreach ($transactions as $trans): ?>
                                <div class="transaction-item">
                                    <div class="trans-info">
                                        <span class="trans-desc"><?= htmlspecialchars($trans->description) ?></span>
                                        <div class="trans-meta">
                                            <span>📅 <?= date('d/m/Y', strtotime($trans->transaction_date)) ?></span>
                                            
                                            <?php if ($trans->type === 'expense'): ?>
                                                <?php 
                                                $catInfo = null;
                                                foreach($categories as $c) {
                                                    if($c->id == $trans->category_id) { $catInfo = $c; break; }
                                                }
                                                ?>
                                                <?php if($catInfo): ?>
                                                    <?php if($catInfo->is_essential): ?>
                                                        <span class="tag-essential">Essencial</span>
                                                    <?php else: ?>
                                                        <span class="tag-non-essential">Não Essencial</span>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                            
                                        </div>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 15px;">
                                        <div class="trans-amount <?= $trans->isIncome() ? 'amount-income' : 'amount-expense' ?>">
                                            <?= $trans->isIncome() ? '+' : '-' ?> 
                                            R$ <?= number_format($trans->amount, 2, ',', '.') ?>
                                        </div>
                                        
                                        <div class="actions">
                                            <a href="?edit=<?= $trans->id ?>" class="btn-icon btn-edit" title="Editar transação">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                            </a>
                                            
                                            <a href="?delete=<?= $trans->id ?>" class="btn-icon btn-delete" title="Excluir transação" onclick="return confirm('Tem certeza que deseja excluir esta transação?');">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Botão Flutuante de IA -->
    <button class="fab" onclick="abrirModalIA()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
            <circle cx="12" cy="13" r="4"></circle>
        </svg>
        <span>Escanear Conta com IA</span>
    </button>

    <!-- Modal de Upload -->
    <div id="modalIA" class="modal-overlay">
        <div class="modal-content">
            <h2 style="margin-bottom: 20px;">Escanear Conta com IA</h2>
            <p style="color: var(--text-secondary); margin-bottom: 30px;">Envie uma foto da sua conta e nossa inteligência artificial descobrirá os valores e a categoria.</p>
            
            <input type="file" id="fileInput" accept="image/*" style="display: none;" onchange="simularLeituraIA()">
            
            <button class="upload-area" onclick="document.getElementById('fileInput').click()">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 10px; display: inline-block;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                <br>Clique para escolher uma foto
            </button>

            <button onclick="fecharModalIA()" style="background: transparent; color: var(--text-secondary); border: none; cursor: pointer; font-size: 0.9rem;">Cancelar</button>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Dados vindos do PHP para o Gráfico
        const chartLabels = <?= json_encode(array_keys($chartData)) ?>;
        const chartValues = <?= json_encode(array_values($chartData)) ?>;

        // Cores para o gráfico (seguindo a paleta do sistema)
        const chartColors = [
            '#58a6ff', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', '#ec4899'
        ];

        // Verifica se existem dados para não quebrar o gráfico
        if (chartLabels.length > 0) {
            const ctx = document.getElementById('categoryChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: chartLabels,
                    datasets: [{
                        data: chartValues,
                        backgroundColor: chartColors,
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#a1a1a1',
                                padding: 20,
                                font: { family: 'Inter', size: 12 }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.label || '';
                                    let value = context.raw || 0;
                                    return ` ${label}: R$ ${value.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}`;
                                }
                            }
                        }
                    },
                    cutout: '75%'
                }
            });
        }

        // Funções do Modal de IA
        function abrirModalIA() {
            document.getElementById('modalIA').style.display = 'flex';
        }

        function fecharModalIA() {
            document.getElementById('modalIA').style.display = 'none';
        }

        async function simularLeituraIA() {
            const fileInput = document.getElementById('fileInput');
            const file = fileInput.files[0];
            if (!file) return;

            // Muda o texto do botão para indicar processamento
            const uploadBtn = document.querySelector('.upload-area');
            const originalText = uploadBtn.innerHTML;
            uploadBtn.innerHTML = "⏳ A Inteligência Artificial está lendo sua conta...";
            uploadBtn.disabled = true;

            // Prepara o arquivo para envio
            const formData = new FormData();
            formData.append('action', 'scan_image');
            formData.append('image', file);

            try {
                // Envia para o PHP (nossa rota no index.php)
                const response = await fetch('index.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.error) {
                    alert("Ops: " + data.error);
                } else {
                    // Preenche o formulário com os dados da IA
                    document.querySelector('input[name="description"]').value = data.description;
                    document.querySelector('input[name="amount"]').value = data.amount;
                    document.querySelector('select[name="type"]').value = data.type;
                    
                    // Se a IA retornou uma data, atualiza o campo oculto
                    if (data.date) {
                        document.querySelector('input[name="transaction_date"]').value = data.date;
                    }

                    alert("✅ Conta lida com sucesso! Confira os dados abaixo e clique em Adicionar.");
                    fecharModalIA();
                }

            } catch (error) {
                alert("Erro de conexão ao tentar ler a imagem. Verifique o console (F12).");
                console.error(error);
            } finally {
                // Restaura o botão
                uploadBtn.innerHTML = originalText;
                uploadBtn.disabled = false;
                fileInput.value = ''; // Limpa o input
            }
        }
    </script>
</body>
</html>