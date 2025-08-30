<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM WhatsApp - Connexion</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #25D366;
            --primary-hover: #20bd5a;
            --secondary-color: #128C7E;
            --dark-color: #075E54;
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
            display: flex;
            width: 100%;
            max-width: 1000px;
            min-height: 600px;
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .auth-left {
            flex: 1;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--dark-color) 100%);
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .auth-left::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .auth-left::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
        }

        .welcome-content {
            position: relative;
            z-index: 2;
        }

        .app-logo {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .app-logo-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            backdrop-filter: blur(10px);
        }

        .app-logo-text {
            font-size: 32px;
            font-weight: 700;
        }

        .welcome-title {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .welcome-text {
            font-size: 18px;
            line-height: 1.6;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .features-list {
            list-style: none;
            margin-top: 40px;
        }

        .features-list li {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            font-size: 16px;
        }

        .features-list i {
            width: 24px;
            height: 24px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .auth-right {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .auth-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-color);
            margin-bottom: 10px;
        }

        .auth-subtitle {
            color: var(--text-light);
            font-size: 16px;
        }

        .form-container {
            max-width: 400px;
            margin: 0 auto;
            width: 100%;
        }

        .form-group {
            margin-bottom: 25px;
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
            padding: 16px 20px;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 16px;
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
            font-size: 16px;
            padding: 5px;
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .remember-me input {
            width: 18px;
            height: 18px;
            accent-color: var(--primary-color);
        }

        .forgot-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: var(--transition);
        }

        .forgot-link:hover {
            color: var(--dark-color);
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.3);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .register-section {
            text-align: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid var(--border-color);
        }

        .register-text {
            color: var(--text-light);
            margin-bottom: 15px;
        }

        .btn-register {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 30px;
            background: white;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-register:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.3);
        }

        .demo-credentials {
            background: var(--bg-light);
            border-radius: 12px;
            padding: 20px;
            margin-top: 30px;
            text-align: center;
        }

        .demo-title {
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 10px;
        }

        .demo-info {
            color: var(--text-light);
            font-size: 14px;
            line-height: 1.5;
        }

        @media (max-width: 768px) {
            .auth-container {
                flex-direction: column;
                min-height: auto;
            }
            
            .auth-left {
                padding: 40px 30px;
                text-align: center;
            }
            
            .auth-right {
                padding: 40px 30px;
            }
            
            .welcome-title {
                font-size: 28px;
            }
            
            .welcome-text {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Section gauche - Présentation -->
        <div class="auth-left">
            <div class="welcome-content">
                <div class="app-logo">
                    <div class="app-logo-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div class="app-logo-text">CRM WhatsApp</div>
                </div>
                
                <h1 class="welcome-title">Gérez vos conversations WhatsApp professionnelles</h1>
                <p class="welcome-text">Connectez-vous à votre espace de travail pour gérer efficacement vos communications clients.</p>
                
                <ul class="features-list">
                    <li><i class="fas fa-check"></i> Gestion multi-comptes WhatsApp</li>
                    <li><i class="fas fa-check"></i> Réponses automatiques intelligentes</li>
                    <li><i class="fas fa-check"></i> Analyse des performances</li>
                    <li><i class="fas fa-check"></i> Interface intuitive et moderne</li>
                </ul>
            </div>
        </div>

        <!-- Section droite - Formulaire -->
        <div class="auth-right">
            <div class="auth-header">
                <h2 class="auth-title">Connexion</h2>
                <p class="auth-subtitle">Accédez à votre tableau de bord</p>
            </div>

            <div class="form-container">
                <form id="loginForm" method="POST" action="/login">
                    <input type="hidden" name="_token" value="<?= csrf_token() ?>">
                    <div class="form-group">
                        <label for="email" class="form-label">Adresse email</label>
                        <input type="email" id="email" name="email" class="form-input" placeholder="votre@email.com" required value="<?= e(session_get('old.email') ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Mot de passe</label>
                        <div class="password-container">
                            <input type="password" id="password" name="password" class="form-input" placeholder="Votre mot de passe" required>
                            <button type="button" class="toggle-password" onclick="togglePassword()">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="remember-forgot">
                        <div class="remember-me">
                            <input type="checkbox" id="remember" name="remember" value="1" <?= !empty(session_get('old.remember')) ? 'checked' : '' ?>>
                            <label for="remember">Se souvenir de moi</label>
                        </div>
                        <a href="#" class="forgot-link">Mot de passe oublié ?</a>
                    </div>

                    <button type="submit" class="btn-login" id="loginButton">
                        <i class="fas fa-sign-in-alt"></i>
                        <span class="button-text">Se connecter</span>
                        <span class="button-loader" style="display: none;">
                            <i class="fas fa-spinner fa-spin"></i>
                        </span>
                    </button>
                </form>

                <div class="register-section">
                    <p class="register-text">Vous n'avez pas de compte ?</p>
                    <a href="/auth/register" class="btn-register">
                        <i class="fas fa-user-plus"></i>
                        Créer un compte
                    </a>
                </div>

                <div class="demo-credentials">
                    <div class="demo-title">Compte de démonstration</div>
                    <div class="demo-info">Email: admin@crm.com<br>Mot de passe: password</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Fonction pour afficher/masquer le mot de passe
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.querySelector('.toggle-password i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        // Attendre que le DOM soit chargé
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM chargé');
            
            const loginForm = document.getElementById('loginForm');
            
            if (!loginForm) {
                console.error('ERREUR: Le formulaire avec l\'ID "loginForm" est introuvable');
                return;
            }
            
            console.log('Formulaire trouvé:', loginForm);
            
            loginForm.addEventListener('submit', async function(e) {
                console.log('Tentative de connexion...');
                e.preventDefault();
                
                const form = this;
                const button = form.querySelector('button[type="submit"]');
                const buttonText = button.querySelector('.button-text');
                const buttonLoader = button.querySelector('.button-loader');
                
                // Afficher le loader
                button.disabled = true;
                buttonText.style.display = 'none';
                buttonLoader.style.display = 'inline-block';
                
                try {
                    // Récupérer les données du formulaire
                    const formData = new FormData(form);
                    console.log('Données du formulaire:', Object.fromEntries(formData.entries()));
                    
                    // Envoyer la requête
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        },
                        credentials: 'same-origin'
                    });
                    
                    console.log('Réponse du serveur:', response);
                    
                    // Vérifier si la réponse est au format JSON
                    const contentType = response.headers.get('content-type');
                    if (!contentType || !contentType.includes('application/json')) {
                        throw new Error('Réponse non-JSON du serveur');
                    }
                    
                    const data = await response.json();
                    console.log('Données de la réponse:', data);
                    
                    if (response.ok) {
                        // Rediriger en cas de succès
                        const redirectUrl = data.redirect || '/dashboard';
                        console.log('Connexion réussie, redirection vers:', redirectUrl);
                        window.location.href = redirectUrl;
                    } else {
                        // Afficher les erreurs
                        let errorMessage = 'Une erreur est survenue lors de la connexion';
                        
                        if (data.errors) {
                            errorMessage = Object.values(data.errors).flat().join('\n');
                        } else if (data.error) {
                            errorMessage = data.error;
                        } else if (data.message) {
                            errorMessage = data.message;
                        }
                        
                        console.error('Erreur de connexion:', errorMessage);
                        alert(errorMessage);
                    }
                } catch (error) {
                    console.error('Erreur lors de la requête:', error);
                    alert('Erreur de connexion: ' + error.message);
                } finally {
                    // Cacher le loader et réactiver le bouton
                    button.disabled = false;
                    buttonText.style.display = 'inline-block';
                    buttonLoader.style.display = 'none';
                }
            });
        });
        
        // Tester si le script est chargé
        console.log('Script de connexion chargé');
    </script>
</body>
</html>