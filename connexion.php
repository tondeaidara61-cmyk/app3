<!DOCTYPE html>
<html lang="fr">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Connexion</title>
     <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>

<body>
     <section id="connexion">
          <div id="connexion_div">
               <h1>
                    🔑 Connexion
               </h1>
          </div>
          <div>
               <form action="traitement_connexion.php" method="post">
                    <label for="identifiant">Email ou Matricule</label>
                    <br>
                    <input type="text" required id="E_M" placeholder="Entrer votre email ou matricule.." name="identifiant">
                    <br><br><br>
                    <label for="password">
                         Mot de passe
                    </label>
                    <br>
                    <input type="text" id="password" required placeholder="Entrer votre mot de passe..." name="password" minlength="8">

                    <br><br><br><br>

                    <button type="submit" name="envoyer">
                         Envoyer
                    </button>
                    <br><br>
                    <p>
                         Vous n'avez pas de compte ? <a href="statut.php">S'inscrire.</a>
                    </p>
               </form>
          </div>
     </section>
</body>

</html>