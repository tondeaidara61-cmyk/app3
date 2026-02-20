<?php
session_start();
$nom = $_SESSION['nom'];
$prenom = $_SESSION['prenom'];

?>
<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Félicitation</title>
     <link rel="stylesheet" href="felicitation.css?v=<?php echo time() ?>">
</head>

<body>
     <section>
          <div id="div_h">
               <h1>
                    🎉 Félicitation <?php echo $nom . ' ' .  $prenom; ?> 👏
               </h1>
          </div>
          <div id="div_p">
               <p>
                    Vous faite maintenant partie de la famille des professionnels du digitale 🤝.
               </p>
          </div>
          <div id="div_a">
               <a href="accueil.php">Suivant</a>
          </div>
     </section>
</body>

</html>