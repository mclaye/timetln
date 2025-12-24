<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TimePLN – Plateforme intelligente de gestion de réservations</title>
    <meta name="description" content="TimePLN optimise la gestion de vos salles et équipements avec une plateforme intelligente de réservations, intuitive et performante.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>

        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --accent-color: #4cc9f0;
            --success-color: #2ecc71;
            --warning-color: #f9c74f;
            --danger-color: #e63946;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --gray-color: #6c757d;
            --light-gray: #e9ecef;
            --border-radius: 12px;
            --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--dark-color);
            background-color: #fff;
            overflow-x: hidden;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        h1, h2, h3, h4 {
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        h1 {
            font-size: 3rem;
            margin-bottom: 1.5rem;
        }

        h2 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 2.5rem;
        }

        h3 {
            font-size: 1.8rem;
        }

        p {
            margin-bottom: 1.2rem;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: var(--transition);
        }

        ul {
            list-style: none;
        }

        .btn {
            display: inline-block;
            padding: 14px 30px;
            background-color: var(--primary-color);
            color: white;
            border-radius: var(--border-radius);
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
        }

        .btn:hover {
            background-color: var(--secondary-color);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary {
            background-color: white;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }

        .btn-secondary:hover {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-large {
            padding: 16px 40px;
            font-size: 1.1rem;
        }

        .section {
            padding: 100px 0;
        }

        .section-light {
            background-color: var(--light-color);
        }

        .text-center {
            text-align: center;
        }


        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background-color: rgba(255, 255, 255, 0.98);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            z-index: 1000;
            padding: 20px 0;
            transition: var(--transition);
        }

        header.scrolled {
            padding: 15px 0;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .logo i {
            font-size: 2.2rem;
        }

        nav ul {
            display: flex;
            gap: 35px;
        }

        nav a {
            font-weight: 500;
            position: relative;
        }

        nav a:after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--primary-color);
            transition: var(--transition);
        }

        nav a:hover:after {
            width: 100%;
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--dark-color);
            cursor: pointer;
        }


        .hero {
            padding: 180px 0 100px;
            background: linear-gradient(135deg, #f0f4ff 0%, #e6f0ff 100%);
            overflow: hidden;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .hero-text h1 {
            color: var(--dark-color);
        }

        .hero-text h1 span {
            color: var(--primary-color);
        }

        .hero-text p {
            font-size: 1.2rem;
            color: var(--gray-color);
            margin-bottom: 2rem;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            margin-top: 2rem;
        }

        .hero-image {
            position: relative;
        }

        .hero-image img {
            max-width: 100%;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            transform: perspective(1000px) rotateY(-10deg);
        }


        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 50px;
        }

        .feature-card {
            background-color: white;
            padding: 40px 30px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            text-align: center;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background-color: rgba(67, 97, 238, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2rem;
            color: var(--primary-color);
        }


        .how-it-works {
            position: relative;
        }

        .steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin-top: 60px;
        }

        .steps:before {
            content: '';
            position: absolute;
            top: 40px;
            left: 10%;
            width: 80%;
            height: 2px;
            background-color: var(--light-gray);
            z-index: 1;
        }

        .step {
            text-align: center;
            position: relative;
            z-index: 2;
            flex: 1;
            padding: 0 15px;
        }

        .step-number {
            width: 80px;
            height: 80px;
            background-color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }


        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 40px;
            margin-top: 50px;
        }

        .benefit-item {
            display: flex;
            gap: 20px;
        }

        .benefit-icon {
            flex-shrink: 0;
            width: 60px;
            height: 60px;
            background-color: rgba(67, 97, 238, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary-color);
        }


        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 50px;
        }

        .pricing-card {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 40px 30px;
            text-align: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .pricing-card:hover {
            transform: translateY(-10px);
        }

        .pricing-card.popular {
            border: 2px solid var(--primary-color);
            transform: scale(1.05);
        }

        .pricing-card.popular:hover {
            transform: scale(1.05) translateY(-10px);
        }

        .popular-tag {
            position: absolute;
            top: 0;
            right: 0;
            background-color: var(--primary-color);
            color: white;
            padding: 8px 25px;
            font-weight: 600;
            transform: rotate(45deg) translate(30px, -15px);
            width: 150px;
            text-align: center;
        }

        .price {
            font-size: 3rem;
            font-weight: 700;
            color: var(--dark-color);
            margin: 20px 0;
        }

        .price span {
            font-size: 1rem;
            color: var(--gray-color);
        }

        .pricing-features {
            margin: 30px 0;
            text-align: left;
        }

        .pricing-features li {
            padding: 10px 0;
            border-bottom: 1px solid var(--light-gray);
            display: flex;
            align-items: center;
        }

        .pricing-features li i {
            color: var(--success-color);
            margin-right: 10px;
        }


        .testimonials-slider {
            max-width: 800px;
            margin: 50px auto 0;
            position: relative;
        }

        .testimonial {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 40px;
            text-align: center;
            margin: 0 15px;
        }

        .testimonial-text {
            font-size: 1.1rem;
            font-style: italic;
            margin-bottom: 25px;
            line-height: 1.8;
        }

        .client-info {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .client-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
        }


        .cta {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            text-align: center;
            border-radius: var(--border-radius);
            padding: 80px 40px;
            margin: 0 auto;
            max-width: 900px;
        }

        .cta h2 {
            color: white;
        }

        .cta p {
            font-size: 1.2rem;
            margin-bottom: 2.5rem;
            opacity: 0.9;
        }

        .cta .btn {
            background-color: white;
            color: var(--primary-color);
        }

        .cta .btn:hover {
            background-color: var(--light-gray);
        }


        footer {
            background-color: var(--dark-color);
            color: white;
            padding: 80px 0 30px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            margin-bottom: 50px;
        }

        .footer-column h3 {
            font-size: 1.3rem;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-column h3:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background-color: var(--primary-color);
        }

        .footer-column ul li {
            margin-bottom: 12px;
        }

        .footer-column ul li a:hover {
            color: var(--accent-color);
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-icons a {
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .social-icons a:hover {
            background-color: var(--primary-color);
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
        }


        @media (max-width: 992px) {
            h1 {
                font-size: 2.5rem;
            }

            h2 {
                font-size: 2rem;
            }

            .hero-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .hero {
                padding: 150px 0 80px;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .pricing-grid {
                grid-template-columns: 1fr;
                max-width: 400px;
                margin-left: auto;
                margin-right: auto;
            }

            .pricing-card.popular {
                transform: none;
            }

            .pricing-card.popular:hover {
                transform: translateY(-10px);
            }

            .footer-content {
                grid-template-columns: repeat(2, 1fr);
            }

            .steps {
                flex-direction: column;
                gap: 50px;
            }

            .steps:before {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }

            nav {
                position: fixed;
                top: 80px;
                left: 0;
                width: 100%;
                background-color: white;
                padding: 20px;
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
                transform: translateY(-100%);
                opacity: 0;
                visibility: hidden;
                transition: var(--transition);
                z-index: 999;
            }

            nav.active {
                transform: translateY(0);
                opacity: 1;
                visibility: visible;
            }

            nav ul {
                flex-direction: column;
                gap: 20px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .benefits-grid {
                grid-template-columns: 1fr;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .hero-buttons .btn {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .section {
                padding: 70px 0;
            }

            h1 {
                font-size: 2rem;
            }

            h2 {
                font-size: 1.8rem;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header id="header">
        <div class="container header-content">
            <a href="#" class="logo">
                <i class="fas fa-calendar-alt"></i>
                <span>TimePLN</span>
            </a>

            <button class="mobile-menu-btn" id="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </button>

            <nav id="main-nav">
                <ul>
                    <li><a href="#accueil">Accueil</a></li>
                    <li><a href="#fonctionnalites">Fonctionnalités</a></li>
                    <li><a href="#fonctionnement">Comment ça marche</a></li>
                    <li><a href="#tarifs">Tarifs</a></li>
                    <li><a href="#contact">Contact</a></li>

                    @if(auth()->check())
                        <a
                        @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                            href="{{ route('dashboard')}}"
                            class="btn"
                        @else
                            href="{{ route('dashboard.user')}}"
                            class="btn"
                        @endif
                        >
                            Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal"
                        >
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="btn">
                                Register
                            </a>
                        @endif
                    @endif

                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="accueil">
        <div class="container hero-content">
            <div class="hero-text">
                <h1>Gérez vos <span>salles et équipements</span> intelligemment</h1>
                <p>TimePLN est une plateforme innovante qui simplifie et optimise la réservation de vos espaces et ressources. Grâce à l'intelligence artificielle, réduisez les conflits de planning et maximisez l'utilisation de vos équipements.</p>

                <div class="hero-buttons">
                    <a href="#tarifs" class="btn btn-large">Démarrer l'essai gratuit</a>
                    <a href="#fonctionnalites" class="btn btn-large btn-secondary">Découvrir les fonctionnalités</a>
                </div>
            </div>

            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Interface TimePLN de gestion de réservations">
            </div>
        </div>
    </section>

    <!-- Fonctionnalités -->
    <section class="section section-light" id="fonctionnalites">
        <div class="container">
            <h2>Fonctionnalités puissantes</h2>
            <p class="text-center" style="max-width: 800px; margin: 0 auto 30px;">TimePLN intègre toutes les fonctionnalités nécessaires pour une gestion optimale de vos ressources, avec une interface intuitive adaptée à tous les utilisateurs.</p>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3>Réservation intuitive</h3>
                    <p>Interface simple et rapide pour réserver salles, équipements et véhicules en quelques clics. Visualisation en temps réel des disponibilités.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h3>IA prédictive</h3>
                    <p>Notre intelligence artificielle analyse les habitudes de réservation pour suggérer des optimisations et prévenir les conflits de planning.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3>Analyses détaillées</h3>
                    <p>Tableaux de bord complets avec indicateurs d'utilisation, taux d'occupation et rapports personnalisables pour une meilleure prise de décision.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <h3>Synchronisation</h3>
                    <p>Intégration avec Google Calendar, Outlook et autres outils de planification. Synchronisation automatique sur tous vos appareils.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h3>Notifications intelligentes</h3>
                    <p>Alertes par email et SMS pour les confirmations, rappels et modifications. Réduction significative des absences et des oublis.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Sécurité renforcée</h3>
                    <p>Données chiffrées, contrôle d'accès granulaire, historique complet des actions et conformité RGPD pour une gestion en toute confiance.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Fonctionnement -->
    <section class="section" id="fonctionnement">
        <div class="container">
            <h2>Comment ça marche</h2>
            <p class="text-center" style="max-width: 800px; margin: 0 auto 30px;">TimePLN simplifie la gestion de vos réservations en seulement trois étapes simples.</p>

            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>Configurez vos ressources</h3>
                    <p>Importez ou créez votre catalogue de salles, équipements et véhicules avec leurs caractéristiques et disponibilités.</p>
                </div>

                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Définissez les règles</h3>
                    <p>Paramétrez les autorisations, les plages horaires, les durées maximales et les conditions d'utilisation de chaque ressource.</p>
                </div>

                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Lancez les réservations</h3>
                    <p>Votre équipe peut désormais réserver en autonomie via l'interface web ou l'application mobile. L'IA optimise automatiquement l'occupation.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Avantages -->
    <section class="section section-light">
        <div class="container">
            <h2>Pourquoi choisir TimePLN</h2>

            <div class="benefits-grid">
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="benefit-text">
                        <h3>Gain de temps significatif</h3>
                        <p>Réduisez de 70% le temps passé à gérer les réservations et les conflits de planning grâce à l'automatisation intelligente.</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="benefit-text">
                        <h3>Optimisation des ressources</h3>
                        <p>Augmentez l'utilisation de vos équipements de 30% en moyenne grâce aux suggestions de notre IA et à une meilleure planification.</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="benefit-text">
                        <h3>Satisfaction des utilisateurs</h3>
                        <p>Interface intuitive qui plaît à tous, réduisant les besoins de formation et les appels au support technique.</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-euro-sign"></i>
                    </div>
                    <div class="benefit-text">
                        <h3>Rentabilité améliorée</h3>
                        <p>Diminuez les coûts d'équipements inutilisés et évitez les achats superflus grâce à une vision précise de l'utilisation réelle.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tarification -->
    <section class="section" id="tarifs">
        <div class="container">
            <h2>Tarifs adaptés à vos besoins</h2>
            <p class="text-center" style="max-width: 800px; margin: 0 auto 30px;">Choisissez l'offre qui correspond le mieux à la taille de votre organisation et à vos besoins spécifiques.</p>

            <div class="pricing-grid">
                <div class="pricing-card">
                    <h3>Startup</h3>
                    <p>Idéal pour les petites équipes</p>
                    <div class="price">29€<span>/mois</span></div>

                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Jusqu'à 50 ressources</li>
                        <li><i class="fas fa-check"></i> 10 utilisateurs maximum</li>
                        <li><i class="fas fa-check"></i> Réservations de base</li>
                        <li><i class="fas fa-check"></i> Support par email</li>
                        <li><i class="fas fa-times"></i> IA prédictive</li>
                        <li><i class="fas fa-times"></i> API d'intégration</li>
                    </ul>

                    <a href="#" class="btn btn-secondary" style="width: 100%;">Souscrire</a>
                </div>

                <div class="pricing-card popular">
                    <div class="popular-tag">Populaire</div>
                    <h3>Business</h3>
                    <p>Pour les organisations en croissance</p>
                    <div class="price">79€<span>/mois</span></div>

                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Jusqu'à 200 ressources</li>
                        <li><i class="fas fa-check"></i> 50 utilisateurs maximum</li>
                        <li><i class="fas fa-check"></i> Toutes les fonctionnalités</li>
                        <li><i class="fas fa-check"></i> Support prioritaire</li>
                        <li><i class="fas fa-check"></i> IA prédictive incluse</li>
                        <li><i class="fas fa-check"></i> API d'intégration</li>
                    </ul>

                    <a href="#" class="btn" style="width: 100%;">Souscrire</a>
                </div>

                <div class="pricing-card">
                    <h3>Enterprise</h3>
                    <p>Pour les grandes organisations</p>
                    <div class="price">Contactez-nous</div>

                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Ressources illimitées</li>
                        <li><i class="fas fa-check"></i> Utilisateurs illimités</li>
                        <li><i class="fas fa-check"></i> Fonctionnalités avancées</li>
                        <li><i class="fas fa-check"></i> Support 24/7 dédié</li>
                        <li><i class="fas fa-check"></i> IA prédictive avancée</li>
                        <li><i class="fas fa-check"></i> Intégrations personnalisées</li>
                    </ul>

                    <a href="#contact" class="btn btn-secondary" style="width: 100%;">Nous contacter</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Témoignages -->
    <section class="section section-light">
        <div class="container">
            <h2>Ils nous font confiance</h2>

            <div class="testimonials-slider">
                <div class="testimonial">
                    <p class="testimonial-text">"TimePLN a révolutionné la gestion de nos 35 salles de réunion à Paris. Les conflits de réservation ont diminué de 90% et notre taux d'occupation a augmenté de 40%. L'interface est si intuitive que toute l'équipe l'a adoptée en quelques jours seulement."</p>

                    <div class="client-info">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Sophie Martin" class="client-avatar">
                        <div>
                            <h4>Sophie Martin</h4>
                            <p>Directrice des Opérations, Groupe TechnoFrance</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section">
        <div class="container">
            <div class="cta">
                <h2>Prêt à optimiser la gestion de vos ressources ?</h2>
                <p>Rejoignez les 500+ organisations qui font déjà confiance à TimePLN pour simplifier leurs réservations et maximiser l'utilisation de leurs équipements.</p>
                <a href="#" class="btn btn-large">Commencer l'essai gratuit de 30 jours</a>
                <p style="margin-top: 20px; font-size: 0.9rem;">Aucune carte de crédit requise • Essai gratuit sans engagement</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                  @auth
                  @if(auth()->user()->isAdmin()|| auth()->user()->isManager())
                    <a href="{{ route('dashboard')}}" class="logo" style="color: white; margin-bottom: 25px; display: inline-block;">
                        <i class="fas fa-calendar-alt"></i>
                        <span>TimePLN</span>
                    </a>
                      @else
                       <a href="{{ route('dashboard.user')}}" class="logo" style="color: white; margin-bottom: 25px; display: inline-block;">
                        <i class="fas fa-calendar-alt"></i>
                        <span>TimePLN</span>
                    </a>
                    @endif
                    @endauth
                    <p>Plateforme intelligente de gestion de réservations pour optimiser l'utilisation de vos salles, équipements et véhicules.</p>

                    <div class="social-icons">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <div class="footer-column">
                    <h3>Produit</h3>
                    <ul>
                        <li><a href="#fonctionnalites">Fonctionnalités</a></li>
                        <li><a href="#tarifs">Tarifs</a></li>
                        <li><a href="#">Application mobile</a></li>
                        <li><a href="#">Intégrations</a></li>
                        <li><a href="#">Mises à jour</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h3>Ressources</h3>
                    <ul>
                        <li><a href="#">Documentation</a></li>
                        <li><a href="#">Centre d'aide</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Webinaires</a></li>
                        <li><a href="#">Statut du service</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h3>Contact</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt" style="margin-right: 10px;"></i> 123 Avenue des Technologies, 75015 Paris</li>
                        <li><i class="fas fa-phone" style="margin-right: 10px;"></i> +33 1 23 45 67 89</li>
                        <li><i class="fas fa-envelope" style="margin-right: 10px;"></i> contact@timepln.com</li>
                    </ul>
                </div>
            </div>

            <div class="copyright">
                <p>&copy; 2023 TimePLN. Tous droits réservés. <a href="#" style="color: rgba(255, 255, 255, 0.7);">Mentions légales</a> | <a href="#" style="color: rgba(255, 255, 255, 0.7);">Politique de confidentialité</a></p>
            </div>
        </div>
    </footer>

    <script>

        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mainNav = document.getElementById('main-nav');

        mobileMenuBtn.addEventListener('click', () => {
            mainNav.classList.toggle('active');
            mobileMenuBtn.innerHTML = mainNav.classList.contains('active')
                ? '<i class="fas fa-times"></i>'
                : '<i class="fas fa-bars"></i>';
        });


        const navLinks = document.querySelectorAll('#main-nav a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                mainNav.classList.remove('active');
                mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
            });
        });


        const header = document.getElementById('header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });


        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();

                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>
