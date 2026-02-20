<?php
session_start();

$page = isset($_GET['page']) ? isset($_GET['page']) : 'Accueil';

function afficherContenu($page)
{
     switch ($page) {
          case 'Accueil':
               include 'F_accueil.php';
               break;

          case 'Nos Fonctionnalité':
               include 'F_fonctionnalité.php';
               break;

          case 'Déconnexion':
               include 'déconnexion.php';
               break;

          default:
               break;
     }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Accueil</title>
     <link rel="stylesheet" href="styleA.css?v=<?php echo time(); ?>">
</head>

<body>
     <article>
          <div id="div1">
               <Nav id="navaccueil">
                    <ul id="lien_bouton">
                         <li class="li_accueil">
                              <a href="?">Accueil</a>
                         </li>
                         <li class="li_accueil">
                              <a href="?">Fonctionnalité</a>
                         </li>
                         <li class="li_accueil">
                              <a href="?">Déconnexion</a>
                         </li>
                    </ul>
               </Nav>
          </div>
          <div id="div2">
               <?php
               afficherContenu($page);
               ?>
          </div>
     </article>
</body>

</html>