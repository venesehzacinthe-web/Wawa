<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $nif = htmlspecialchars($_POST['nif']);
    $tel = htmlspecialchars($_POST['tel']);
    $genre = htmlspecialchars($_POST['genre']);
    $lieu = htmlspecialchars($_POST['lieu']);
    $modele = htmlspecialchars($_POST['modele']);
    $couleur = htmlspecialchars($_POST['couleur']);
    $annee = htmlspecialchars($_POST['annee']);
    
    // Validation simple
    if(empty($nom) || empty($prenom) || empty($nif) || empty($tel)) {
        header("Location: formulaire.php?error=1");
        exit();
    }
    
    header("Location: formulaire.php?success=1");
    exit();
} else {
    header("Location: formulaire.php");
    exit();
}
?>