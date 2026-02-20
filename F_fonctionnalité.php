<?php

session_start();
$statut = $_SESSION['statut'];

?>
<!DOCTYPE html>
<html lang="fr">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Fonctionnalité</title>
     <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>

<body>
     <section>
          <div>
               <h1>🎯 Nos Fonctionnalités</h1>
               <p>
                    Vous êtes connecté en tant que : <strong> <?php echo htmlentities($statut); ?> </strong>
               </p>
          </div>
          <div>
               <?php if ($statut === 'eleve'): ?>

                    <!-- Fonctionnalités pour les ÉLÈVES -->
                    <ul>
                         <li>
                              <a href="?" class="btn-link">
                                   📅 Consulter mon emploi du temps
                              </a>
                         </li>
                         <li>
                              <a href="?" class="btn-link">
                                   📚 Voir mes cours
                              </a>
                         </li>
                         <li>
                              <a href="?" class="btn-link">
                                   📝 Voir mes notes
                              </a>
                         </li>
                         <li>
                              <a href="?" class="btn-link">
                                   🏆 Voir mes résultats de fin d'année
                              </a>
                         </li>

                    </ul>

               <?php elseif ($statut === 'professeur'):  ?>
                    <!-- Fonctionnalités pour les PROFESSEURS -->
                    <ul>
                         <li>
                              <a href="?" class="btn-link">
                                   🏫 Voir la liste de mes classes
                              </a>
                         </li>
                         <li>
                              <a href="?" class="btn-link">
                                   ➕ Ajouter un cours
                              </a>
                         </li>
                         <li>
                              <a href="?" class="btn-link">
                                   ✍️ Renseigner des notes
                              </a>
                         </li>
                         <li>
                              <a href="?" class="btn-link">
                                   👥 Voir mes élèves
                              </a>
                         </li>
                    </ul>
               <?php else:  ?>
                    <!-- Fonctionnalités pour les ADMINISTRATEURS -->
                    <ul>
                         <li>
                              <a href="?" class="btn-link">
                                   🏫 Ajouter des classes
                              </a>
                         </li>
                         <li>
                              <a href="?" class="btn-link">
                                   👨‍🎓 Affecter des élèves à une classe
                              </a>
                         </li>
                         <li>
                              <a href="?" class="btn-link">
                                   👨‍🏫 Affecter un professeur à une classe
                              </a>
                         </li>
                         <li>
                              <a href="?" class="btn-link">
                                   📋 Voir la liste des professeurs
                              </a>
                         </li>
                         <li>
                              <a href="?" class="btn-link">
                                   📋 Voir la liste des élèves
                              </a>
                         </li>
                         <li>
                              <a href="?" class="btn-link">
                                   ✏️ Modifier la liste des professeurs
                              </a>
                         </li>
                         <li>
                              <a href="?" class="btn-link">
                                   ✏️ Modifier la liste des élèves
                              </a>
                         </li>
                         <li>
                              <a href="?" class="btn-link">
                                   📊 Voir les statistiques
                              </a>
                         </li>
                    </ul>
               <?php endif;  ?>
          </div>
     </section>
</body>

</html>