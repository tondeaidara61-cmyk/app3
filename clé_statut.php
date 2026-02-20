<?php
session_start();
$clee_generer_recuperer = $_SESSION['clee_generer_recuperer'];
$erreur = 0;

if (isset($_SESSION['erreur'])) {
     $erreur = 1;
     unset($_SESSION['erreur']);
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Verification de statut</title>
     <link rel="stylesheet" href="style.css?v= <?php echo time(); ?>">
</head>

<body>
     <section id="sectioncode">
          <div>
               <h1>
                    CONFIRMATION DE STATUT
               </h1>
          </div>
          <div>
               <form action="traitement_stocke.php" method="post" class="distinction">
                    <p>
                         <label for="confirmer">Confirmer votre statut</label> <br>
                         <input type="text" id="confirmer" name="confirmer" required placeholder="--- Entrer votre code de statut --- ">
                    </p>

                    <?php if ($erreur == 1): ?>
                         <div id="erreur">
                              <?php
                              echo " ⚠️ Code incorrect !";
                              ?>
                         </div>
                    <?php endif; ?>

                    <p id="info">
                         <em>INFO:</em>
                         Contactez l'administration pour obtenir votre code de confirmation de statut.
                    </p>

                    <p id="contact">
                         Cliquez-ici
                         <a href="#" onclick="afficherCode(event)">Contact</a>
                    </p>

                    <script>
                         function afficherCode(event) {

                              alert("Votre code de statut : <?php echo $clee_generer_recuperer ?? 'Aucun code disponible'; ?>");
                         }
                    </script>
                    <button name="envoyer" type="submit">
                         Envoyer
                    </button>

               </form>

          </div>
     </section>

     <?php
     /*   if ($succes === 1) {
          header('location: felicitation.php');
          exit();
     } */
     ?>
</body>

</html>