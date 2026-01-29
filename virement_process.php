<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit();
}
$nom_benificiaire_error="";
$prenom_benificiaire_error="";
$RIB_error="";
$montant_error="";

require_once 'includes/config.php';


if ($_SERVER["REQUEST_METHOD"] == "POST"){

    $expediteur_id = $_SESSION['id'];
    $nom_benificiaire = trim($_POST['nom_benificiaire']);
    $prenom_benificiaire = trim($_POST['prenom_benificiaire']);
    $RIB = trim($_POST['RIB']);
    $montant = floatval(str_replace(',', '.', $_POST['montant']));



    if (strlen(trim($_POST["nom_benificiaire"])) <2   #-----Vous devez toujours valider à partir de cette source pour être sûr de travailler avec les vraies données ------$_post["firstname"]-----------
       || !preg_match("/^[a-zA-ZÀ-ÿ0-9\s\-]+$/", $_POST["nom_benificiaire"]) 
       || empty($_POST["nom_benificiaire"])) {
        $nom_benificiaire_error = "Le format du nom n'est pas valid ";
    }
    
    
     if (strlen(trim($_POST["prenom_benificiaire"])) <2   #-----Vous devez toujours valider à partir de cette source pour être sûr de travailler avec les vraies données ------$_post["firstname"]-----------
       || !preg_match("/^[a-zA-ZÀ-ÿ0-9\s\-]+$/", $_POST["prenom_benificiaire"]) 
       || empty($_POST["prenom_benificiaire"])) {
        $prenom_benificiaire_error = "Le format du prenom n'est pas valid ";
    }

    if (strlen(trim($_POST["RIB"])) !==24  
       || empty($_POST["RIB"])
       || !ctype_digit($_POST["RIB"]) //or preg_match('/^[0-9]+$/', $code_postal)
       ) {
        $RIB_error = "Ce RIB n'est pas valid";
    }
    $verifie_destinataire="  SELECT u.id, c.id_user
                            FROM users u
                            JOIN compte c ON u.id = c.id_user
                            WHERE c.RIB = ?
                            AND u.nom_proprietaire = ?
                            AND u.prenom_proprietaire = ?  "; // cette variable contient la requête qui va être exécuté 
    $stmt_verif = $pdo->prepare($verifie_destinataire);  // cette ligne prépare la reqête pour la protection contre le SQL injection
    $stmt_verif->execute([$RIB, $nom_benificiaire, $prenom_benificiaire]); //  Tableau de valeurs ($RIB remplace le premier ? (dans c.RIB = ?)....)
    $verifie_destinataire = $stmt_verif->fetch(PDO::FETCH_ASSOC);
        
    if (!$verifie_destinataire) 
        {
        $RIB_error="Aucun compte ne correspond aux informations fournies (RIB, nom et prénom)";
        }  
                                    
                                    
    $sql_rib_expediteur = "SELECT RIB FROM compte WHERE id_user = ?";
    $stmt_rib = $pdo->prepare($sql_rib_expediteur);
    $stmt_rib->execute([ $expediteur_id]);
    $rib_expediteur = $stmt_rib->fetch(PDO::FETCH_ASSOC);
            
    if ($rib_expediteur && $rib_expediteur['RIB'] === $RIB)
        {
        $RIB_error = "Vous ne pouvez pas faire un virement vers votre propre compte";
        }

    if (empty($_POST["montant"]) 
    || !is_numeric(str_replace(',', '.', $_POST["montant"]))
    || floatval(str_replace(',', '.', $_POST["montant"])) <= 0)  { $montant_error = "Ce montant n'est pas valid";}


$sql_solde_expediteur=("SELECT solde FROM compte where id_user=? ");
$stmt_solde_expediteur=$pdo->prepare($sql_solde_expediteur);
$stmt_solde_expediteur->execute([ $expediteur_id]);
$solde_expediteur=$stmt_solde_expediteur->fetch(PDO::FETCH_ASSOC);

if ($solde_expediteur && $solde_expediteur['solde'] < $montant)
    {
    $montant_error = "Solde insuffisant. Votre solde: "  . number_format($solde_expediteur['solde'], 2, ',', ' ') . " €";
    }






    if (empty($nom_benificiaire_error)  &&   empty($prenom_benificiaire_error)  && empty($RIB_error) && 
    empty($montant_error) )
    {
   
        $find_id_Destinataire=('SELECT * FROM users WHERE nom_proprietaire = ? 
                                                    AND  prenom_proprietaire = ? '); 
        $stmt2_find_id=$pdo->prepare($find_id_Destinataire);
        $stmt2_find_id->execute([$nom_benificiaire, $prenom_benificiaire]);
        $Destinataire=$stmt2_find_id->fetch(PDO::FETCH_ASSOC);
        $id_Destinataire=$Destinataire['id'];
        $id_Expediteur=$_SESSION['id'];
        $montant = floatval(str_replace(',', '.', $_POST['montant']));
        $type='VIREMENT';

        $stmt3=$pdo->prepare('INSERT INTO  transactions   VALUES(null,?,?,?,?,NOW())');                   
        $stmt3->execute([$id_Expediteur,$montant,$id_Destinataire,$type]);
       
        
        $soustraire=('UPDATE compte SET solde = solde - ? WHERE id_user=? ');
        $stm_soustraire=$pdo->prepare($soustraire);
        $stm_soustraire->execute([$montant,$id_Expediteur]);

        $ajout=('UPDATE compte SET solde = solde + ? WHERE id_user=? ');
        $stm_ajout=$pdo->prepare($ajout);
        $stm_ajout->execute([$montant,$id_Destinataire]);

 
}

    }



