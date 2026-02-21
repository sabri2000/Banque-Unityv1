<?php
$log_dir= __DIR__. '/../logs/';  /*cette variable contient le chemin ver le dossier logs*/
//__DIR__ = chemin ABSOLU du dossier où se trouve le fichier PHP actuel ----dans ce cas __DIR__ vaut
//  /var/www/html/mon-projet/includes/ + ../logs/  →  (includes/../ s'annule)

/*
Chemin depuis logs_functions.php vers logs/ :

1_Part de includes/ (où je suis)

2_ .. = remonte à mon-projet/ (parent)

3_ /logs/ = entre dans logs/
*/

function init_logs(){ /*cette fonction crée le dossier et les fichier s'ils n'éxistent pas*/
    global $log_dir ; //utilise le chemin ver /logs
    if(!is_dir($log_dir)){ /* si le dossier logs/ n'existe pas*/
    mkdir($log_dir,0755,true); /* true : ccrée aussi les dossiers parents si besoin */ 
    }

    $files = ["security.log","transaction.log","auth.log","errors.log"];/* liste les 4 fichiers créer ou à créer */
    foreach( $files as $file){
        $path = $log_dir . $file; /*crée le chemin complet (ex: ..log/security.log)  */

        if (!file_exists($path)){
            file_put_contents($path,"");/* si le fichier n'existe pas on crée un autre vide  */
        }
    }
}

function log_security($event,$details=[]){   /*cette fonction loge les vénement de sécurité*/
                                            // $event=texte décrivant l'evenement (ex:LOGIN_FAILED)
                                            // $details= tableau optionnel avec des détais supplémentaires
    global $log_dir; //utilise le chemin vers /logs

    $ip = $_SERVER['REMOTE_ADDR'] ?? "0.0.0.0";
        //Récupère l'adress IP du visiteur
        /* ?? opérateur "null coalescing" : si $_SERVER['REMOTE_ADDR'] n'existe pas, utilise 0.0.0.0 */
    $user_id = isset($_SESSION['id']) ? $_SESSION['id'] : 'guest' ; // si le user n'est pas connectée met le as 'invité'

    $log = sprintf(
            "[%s] [SECURITY] [IP:%s] [USER: %s] %s",
            date('Y-m-d H:i:s'),
            $ip,
            $user_id,
            $event //(ex:LOGIN_FAILED)
            );
        //sprintf = formate une chaine avec des variables
        // Résultat : [2026-01-15 10:00:00] [SECURITY] [IP:192.168.1.1] [USER:123] LOGIN_FAILED

        if(!empty($details)){
            //si les détails supplémentaires sont fournis
            $log .= " | " . json_encode($details);
            //Ajoute " | {"detail": "value"}" à la fin 
            // json_encode = transforme un tableau  en format JSON (clé:valeur)
        }
        /*
        En PHP, vous créez un tableau :
        $details = [
            "destinataire" => "COMPTE1234",
            "reference" => "Facture janvier",
            "type" => "virement"
                ];
        json_encode() le transforme en JSON :
        echo json_encode($details);
        Résultat : {"destinataire":"COMPTE1234","reference":"Facture janvier","type":"virement"} 
        */
        file_put_contents($log_dir . 'security.log' ,$log .PHP_EOL, FILE_APPEND);
            //ecrire dans le fichier security.log
            // $log_dir . 'security.log' = chemin complet 
            // $log . PHP_EOL = le message + retour à la ligne 
            // FILE_APPEND = ajoute à la fin du fichier (ne remplace pas) 
}


function log_transaction($user_id, $type, $amount, $details=[]){
        //log les transaction banquaire (OBLIGATOIRE AR LA LOI)
        // $user_id = id de l'utilisateur qui fait la transaction 
        // $type de la transaction ("VIREMENT","RETRAIT",etc)
        // $deatils = infos supplémentaires (desinataire , référence, etc.)

        global $log_dir;  // utilise le chemin vers /logs

        $log = sprintf(
                "[%s] [TX-%s] [USER:%d] %.2f€",
                date('Y-m-d H:i:s'),
                strtoupper($type), //type en majiscules (ex: "VIREMENT")
                $user_id, // AJOUTER CETTE LIGNE
                $amount   // AJOUTER CETTE LIGNE
                );
                // Résultat : [2026-2-2  09:20:49] [TX-VIREMENT] [USER:123] 150.50€

        if(!empty($details)){
            $log .= " | " . json_encode($details);
        }

        file_put_contents($log_dir . 'transactions.log', $log . PHP_EOL, FILE_APPEND);
        // Ecrie dans le fichier transactions.log 
        //$log_dir . "transaction.logs" = le chemin complet
        // $log .PHP_EOL = le message + un retour à la ligne
        //FILE_APPEND = ajoute à la fin du fichier (pas de remplacement)
}


function log_auth($action, $user_id, $success = true, $reason = '') {
                    // logge les connexions et déconnexions
                    // $action = 'LOGIN' , 'LOGOUT' , etc.
                    // $user_id = ID utilisateur (0 si échec)
                    // $success = true si succès, false si échec
                    // $reason = raison de l'échec (optionnel)

    global $log_dir; // utilise le chemin de /logs

    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $status = $success ? 'SUCCESS' : 'FAILED'; // si $success est true → "SUCCESS" , sinon → "FAILED"
    

    $log = sprintf(
        "[%s] [AUTH-%s] [USER:%s] [IP:%s] %s ",
        date('Y-m-d H:i:s'),
        $status,
        $user_id ? $user_id : 'guest', 
        $ip,
        $action 
    );
//Résultat succès : [2026-10-10 10:10:10] [AUTH-SUCCESS] [USER:123] [IP:192.168.1.1] LOGIN 

//Résultat échec : [2026-10-10 10:10:10] [AUTH-FAILED] [USER:guest] [IP:192.168.1.1] LOGIN

    if($reason){
        // si une raison est donnée (surtout pour les échec)
        $log .= " | Reason : " . $reason; // Reason : wrong password
        }
    file_put_contents($log_dir . 'auth.log', $log . PHP_EOL, FILE_APPEND);
    //Ecrit dans le fichier auth.log
}

function log_error($error_type, $message){
    // Logge les erreurs critiques
    // $error_type = type d'erreur ("SQL", "EMAIL", "SYSTEM", etc.)
    // $message = description de l'erreur

    global $log_dir; //chemin de /logs

    $log = sprintf(
        "[%s] [ERROR-%s] %s",
        date('Y-m-d H:i:s'),
        strtoupper($error_type), //type en majiscule ("SQL", "EMAIL", "SYSTEM", etc.)
        $message
    );
// Résultat : [2026-2-2 10:36:59] [ERROR-SQL] Connection to database failed

    file_put_contents($log_dir . "errors.log" , $log . PHP_EOL, FILE_APPEND);
    //ecrit dans le fichier errors.log

    //Aussi dans les logs PHP Système (fichier de configuration PHP)
    error_log("App Error [{$error_type}] : {$message}");
}

//Initialiser les logs au chargement 
init_logs();
// Appelle la fonction init_logs() automatiquement quand ce fichier est inclus
// Donc les fichiers logs sont crées dès qu'on utilise se fichier
?>