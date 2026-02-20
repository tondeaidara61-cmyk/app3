<?php
session_start();
$statut = $_SESSION['statut'];
$nom = $_SESSION['nom'];
$prenom = $_SESSION['prenom'];
$email = $_SESSION['email'];
$telephone = $_SESSION['telephone'];
$fonction = $_SESSION['fonction'];
$password = $_SESSION['password'];
$clee_generer_recuperer = $_SESSION['clee_generer_recuperer'];

$clee_saisie = "";
$succes = 0;
$erreur = 0;

$date = date('Y-m-d');


if ($statut === 'professeur') {
     $matiere = $_SESSION['matiere'];
} else {
     $fonction = $_SESSION['fonction'];
}

$database = new mysqli("localhost", "root", "", "database_ecole_web");

if (!$database) {
     echo "Erreur de connexion à la basse de donnee ecole web au niveau de traitement_stocke.php";
} else {
     if (isset($_POST['envoyer'])) {
          $clee_saisie = trim($_POST['confirmer']);

          if ($clee_generer_recuperer !== $clee_saisie) {
               $erreur = 1;
               $_SESSION['erreur'] = $erreur;
               header('location: clé_statut.php');
               exit();
          } else {
               $succes = 1;
               $password_cryptee = password_hash($password, PASSWORD_DEFAULT);
               if ($statut === 'professeur') {
                    $data = $database->prepare("insert into professeur (nom_p , prenom_p ,matiere ,telephone,email, password , date_enregistrement) values (?,?,?,?,?,?,?) ");
                    $data->bind_param('sssssss', $nom, $prenom, $matiere, $telephone, $email, $password_cryptee, $date);
                    $data->execute();
               } else {
                    $data = $database->prepare("insert into membres_administration (nom_m_a , prenom_m_a ,fonction_m_a ,telephone,email, password , date_enregistrement) values (?,?,?,?,?,?,?) ");
                    $data->bind_param('sssssss', $nom, $prenom,  $fonction, $telephone, $email, $password_cryptee, $date);
                    $data->execute();
               }
               $data->close();

               if ($succes === 1) {
                    header('location: felicitation.php');
                    exit();
               }
          }
     }
}
