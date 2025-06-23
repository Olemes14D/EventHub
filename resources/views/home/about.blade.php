<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À Propos - EventWordl</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: #333;
            background: linear-gradient(135deg, #93ebf7 0%, #b348e4 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .h {
            text-align: center;
            margin-bottom: 4rem;
            color: white;
        }

        .h h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 4px 20px rgba(0,0,0,0.3);
            animation: fadeInUp 1s ease-out;
        }

        .h p {
            font-size: 1.3rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s;
        }

        .nav-menu a:hover {
            opacity: 0.8;
        }

        .auth-buttons {
            display: flex;
            gap: 1rem;
        }

        .btn {
            padding: 0.5rem 1.5rem;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-primary {
            background: #ff6b6b;
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            animation: fadeInUp 1s ease-out 0.4s both;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0,0,0,0.15);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .card h3 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #2d3748;
        }

        .card p {
            color: #4a5568;
            line-height: 1.7;
        }

        .mission-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 3rem;
            margin-bottom: 3rem;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            animation: fadeInUp 1s ease-out 0.6s both;
        }

        .mission-section h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .mission-section p {
            font-size: 1.1rem;
            color: #4a5568;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.8;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 3rem 0;
        }

        .feature-item {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            animation: fadeInUp 1s ease-out calc(0.8s + var(--delay)) both;
        }

        .feature-item:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .feature-item:nth-child(1) { --delay: 0s; }
        .feature-item:nth-child(2) { --delay: 0.1s; }
        .feature-item:nth-child(3) { --delay: 0.2s; }
        .feature-item:nth-child(4) { --delay: 0.3s; }

        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .cta-section {
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 3rem;
            animation: fadeInUp 1s ease-out 1.2s both;
        }

        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .header h1 {
                font-size: 2.5rem;
            }
            
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .card {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
            <div class="nav-container">
                <div class="logo">
                    <i class="fas fa-calendar-alt"></i>
                    EventWorld
                </div>
                <nav>
                    <ul class="nav-menu">
                        <li><a href="/">Accueil</a></li>
                        <li><a href="/about">À propos</a></li>
                        <li><a href="/contact">Contacté</a></li>
                    </ul>
                </nav>
                <div class="auth-buttons">
                    @guest
                    <a href="/login" class="btn btn-outline">Connexion</a>
                    <a href="/register" class="btn btn-primary">Inscription</a>
                    @else
                    <a href="participant/dashboard" class="btn btn-outline">Dashboard</a>
                    @endguest
                </div>
            </div>
        </header>
    <div class="container">
        <div class="h">
            <h1>À Propos d'EventWordl</h1>
            <p>Révolutionner l'organisation d'événements grâce à la technologie</p>
        </div>

        <section class="mission-section">
            <h2>Notre Mission</h2>
            <p>Dans l'ère actuelle où la technologie transforme notre quotidien, nous avons créé EventWordl pour moderniser l'organisation d'événements. Notre application novatrice simplifie la gestion, la promotion et l'organisation des événements en offrant une solution numérique complète qui permet aux organisateurs de créer, publier et gérer efficacement leurs événements, tout en facilitant l'achat de billets et la communication avec les participants.</p>
        </section>

        <div class="content-grid">
            <div class="card">
                <div class="card-icon">🎯</div>
                <h3>Vision Innovante</h3>
                <p>Nous croyons au potentiel transformateur d'une gestion intelligente des informations dans le secteur événementiel. Notre approche méthodique et performante optimise l'expérience utilisateur dans un environnement dynamique.</p>
            </div>

            <div class="card">
                <div class="card-icon">⚡</div>
                <h3>Technologie de Pointe</h3>
                <p>Basée sur une analyse approfondie et les meilleures pratiques en développement logiciel, notre application web propose des solutions modernes adaptées aux besoins spécifiques du secteur événementiel.</p>
            </div>

            <div class="card">
                <div class="card-icon">🤝</div>
                <h3>Expérience Utilisateur</h3>
                <p>Nous nous concentrons sur la simplicité d'utilisation et l'efficacité pour offrir une plateforme intuitive qui répond aux attentes des organisateurs d'événements et des participants.</p>
            </div>

            <div class="card">
                <div class="card-icon">🚀</div>
                <h3>Impact Révolutionnaire</h3>
                <p>Notre travail illustre l'impact révolutionnaire de la technologie sur l'organisation d'événements, ouvrant de nouvelles perspectives pour l'industrie événementielle.</p>
            </div>
        </div>

        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">📅</div>
                <h4>Gestion Simplifiée</h4>
                <p>Créez et gérez vos événements en quelques clics</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🎫</div>
                <h4>Billetterie Intégrée</h4>
                <p>Système de vente de billets fluide et sécurisé</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📱</div>
                <h4>Communication Facilitée</h4>
                <p>Restez connecté avec vos participants</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📊</div>
                <h4>Analyse & Insights</h4>
                <p>Données en temps réel pour optimiser vos événements</p>
            </div>
        </div>

        <section class="cta-section">
            <h2>Rejoignez la Révolution Événementielle</h2>
            <p style="margin-bottom: 2rem; color: #4a5568;">Découvrez comment EventWordl peut transformer votre manière d'organiser des événements.</p>
            <a href="#" class="cta-button">Commencer Maintenant</a>
        </section>
    </div>

    <script>
        // Animation au scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe tous les éléments animés
        document.querySelectorAll('.card, .feature-item, .mission-section, .cta-section').forEach(el => {
            observer.observe(el);
        });

        // Effet de parallaxe léger
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const parallax = document.querySelector('.h');
            const speed = scrolled * 0.5;
            parallax.style.transform = `translateY(${speed}px)`;
        });
    </script>
</body>
</html>