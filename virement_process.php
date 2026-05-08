<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/collector/init.php';  // ← AJOUTÉ ICI (ligne 4)

// VÉRIFICATION DE CONNEXION
if (!isset($_SESSION['id'])) {
    log_security('UNAUTHORIZED_TRANSFER_ATTEMPT', [
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'session_id' => session_id()
    ]);
    header('Location: login.php');
    exit();
}

$nom_benificiaire_error = "";
$prenom_benificiaire_error = "";
$RIB_error = "";
$montant_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $expediteur_id = $_SESSION['id'];
    $nom_benificiaire = trim($_POST['nom_benificiaire']);
    $prenom_benificiaire = trim($_POST['prenom_benificiaire']);
    $RIB = trim($_POST['RIB']);
    $montant_input = $_POST['montant'];

    // LOG TENTATIVE DE VIREMENT
    log_security('TRANSFER_ATTEMPT_STARTED', [
        'user_id' => $expediteur_id,
        'amount_input' => $montant_input,
        'recipient_name' => $nom_benificiaire . ' ' . $prenom_benificiaire,
        'rib_partial' => substr($RIB, -4) . '****'
    ]);

    // VALIDATION NOM
    if (empty($nom_benificiaire) || strlen(trim($nom_benificiaire)) < 2 || 
        !preg_match("/^[a-zA-ZÀ-ÿ\s\-]{2,50}$/", $nom_benificiaire)) {
        $nom_benificiaire_error = "Le format du nom n'est pas valide";
        log_security('TRANSFER_INVALID_NAME', [
            'user_id' => $expediteur_id,
            'name_input' => substr($nom_benificiaire, 0, 3) . '***'
        ]);
    }
    
    // VALIDATION PRÉNOM
    if (empty($prenom_benificiaire) || strlen(trim($prenom_benificiaire)) < 2 || 
        !preg_match("/^[a-zA-ZÀ-ÿ\s\-]{2,50}$/", $prenom_benificiaire)) {
        $prenom_benificiaire_error = "Le format du prénom n'est pas valide";
        log_security('TRANSFER_INVALID_SURNAME', [
            'user_id' => $expediteur_id,
            'surname_input' => substr($prenom_benificiaire, 0, 3) . '***'
        ]);
    }

    // VALIDATION RIB
    if (empty($RIB) || strlen(trim($RIB)) !== 24 || !ctype_digit($RIB)) {
        $RIB_error = "Le RIB doit contenir exactement 24 chiffres";
        log_security('TRANSFER_INVALID_RIB_FORMAT', [
            'user_id' => $expediteur_id,
            'rib_length' => strlen($RIB)
        ]);
    }

    // VALIDATION MONTANT
    if (empty($montant_input)) {
        $montant_error = "Le montant est obligatoire";
        log_security('TRANSFER_EMPTY_AMOUNT', ['user_id' => $expediteur_id]);
    } elseif (!is_numeric(str_replace(',', '.', $montant_input))) {
        $montant_error = "Le montant n'est pas valide";
        log_security('TRANSFER_INVALID_AMOUNT_FORMAT', [
            'user_id' => $expediteur_id,
            'amount_input' => $montant_input
        ]);
    } else {
        $montant = floatval(str_replace(',', '.', $montant_input));
        if ($montant <= 0) {
            $montant_error = "Le montant doit être supérieur à 0";
            log_security('TRANSFER_ZERO_AMOUNT', [
                'user_id' => $expediteur_id,
                'amount' => $montant
            ]);
        }
    }

    // VÉRIFICATION DESTINATAIRE (uniquement si RIB est valide)
    if (empty($RIB_error) && empty($nom_benificiaire_error) && empty($prenom_benificiaire_error)) {
        
        // VÉRIFIER SI LE DESTINATAIRE EXISTE
        $verifie_destinataire = "SELECT u.id, c.id_user 
                                FROM users u 
                                JOIN compte c ON u.id = c.id_user 
                                WHERE c.RIB = ? 
                                AND u.nom_proprietaire = ? 
                                AND u.prenom_proprietaire = ?";
        $stmt_verif = $pdo->prepare($verifie_destinataire);
        $stmt_verif->execute([$RIB, $nom_benificiaire, $prenom_benificiaire]);
        $destinataire_data = $stmt_verif->fetch(PDO::FETCH_ASSOC);
        
        if (!$destinataire_data) {
            $RIB_error = "Aucun compte ne correspond aux informations fournies (RIB, nom et prénom)";
            log_security('TRANSFER_INVALID_RECIPIENT', [
                'user_id' => $expediteur_id,
                'rib_partial' => substr($RIB, -4) . '****',
                'recipient_name' => $nom_benificiaire . ' ' . $prenom_benificiaire
            ]);
        } else {
            // CORRECTION : Utiliser l'ID du destinataire déjà récupéré
            $id_Destinataire = $destinataire_data['id'];
            
            // VÉRIFIER SI C'EST LE MÊME COMPTE
            $sql_rib_expediteur = "SELECT RIB FROM compte WHERE id_user = ?";
            $stmt_rib = $pdo->prepare($sql_rib_expediteur);
            $stmt_rib->execute([$expediteur_id]);
            $rib_expediteur = $stmt_rib->fetch(PDO::FETCH_ASSOC);
            
            if ($rib_expediteur && $rib_expediteur['RIB'] === $RIB) {
                $RIB_error = "Vous ne pouvez pas faire un virement vers votre propre compte";
                log_security('TRANSFER_SELF_ATTEMPT', ['user_id' => $expediteur_id]);
            }
        }
    }

    // VÉRIFICATION SOLDE (uniquement si montant est valide)
    if (empty($montant_error) && isset($montant)) {
        $sql_solde_expediteur = "SELECT solde FROM compte WHERE id_user = ?";
        $stmt_solde_expediteur = $pdo->prepare($sql_solde_expediteur);
        $stmt_solde_expediteur->execute([$expediteur_id]);
        $solde_expediteur = $stmt_solde_expediteur->fetch(PDO::FETCH_ASSOC);
        
        if ($solde_expediteur && $solde_expediteur['solde'] < $montant) {
            $montant_error = "Solde insuffisant. Votre solde: " . 
                            number_format($solde_expediteur['solde'], 2, ',', ' ') . " €";
            log_security('TRANSFER_INSUFFICIENT_BALANCE', [
                'user_id' => $expediteur_id,
                'current_balance' => $solde_expediteur['solde'],
                'attempted_amount' => $montant
            ]);
        }
    }

    // TOUT EST VALIDE - PROCÉDER AU VIREMENT
    if (empty($nom_benificiaire_error) && empty($prenom_benificiaire_error) && 
        empty($RIB_error) && empty($montant_error) && isset($montant) && isset($id_Destinataire)) {
        
        try {
            // CORRECTION : Utiliser une transaction SQL
            $pdo->beginTransaction();
            
            // INSÉRER LA TRANSACTION
            $stmt3 = $pdo->prepare('INSERT INTO transactions VALUES(null, ?, ?, ?, ?, NOW())');
            $stmt3->execute([$expediteur_id, $montant, $id_Destinataire, 'VIREMENT']);
            
            $transaction_id = $pdo->lastInsertId();
            
            // DÉBITER L'EXPÉDITEUR
            $soustraire = 'UPDATE compte SET solde = solde - ? WHERE id_user = ?';
            $stm_soustraire = $pdo->prepare($soustraire);
            $stm_soustraire->execute([$montant, $expediteur_id]);
            
            // CRÉDITER LE DESTINATAIRE
            $ajout = 'UPDATE compte SET solde = solde + ? WHERE id_user = ?';
            $stm_ajout = $pdo->prepare($ajout);
            $stm_ajout->execute([$montant, $id_Destinataire]);
            
            // VALIDER LA TRANSACTION
            $pdo->commit();
            
            // LOGS DE SUCCÈS
            log_transaction($expediteur_id, 'VIREMENT', $montant, [
                'to_user_id' => $id_Destinataire,
                'to_account_partial' => substr($RIB, -4),
                'to_name' => $nom_benificiaire . ' ' . $prenom_benificiaire,
                'transaction_id' => $transaction_id,
                'reference' => 'Virement en ligne'
            ]);
            
            // RÉCUPÉRER LE NOUVEAU SOLDE POUR LE LOG
            $new_balance_stmt = $pdo->prepare("SELECT solde FROM compte WHERE id_user = ?");
            $new_balance_stmt->execute([$expediteur_id]);
            $new_balance_data = $new_balance_stmt->fetch(PDO::FETCH_ASSOC);
            
            log_security('TRANSFER_COMPLETED', [
                'user_id' => $expediteur_id,
                'amount' => $montant,
                'to_user_id' => $id_Destinataire,
                'transaction_id' => $transaction_id,
                'new_balance' => $new_balance_data['solde'] ?? 0
            ]);
            
            // ============================================
            // AJOUT ICI - Collecte après virement réussi
            // ============================================
            collecte([
                'attack_type' => 'Normal',
                'page' => 'virement',
                'montant' => $montant,
                'beneficiary_risk' => $destinataire_data ? 'Low' : 'High',
                'payment_channel' => 'online'
            ]);
            
            $_SESSION['success'] = "Virement de " . number_format($montant, 2, ',', ' ') . 
                                  " € effectué avec succès vers " . 
                                  htmlspecialchars($nom_benificiaire . " " . $prenom_benificiaire);
            
            header('Location: Dashboard.php');
            exit();
            
        } catch (Exception $e) {
            // ANNULER EN CAS D'ERREUR
            $pdo->rollBack();
            
            log_security('TRANSFER_DB_ERROR', [
                'user_id' => $expediteur_id,
                'error' => $e->getMessage(),
                'amount' => $montant ?? 0
            ]);
            
            $montant_error = "Erreur technique lors du virement. Veuillez réessayer.";
        }
        
    } else {
        // LOG ÉCHEC DE VALIDATION
        log_security('TRANSFER_VALIDATION_FAILED', [
            'user_id' => $expediteur_id,
            'errors' => [
                'nom' => !empty($nom_benificiaire_error),
                'prenom' => !empty($prenom_benificiaire_error),
                'rib' => !empty($RIB_error),
                'montant' => !empty($montant_error)
            ],
            'amount_attempted' => $montant ?? 0,
            'recipient_name' => $nom_benificiaire . ' ' . $prenom_benificiaire
        ]);

        // SAUVEGARDER LES ERREURS
        $_SESSION['form_errors'] = [
            'nom' => $nom_benificiaire_error,
            'prenom' => $prenom_benificiaire_error,
            'rib' => $RIB_error,
            'montant' => $montant_error
        ];
        
        // SAUVEGARDER LES DONNÉES DU FORMULAIRE (sécurisé)
        $_SESSION['form_data'] = [
            'nom_benificiaire' => htmlspecialchars($nom_benificiaire),
            'prenom_benificiaire' => htmlspecialchars($prenom_benificiaire),
            'RIB' => $RIB,
            'montant' => $montant_input
        ];
    }
}
// ... reste du code HTML du formulaire ...
?>