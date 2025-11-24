<?php
// Connexion à la base de données
try {
    $bdd = new PDO('mysql:host=localhost;dbname=projet1', 'root', '');
} catch (Exception $e) {
    die('Erreur: ' . $e->getMessage());
}
$bdd->query("SET NAMES UTF8");

// Vérifiez si le bouton "OK" a été soumis
if (isset($_POST['okButton'])) {
    // Diminuez le nombre de notifications dans la base de données
    $bdd->query("UPDATE contacts SET abc = abc - 1 WHERE show1 = 0");
    // Redirigez l'utilisateur vers la page actuelle pour actualiser le nombre de notifications
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit();
}

// Sélectionnez à nouveau le nombre de notifications après la mise à jour
$req = $bdd->query("SELECT count(*) as abc FROM contacts WHERE show1 = 0");
$data = $req->fetch();
echo $data['abc'];

?>

