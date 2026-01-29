    <style>
    /* Version alternative - footer plus compact */
    
    footer {
        background-color: #2c3e50;
        color: #ecf0f1;
        padding: 30px 0 15px;
        margin-top: 40px;
        font-size: 14px;
    }
    
    .container {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .footer-content {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 30px;
        margin-bottom: 25px;
    }
    
    .footer-column {
        flex: 1;
        min-width: 250px;
    }
    
    .footer-column h3 {
        color: #3498db;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .footer-column p,
    .footer-column ul li {
        color: #bdc3c7;
        line-height: 1.5;
        margin-bottom: 8px;
        font-size: 13px;
    }
    
    .footer-column ul {
        list-style: none;
        padding: 0;
    }
    
    .footer-column a {
        color: #bdc3c7;
        text-decoration: none;
        transition: color 0.2s;
    }
    
    .footer-column a:hover {
        color: #3498db;
    }
    
    .copyright {
        text-align: center;
        padding-top: 15px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        color: #95a5a6;
        font-size: 12px;
    }
    
    @media (max-width: 768px) {
        .footer-content {
            flex-direction: column;
            text-align: center;
        }
        
        .footer-column {
            margin-bottom: 20px;
        }
    }
</style>
    
    
    
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Banque Unity</h3>
                    <p>Votre partenaire financier de confiance</p>
                </div>
                <div class="footer-column">
                    <h3>Liens rapides</h3>
                    <ul>
                        <li><a href="index.php">Accueil</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact</h3>
                    <ul>
                        <li>Email: info@Banque Unity.com</li>
                        <li>Tél: +33 1 23 45 67 89</li>
                        <li>Adresse: 123 Avenue des Champs-Élysées, Paris</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 Banque Unity. Tous droits réservés.</p>
            </div>
        </div>
    </footer>
</body>
</html>