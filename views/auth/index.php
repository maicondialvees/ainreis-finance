<?php
$currentTab = $activeTab ?? 'login';
$showGoogleButton = $googleEnabled ?? false;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="theme-color" content="#09090b">
    <title>AinReis Finance | Acesso</title>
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
            --accent-primary: #3b82f6;
            --accent-hover: #2563eb;
            --accent-emerald: #10b981;
            --accent-red: #ef4444;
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
        }

        body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: env(safe-area-inset-top, 16px) 16px env(safe-area-inset-bottom, 24px);
            background-image: 
                radial-gradient(circle at 50% 0%, rgba(59, 130, 246, 0.14), transparent 55%),
                radial-gradient(circle at 85% 95%, rgba(16, 185, 129, 0.07), transparent 45%);
        }

        .auth-wrapper {
            width: 100%;
            max-width: 420px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Cabeçalho da Marca */
        .brand-header {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .brand-logo-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .brand-logo-row img {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            object-fit: cover;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.45);
        }

        .brand-title {
            font-size: 1.55rem;
            font-weight: 700;
            letter-spacing: -0.04em;
            color: var(--text-primary);
        }

        .brand-subtitle {
            font-size: 0.875rem;
            color: var(--text-secondary);
            max-width: 320px;
        }

        /* Card Principal */
        .auth-card {
            width: 100%;
            background: rgba(18, 18, 21, 0.92);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 24px 20px;
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.55);
        }

        /* Segmented Control (Abas) */
        .tabs-segmented {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background-color: var(--bg-base);
            padding: 4px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            margin-bottom: 20px;
            position: relative;
            z-index: 2;
        }

        .tab-btn {
            min-height: 44px;
            background: transparent;
            border: none;
            border-radius: 9px;
            color: var(--text-secondary);
            font-size: 0.925rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s ease;
            user-select: none;
        }

        .tab-btn.active {
            background-color: var(--bg-elevated);
            color: var(--text-primary);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
        }

        /* Botão Google OAuth */
        .btn-google {
            width: 100%;
            min-height: 48px;
            padding: 0 16px;
            background-color: #ffffff;
            color: #18181b !important;
            -webkit-text-fill-color: #18181b !important;
            border: 1px solid #e4e4e7;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 600;
            font-family: inherit;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            transition: transform 0.15s ease, background-color 0.2s ease;
        }

        .btn-google:active {
            transform: scale(0.98);
            background-color: #f4f4f5;
        }

        .divider-or {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 18px 0;
            color: var(--text-muted);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .divider-or::before,
        .divider-or::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border-color);
        }

        /* Alertas */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-bottom: 18px;
            line-height: 1.4;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #6ee7b7;
        }

        /* Formulários */
        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .auth-form[hidden] {
            display: none !important;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .label-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        label {
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--text-secondary);
        }

        .forgot-link {
            font-size: 0.8rem;
            color: var(--accent-primary);
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            min-height: 48px;
            padding: 12px 14px;
            background-color: var(--bg-elevated);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            color: var(--text-primary);
            font-size: 1rem;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .has-toggle input {
            padding-right: 46px;
        }

        input:focus {
            border-color: var(--border-focus);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.16);
        }

        input.input-invalid {
            border-color: var(--accent-red);
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
        }

        input::placeholder {
            color: var(--text-muted);
        }

        .field-hint-error {
            font-size: 0.76rem;
            color: #fca5a5;
            display: none;
        }

        .field-hint-error.visible {
            display: block;
        }

        .toggle-password {
            position: absolute;
            right: 6px;
            width: 38px;
            height: 38px;
            background: transparent;
            border: none;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border-radius: 8px;
        }

        /* Checkbox LGPD */
        .checkbox-group {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 2px;
        }

        .checkbox-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-top: 2px;
            accent-color: var(--accent-primary);
            flex-shrink: 0;
            cursor: pointer;
        }

        .checkbox-group label {
            font-size: 0.78rem;
            color: var(--text-secondary);
            line-height: 1.4;
            cursor: pointer;
        }

        .checkbox-group a {
            color: var(--accent-primary);
            text-decoration: none;
        }

        /* Botão Principal */
        .btn-submit {
            width: 100%;
            min-height: 50px;
            margin-top: 4px;
            padding: 0 20px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: #ffffff !important;
            -webkit-text-fill-color: #ffffff !important;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            line-height: 1.2;
            font-family: inherit;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.35);
            transition: transform 0.15s ease, opacity 0.2s ease;
        }

        .btn-submit:active {
            transform: scale(0.98);
        }

        .btn-submit:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        /* Rodapé de Segurança */
        .security-footer {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 0.76rem;
            color: var(--text-muted);
            text-align: center;
            padding: 0 12px;
        }

        .security-footer svg {
            flex-shrink: 0;
            color: var(--accent-emerald);
        }

        @media (min-width: 480px) {
            .auth-card {
                padding: 32px 28px;
            }
            .brand-title {
                font-size: 1.7rem;
            }
        }
    </style>
</head>
<body>

    <main class="auth-wrapper">
        <header class="brand-header">
            <div class="brand-logo-row">
                <img src="logo.png" alt="AinReis Finance Logo">
                <h1 class="brand-title">AinReis Finance</h1>
            </div>
            <p class="brand-subtitle">
                Envie suas contas. Nossa IA identifica cobranças extras e oportunidades para você economizar.
            </p>
        </header>

        <section class="auth-card" aria-label="Autenticação">
            <?php if (isset($error) && !empty($error)): ?>
                <div class="alert alert-error" role="alert">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <?php if (isset($success) && !empty($success)): ?>
                <div class="alert alert-success" role="status">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    <span><?= htmlspecialchars($success) ?></span>
                </div>
            <?php endif; ?>

            <div class="tabs-segmented" role="tablist">
                <button type="button" role="tab" id="tab-login" data-target="login"
                        class="tab-btn <?= $currentTab === 'login' ? 'active' : '' ?>"
                        aria-selected="<?= $currentTab === 'login' ? 'true' : 'false' ?>">
                    Entrar
                </button>
                <button type="button" role="tab" id="tab-register" data-target="register"
                        class="tab-btn <?= $currentTab === 'register' ? 'active' : '' ?>"
                        aria-selected="<?= $currentTab === 'register' ? 'true' : 'false' ?>">
                    Criar Conta
                </button>
            </div>

            <?php if ($showGoogleButton): ?>
                <a href="?action=google_login" class="btn-google" translate="no">
                    <svg width="20" height="20" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                        <path fill="#34A853" d="M12 24c3.3 0 6.08-1.09 8.1-2.96l-3.88-3.05c-1.1.74-2.51 1.18-4.22 1.18-3.24 0-5.99-2.19-6.97-5.13H1.01v3.14C3.05 21.2 7.24 24 12 24z"/>
                        <path fill="#FBBC05" d="M5.03 14.04c-.25-.74-.39-1.54-.39-2.36 0-.82.14-1.62.39-2.36V6.18H1.01C.37 7.45 0 8.88 0 10.39s.37 2.94 1.01 4.21l4.02-3.14z"/>
                        <path fill="#EA4335" d="M12 4.75c1.79 0 3.41.62 4.68 1.82l3.51-3.51C18.07 1.19 15.3 0 12 0 7.24 0 3.05 2.8 1.01 6.82l4.02 3.14c.98-2.94 3.73-5.21 6.97-5.21z"/>
                    </svg>
                    <span>Continuar com Google</span>
                </a>
                <div class="divider-or">ou com e-mail</div>
            <?php endif; ?>

            <!-- Formulário de Login -->
            <form id="form-login" class="auth-form" method="POST" action="?action=login" <?= $currentTab !== 'login' ? 'hidden' : '' ?>>
                <div class="input-group">
                    <label for="login-email">E-mail</label>
                    <div class="input-wrapper">
                        <input type="email" id="login-email" name="email" placeholder="seu@email.com" autocomplete="email" inputmode="email" required>
                    </div>
                </div>

                <div class="input-group">
                    <div class="label-row">
                        <label for="login-password">Senha</label>
                        <a href="?action=forgot" class="forgot-link">Esqueceu a senha?</a>
                    </div>
                    <div class="input-wrapper has-toggle">
                        <input type="password" id="login-password" name="password" placeholder="Digite sua senha" autocomplete="current-password" required>
                        <button type="button" class="toggle-password" data-input="login-password" aria-label="Mostrar ou ocultar senha">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit" translate="no">Entrar no Painel</button>
            </form>

            <!-- Formulário de Cadastro -->
            <form id="form-register" class="auth-form" method="POST" action="?action=register" <?= $currentTab !== 'register' ? 'hidden' : '' ?>>
                <div class="input-group">
                    <label for="reg-name">Nome Completo</label>
                    <div class="input-wrapper">
                        <input type="text" id="reg-name" name="name" placeholder="Como quer ser chamado" autocomplete="name" required>
                    </div>
                </div>

                <div class="input-group">
                    <label for="reg-email">E-mail</label>
                    <div class="input-wrapper">
                        <input type="email" id="reg-email" name="email" placeholder="seu@email.com" autocomplete="email" inputmode="email" required>
                    </div>
                </div>

                <div class="input-group">
                    <label for="reg-password">Senha</label>
                    <div class="input-wrapper has-toggle">
                        <input type="password" id="reg-password" name="password" placeholder="Mínimo de 6 caracteres" minlength="6" autocomplete="new-password" required>
                        <button type="button" class="toggle-password" data-input="reg-password" aria-label="Mostrar ou ocultar senha">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="input-group">
                    <label for="reg-password-confirm">Confirmar Senha</label>
                    <div class="input-wrapper has-toggle">
                        <input type="password" id="reg-password-confirm" name="password_confirm" placeholder="Repita a senha digitada" minlength="6" autocomplete="new-password" required>
                        <button type="button" class="toggle-password" data-input="reg-password-confirm" aria-label="Mostrar ou ocultar confirmação de senha">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    <span id="password-match-error" class="field-hint-error">As senhas não coincidem.</span>
                </div>

                <div class="checkbox-group">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">
                        Li e concordo com os <a href="#termos">Termos de Uso</a> e a <a href="#privacidade">Política de Privacidade (LGPD)</a>.
                    </label>
                </div>

                <button type="submit" class="btn-submit" translate="no">Criar Conta Gratuita</button>
            </form>
        </section>

        <footer class="security-footer">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
            <span>Seus documentos são criptografados. Nunca pedimos senhas bancárias.</span>
        </footer>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnLogin = document.getElementById('tab-login');
            const btnRegister = document.getElementById('tab-register');
            const formLogin = document.getElementById('form-login');
            const formRegister = document.getElementById('form-register');

            function ativarAba(tab) {
                const isLogin = (tab === 'login');
                btnLogin.classList.toggle('active', isLogin);
                btnLogin.setAttribute('aria-selected', isLogin ? 'true' : 'false');
                formLogin.hidden = !isLogin;

                btnRegister.classList.toggle('active', !isLogin);
                btnRegister.setAttribute('aria-selected', !isLogin ? 'true' : 'false');
                formRegister.hidden = isLogin;
            }

            btnLogin.addEventListener('click', function() { ativarAba('login'); });
            btnRegister.addEventListener('click', function() { ativarAba('register'); });

            document.querySelectorAll('.toggle-password').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const input = document.getElementById(this.getAttribute('data-input'));
                    if (!input) return;
                    const isPass = input.type === 'password';
                    input.type = isPass ? 'text' : 'password';
                    this.style.color = isPass ? '#3b82f6' : '#a1a1aa';
                });
            });

            // Validação em tempo real da confirmação de senha
            const regPassword = document.getElementById('reg-password');
            const regPasswordConfirm = document.getElementById('reg-password-confirm');
            const matchError = document.getElementById('password-match-error');

            function validarSenhasIguais() {
                if (!regPasswordConfirm.value) {
                    regPasswordConfirm.classList.remove('input-invalid');
                    matchError.classList.remove('visible');
                    return true;
                }
                const iguais = regPassword.value === regPasswordConfirm.value;
                regPasswordConfirm.classList.toggle('input-invalid', !iguais);
                matchError.classList.toggle('visible', !iguais);
                return iguais;
            }

            regPassword.addEventListener('input', validarSenhasIguais);
            regPasswordConfirm.addEventListener('input', validarSenhasIguais);

            formRegister.addEventListener('submit', function(e) {
                if (!validarSenhasIguais()) {
                    e.preventDefault();
                    regPasswordConfirm.focus();
                    return;
                }
                const btn = this.querySelector('.btn-submit');
                if (btn) {
                    btn.disabled = true;
                    btn.textContent = 'Criando conta...';
                }
            });

            formLogin.addEventListener('submit', function() {
                const btn = this.querySelector('.btn-submit');
                if (btn) {
                    btn.disabled = true;
                    btn.textContent = 'Entrando...';
                }
            });
        });
    </script>
</body>
</html>