<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = htmlspecialchars($_POST['email']);
    $description = htmlspecialchars($_POST['description']);
    
    // Validation
    if(empty($nom) || empty($prenom) || empty($email) || empty($description)) {
        header("Location: contact.php?error=1");
        exit();
    }
    
    // Validation email
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: contact.php?error=1");
        exit();
    }
    
    // Ici vous pouvez envoyer un email ou sauvegarder en base de données
    
    // Redirection avec message de succès
    header("Location: contact.php?success=1");
    exit();
} else {
    header("Location: contact.php");
    exit();
}
?>