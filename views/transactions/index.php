<?php
$userName = $_SESSION['user_name'] ?? 'Usuário';
$firstName = explode(' ', trim($userName))[0];
$incomeTotal = $summary['income'] ?? 0;
$expenseTotal = $summary['expense'] ?? 0;
$balanceTotal = $summary['balance'] ?? 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="theme-color" content="#09090b">
    <title>AINREIS VAZOU | Painel Financeiro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-base: #09090b;
            --bg-surface: #121215;
            --bg-elevated: #1c1c21;
            --border-color: #27272a;
            --border-focus: #3b82f6;
            --text-primary: #fafafa;
            --text-secondary: #a1a1aa;
            --text-muted: #71717a;
            --accent-blue: #3b82f6;
            --accent-blue-dark: #1d4ed8;
            --accent-emerald: #10b981;
            --accent-red: #ef4444;
            --accent-amber: #f59e0b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-tap-highlight-color: transparent;
        }

        html, body {
            min-height: 100dvh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-base);
            color: var(--text-primary);
            line-height: 1.5;
            overflow-x: hidden;
        }

        body {
            padding: env(safe-area-inset-top, 16px) 16px calc(96px + env(safe-area-inset-bottom, 16px));
            background-image: 
                radial-gradient(circle at 100% 0%, rgba(59, 130, 246, 0.08), transparent 45%),
                radial-gradient(circle at 0% 100%, rgba(16, 185, 129, 0.05), transparent 45%);
        }

        .container {
            width: 100%;
            max-width: 920px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* --- HEADER MOBILE-FIRST --- */
        .app-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border-color);
        }

        .brand-box {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .brand-box img {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            object-fit: cover;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .brand-name-row {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .brand-name-row h1 {
            font-size: 1.15rem;
            font-weight: 700;
            letter-spacing: -0.03em;
            white-space: nowrap;
        }

        .badge-vazou {
            font-size: 0.62rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 2px 6px;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.14);
            color: var(--accent-emerald);
            border: 1px solid rgba(16, 185, 129, 0.28);
        }

        .greeting-sub {
            font-size: 0.78rem;
            color: var(--text-secondary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .btn-logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 38px;
            padding: 0 12px;
            background: rgba(239, 68, 68, 0.1);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.25);
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 600;
            flex-shrink: 0;
            transition: background 0.2s;
        }

        .btn-logout:active {
            background: var(--accent-red);
            color: #fff;
        }

        /* --- FILTROS (SEGMENTED CONTROL) --- */
        .filter-bar {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            background-color: var(--bg-surface);
            padding: 4px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            gap: 4px;
        }

        .filter-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 6px 8px;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 9px;
            transition: all 0.2s ease;
            text-align: center;
        }

        .filter-btn.active {
            background-color: var(--bg-elevated);
            color: var(--text-primary);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
        }

        /* --- RESUMO FINANCEIRO --- */
        .summary-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .summary-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            padding: 16px;
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .summary-card.highlight-balance {
            grid-column: 1 / -1;
            background: linear-gradient(145deg, rgba(28, 28, 33, 0.95), rgba(18, 18, 21, 0.98));
            border-color: rgba(59, 130, 246, 0.3);
        }

        .summary-label {
            font-size: 0.78rem;
            color: var(--text-secondary);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .summary-value {
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            word-break: break-word;
        }

        .highlight-balance .summary-value {
            font-size: 1.65rem;
        }

        .text-income { color: var(--accent-emerald); }
        .text-expense { color: var(--accent-red); }
        .text-balance { color: var(--accent-blue); }

        /* --- CARDS GERAIS --- */
        .card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 18px;
            padding: 20px 16px;
            transition: border-color 0.25s ease;
        }

        .card.editing {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.15);
        }

        .section-title {
            font-size: 1.05rem;
            font-weight: 600;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* --- PAINEL DE ESSENCIALIDADE --- */
        .essential-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 6px;
            margin-bottom: 12px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .essential-ratios {
            font-size: 0.78rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .bar-container {
            width: 100%;
            height: 10px;
            background: var(--bg-elevated);
            border-radius: 999px;
            overflow: hidden;
            display: flex;
        }

        .bar-essential {
            height: 100%;
            background: var(--accent-emerald);
            transition: width 0.6s ease;
        }

        .bar-non-essential {
            height: 100%;
            background: var(--accent-amber);
            transition: width 0.6s ease;
        }

        .essential-legend {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 14px;
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .legend-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .legend-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        /* --- GRÁFICO --- */
        .chart-wrapper {
            width: 100%;
            max-width: 340px;
            height: 260px;
            margin: 0 auto;
            position: relative;
        }

        /* --- FORMULÁRIO MOBILE-FIRST --- */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        label {
            font-size: 0.8rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        input, select {
            width: 100%;
            min-height: 48px;
            padding: 12px 14px;
            background-color: var(--bg-elevated);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            color: var(--text-primary);
            font-size: 1rem; /* 16px evita zoom automático no iOS */
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus, select:focus {
            border-color: var(--border-focus);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .form-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 16px;
        }

        .btn-primary {
            width: 100%;
            min-height: 48px;
            padding: 12px 20px;
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-blue-dark));
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: transform 0.15s ease, opacity 0.2s ease;
        }

        .btn-primary:active {
            transform: scale(0.98);
        }

        .btn-cancel {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 46px;
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
        }

        /* --- LISTA DE TRANSAÇÕES / CONTAS --- */
        .month-group {
            margin-bottom: 24px;
        }

        .month-group:last-child {
            margin-bottom: 0;
        }

        .month-title {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--text-secondary);
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--border-color);
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .transaction-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .transaction-item {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 14px;
            background: var(--bg-elevated);
            border: 1px solid var(--border-color);
            border-radius: 14px;
        }

        .trans-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
        }

        .trans-desc {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--text-primary);
            word-break: break-word;
        }

        .trans-amount {
            font-size: 1rem;
            font-weight: 700;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .amount-income { color: var(--accent-emerald); }
        .amount-expense { color: var(--accent-red); }

        .trans-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding-top: 8px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .trans-meta {
            font-size: 0.76rem;
            color: var(--text-secondary);
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .tag-essential {
            background: rgba(16, 185, 129, 0.12);
            color: var(--accent-emerald);
            padding: 2px 7px;
            border-radius: 6px;
            font-size: 0.68rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .tag-non-essential {
            background: rgba(245, 158, 11, 0.12);
            color: var(--accent-amber);
            padding: 2px 7px;
            border-radius: 6px;
            font-size: 0.68rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-shrink: 0;
        }

        .btn-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            text-decoration: none;
            transition: transform 0.15s;
        }

        .btn-icon:active {
            transform: scale(0.92);
        }

        .btn-edit {
            background: rgba(59, 130, 246, 0.12);
            color: var(--accent-blue);
            border: 1px solid rgba(59, 130, 246, 0.25);
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.12);
            color: var(--accent-red);
            border: 1px solid rgba(239, 68, 68, 0.25);
        }

        .empty-state {
            text-align: center;
            color: var(--text-secondary);
            padding: 32px 16px;
            font-size: 0.9rem;
        }

        /* --- BOTÃO FLUTUANTE (FAB) MOBILE-FIRST --- */
        .fab {
            position: fixed;
            bottom: calc(18px + env(safe-area-inset-bottom, 0px));
            right: 16px;
            left: 16px;
            max-width: 420px;
            margin: 0 auto;
            min-height: 54px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 0 22px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            font-size: 0.98rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            box-shadow: 0 12px 28px rgba(29, 78, 216, 0.45);
            z-index: 1000;
            transition: transform 0.15s ease;
        }

        .fab:active {
            transform: scale(0.98);
        }

        /* --- MODAL BOTTOM-SHEET PARA CELULAR --- */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.78);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            z-index: 2000;
            justify-content: center;
            align-items: flex-end;
        }

        .modal-content {
            background: var(--bg-surface);
            border-top: 1px solid var(--border-color);
            border-radius: 24px 24px 0 0;
            padding: 24px 20px calc(28px + env(safe-area-inset-bottom, 0px));
            width: 100%;
            max-width: 480px;
            text-align: center;
            animation: slideUp 0.25s ease-out;
        }

        @keyframes slideUp {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }

        .modal-handle {
            width: 40px;
            height: 4px;
            background: var(--border-color);
            border-radius: 999px;
            margin: 0 auto 18px;
        }

        .modal-title {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .modal-desc {
            font-size: 0.86rem;
            color: var(--text-secondary);
            margin-bottom: 20px;
            line-height: 1.45;
        }

        .upload-area {
            background: var(--bg-elevated);
            border: 1.5px dashed rgba(59, 130, 246, 0.45);
            padding: 28px 16px;
            border-radius: 16px;
            width: 100%;
            cursor: pointer;
            color: var(--text-primary);
            margin-bottom: 14px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            font-family: inherit;
            font-size: 0.92rem;
            font-weight: 500;
        }

        .upload-hint {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .btn-modal-close {
            width: 100%;
            min-height: 46px;
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
        }

        /* --- RESPONSIVIDADE DESKTOP / TABLET (>= 768px) --- */
        @media (min-width: 768px) {
            body {
                padding: 32px 24px 100px;
            }

            .summary-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 16px;
            }

            .summary-card.highlight-balance {
                grid-column: auto;
            }

            .highlight-balance .summary-value,
            .summary-value {
                font-size: 1.45rem;
            }

            .card {
                padding: 24px;
            }

            .essential-legend {
                flex-direction: row;
                justify-content: space-between;
            }

            .form-grid {
                grid-template-columns: 2fr 1fr 1fr;
            }

            .form-actions {
                flex-direction: row;
                justify-content: flex-end;
            }

            .btn-primary, .btn-cancel {
                width: auto;
                min-width: 160px;
            }

            .transaction-item {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }

            .trans-top {
                flex: 1;
                align-items: center;
            }

            .trans-bottom {
                border-top: none;
                padding-top: 0;
            }

            .fab {
                left: auto;
                right: 32px;
                bottom: 32px;
                width: auto;
                border-radius: 999px;
            }

            .modal-overlay {
                align-items: center;
                padding: 20px;
            }

            .modal-content {
                border-radius: 20px;
                border: 1px solid var(--border-color);
            }

            .modal-handle {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- Cabeçalho -->
        <header class="app-header">
            <div class="brand-box">
                <img src="logo.png" alt="AINREIS VAZOU Logo">
                <div class="brand-text">
                    <div class="brand-name-row">
                        <h1>AINREIS</h1>
                        <span class="badge-vazou">VAZOU</span>
                    </div>
                    <span class="greeting-sub">Olá, <?= htmlspecialchars($firstName) ?> • <?= date('d/m/Y') ?></span>
                </div>
            </div>
            <a href="?action=logout" class="btn-logout">Sair</a>
        </header>

        <!-- Barra de Filtros -->
        <nav class="filter-bar" aria-label="Filtro de período">
            <?php 
            $currentMonth = date('Y-m');
            $lastMonth = date('Y-m', strtotime('-1 month'));
            ?>
            <a href="index.php" class="filter-btn <?= $filterMonth === null ? 'active' : '' ?>">Todas</a>
            <a href="?month=<?= $currentMonth ?>" class="filter-btn <?= $filterMonth === $currentMonth ? 'active' : '' ?>">Este Mês</a>
            <a href="?month=<?= $lastMonth ?>" class="filter-btn <?= $filterMonth === $lastMonth ? 'active' : '' ?>">Mês Passado</a>
        </nav>

        <!-- Resumo Financeiro -->
        <section class="summary-grid" aria-label="Resumo financeiro">
            <div class="summary-card highlight-balance">
                <span class="summary-label">Saldo do Período</span>
                <strong class="summary-value text-balance">R$ <?= number_format($balanceTotal, 2, ',', '.') ?></strong>
            </div>
            <div class="summary-card">
                <span class="summary-label">Entradas</span>
                <strong class="summary-value text-income">R$ <?= number_format($incomeTotal, 2, ',', '.') ?></strong>
            </div>
            <div class="summary-card">
                <span class="summary-label">Contas / Saídas</span>
                <strong class="summary-value text-expense">R$ <?= number_format($expenseTotal, 2, ',', '.') ?></strong>
            </div>
        </section>

        <!-- Raio-X dos Gastos -->
        <?php if (($totalExpense ?? 0) > 0): ?>
        <section class="card" aria-label="Raio-X dos gastos">
            <div class="essential-header">
                <span>Raio-X dos Gastos</span>
                <span class="essential-ratios">Essencial <?= $essentialPercent ?>% • Extra <?= $nonEssentialPercent ?>%</span>
            </div>
            <div class="bar-container">
                <div class="bar-essential" style="width: <?= $essentialPercent ?>%;"></div>
                <div class="bar-non-essential" style="width: <?= $nonEssentialPercent ?>%;"></div>
            </div>
            <div class="essential-legend">
                <div class="legend-item">
                    <span class="legend-left">
                        <span class="dot" style="background: var(--accent-emerald);"></span>
                        Essenciais
                    </span>
                    <strong>R$ <?= number_format($essentialExpense, 2, ',', '.') ?></strong>
                </div>
                <div class="legend-item">
                    <span class="legend-left">
                        <span class="dot" style="background: var(--accent-amber);"></span>
                        Não Essenciais (Oportunidades)
                    </span>
                    <strong>R$ <?= number_format($nonEssentialExpense, 2, ',', '.') ?></strong>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- Gráfico por Categoria -->
        <?php if (!empty($chartData)): ?>
        <section class="card">
            <h2 class="section-title">Gastos por Categoria</h2>
            <div class="chart-wrapper">
                <canvas id="categoryChart"></canvas>
            </div>
        </section>
        <?php endif; ?>

        <!-- Formulário de Lançamento / Conferência -->
        <section id="form-card" class="card <?= $editingTransaction ? 'editing' : '' ?>">
            <h2 class="section-title">
                <span><?= $editingTransaction ? 'Editar Lançamento' : 'Registrar Conta ou Receita' ?></span>
            </h2>
            
            <form method="POST">
                <?php if ($editingTransaction): ?>
                    <input type="hidden" name="id" value="<?= $editingTransaction->id ?>">
                    <input type="hidden" name="update" value="1">
                <?php endif; ?>

                <div class="form-grid">
                    <div class="input-group">
                        <label for="field-description">Descrição / Empresa</label>
                        <input type="text" id="field-description" name="description" placeholder="Ex: Neoenergia, Internet, Cartão" required 
                               value="<?= $editingTransaction ? htmlspecialchars($editingTransaction->description) : '' ?>">
                    </div>
                    
                    <div class="form-row-2">
                        <div class="input-group">
                            <label for="field-amount">Valor (R$)</label>
                            <input type="text" id="field-amount" name="amount" inputmode="decimal" placeholder="0,00" required 
                                   value="<?= $editingTransaction ? number_format($editingTransaction->amount, 2, ',', '') : '' ?>">
                        </div>

                        <div class="input-group">
                            <label for="field-type">Tipo</label>
                            <select id="field-type" name="type" required>
                                <option value="expense" <?= $editingTransaction && $editingTransaction->type === 'expense' ? 'selected' : '' ?>>Despesa</option>
                                <option value="income" <?= $editingTransaction && $editingTransaction->type === 'income' ? 'selected' : '' ?>>Receita</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row-2">
                        <div class="input-group">
                            <label for="field-category">Categoria</label>
                            <select id="field-category" name="category_id">
                                <option value="">Sem categoria</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat->id ?>" <?= $editingTransaction && $editingTransaction->category_id == $cat->id ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat->name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="input-group">
                            <label for="field-date">Data</label>
                            <input type="date" id="field-date" name="transaction_date" 
                                   value="<?= $editingTransaction ? $editingTransaction->transaction_date : date('Y-m-d') ?>">
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        <?= $editingTransaction ? 'Salvar Alterações' : 'Salvar Lançamento' ?>
                    </button>
                    <?php if ($editingTransaction): ?>
                        <a href="index.php" class="btn-cancel">Cancelar Edição</a>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <!-- Histórico Agrupado por Mês -->
        <section class="card">
            <h2 class="section-title">Histórico de Contas</h2>
            
            <?php if (empty($groupedTransactions)): ?>
                <div class="empty-state">
                    <p>Nenhuma conta registrada neste período. Use o botão abaixo para escanear sua primeira fatura com IA.</p>
                </div>
            <?php else: ?>
                <?php foreach ($groupedTransactions as $monthYear => $monthTransactions): ?>
                    <div class="month-group">
                        <div class="month-title"><?= htmlspecialchars($monthYear) ?></div>
                        
                        <div class="transaction-list">
                            <?php foreach ($monthTransactions as $trans): ?>
                                <div class="transaction-item">
                                    <div class="trans-top">
                                        <span class="trans-desc"><?= htmlspecialchars($trans->description) ?></span>
                                        <span class="trans-amount <?= $trans->isIncome() ? 'amount-income' : 'amount-expense' ?>">
                                            <?= $trans->isIncome() ? '+' : '-' ?> R$ <?= number_format($trans->amount, 2, ',', '.') ?>
                                        </span>
                                    </div>
                                    
                                    <div class="trans-bottom">
                                        <div class="trans-meta">
                                            <span><?= date('d/m/Y', strtotime($trans->transaction_date)) ?></span>
                                            <?php if ($trans->type === 'expense'): ?>
                                                <?php 
                                                $catInfo = null;
                                                foreach ($categories as $c) {
                                                    if ($c->id == $trans->category_id) { $catInfo = $c; break; }
                                                }
                                                ?>
                                                <?php if ($catInfo): ?>
                                                    <span>• <?= htmlspecialchars($catInfo->name) ?></span>
                                                    <?php if ($catInfo->is_essential): ?>
                                                        <span class="tag-essential">Essencial</span>
                                                    <?php else: ?>
                                                        <span class="tag-non-essential">Revisar</span>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="actions">
                                            <a href="?edit=<?= $trans->id ?>" class="btn-icon btn-edit" aria-label="Editar">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                            </a>
                                            <a href="?delete=<?= $trans->id ?>" class="btn-icon btn-delete" aria-label="Excluir" onclick="return confirm('Deseja excluir este lançamento?');">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </div>

    <!-- Botão Principal Flutuante (Mobile-First) -->
    <button type="button" class="fab" onclick="abrirModalIA()">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
            <circle cx="12" cy="13" r="4"></circle>
        </svg>
        <span>Escanear Conta com IA</span>
    </button>

    <!-- Modal Bottom-Sheet de Leitura por IA -->
    <div id="modalIA" class="modal-overlay" onclick="if(event.target === this) fecharModalIA()">
        <div class="modal-content">
            <div class="modal-handle"></div>
            <h2 class="modal-title">Analisar Conta com IA</h2>
            <p class="modal-desc">
                Tire uma foto da fatura ou escolha uma imagem da galeria. Nossa IA extrai a empresa, o valor e a data automaticamente.
            </p>
            
            <input type="file" id="fileInput" accept="image/*" style="display: none;" onchange="processarLeituraIA()">
            
            <button type="button" id="btnUploadArea" class="upload-area" onclick="document.getElementById('fileInput').click()">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="17 8 12 3 7 8"></polyline>
                    <line x1="12" y1="3" x2="12" y2="15"></line>
                </svg>
                <span>Tirar Foto ou Escolher Imagem</span>
                <span class="upload-hint">JPG, PNG ou JPEG (máx. 10 MB)</span>
            </button>

            <button type="button" class="btn-modal-close" onclick="fecharModalIA()">Cancelar</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const chartLabels = <?= json_encode(array_keys($chartData ?? [])) ?>;
        const chartValues = <?= json_encode(array_values($chartData ?? [])) ?>;
        const chartColors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', '#ec4899'];

        if (chartLabels.length > 0 && document.getElementById('categoryChart')) {
            const ctx = document.getElementById('categoryChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: chartLabels,
                    datasets: [{
                        data: chartValues,
                        backgroundColor: chartColors,
                        borderWidth: 0,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#a1a1aa',
                                padding: 14,
                                boxWidth: 12,
                                font: { family: 'Inter', size: 12 }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return ` ${context.label}: R$ ${context.raw.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}`;
                                }
                            }
                        }
                    },
                    cutout: '72%'
                }
            });
        }

        function abrirModalIA() {
            document.getElementById('modalIA').style.display = 'flex';
        }

        function fecharModalIA() {
            document.getElementById('modalIA').style.display = 'none';
        }

        async function processarLeituraIA() {
            const fileInput = document.getElementById('fileInput');
            const file = fileInput.files[0];
            if (!file) return;

            if (file.size > 10 * 1024 * 1024) {
                alert('A imagem ultrapassa o limite de 10 MB.');
                fileInput.value = '';
                return;
            }

            const uploadBtn = document.getElementById('btnUploadArea');
            const originalHTML = uploadBtn.innerHTML;
            uploadBtn.innerHTML = '<span>⏳ Analisando documento com IA...</span><span class="upload-hint">Isso leva apenas alguns segundos</span>';
            uploadBtn.disabled = true;

            const formData = new FormData();
            formData.append('action', 'scan_image');
            formData.append('image', file);

            try {
                const response = await fetch('index.php', { method: 'POST', body: formData });
                const data = await response.json();

                if (data.error) {
                    alert('Não foi possível ler a imagem: ' + data.error);
                } else {
                    if (data.description) document.getElementById('field-description').value = data.description;
                    if (data.amount) document.getElementById('field-amount').value = String(data.amount).replace('.', ',');
                    if (data.type) document.getElementById('field-type').value = data.type;
                    if (data.date) document.getElementById('field-date').value = data.date;

                    fecharModalIA();
                    const formCard = document.getElementById('form-card');
                    formCard.classList.add('editing');
                    formCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            } catch (error) {
                alert('Erro de conexão ao enviar a imagem para análise.');
                console.error(error);
            } finally {
                uploadBtn.innerHTML = originalHTML;
                uploadBtn.disabled = false;
                fileInput.value = '';
            }
        }
    </script>
</body>
</html>