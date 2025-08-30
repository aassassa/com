<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM WhatsApp - Inscription</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #25D366;
            --primary-hover: #20bd5a;
            --secondary-color: #128C7E;
            --dark-color: #075E54;
            --error-color: #e53e3e;
            --error-bg: #fed7d7;
            --success-color: #38a169;
            --success-bg: #c6f6d5;
            --warning-color: #dd6b20;
            --warning-bg: #feebc8;
            --text-color: #2D3748;
            --text-light: #718096;
            --border-color: #E2E8F0;
            --bg-light: #F7FAFC;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, var(--bg-light) 0%, #ffffff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-color);
            padding: 40px 20px;
        }

        .auth-container {
            width: 100%;
            max-width: 500px;
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow);
            overflow: hidden;
            padding: 40px;
        }

        .debug-panel {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .debug-toggle {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .debug-content {
            display: none;
            margin-top: 10px;
        }

        .debug-content pre {
            background: #2d3748;
            color: #e2e8f0;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            font-size: 12px;
        }

        .error-message {
            background: var(--error-bg);
            color: var(--error-color);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid var(--error-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .warning-message {
            background: var(--warning-bg);
            color: var(--warning-color);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid var(--warning-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .success-message {
            background: var(--success-bg);
            color: var(--success-color);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid var(--success-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .app-logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .app-logo-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 28px;
            margin: 0 auto 15px;
        }

        .app-logo-text {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-color);
            margin-bottom: 8px;
        }

        .app-tagline {
            color: var(--text-light);
            font-size: 15px;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .auth-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-color);
            margin-bottom: 10px;
        }

        .auth-subtitle {
            color: var(--text-light);
            font-size: 15px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-color);
            font-size: 14px;
        }

        .form-input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            font-size: 15px;
            transition: var(--transition);
            background: var(--bg-light);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 211, 102, 0.1);
            background: white;
        }

        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-light);
            cursor: pointer;
            font-size: 15px;
            padding: 5px;
        }

        .password-strength {
            height: 4px;
            background: #eee;
            border-radius: 2px;
            margin-top: 8px;
            overflow: hidden;
        }
        
        .password-strength-bar {
            height: 100%;
            width: 0;
            transition: width 0.3s ease, background-color 0.3s ease;
        }
        
        .password-strength-weak {
            background-color: #dc3545;
        }
        
        .password-strength-medium {
            background-color: #ffc107;
        }
        
        .password-strength-strong {
            background-color: #28a745;
        }
        
        .password-strength-text {
            font-size: 12px;
            color: var(--text-light);
            margin-top: 4px;
        }

        .terms {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
        }

        .terms input {
            margin-top: 3px;
            accent-color: var(--primary-color);
        }

        .terms label {
            font-size: 14px;
            color: var(--text-light);
            line-height: 1.5;
        }

        .terms a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .terms a:hover {
            text-decoration: underline;
        }

        .btn-register {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.3);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .login-section {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid var(--border-color);
        }

        .login-text {
            color: var(--text-light);
            margin-bottom: 15px;
            font-size: 14px;
        }

        .btn-login {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 25px;
            background: white;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: var(--transition);
        }

        .btn-login:hover {
            background: var(--primary-color);
            color: white;
        }

        .troubleshooting {
            margin-top: 25px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid var(--primary-color);
        }

        .troubleshooting h4 {
            margin-bottom: 10px;
            color: var(--text-color);
        }

        .troubleshooting ul {
            padding-left: 20px;
            color: var(--text-light);
            font-size: 13px;
        }

        .troubleshooting li {
            margin-bottom: 5px;
        }

        @media (max-width: 768px) {
            .auth-container {
                padding: 30px 20px;
            }
            
            .app-logo-text {
                font-size: 24px;
            }
            
            .auth-title {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Panel de debug -->
        <div class="debug-panel">
            <button class="debug-toggle" onclick="toggleDebug()">
                <i class="fas fa-bug"></i> Mode Debug
            </button>
            <div class="debug-content" id="debugContent">
                <h4>Informations de débogage :</h4>
                <pre id="debugInfo">Chargement des informations...</pre>
            </div>
        </div>

        <!-- Messages d'état -->
        <div id="errorMessage" class="error-message" style="display: none;">
            <i class="fas fa-exclamation-triangle"></i>
            <span id="errorText">Une erreur est survenue lors de l'inscription. Veuillez réessayer.</span>
        </div>

        <div id="successMessage" class="success-message" style="display: none;">
            <i class="fas fa-check-circle"></i>
            <span>Compte créé avec succès ! Redirection...</span>
        </div>

        <div class="app-logo">
            <div class="app-logo-icon">
                <i class="fab fa-whatsapp"></i>
            </div>
            <div class="app-logo-text">CRM WhatsApp</div>
            <p class="app-tagline">Gérez vos conversations professionnelles</p>
        </div>

        <div class="auth-header">
            <h2 class="auth-title">Inscription</h2>
            <p class="auth-subtitle">Créez votre compte pour commencer</p>
        </div>

        <form id="registerForm">
            <div class="form-group">
                <label for="name" class="form-label">Nom complet</label>
                <input type="text" id="name" class="form-input" placeholder="Votre nom complet" required>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Adresse email</label>
                <input type="email" id="email" class="form-input" placeholder="votre@email.com" required>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Mot de passe</label>
                <div class="password-container">
                    <input type="password" id="password" class="form-input" placeholder="Créez un mot de passe" required
                           oninput="checkPasswordStrength(this.value)">
                    <button type="button" class="toggle-password" onclick="togglePassword('password')">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
                <div class="password-strength">
                    <div class="password-strength-bar" id="password-strength-bar"></div>
                </div>
                <div class="password-strength-text" id="password-strength-text">Le mot de passe doit contenir au moins 8 caractères</div>
            </div>

            <div class="form-group">
                <label for="confirmPassword" class="form-label">Confirmer le mot de passe</label>
                <div class="password-container">
                    <input type="password" id="confirmPassword" class="form-input" placeholder="Confirmez votre mot de passe" required>
                    <button type="button" class="toggle-password" onclick="togglePassword('confirmPassword')">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="terms">
                <input type="checkbox" id="terms" required>
                <label for="terms">
                    J'accepte les <a href="#">conditions d'utilisation</a> et la 
                    <a href="#">politique de confidentialité</a>
                </label>
            </div>

            <button type="submit" class="btn-register" id="registerButton">
                <i class="fas fa-user-plus"></i>
                Créer mon compte
            </button>
        </form>

        <div class="login-section">
            <p class="login-text">Vous avez déjà un compte ?</p>
            <a href="login.php" class="btn-login">
                <i class="fas fa-sign-in-alt"></i>
                Se connecter
            </a>
        </div>

        <div class="troubleshooting">
            <h4>🧠 Résolution des problèmes :</h4>
            <ul>
                <li>Vérifiez votre connexion internet</li>
                <li>Assurez-vous que l'email n'est pas déjà utilisé</li>
                <li>Le mot de passe doit contenir au moins 8 caractères</li>
                <li>Acceptez les conditions d'utilisation</li>
            </ul>
        </div>
    </div>

    <script>
        // Fonctions d'interface
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const eyeIcon = input.parentElement.querySelector('.toggle-password i');
            
            if (input.type === 'password') {
                input.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        function toggleDebug() {
            const debugContent = document.getElementById('debugContent');
            debugContent.style.display = debugContent.style.display === 'block' ? 'none' : 'block';
            
            // Collecter les informations de debug
            if (debugContent.style.display === 'block') {
                collectDebugInfo();
            }
        }

        function collectDebugInfo() {
            const debugInfo = {
                timestamp: new Date().toISOString(),
                userAgent: navigator.userAgent,
                screen: {
                    width: screen.width,
                    height: screen.height
                },
                formData: {
                    name: document.getElementById('name').value,
                    email: document.getElementById('email').value,
                    passwordLength: document.getElementById('password').value.length
                },
                cookiesEnabled: navigator.cookieEnabled,
                javascript: true,
                online: navigator.onLine
            };
            
            document.getElementById('debugInfo').textContent = JSON.stringify(debugInfo, null, 2);
        }

        function checkPasswordStrength(password) {
            const strengthBar = document.getElementById('password-strength-bar');
            const strengthText = document.getElementById('password-strength-text');
            
            strengthBar.style.width = '0%';
            strengthBar.className = 'password-strength-bar';
            
            if (!password) {
                strengthText.textContent = 'Le mot de passe doit contenir au moins 8 caractères';
                return;
            }
            
            let strength = 0;
            let text = '';
            
            if (password.length >= 8) strength += 25;
            if (password.match(/[a-z]+/)) strength += 25;
            if (password.match(/[A-Z]+/)) strength += 20;
            if (password.match(/[0-9]+/)) strength += 15;
            if (password.match(/[!@#$%^&*(),.?":{}|<>]+/)) strength += 15;
            
            strengthBar.style.width = strength + '%';
            
            if (strength < 50) {
                strengthBar.className = 'password-strength-bar password-strength-weak';
                text = 'Faible';
            } else if (strength < 80) {
                strengthBar.className = 'password-strength-bar password-strength-medium';
                text = 'Moyen';
            } else {
                strengthBar.className = 'password-strength-bar password-strength-strong';
                text = 'Fort';
            }
            
            strengthText.textContent = `Force du mot de passe : ${text}`;
        }

        // Gestion du formulaire avec simulation d'erreur
        document.getElementById('registerForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const button = document.getElementById('registerButton');
            const errorMessage = document.getElementById('errorMessage');
            const errorText = document.getElementById('errorText');
            const successMessage = document.getElementById('successMessage');
            
            // Cacher les messages précédents
            errorMessage.style.display = 'none';
            successMessage.style.display = 'none';
            
            // Validation côté client
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const terms = document.getElementById('terms').checked;
            
            let errors = [];
            
            if (!name) errors.push('Le nom est requis');
            if (!email) errors.push('L\'email est requis');
            if (!email.includes('@')) errors.push('Email invalide');
            if (password.length < 8) errors.push('Le mot de passe doit contenir au moins 8 caractères');
            if (password !== confirmPassword) errors.push('Les mots de passe ne correspondent pas');
            if (!terms) errors.push('Vous devez accepter les conditions d\'utilisation');
            
            if (errors.length > 0) {
                errorText.textContent = errors[0];
                errorMessage.style.display = 'flex';
                return;
            }
            
            // Simulation d'envoi
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Création en cours...';
            button.disabled = true;
            
            try {
                // Simuler une requête API
                const response = await simulateApiCall({
                    name,
                    email,
                    password
                });
                
                if (response.success) {
                    successMessage.style.display = 'flex';
                    setTimeout(() => {
                        window.location.href = 'login.php?message=welcome';
                    }, 2000);
                } else {
                    throw new Error(response.message || 'Erreur lors de la création du compte');
                }
                
            } catch (error) {
                errorText.textContent = error.message;
                errorMessage.style.display = 'flex';
                
                // Log de l'erreur pour le debug
                console.error('Erreur inscription:', error);
                
            } finally {
                button.innerHTML = '<i class="fas fa-user-plus"></i> Créer mon compte';
                button.disabled = false;
            }
        });

        // Simulation d'appel API (à remplacer par votre vrai code)
        async function simulateApiCall(data) {
            // Simuler un délai réseau
            await new Promise(resolve => setTimeout(resolve, 1500));
            
            // Simuler une erreur aléatoire pour le test (à supprimer en production)
            const shouldFail = Math.random() > 0.5;
            
            if (shouldFail) {
                const errors = [
                    'Erreur de connexion à la base de données',
                    'Cet email est déjà utilisé',
                    'Erreur de validation des données',
                    'Service temporairement indisponible',
                    'Problème d\'authentification'
                ];
                
                return {
                    success: false,
                    message: errors[Math.floor(Math.random() * errors.length)]
                };
            }
            
            return {
                success: true,
                message: 'Compte créé avec succès'
            };
        }

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            // Vérifier si il y a un message d'erreur dans l'URL
            const urlParams = new URLSearchParams(window.location.search);
            const error = urlParams.get('error');
            
            if (error) {
                document.getElementById('errorText').textContent = decodeURIComponent(error);
                document.getElementById('errorMessage').style.display = 'flex';
            }
            
            // Vérifier le statut en ligne
            if (!navigator.onLine) {
                document.getElementById('errorText').textContent = 'Vous êtes hors ligne. Veuillez vérifier votre connexion internet.';
                document.getElementById('errorMessage').style.display = 'flex';
            }
        });
    </script>
</body>
</html>