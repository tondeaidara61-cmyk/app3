<?php

$database = new mysqli("localhost", "root", "", "database_ecole_web");

if (!$database) {
     echo "Erreur de connexion a la base de donnée depuis traitement_connexion.php ";
}

if (isset($_POST['envoyer'])) {
     $identifiant = trim($_POST['identifiant']);
     $password = trim($_POST['password']);

     if (filter_var($identifiant, FILTER_VALIDATE_EMAIL)) {
          $email = $identifiant;


          $verification_email_professeur = $database->prepare("select email from professeur where email=? ;");
          $verification_email_professeur->bind_param('s', $email);
          $verification_email_professeur->execute();
          $resultat_verification_email_professeur =  $verification_email_professeur->get_result();


          $verification_email_membres_administration = $database->prepare("select email from membres_adminstration where email=? ;");
          $verification_email_membres_administration->bind_param('s', $email);
          $verification_email_membres_administration->execute();
          $resultat_verification_email_membres_administration = $verification_email_membres_administration->get_result();
     } else {
          $matiere = $identifiant;
     }
} else {
     header('location: connexion.php');
     exit();
}
