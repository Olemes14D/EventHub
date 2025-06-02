<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inscription - Event World</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .auth-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 500px;
            position: relative;
        }

        .auth-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            text-align: center;
            color: white;
        }

        .auth-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .auth-header p {
            opacity: 0.9;
            font-size: 16px;
        }

        .auth-form {
            padding: 40px 30px;
            max-height: 70vh;
            overflow-y: auto;
        }

        .form-row {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
            flex: 1;
        }

        .form-group.full-width {
            flex: none;
            width: 100%;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
            font-size: 14px;
        }

        .form-group label .required {
            color: #ef4444;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 15px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f9fafb;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6b7280;
            font-size: 18px;
        }

        .error-message {
            color: #ef4444;
            font-size: 14px;
            margin-top: 5px;
            display: none;
        }

        .error-message.show {
            display: block;
        }

        .form-group.error input,
        .form-group.error select {
            border-color: #ef4444;
            background: #fef2f2;
        }

        .password-strength {
            margin-top: 10px;
            padding: 10px;
            border-radius: 8px;
            background: #f3f4f6;
            font-size: 14px;
            display: none;
        }

        .password-strength.show {
            display: block;
        }

        .strength-bar {
            height: 4px;
            border-radius: 2px;
            margin: 8px 0;
            background: #e5e7eb;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            transition: all 0.3s ease;
            width: 0%;
        }

        .strength-weak .strength-fill {
            background: #ef4444;
            width: 25%;
        }

        .strength-fair .strength-fill {
            background: #f59e0b;
            width: 50%;
        }

        .strength-good .strength-fill {
            background: #10b981;
            width: 75%;
        }

        .strength-strong .strength-fill {
            background: #059669;
            width: 100%;
        }

        .role-selection {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .role-option {
            flex: 1;
            padding: 20px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f9fafb;
        }

        .role-option:hover {
            border-color: #d1d5db;
        }

        .role-option.selected {
            border-color: #667eea;
            background: #ede9fe;
        }

        .role-option input[type="radio"] {
            display: none;
        }

        .role-option .role-icon {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .role-option .role-title {
            font-weight: 600;
            margin-bottom: 5px;
            color: #374151;
        }

        .role-option .role-desc {
            font-size: 12px;
            color: #6b7280;
        }

        .terms-checkbox {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 30px;
            font-size: 14px;
            line-height: 1.5;
        }

        .terms-checkbox input[type="checkbox"] {
            margin-top: 3px;
            width: auto !important;
            padding: 0 !important;
        }

        .terms-checkbox a {
            color: #667eea;
            text-decoration: none;
        }

        .terms-checkbox a:hover {
            text-decoration: underline;
        }

        .btn-primary {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .btn-primary:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .btn-loading {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .divider {
            position: relative;
            margin: 30px 0;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e5e7eb;
            z-index: 1;
        }

        .divider span {
            background: white;
            padding: 0 20px;
            position: relative;
            z-index: 2;
        }

        .social-buttons {
            display: flex;
            gap: 15px;
        }

        .btn-social {
            flex: 1;
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            background: white;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-social:hover {
            border-color: #d1d5db;
            transform: translateY(-1px);
        }

        .btn-google {
            color: #ea4335;
        }

        .btn-facebook {
            color: #1877f2;
        }

        .auth-footer {
            text-align: center;
            padding: 20px 30px 30px;
            border-top: 1px solid #f3f4f6;
        }

        .auth-footer p {
            color: #6b7280;
            font-size: 14px;
        }

        .auth-footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        @media (max-width: 480px) {
            .auth-container {
                margin: 0;
                border-radius: 0;
                min-height: 100vh;
            }

            .form-row {
                flex-direction: column;
                gap: 0;
            }

            .role-selection {
                flex-direction: column;
            }

            .auth-header {
                padding: 20px;
            }

            .auth-form {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <h1>Event World</h1>
            <p>Créez votre compte</p>
        </div>

        <div class="auth-form">
            <!-- Messages d'alerte -->
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form id="registerForm" method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Informations personnelles -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">Prénom <span class="required">*</span></label>
                        <input
                            type="text"
                            id="first_name"
                            name="first_name"
                            value="{{ old('first_name') }}"
                            required
                            placeholder="John"
                        >
                        <div class="error-message" id="first_name-error"></div>
                    </div>

                    <div class="form-group">
                        <label for="last_name">Nom <span class="required">*</span></label>
                        <input
                            type="text"
                            id="last_name"
                            name="last_name"
                            value="{{ old('last_name') }}"
                            required
                            placeholder="Doe"
                        >
                        <div class="error-message" id="last_name-error"></div>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="email">Email <span class="required">*</span></label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="john.doe@example.com"
                    >
                    <div class="error-message" id="email-error"></div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Téléphone</label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="+229 XX XX XX XX"
                        >
                        <div class="error-message" id="phone-error"></div>
                    </div>

                    <div class="form-group">
                        <label for="date_of_birth">Date de naissance</label>
                        <input
                            type="date"
                            id="date_of_birth"
                            name="date_of_birth"
                            value="{{ old('date_of_birth') }}"
                        >
                        <div class="error-message" id="date_of_birth-error"></div>
                    </div>
                </div>

                <!-- Type de compte -->
                <div class="form-group full-width">
                    <label>Type de compte <span class="required">*</span></label>
                    <div class="role-selection">
                        <div class="role-option" onclick="selectRole('participant')">
                            <input type="radio" name="role" value="participant" id="participant" {{ old('role', 'participant') == 'participant' ? 'checked' : '' }}>
                            <div class="role-icon">🎫</div>
                            <div class="role-title">Participant</div>
                            <div class="role-desc">Découvrir et participer aux événements</div>
                        </div>
                        <div class="role-option" onclick="selectRole('organizer')">
                            <input type="radio" name="role" value="organizer" id="organizer" {{ old('role') == 'organizer' ? 'checked' : '' }}>
                            <div class="role-icon">🎯</div>
                            <div class="role-title">Organisateur</div>
                            <div class="role-desc">Créer et gérer des événements</div>
                        </div>
                    </div>
                    <div class="error-message" id="role-error"></div>
                </div>

                <!-- Mot de passe -->
                <div class="form-group full-width">
                    <label for="password">Mot de passe <span class="required">*</span></label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••"
                    >
                    <span class="password-toggle" onclick="togglePassword('password')">👁️</span>
                    <div class="error-message" id="password-error"></div>

                    <div class="password-strength" id="password-strength">
                        <div class="strength-text">Force du mot de passe: <span id="strength-label">Faible</span></div>
                        <div class="strength-bar">
                            <div class="strength-fill" id="strength-fill"></div>
                        </div>
                        <div class="strength-requirements">
                            <div id="req-length">• Au moins 8 caractères</div>
                            <div id="req-uppercase">• Une lettre majuscule</div>
                            <div id="req-lowercase">• Une lettre minuscule</div>
                            <div id="req-number">• Un chiffre</div>
                            <div id="req-special">• Un caractère spécial</div>
                        </div>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="password_confirmation">Confirmer le mot de passe <span class="required">*</span></label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••"
                    >
                    <span class="password-toggle" onclick="togglePassword('password_confirmation')">👁️</span>
                    <div class="error-message" id="password_confirmation-error"></div>
                </div>

                <!-- Conditions d'utilisation -->
                <div class="terms-checkbox">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">
                        J'accepte les <a href="#" target="_blank">conditions d'utilisation</a>
                        et la <a href="#" target="_blank">politique de confidentialité</a> d'Event World
                    </label>
                    <div class="error-message" id="terms-error"></div>
                </div>

                <button type="submit" class="btn-primary" id="registerBtn">
                    <div class="btn-loading" id="registerLoading"></div>
                    <span id="registerText">Créer mon compte</span>
                </button>
            </form>

            <div class="divider">
                <span>OU</span>
            </div>

            <div class="social-buttons">
                <button class="btn-social btn-google" onclick="socialLogin('google')">
                    <span>🔍</span>
                    Google
                </button>
                <button class="btn-social btn-facebook" onclick="socialLogin('facebook')">
                    <span>📘</span>
                    Facebook
                </button>
            </div>
        </div>

        <div class="auth-footer">
            <p>Déjà un compte ?
                <a href="{{ route('login') }}">Se connecter</a>
            </p>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const toggle = input.nextElementSibling;

            if (input.type === 'password') {
                input.type = 'text';
                toggle.textContent = '🙈';
            } else {
                input.type = 'password';
                toggle.textContent = '👁️';
            }
        }

        // Role selection
        function selectRole(role) {
            // Remove selected class from all options
            document.querySelectorAll('.role-option').forEach(option => {
                option.classList.remove('selected');
            });

            // Add selected class to clicked option
            event.currentTarget.classList.add('selected');

            // Check the corresponding radio button
            document.getElementById(role).checked = true;

            // Clear role error if exists
            clearFieldError('role');
        }

        // Initialize role selection on page load
        document.addEventListener('DOMContentLoaded', function() {
            const checkedRole = document.querySelector('input[name="role"]:checked');
            if (checkedRole) {
                const roleOption = checkedRole.closest('.role-option');
                if (roleOption) {
                    roleOption.classList.add('selected');
                }
            } else {
                // Default to participant
                selectRole('participant');
            }
        });

        // Password strength checker
        function checkPasswordStrength(password) {
            const requirements = {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                lowercase: /[a-z]/.test(password),
                number: /\d/.test(password),
                special: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)
            };

            const score = Object.values(requirements).filter(Boolean).length;
            let strength = 'weak';
            let label = 'Faible';

            if (score >= 5) {
                strength = 'strong';
                label = 'Très fort';
            } else if (score >= 4) {
                strength = 'good';
                label = 'Fort';
            } else if (score >= 3) {
                strength = 'fair';
                label = 'Moyen';
            }

            return { strength, label, requirements };
        }

        // Update password strength display
        function updatePasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthDiv = document.getElementById('password-strength');
            const strengthBar = strengthDiv.querySelector('.strength-bar');
            const strengthLabel = document.getElementById('strength-label');

            if (password.length === 0) {
                strengthDiv.classList.remove('show');
                return;
            }

            strengthDiv.classList.add('show');
            const { strength, label, requirements } = checkPasswordStrength(password);

            // Update label
            strengthLabel.textContent = label;

            // Update bar
            strengthBar.className = `strength-bar strength-${strength}`;

            // Update requirements
            Object.keys(requirements).forEach(req => {
                const element = document.getElementById(`req-${req}`);
                if (element) {
                    element.style.color = requirements[req] ? '#10b981' : '#6b7280';
                    element.style.textDecoration = requirements[req] ? 'line-through' : 'none';
                }
            });
        }

        // Form validation
        function validateForm() {
            let isValid = true;
            const fields = {
                first_name: {
                    value: document.getElementById('first_name').value.trim(),
                    rules: [
                        { test: v => v.length > 0, message: 'Le prénom est requis' },
                        { test: v => v.length >= 2, message: 'Le prénom doit contenir au moins 2 caractères' }
                    ]
                },
                last_name: {
                    value: document.getElementById('last_name').value.trim(),
                    rules: [
                        { test: v => v.length > 0, message: 'Le nom est requis' },
                        { test: v => v.length >= 2, message: 'Le nom doit contenir au moins 2 caractères' }
                    ]
                },
                email: {
                    value: document.getElementById('email').value.trim(),
                    rules: [
                        { test: v => v.length > 0, message: 'L\'email est requis' },
                        { test: v => isValidEmail(v), message: 'Format d\'email invalide' }
                    ]
                },
                phone: {
                    value: document.getElementById('phone').value.trim(),
                    rules: [
                        { test: v => v.length === 0 || isValidPhone(v), message: 'Format de téléphone invalide' }
                    ]
                },
                password: {
                    value: document.getElementById('password').value,
                    rules: [
                        { test: v => v.length > 0, message: 'Le mot de passe est requis' },
                        { test: v => v.length >= 8, message: 'Le mot de passe doit contenir au moins 8 caractères' },
                        { test: v => /[A-Z]/.test(v), message: 'Le mot de passe doit contenir une majuscule' },
                        { test: v => /[a-z]/.test(v), message: 'Le mot de passe doit contenir une minuscule' },
                        { test: v => /\d/.test(v), message: 'Le mot de passe doit contenir un chiffre' }
                    ]
                },
                password_confirmation: {
                    value: document.getElementById('password_confirmation').value,
                    rules: [
                        { test: v => v.length > 0, message: 'La confirmation du mot de passe est requise' },
                        { test: v => v === document.getElementById('password').value, message: 'Les mots de passe ne correspondent pas' }
                    ]
                },
                terms: {
                    value: document.getElementById('terms').checked,
                    rules: [
                        { test: v => v === true, message: 'Vous devez accepter les conditions d\'utilisation' }
                    ]
                }
            };

            // Clear all errors first
            clearErrors();

            // Validate each field
            Object.keys(fields).forEach(fieldId => {
                const field = fields[fieldId];

                for (let rule of field.rules) {
                    if (!rule.test(field.value)) {
                        showError(fieldId, rule.message);
                        isValid = false;
                        break;
                    }
                }
            });

            return isValid;
        }

        function showError(fieldId, message) {
            const field = document.getElementById(fieldId);
            const errorDiv = document.getElementById(fieldId + '-error');

            if (field && errorDiv) {
                field.closest('.form-group, .terms-checkbox').classList.add('error');
                errorDiv.textContent = message;
                errorDiv.classList.add('show');
            }
        }

        function clearErrors() {
            const errorMessages = document.querySelectorAll('.error-message');
            const formGroups = document.querySelectorAll('.form-group, .terms-checkbox');

            errorMessages.forEach(error => {
                error.classList.remove('show');
                error.textContent = '';
            });

            formGroups.forEach(group => {
                group.classList.remove('error');
            });
        }

        function clearFieldError(fieldId) {
            const field = document.getElementById(fieldId);
            const errorDiv = document.getElementById(fieldId + '-error');

            if (field && errorDiv) {
                field.closest('.form-group, .terms-checkbox').classList.remove('error');
                errorDiv.classList.remove('show');
                errorDiv.textContent = '';
            }
        }

        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        function isValidPhone(phone) {
            const phoneRegex = /^(\+229|00229)?\s?[0-9]{8}$/;
            return phoneRegex.test(phone.replace(/\s/g, ''));
        }

        // Event listeners
        document.getElementById('password').addEventListener('input', updatePasswordStrength);

        // Real-time validation
        ['first_name', 'last_name', 'email', 'phone'].forEach(fieldId => {
            document.getElementById(fieldId).addEventListener('input', function() {
                if (this.closest('.form-group').classList.contains('error')) {
                    clearFieldError(fieldId);
                }
            });
        });

        document.getElementById('password_confirmation').addEventListener('input', function() {
            if (this.closest('.form-group').classList.contains('error')) {
                clearFieldError('password_confirmation');
            }
        });

        document.getElementById('terms').addEventListener('change', function() {
            if (this.closest('.terms-checkbox').classList.contains('error')) {
                clearFieldError('terms');
            }
        });

        // Form submission
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
                return;
            }

            // Show loading state
            const btn = document.getElementById('registerBtn');
            const loading = document.getElementById('registerLoading');
            const text = document.getElementById('registerText');

            btn.disabled = true;
            loading.style.display = 'inline-block';
            text.textContent = 'Création du compte...';
        });

        // Social login
        function socialLogin(provider) {
            window.location.href = `/auth/${provider}`;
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

        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.querySelector('#password').value;
            console.log('Mot de passe saisi:', password);
            if (!password) {
                e.preventDefault();
                alert('Mot de passe manquant!');
            }
        });
    </script>
</body>
</html>
