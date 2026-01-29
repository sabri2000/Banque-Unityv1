<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Banque Unity'; ?></title>

  <style>
        /* Variables de couleurs bancaires professionnelles */
        :root {
            --primary-blue: #003366;
            --secondary-blue: #0055a5;
            --accent-gold: #d4af37;
            --light-blue: #e6f2ff;
            --dark-gray: #333333;
            --medium-gray: #666666;
            --light-gray: #f5f5f5;
            --white: #ffffff;
            --success-green: #28a745;
            --warning-orange: #ffc107;
        }
         
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
        }
        
        body {
            background-color: var(--light-gray);
            color: var(--dark-gray);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
        header {
            background-color: var(--white);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-top {
            background-color: var(--primary-blue);
            color: var(--white);
            padding: 10px 0;
            font-size: 14px;
        }
        
        .header-top-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header-top-links a {
            color: var(--white);
            text-decoration: none;
            margin-left: 20px;
            transition: opacity 0.3s;
        }
        
        .header-top-links a:hover {
            opacity: 0.8;
        }
        
        .header-main {
            padding: 20px 0;
        }
        
        .header-main-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo-icon {
            width: 50px;
            height: 50px;
            background-color: var(--primary-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 24px;
            font-weight: bold;
        }
        
        .logo-text {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary-blue);
        }
        
        .logo-subtext {
            font-size: 14px;
            color: var(--medium-gray);
            margin-top: 3px;
        }
        
        nav ul {
            display: flex;
            list-style: none;
            gap: 30px;
        }
        
        nav a {
            color: var(--dark-gray);
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: color 0.3s;
            position: relative;
        }
        
        nav a:hover {
            color: var(--secondary-blue);
        }
        
        nav a.active {
            color: var(--secondary-blue);
        }
        
        nav a.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: var(--accent-gold);
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .login-btn {
            background-color: var(--secondary-blue);
            color: var(--white);
            border: none;
            padding: 10px 25px;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .login-btn:hover {
            background-color: var(--primary-blue);
        }
        
        .language-selector {
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--medium-gray);
            cursor: pointer;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0, 51, 102, 0.9), rgba(0, 85, 165, 0.9)), url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            color: var(--white);
            padding: 80px 0;
            text-align: center;
        }
        
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .hero h1 {
            font-size: 42px;
            margin-bottom: 20px;
            font-weight: 700;
        }
        
        .hero p {
            font-size: 20px;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }
        
        .btn {
            padding: 15px 30px;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
        }
        
        .btn-primary {
            background-color: var(--accent-gold);
            color: var(--primary-blue);
            border: none;
        }
        
        .btn-primary:hover {
            background-color: #c19b2e;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .btn-secondary {
            background-color: transparent;
            color: var(--white);
            border: 2px solid var(--white);
        }
        
        .btn-secondary:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        /* Services Section */
        .services {
            padding: 80px 0;
            background-color: var(--white);
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-title h2 {
            font-size: 36px;
            color: var(--primary-blue);
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        
        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: var(--accent-gold);
        }
        
        .section-title p {
            color: var(--medium-gray);
            max-width: 700px;
            margin: 0 auto;
            font-size: 18px;
        }
        
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        
        .service-card {
            background-color: var(--light-gray);
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            border-top: 4px solid var(--secondary-blue);
        }
        
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .service-icon {
            width: 70px;
            height: 70px;
            background-color: var(--light-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: var(--secondary-blue);
            font-size: 28px;
        }
        
        .service-card h3 {
            color: var(--primary-blue);
            margin-bottom: 15px;
            font-size: 22px;
        }
        
        .service-card p {
            color: var(--medium-gray);
            margin-bottom: 20px;
        }
        
        .service-link {
            color: var(--secondary-blue);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .service-link:hover {
            text-decoration: underline;
        }
        
        /* Accounts Section */
        .accounts {
            padding: 80px 0;
            background-color: var(--light-blue);
        }
        
        .accounts-content {
            display: flex;
            align-items: center;
            gap: 50px;
        }
        
        .accounts-image {
            flex: 1;
        }
        
        .accounts-image img {
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .accounts-text {
            flex: 1;
        }
        
        .accounts-text h2 {
            font-size: 36px;
            color: var(--primary-blue);
            margin-bottom: 20px;
        }
        
        .accounts-text p {
            font-size: 18px;
            color: var(--medium-gray);
            margin-bottom: 30px;
        }
        
        .features-list {
            list-style: none;
            margin-bottom: 30px;
        }
        
        .features-list li {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        
        .features-list i {
            color: var(--success-green);
            margin-top: 3px;
        }
        
        /* Login Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background-color: var(--white);
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            animation: modalAppear 0.3s ease-out;
        }
        
        @keyframes modalAppear {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .modal-header {
            background-color: var(--primary-blue);
            color: var(--white);
            padding: 20px;
            border-radius: 8px 8px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h3 {
            font-size: 22px;
        }
        
        .close-modal {
            background: none;
            border: none;
            color: var(--white);
            font-size: 24px;
            cursor: pointer;
            line-height: 1;
        }
        
        .modal-body {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark-gray);
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            border-color: var(--secondary-blue);
            outline: none;
        }
        
        .modal-footer {
            padding: 0 30px 30px;
            text-align: center;
        }
        
        .modal-footer p {
            margin-top: 15px;
            color: var(--medium-gray);
            font-size: 14px;
        }
        
        .modal-footer a {
            color: var(--secondary-blue);
            text-decoration: none;
        }
        
        .security-notice {
            background-color: var(--light-gray);
            border-left: 4px solid var(--accent-gold);
            padding: 15px;
            margin-top: 20px;
            font-size: 14px;
            color: var(--medium-gray);
        }
        
        /* Footer */
        footer {
            background-color: var(--primary-blue);
            color: var(--white);
            padding: 60px 0 30px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-column h4 {
            font-size: 20px;
            margin-bottom: 20px;
            color: var(--accent-gold);
        }
        
        .footer-links {
            list-style: none;
        }
        
        .footer-links li {
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: #cccccc;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-links a:hover {
            color: var(--white);
        }
        
        .contact-info {
            list-style: none;
        }
        
        .contact-info li {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        
        .contact-info i {
            color: var(--accent-gold);
            margin-top: 3px;
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 30px;
            text-align: center;
            color: #cccccc;
            font-size: 14px;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .accounts-content {
                flex-direction: column;
            }
            
            .hero h1 {
                font-size: 36px;
            }
        }
        
        @media (max-width: 768px) {
            .header-main-content {
                flex-direction: column;
                gap: 20px;
            }
            
            nav ul {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
                text-align: center;
            }
            
            .header-top-content {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            
            .header-top-links a {
                margin: 0 10px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-top">
            <div class="container header-top-content">
                <div class="contact-info-top">
                    <i class="fas fa-phone-alt"></i> 05 20 21 22 23 | <i class="fas fa-envelope"></i> contact@banque-unity.ma
                </div>
                <div class="header-top-links">
                    <a href="#"><i class="fas fa-map-marker-alt"></i> Nos agences</a>
                    <a href="#"><i class="fas fa-globe"></i> International</a>
                    <a href="#"><i class="fas fa-question-circle"></i> Aide</a>
                </div>
            </div>
        </div>
        
        <div class="header-main">
            <div class="container header-main-content">
                <div class="logo">
                    <div class="logo-icon">BU</div>
                    <div>
                        <div class="logo-text">Banque Unity</div>
                        <div class="logo-subtext">Votre partenaire financier de confiance</div>
                    </div>
                </div>
                
                <nav>
                    <ul>
                        <?php if(!isset($_SESSION['id'])): ?>
                            <li><a href="index.php" class="active">Accueil</a></li>
                            <li><a href="#">Particuliers</a></li>
                            <li><a href="#">Professionnels</a></li>
                            <li><a href="#">Entreprises</a></li>
                            <li><a href="#">À propos</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
                
                <div class="header-actions">
                    <div class="language-selector">
                        <i class="fas fa-globe"></i>
                        <span>FR</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    
                    <?php if(isset($_SESSION['id'])): ?>
                        <!-- Bouton pour utilisateur connecté -->
                        <a href="logout.php" class="btn btn-primary">
                            <i class="fas fa-user-circle"></i> Déconnexion
                        </a>
                    <?php else: ?>
                        <!-- Bouton pour utilisateur NON connecté -->
                        <a href="login.php" class="btn btn-primary">
                            <i class="fas fa-user"></i> Espace Client
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>
</body>