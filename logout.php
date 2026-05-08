<?php
session_start();
require_once 'includes/config.php';
if (isset($_SESSION['id'])) {
    
    log_auth('LOGOUT', $_SESSION['id'], true);
}
// Détruire la session
session_destroy();

// Rediriger vers la page de connexion
header('Location: index.php');
exit();
?>