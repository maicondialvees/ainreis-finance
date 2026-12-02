<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AinReis Finance | Acesso</title>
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
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-primary);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            background-image: radial-gradient(circle at top right, rgba(88, 166, 255, 0.1), transparent 40%),
                              radial-gradient(circle at bottom left, rgba(239, 68, 68, 0.05), transparent 40%);
        }

        .auth-container {
            width: 100%;
            max-width: 400px;
            background: rgba(18, 18, 18, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.5);
        }

        .logo-area {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .logo-area img { width: 60px; height: 60px; border-radius: 50%; box-shadow: 0 4px 10px rgba(0,0,0,0.5); }
        
        .logo-area h1 {
            font-size: 1.8rem; font-weight: 700; letter-spacing: -0.05em;
            background: linear-gradient(to right, #fff, #a1a1a1);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }

        /* Abas de Login / Cadastro */
        .tabs {
            display: flex;
            margin-bottom: 30px;
            border-bottom: 1px solid var(--border-color);
        }

        .tab-btn {
            flex: 1;
            background: transparent;
            border: none;
            color: var(--text-secondary);
            font-size: 1rem;
            font-weight: 600;
            padding: 15px;
            cursor: pointer;
            transition: 0.2s;
            border-bottom: 2px solid transparent;
        }

        .tab-btn.active {
            color: var(--accent-blue);
            border-bottom-color: var(--accent-blue);
        }

        /* Formulários */
        .form-group { margin-bottom: 20px; display: none; }
        .form-group.active { display: block; }

        .input-group { display: flex; flex-direction: column; gap: 8px; margin-bottom: 15px; }
        label { font-size: 0.85rem; color: var(--text-secondary); font-weight: 500; }
        
        input {
            width: 100%;
            padding: 14px 16px;
            background-color: var(--bg-elevated);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-primary);
            font-size: 0.95rem;
            font-family: inherit;
            outline: none;
            transition: 0.2s;
        }

        input:focus { border-color: var(--accent-blue); box-shadow: 0 0 0 3px rgba(88, 166, 255, 0.1); }

        button[type="submit"] {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #58a6ff, #1f6feb);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 10px;
        }

        button[type="submit"]:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(88, 166, 255, 0.4); }

        .error-msg {
            background: rgba(239, 68, 68, 0.1);
            color: var(--accent-red);
            padding: 10px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 15px;
            text-align: center;
            display: <?= isset($error) ? 'block' : 'none' ?>;
        }
    </style>
</head>
<body>

    <div class="auth-container">
        <div class="logo-area">
            <img src="logo.png" alt="AinReis Logo">
            <h1>AinReis</h1>
        </div>

        <?php if (isset($error)): ?>
            <div class="error-msg"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="tabs">
            <button class="tab-btn <?= $activeTab === 'login' ? 'active' : '' ?>" onclick="mudarAba('login')">Entrar</button>
            <button class="tab-btn <?= $activeTab === 'register' ? 'active' : '' ?>" onclick="mudarAba('register')">Criar Conta</button>
        </div>

        <!-- Formulário de Login -->
        <form id="form-login" class="form-group <?= $activeTab === 'login' ? 'active' : '' ?>" method="POST" action="?action=login">
            <div class="input-group">
                <label>E-mail</label>
                <input type="email" name="email" placeholder="seu@email.com" required>
            </div>
            <div class="input-group">
                <label>Senha</label>
                <input type="password" name="password" placeholder="Sua senha" required>
            </div>
            <button type="submit">Entrar no Sistema</button>
        </form>

        <!-- Formulário de Cadastro -->
        <form id="form-register" class="form-group <?= $activeTab === 'register' ? 'active' : '' ?>" method="POST" action="?action=register">
            <div class="input-group">
                <label>Nome Completo</label>
                <input type="text" name="name" placeholder="Seu nome" required>
            </div>
            <div class="input-group">
                <label>E-mail</label>
                <input type="email" name="email" placeholder="seu@email.com" required>
            </div>
            <div class="input-group">
                <label>Senha</label>
                <input type="password" name="password" placeholder="Crie uma senha forte" required>
            </div>
            <button type="submit">Criar Minha Conta</button>
        </form>
    </div>

    <script>
        function mudarAba(tab) {
            // Remove a classe ativa de todos os botões e formulários
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.form-group').forEach(form => form.classList.remove('active'));

            // Adiciona a classe ativa ao botão e formulário clicado
            if (tab === 'login') {
                document.querySelectorAll('.tab-btn')[0].classList.add('active');
                document.getElementById('form-login').classList.add('active');
            } else {
                document.querySelectorAll('.tab-btn')[1].classList.add('active');
                document.getElementById('form-register').classList.add('active');
            }
        }
    </script>
</body>
</html>