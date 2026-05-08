<?php
session_start();
require_once "includes/config.php";   
//  VÉRIFIER SI LE CODE ET L'UTILISATEUR TEMPORAIRE EXISTENT
if (!isset($_SESSION['verification_code']) || !isset($_SESSION['user_temp'])) {

     log_security('2FA_SESSION_INVALID', [
        'session_id' => session_id(),
        'has_code' => isset($_SESSION['verification_code']),
        'has_user_temp' => isset($_SESSION['user_temp'])
    ]);

    header("Location: login.php"); // Redirigez vers votre page de login
    exit();
}

$code_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérifier si 'code' existe dans POST
    if (empty($_POST["code"])) {
        $code_error = "Veuillez entrer le code de vérification";
        //--LOGS---
         log_security('2FA_NO_CODE', [
            'user_temp_id' => $_SESSION['user_temp']['id'] ?? 'unknown',
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
        ]);
       
    } elseif ($_POST["code"] != $_SESSION['verification_code'] 
                || !ctype_digit($_POST["code"])
                || !preg_match('/^[0-9]{6}$/', $_POST["code"])) {
       $code_error = "Code incorrect. Veuillez réessayer.";
        $code_entered = $_POST["code"] ;
        log_security('2FA_FAILED', [
            'user_temp_id' => $_SESSION['user_temp']['id'],
                'attempted_code_partial' => substr($code_entered, 0, 2) . '***',
                'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
                  ]);
    
    
    } else {
        //-----LOGS----
         log_security('2FA_SUCCESS', [
            'user_id' => $_SESSION['user_temp']['id'],
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
        ]);

        // Code correct - connecter l'utilisateur
        $_SESSION['id'] = $_SESSION['user_temp']['id'];
        $_SESSION['nom_proprietaire'] = $_SESSION['user_temp']['nom_proprietaire'];
        $_SESSION['email'] = $_SESSION['user_temp']['email'];
        
        //--Logs---
         log_auth('LOGIN', $_SESSION['id'], true, '2FA successful');

         
        // Vérifier si l'utilisateur a déjà un compte
            $check_compte = $pdo->prepare("SELECT COUNT(*) FROM compte WHERE id_user = ?");
            $check_compte->execute([$_SESSION['id']]);
            $has_compte = $check_compte->fetchColumn();
            
            // Si pas de compte, en créer un
            if (!$has_compte) {
                $solde = 0; // Solde initial
                
                for ($i = 0; $i < 1000; $i++) {
                    // Générer RIB de 24 chiffres
                    $RIB = '3000100001' . 
                        sprintf('%011d', mt_rand(0, 99999999999)) . 
                        sprintf('%03d', mt_rand(0, 97));
                    
                    // Vérifier si le RIB existe déjà
                    $check = $pdo->prepare("SELECT RIB FROM compte WHERE RIB = ?");
                    $check->execute([$RIB]);
                    
            // Si le RIB existe déjà, continuer pour en générer un nouveau
            if ($check->fetch()) {
                continue ;
            }
            $id_user=$_SESSION['id'];
            // RIB unique, on l'insère
            $sqlstate_2 = $pdo->prepare("INSERT INTO compte (id_compte,id_user,RIB,solde) VALUES(null,?,?,?)");
            $sqlstate_2->execute([$id_user, $RIB, $solde]); 

            //---Logs------
            log_security('ACCOUNT_CREATED', [
                    'user_id' => $_SESSION['id'],
                    'rib_partial' => substr($RIB, -4),
                    'initial_balance' => $solde
                ]);
            break;
        }
    }
        // Nettoyer les données temporaires
        $user_data = $_SESSION['user_temp'];
        unset($_SESSION['verification_code']);
        unset($_SESSION['user_temp']);
        
        // Régénérer l'ID de session pour plus de sécurité
        session_regenerate_id(true);

    $_SESSION['id'] = $user_data['id'];
    $_SESSION['nom_proprietaire'] = $user_data['nom_proprietaire'];
    $_SESSION['email'] = $user_data['email'];

    
        header("Location: Dashboard.php");
        exit();
    }
    
    
    // 2. ACTION : RENVOYER LE CODE
    if (isset($_POST['renvoyer'])) {
        // Générer un nouveau code
        $new_code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $_SESSION['verification_code'] = $new_code;
        
        // Envoyer selon la méthode courante
        
            include "send_mailer.php";
            $to = $_SESSION['user_temp']['email'];
            $subject = "Nouveau code de vérification Banque Unity";
            $body = "
                <h2>Nouveau code de vérification</h2>
                <p>Bonjour " . htmlspecialchars($_SESSION['user_temp']['nom_proprietaire']) . ",</p>
                <p>Voici votre nouveau code de vérification :</p>
                <h1 style='color:#e91e63; font-size: 32px;'>$new_code</h1>
                <p>Ce code est valide pendant 10 minutes.</p>
                <hr>
                <p>Cordialement,<br>L'équipe Banque Unity</p>
            ";
            
            if (send_email($to, $subject, $body)) {
                $success = "Un nouveau code a été envoyé à votre email.";
            } else {
                $error = "Erreur lors de l'envoi du code. Veuillez réessayer.";
            }
        
    
} 


}
?>