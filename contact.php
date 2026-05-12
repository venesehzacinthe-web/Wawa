<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WAWA Location - Contact</title>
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
            <h2 style="text-align: center; margin-bottom: 30px; color: #333;"> Contactez-nous</h2>
            
            <?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
                <div class="success-message">
                     Votre message a été envoyé avec succès ! Nous vous répondrons dans les 24h.
                </div>
            <?php endif; ?>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
                <div>
                    <form action="traitement_contact.php" method="POST">
                        <div class="form-group">
                            <label for="nom">Nom *</label>
                            <input type="text" id="nom" name="nom" required placeholder="Votre nom">
                        </div>
                        
                        <div class="form-group">
                            <label for="prenom">Prénom *</label>
                            <input type="text" id="prenom" name="prenom" required placeholder="Votre prénom">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required placeholder="votre@email.com">
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description / Message *</label>
                            <textarea id="description" name="description" rows="5" required placeholder="Décrivez votre demande..."></textarea>
                        </div>
                        
                        <div class="btn-group">
                            <button type="submit" class="btn btn-primary"> Envoyer</button>
                            <button type="reset" class="btn btn-secondary"> Annuler</button>
                        </div>
                    </form>
                </div>
                
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; border-radius: 15px; color: white;">
                    <h3 style="margin-bottom: 20px;"> Nos coordonnées</h3>
                    <p> Adresse: Rue Jn Jacques de Dessalines, Cavaillon Haiti</p>
                    <p> Téléphone: +509 48193267</p>
                    <p> Email: contact@wawalocation.ht</p>
                    <p> Horaires: Lun-Sam: 8h-18h</p>
                    
                    <hr style="margin: 20px 0; border-color: rgba(255,255,255,0.3);">
                    
                    <h3 style="margin-bottom: 20px;"> Pourquoi nous choisir ?</h3>
                    <p>✓ Service client 24/7</p>
                    <p>✓ Véhicules récents et entretenus</p>
                    <p>✓ Tarifs compétitifs</p>
                    <p>✓ Livraison gratuite</p>
                    <p>✓ Assurance incluse</p>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; Site Wawa Location de voiture 2024 - Tous droits réservés</p>
    </footer>
</body>
</html>