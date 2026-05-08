<?php
/**
 * log_attack.php - Page spéciale pour enregistrer les attaques
 * Appelée par le script Python pour logger les différents types d'attaques
 * 
 * Utilisation: 
 *   http://localhost/banque/Banque-Unity/log_attack.php?type=DDoS&page=ddos
 *   http://localhost/banque/Banque-Unity/log_attack.php?type=BruteForce&page=bruteforce&montant=0
 */

// Démarrer la session
session_start();

// Inclure les fichiers nécessaires
require_once 'includes/config.php';
require_once 'includes/collector/init.php';

// Récupérer les paramètres de l'URL
$attack_type = $_GET['type'] ?? 'Unknown';
$page = $_GET['page'] ?? 'attack';
$montant = $_GET['montant'] ?? 0;

// Simuler une session si un user_id est fourni (optionnel)
if (!isset($_SESSION['id']) && isset($_GET['user_id'])) {
    $_SESSION['id'] = $_GET['user_id'];
}

// Vérifier qu'un utilisateur est connecté
if (isset($_SESSION['id'])) {
    // Enregistrer l'attaque dans le CSV via le collecteur
    collecte([
        'attack_type' => $attack_type,  // ← C'est crucial ! Le type d'attaque
        'page' => $page,
        'montant' => intval($montant)
    ]);
    
    // Réponse pour le script Python
    echo "OK - Attaque $attack_type enregistrée dans le CSV";
    
    // Optionnel: logger aussi dans un fichier dédié
    $log_file = __DIR__ . '/logs/attaques.log';
    $log_line = date('Y-m-d H:i:s') . " - $attack_type - $page - $montant\n";
    file_put_contents($log_file, $log_line, FILE_APPEND);
    
} else {
    // Erreur si pas de session
    echo "ERREUR - Pas d'utilisateur connecté. Utilisez ?user_id=XX";
}
?>