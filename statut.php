<?php
session_start();

if (isset($_POST['suivant_statut'])) {
     $statut = trim($_POST['statut']);
     $_SESSION['statut'] = $statut;
     header('Location: inscription.php');
     exit();
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Statut</title>
     <link rel="stylesheet" href="style.css?v= <?php echo time(); ?>">

</head>

<body>
     <section id="sectionstatut">
          <div>
               <h1>
                    Bienvenue sur votre Lycée Virtuel !
               </h1>
          </div>
          <div>
               <form action="" method="post">
                    <nav id="label_statut">
                         <label for="statut">
                              🏷️ Statut
                         </label> <br>
                         <select name="statut" id="statut" required>
                              <option value="">--------------------Choisir--------------------</option>
                              <option value="administrateur">Membre de l'administration</option>
                              <option value="professeur">Professeur</option>
                              <option value="eleve">Elève</option>
                         </select>
                    </nav>
                    <br> <br>
                    <button name="suivant_statut" type="submit">
                         SUIVANT
                    </button>
                    <br><br><br>
                    <p>
                         Vous avez déjà un compte ? <a href="connexion.php">Se connecter.</a>
                    </p>
               </form>
          </div>
     </section>
</body>

</html>