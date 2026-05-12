<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WAWA Location - Formulaire de location</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="header-container">
            <h1> BIENVENUE SUR WAWA LOCATION VOITURE</h1>
            <nav>
                <ul>
                    <li><a href="index.php"> ACCUEIL</a></li>
                    <li><a href="formulaire.php"> FORMULAIRE DE LOCATION</a></li>
                    <li><a href="contact.php"> CONTACT</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="form-container">
            <h2 style="text-align: center; margin-bottom: 30px; color: #333;"> Formulaire de Location de Véhicule</h2>
            
            <?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
                <div class="success-message">
                     Votre demande de location a été envoyée avec succès ! Nous vous contacterons dans les plus brefs délais.
                </div>
            <?php endif; ?>
            
            <form action="traitement_formulaire.php" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nom">Nom *</label>
                        <input type="text" id="nom" name="nom" required placeholder="Votre nom">
                    </div>
                    
                    <div class="form-group">
                        <label for="prenom">Prénom *</label>
                        <input type="text" id="prenom" name="prenom" required placeholder="Votre prénom">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="nif">NIF *</label>
                        <input type="text" id="nif" name="nif" required placeholder="Numéro d'identification fiscale">
                    </div>
                    
                    <div class="form-group">
                        <label for="tel">Téléphone *</label>
                        <input type="tel" id="tel" name="tel" required placeholder="Votre numéro de téléphone">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="genre">Genre *</label>
                        <select id="genre" name="genre" required>
                            <option value="">Sélectionnez</option>
                            <option value="Homme">Homme</option>
                            <option value="Femme">Femme</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="lieu">Lieu de résidence *</label>
                        <input type="text" id="lieu" name="lieu" required placeholder="Votre ville/quartier">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="modele">Modèle de voiture *</label>
                        <select id="modele" name="modele" required>
                            <option value="">Choisissez un modèle</option>
                            <option value="Toyota Corolla">Toyota Corolla - 50€/jour</option>
                            <option value="Renault Clio">Renault Clio - 35€/jour</option>
                            <option value="BMW Série 3">BMW Série 3 - 120€/jour</option>
                            <option value="Mercedes Classe C">Mercedes Classe C - 150€/jour</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="couleur">Couleur de voiture *</label>
                        <select id="couleur" name="couleur" required>
                            <option value="">Choisissez une couleur</option>
                            <option value="Blanc">Blanc</option>
                            <option value="Noir">Noir</option>
                            <option value="Rouge">Rouge</option>
                            <option value="Bleu">Bleu</option>
                            <option value="Gris">Gris</option>
                            <option value="Argent">Argent</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="annee">Année de la voiture *</label>
                    <select id="annee" name="annee" required>
                        <option value="">Sélectionnez l'année</option>
                        <option value="2023">2023</option>
                        <option value="2022">2022</option>
                        <option value="2021">2021</option>
                        <option value="2020">2020</option>
                    </select>
                </div>
                
                <div class="btn-group">
                    <button type="submit" class="btn btn-primary"> Envoyer</button>
                    <button type="reset" class="btn btn-secondary"> Annuler</button>
                </div>
            </form>
            
            <div style="margin-top: 30px; padding: 15px; background: #f0f0f0; border-radius: 8px;">
                <p style="color: #666; text-align: center;"> Vos informations sont confidentielles et sécurisées</p>
                <p style="color: #666; text-align: center; font-size: 0.9em;">* Champs obligatoires *</p>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; Site Wawa Location de voiture 2024 - Tous droits réservés</p>
    </footer>
</body>
</html>