<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion - Event World</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            --secondary-color: #2575fc;
            --text-color-dark: #333;
            --text-color-light: #555;
            --border-color: #e0e0e0;
            --input-bg: #f9f9f9;
            --card-bg: #ffffff;
            --shadow-light: 0 5px 15px rgba(0, 0, 0, 0.08);
            --shadow-medium: 0 10px 30px rgba(0, 0, 0, 0.12);
            --error-color: #ef4444;
            --success-color: #22c55e;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-image: url('/images/backlogin.png'); /* Assurez-vous que le chemin est correct */
            background-size: cover; /* Permet à l'image de couvrir toute la zone */
            background-position: center; /* Centre l'image */
            background-repeat: no-repeat; /* Empêche l'image de se répéter */
            background-attachment: fixed; /* Rend l'arrière-plan fixe lors du défilement */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: var(--text-color-light);
            line-height: 1.6;
        }

        .auth-container {
            background: var(--card-bg);
            border-radius: 25px;
            box-shadow: var(--shadow-medium);
            overflow: hidden;
            width: 100%;
            max-width: 550px; /* MODIFICATION : Rendu plus large */
            position: relative;
            display: flex;
            flex-direction: column;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .auth-header {
            background: var(--primary-gradient);
            padding: 50px 30px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden; /* For the subtle background pattern */
        }

        .auth-header::before {
            content: '';
            position: absolute;
            top: -50px;
            left: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            transform: rotate(45deg);
            z-index: 0;
        }

        .auth-header::after {
            content: '';
            position: absolute;
            bottom: -30px;
            right: -30px;
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            transform: rotate(-30deg);
            z-index: 0;
        }

        .auth-header h1 {
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 700;
            letter-spacing: -0.5px;
            position: relative;
            z-index: 1;
        }

        .auth-header p {
            opacity: 0.9;
            font-size: 16px;
            position: relative;
            z-index: 1;
        }

        .auth-form {
            padding: 40px 30px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--text-color-dark);
            font-size: 15px;
        }

        .form-group input {
            width: 100%;
            padding: 16px;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: var(--input-bg);
            color: var(--text-color-dark);
        }

        .form-group input::placeholder {
            color: #a0a0a0;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--secondary-color);
            background: var(--card-bg);
            box-shadow: 0 0 0 4px rgba(37, 117, 252, 0.15); /* More subtle focus shadow */
        }

        .password-toggle {
            position: absolute;
            right: 18px; /* Adjusted for better alignment with padding */
            top: 50%;
            transform: translateY(22%); /* Adjusted to align with input text */
            cursor: pointer;
            color: #999;
            font-size: 18px;
            transition: color 0.2s ease;
        }

        .password-toggle:hover {
            color: var(--secondary-color);
        }

        .error-message {
            color: var(--error-color);
            font-size: 13px;
            margin-top: 8px;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .error-message.show {
            display: block;
            opacity: 1;
        }

        .form-group.error input {
            border-color: var(--error-color);
            background: #fff8f8; /* Lighter error background */
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-color-light);
            cursor: pointer;
        }

        .remember-me input[type="checkbox"] {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            width: 18px;
            height: 18px;
            border: 2px solid var(--border-color);
            border-radius: 6px;
            background-color: var(--input-bg);
            display: inline-block;
            position: relative;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .remember-me input[type="checkbox"]:checked {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .remember-me input[type="checkbox"]:checked::after {
            content: '\2713'; /* Checkmark unicode */
            font-size: 12px;
            color: white;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .forgot-link {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .forgot-link:hover {
            text-decoration: underline;
            color: #4a90e2; /* Slightly darker hover color */
        }

        .btn-primary {
            width: 100%;
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(37, 117, 252, 0.25); /* More pronounced shadow */
        }

        .btn-primary:active {
            transform: translateY(0);
            box-shadow: 0 5px 15px rgba(37, 117, 252, 0.15);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn-loading {
            display: none;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top: 3px solid white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .divider {
            position: relative;
            margin: 30px 0;
            text-align: center;
            color: #a0a0a0;
            font-size: 14px;
            font-weight: 500;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--border-color);
            z-index: 1;
        }

        .divider span {
            background: var(--card-bg);
            padding: 0 15px;
            position: relative;
            z-index: 2;
        }

        .social-buttons {
            display: flex;
            gap: 15px;
        }

        .btn-social {
            flex: 1;
            padding: 14px;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            background: var(--card-bg);
            cursor: pointer;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: var(--text-color-dark);
        }

        .btn-social:hover {
            border-color: var(--secondary-color);
            box-shadow: 0 5px 15px rgba(37, 117, 252, 0.08);
            transform: translateY(-2px);
        }

        .btn-google {
            color: #db4437; /* Google red */
        }

        .btn-facebook {
            color: #4267b2; /* Facebook blue */
        }

        .auth-footer {
            text-align: center;
            padding: 25px 30px 35px;
            border-top: 1px solid #f0f0f0;
            background-color: #fcfcfc;
        }

        .auth-footer p {
            color: var(--text-color-light);
            font-size: 14px;
        }

        .auth-footer a {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .auth-footer a:hover {
            text-decoration: underline;
            color: #4a90e2;
        }

        .alert {
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            opacity: 1;
            transition: opacity 0.5s ease;
        }

        .alert-success {
            background: #e6ffed; /* Lighter green background */
            color: #1a7f37; /* Darker green text */
            border: 1px solid #a7e6b9;
        }

        .alert-error {
            background: #ffebeb; /* Lighter red background */
            color: #b00020; /* Darker red text */
            border: 1px solid #fbb4b4;
        }

        /* Responsive adjustments */
        @media (max-width: 500px) {
            body {
                padding: 0;
            }

            .auth-container {
                margin: 0;
                border-radius: 0;
                min-height: 100vh;
                box-shadow: none;
                justify-content: center;
                max-width: 100%; /* MODIFICATION : Prend toute la largeur disponible */
            }

            .auth-header {
                padding: 30px 20px; /* MODIFICATION : Réduire le padding */
            }

            .auth-header h1 {
                font-size: 24px; /* MODIFICATION : Réduire la taille du titre */
            }

            .auth-header p {
                font-size: 14px; /* MODIFICATION : Réduire la taille du paragraphe */
            }

            .auth-form {
                padding: 25px 20px; /* MODIFICATION : Réduire le padding du formulaire */
            }

            .form-group label {
                font-size: 14px; /* MODIFICATION : Réduire la taille des labels */
                margin-bottom: 5px; /* MODIFICATION : Réduire l'espace sous les labels */
            }

            .form-group input {
                padding: 12px; /* MODIFICATION : Réduire le padding des inputs */
                font-size: 15px; /* MODIFICATION : Ajuster la taille de la police des inputs */
            }

            .remember-forgot {
                margin-bottom: 20px; /* MODIFICATION : Réduire l'espace sous "se souvenir de moi" */
                flex-direction: column; /* MODIFICATION : Empiler les éléments */
                align-items: flex-start; /* MODIFICATION : Aligner à gauche */
                gap: 10px; /* MODIFICATION : Espace entre les éléments empilés */
            }

            .btn-primary {
                padding: 12px; /* MODIFICATION : Réduire le padding du bouton principal */
                font-size: 16px; /* MODIFICATION : Ajuster la taille de la police du bouton */
            }

            .divider {
                margin: 20px 0; /* MODIFICATION : Réduire l'espace autour du séparateur */
            }

            .social-buttons {
                flex-direction: column;
                gap: 10px; /* MODIFICATION : Réduire l'espace entre les boutons sociaux */
            }

            .btn-social {
                width: 100%;
                padding: 10px; /* MODIFICATION : Réduire le padding des boutons sociaux */
                font-size: 14px; /* MODIFICATION : Réduire la taille de la police des boutons sociaux */
            }

            .auth-footer {
                padding: 20px 20px 25px; /* MODIFICATION : Réduire le padding du footer */
            }

            .alert {
                padding: 10px 15px; /* MODIFICATION : Réduire le padding des alertes */
                font-size: 13px; /* MODIFICATION : Réduire la taille de la police des alertes */
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <h1>Event World</h1>
            <p>Connectez-vous à votre compte</p>
        </div>

        <div class="auth-form">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form id="loginForm" method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="votre@email.com"
                    >
                    <div class="error-message" id="email-error"></div>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                    >
                    <span class="password-toggle" onclick="togglePassword('password')">
                        <i class="fas fa-eye"></i>
                    </span>
                    <div class="error-message" id="password-error"></div>
                </div>

                <div class="remember-forgot">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        Se souvenir de moi
                    </label>
                    <a href="{{ route('password.request') }}" class="forgot-link">Mot de passe oublié ?</a>
                </div>

                <button type="submit" class="btn-primary" id="loginBtn">
                    <div class="btn-loading" id="loginLoading"></div>
                    <span id="loginText">Se connecter</span>
                </button>
            </form>

            <div class="divider">
                <span>OU</span>
            </div>

            <div class="social-buttons">
                <button class="btn-social btn-google" onclick="socialLogin('google')">
                    <i class="fab fa-google"></i>
                    Google
                </button>
                <button class="btn-social btn-facebook" onclick="socialLogin('facebook')">
                    <i class="fab fa-facebook-f"></i>
                    Facebook
                </button>
            </div>
        </div>

        <div class="auth-footer">
            <p>Pas encore de compte ?
                <a href="{{ route('register') }}">S'inscrire</a>
            </p>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = input.nextElementSibling.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Form validation
        function validateForm() {
            let isValid = true;
            const email = document.getElementById('email');
            const password = document.getElementById('password');

            // Reset errors
            clearErrors();

            // Email validation
            if (!email.value.trim()) {
                showError('email', 'L\'email est requis');
                isValid = false;
            } else if (!isValidEmail(email.value)) {
                showError('email', 'Format d\'email invalide');
                isValid = false;
            }

            // Password validation
            if (!password.value.trim()) {
                showError('password', 'Le mot de passe est requis');
                isValid = false;
            } else if (password.value.length < 6) {
                showError('password', 'Le mot de passe doit contenir au moins 6 caractères');
                isValid = false;
            }

            return isValid;
        }

        function showError(fieldId, message) {
            const field = document.getElementById(fieldId);
            const errorDiv = document.getElementById(fieldId + '-error');

            field.parentElement.classList.add('error');
            errorDiv.textContent = message;
            errorDiv.classList.add('show');
        }

        function clearErrors() {
            const errorMessages = document.querySelectorAll('.error-message');
            const formGroups = document.querySelectorAll('.form-group');

            errorMessages.forEach(error => {
                error.classList.remove('show');
                error.textContent = '';
            });

            formGroups.forEach(group => {
                group.classList.remove('error');
            });
        }

        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        // Form submission
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
                return;
            }

            // Show loading state
            const btn = document.getElementById('loginBtn');
            const loading = document.getElementById('loginLoading');
            const text = document.getElementById('loginText');

            btn.disabled = true;
            loading.style.display = 'inline-block';
            text.textContent = 'Connexion...';
        });

        // Social login
        function socialLogin(provider) {
            window.location.href = `/auth/${provider}`;
        }

        // Real-time validation
        document.getElementById('email').addEventListener('input', function() {
            if (this.parentElement.classList.contains('error')) {
                if (this.value.trim() && isValidEmail(this.value)) {
                    clearFieldError('email');
                }
            }
        });

        document.getElementById('password').addEventListener('input', function() {
            if (this.parentElement.classList.contains('error')) {
                if (this.value.length >= 6) {
                    clearFieldError('password');
                }
            }
        });

        function clearFieldError(fieldId) {
            const field = document.getElementById(fieldId);
            const errorDiv = document.getElementById(fieldId + '-error');

            field.parentElement.classList.remove('error');
            errorDiv.classList.remove('show');
            errorDiv.textContent = '';
        }

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>
