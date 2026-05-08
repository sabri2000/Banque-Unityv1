<?php 
session_start();
require_once 'includes/config.php';
require_once 'includes/collector/collect.php';
include 'includes/header.php';

if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit();
}

// Initialisation des variables
$montant_error = $RIB_error = $nom_error = $prenom_error = '';
$success = false;
$error_msg = '';
$destinataire_data = null;

// ✅ التحقق من وجود حساب المستخدم
$compte = null;
$stmt = $pdo->prepare("SELECT solde, id FROM compte WHERE id_user = ? LIMIT 1");
$stmt->execute([$_SESSION['id']]);
$compte = $stmt->fetch(PDO::FETCH_ASSOC);

// ✅ إذا لم يوجد حساب، نعرض رسالة خطأ
if (!$compte) {
    $error_msg = "Compte introuvable. Veuillez contacter le support.";
    $solde_disponible = 0;
} else {
    $solde_disponible = $compte['solde'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $compte) {
    $montant = floatval($_POST['montant'] ?? 0);
    $RIB = trim($_POST['RIB'] ?? '');
    $nom = trim($_POST['nom_benificiaire'] ?? '');
    $prenom = trim($_POST['prenom_benificiaire'] ?? '');
    
    // Validation des champs
    $errors = [];
    if (empty($nom)) $errors['nom'] = "Le nom est requis";
    if (empty($prenom)) $errors['prenom'] = "Le prénom est requis";
    if (empty($RIB)) $errors['RIB'] = "Le RIB est requis";
    if ($montant <= 0) $errors['montant'] = "Le montant doit être supérieur à 0";
    elseif ($montant > $solde_disponible) $errors['montant'] = "Solde insuffisant";
    
    // Vérification du destinataire
    if (!empty($RIB)) {
        $stmt_dest = $pdo->prepare("SELECT * FROM compte WHERE rib = ?");
        $stmt_dest->execute([$RIB]);
        $destinataire_data = $stmt_dest->fetch(PDO::FETCH_ASSOC);
        
        if (!$destinataire_data) {
            $errors['RIB'] = "RIB inexistant";
        }
    }
    
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            // Débiter le compte de l'expéditeur
            $stmt1 = $pdo->prepare("UPDATE compte SET solde = solde - ? WHERE id_user = ?");
            $stmt1->execute([$montant, $_SESSION['id']]);
            
            // Créditer le compte du destinataire
            $stmt2 = $pdo->prepare("UPDATE compte SET solde = solde + ? WHERE rib = ?");
            $stmt2->execute([$montant, $RIB]);
            
            // Enregistrer la transaction
            $stmt3 = $pdo->prepare("INSERT INTO transactions (id_Expediteur, id_Destinataire, montant, date_virement) VALUES (?, ?, ?, NOW())");
            $stmt3->execute([$_SESSION['id'], $destinataire_data['id'], $montant]);
            
            $pdo->commit();
            $success = true;
            
            // Collecte réussie
            collecte([
                'attack_type' => 'Normal',
                'page' => 'virement',
                'montant' => $montant,
                'beneficiary_risk' => $destinataire_data ? 'Low' : 'High',
                'payment_channel' => 'online',
                'status' => 'success'
            ], 'transaction');
            
            $_SESSION['success_message'] = "Virement de " . number_format($montant, 2) . " € effectué !";
            header('Location: tableau_de_bord.php');
            exit();
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $error_msg = "Erreur technique : " . $e->getMessage();
            
            collecte([
                'attack_type' => 'Suspicious',
                'page' => 'virement',
                'montant' => $montant,
                'beneficiary_risk' => $destinataire_data ? 'Low' : 'High',
                'status' => 'failed',
                'reason' => $error_msg
            ], 'transaction_failed');
        }
    } else {
        // Assignation des erreurs
        $nom_error = $errors['nom'] ?? '';
        $prenom_error = $errors['prenom'] ?? '';
        $RIB_error = $errors['RIB'] ?? '';
        $montant_error = $errors['montant'] ?? '';
        
        collecte([
            'attack_type' => 'Suspicious',
            'page' => 'virement',
            'montant' => $montant,
            'beneficiary_risk' => $destinataire_data ? 'Low' : 'High',
            'status' => 'rejected',
            'reason' => implode(', ', $errors)
        ], 'transaction_rejected');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banque Unity - Virement</title>
    <style>
        /* RESET ET STRUCTURE GLOBALE */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        html, body {
            height: 100%;
        }
        
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
        }
        
        .virement-section {
            width: 100%;
            max-width: 500px;
        }
        
        .virement-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 35px;
            border: 1px solid #e0e7ef;
        }
        
        .virement-title {
            color: #2c3e50;
            margin-bottom: 25px;
            font-size: 28px;
            font-weight: 700;
            border-bottom: 3px solid #3498db;
            padding-bottom: 12px;
            text-align: center;
            letter-spacing: -0.5px;
        }
        
        .solde-info {
            background: #f8fafc;
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #dde3e8;
        }
        
        .solde-label {
            font-weight: 600;
            color: #475569;
            font-size: 14px;
        }
        
        .solde-value {
            font-size: 22px;
            font-weight: 700;
            color: #3498db;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #dde3e8;
            border-radius: 8px;
            font-size: 15px;
            background-color: #ffffff;
            color: #2c3e50;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .form-control.error {
            border-color: #e74c3c;
        }
        
        .error-message {
            display: block;
            margin-top: 6px;
            font-size: 13px;
            color: #e74c3c;
            font-weight: 500;
        }
        
        .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn:hover {
            background: linear-gradient(135deg, #2980b9, #2471a3);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        .virement-links {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eaeff2;
            font-size: 14px;
            color: #5a6c7d;
            text-align: center;
        }
        
        .virement-links a {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
            margin: 0 10px;
            transition: color 0.2s;
        }
        
        .virement-links a:hover {
            color: #2980b9;
            text-decoration: underline;
        }
        
        .info-note {
            background: #f0f9ff;
            border-left: 4px solid #3498db;
            padding: 12px 16px;
            margin: 20px 0 10px;
            font-size: 13px;
            color: #2c3e50;
            border-radius: 0 6px 6px 0;
        }
        
        /* Responsive */
        @media (max-width: 640px) {
            .virement-container {
                padding: 25px 20px;
            }
            
            .virement-title {
                font-size: 24px;
            }
            
            .solde-value {
                font-size: 20px;
            }
        }
        
        @media (max-width: 480px) {
            .virement-container {
                padding: 20px 15px;
            }
            
            .virement-title {
                font-size: 22px;
            }
            
            .form-group {
                margin-bottom: 15px;
            }
        }
    </style>
    <!-- Font Awesome pour les icônes optionnel -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <main>
        <section class="virement-section">
            <div class="virement-container">
                <h2 class="virement-title">
                    <i class="fas fa-exchange-alt" style="margin-right: 10px;"></i>
                    Virement bancaire
                </h2>
                
                <!-- Affichage du solde -->
                <div class="solde-info">
                    <span class="solde-label">
                        <i class="fas fa-wallet" style="margin-right: 6px;"></i>
                        Solde disponible
                    </span>
                    <span class="solde-value"><?php echo number_format($compte['solde'] ?? 0, 2, ',', ' '); ?> €</span>
                </div>
                
                <!-- Formulaire de virement -->
                <form action="" method="POST">
                    <div class="form-group">
                        <label for="nom_benificiaire">
                            <i class="fas fa-user" style="margin-right: 6px;"></i>
                            Nom du bénéficiaire
                        </label>
                        <input type="text" 
                               id="nom_benificiaire" 
                               name="nom_benificiaire" 
                               class="form-control <?php echo !empty($nom_error) ? 'error' : ''; ?>"
                               value="<?php echo htmlspecialchars($_POST['nom_benificiaire'] ?? ''); ?>"
                               required
                               placeholder="Ex: Dupont">
                        <?php if (!empty($nom_error)): ?>
                            <span class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                <?php echo $nom_error; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="prenom_benificiaire">
                            <i class="fas fa-user" style="margin-right: 6px;"></i>
                            Prénom du bénéficiaire
                        </label>
                        <input type="text" 
                               id="prenom_benificiaire" 
                               name="prenom_benificiaire" 
                               class="form-control <?php echo !empty($prenom_error) ? 'error' : ''; ?>"
                               value="<?php echo htmlspecialchars($_POST['prenom_benificiaire'] ?? ''); ?>"
                               required
                               placeholder="Ex: Jean">
                        <?php if (!empty($prenom_error)): ?>
                            <span class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                <?php echo $prenom_error; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="RIB">
                            <i class="fas fa-credit-card" style="margin-right: 6px;"></i>
                            RIB du destinataire
                        </label>
                        <input type="text" 
                               id="RIB" 
                               name="RIB" 
                               class="form-control <?php echo !empty($RIB_error) ? 'error' : ''; ?>"
                               value="<?php echo htmlspecialchars($_POST['RIB'] ?? ''); ?>"
                               required
                               placeholder="FR76 XXXX XXXX XXXX XXXX XXXX XXX">
                        <?php if (!empty($RIB_error)): ?>
                            <span class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                <?php echo $RIB_error; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="montant">
                            <i class="fas fa-euro-sign" style="margin-right: 6px;"></i>
                            Montant
                        </label>
                        <input type="number" 
                               id="montant" 
                               name="montant" 
                               class="form-control <?php echo !empty($montant_error) ? 'error' : ''; ?>"
                               value="<?php echo htmlspecialchars($_POST['montant'] ?? ''); ?>"
                               required
                               step="0.01"
                               min="0.01"
                               placeholder="0.00">
                        <?php if (!empty($montant_error)): ?>
                            <span class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                <?php echo $montant_error; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Information sur les virements -->
                    <div class="info-note">
                        <i class="fas fa-info-circle"></i>
                        Les virements sont traités instantanément. Un email de confirmation vous sera envoyé.
                    </div>
                    
                    <button type="submit" class="btn">
                        <i class="fas fa-paper-plane" style="margin-right: 8px;"></i>
                        Effectuer le virement
                    </button>
                </form>
                
                <div class="virement-links">
                    <a href="tableau_de_bord.php">
                        <i class="fas fa-arrow-left"></i>
                        Retour au tableau de bord
                    </a>
                    <span>|</span>
                    <a href="historique_trans.php">
                        <i class="fas fa-history"></i>
                        Voir l'historique
                    </a>
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>