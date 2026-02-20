   <?php
     session_start();
     $statut = $_SESSION['statut'];

     $nom = "";
     $prenom = "";
     $password = "";
     $email = "";
     $matricule = "";
     $telephone = "";
     $fonction = "";
     $matiere = "";
     $matricule = "";
     $niveau = "";
     $erreur = 0;
     $succes = false;
     $directeur_disponible = false;
     $erreur_password = "";
     $password_cryptee = "";

     $database = new mysqli("localhost", "root", "", "database_ecole_web");
     if (!$database) {
          echo "Erreur de connexion à la basse de donnee ecole web ";
     }

     if (isset($_POST['envoyer'])) {
          $nom = trim($_POST['nom']);
          $prenom = trim($_POST['prenom']);
          $password = trim($_POST['password']);
          $confirmation = trim($_POST['confirmation']);

          $_SESSION['password'] = $password;  // Envoyer a traitement_stocke.php pour être enregistrer.
          $_SESSION['nom'] = $nom;  // Envoyer a traitement_stocke.php pour être enregistrer et aussi utiliser dans felicitation.php.
          $_SESSION['prenom'] = $prenom;  // Envoyer a traitement_stocke.php pour être enregistrer et aussi utiliser dans felicitation.php.


          if ($statut === 'eleve') {
               $matricule = trim($_POST['matricule']);
               $niveau = trim($_POST['niveau']);

               $verification_matricule = $database->prepare("select matricule from eleve where matricule=?;");
               $verification_matricule->bind_param("s", $matricule);
               $verification_matricule->execute();
               $verification_matricule->store_result();
               if ($verification_matricule->num_rows > 0) {
                    $erreur = 1;
               }
          } else {
               $email = trim($_POST['email']);
               $telephone = trim($_POST['telephone']);

               $_SESSION['email'] = $email;  // Envoyer a traitement_stocke.php pour être enregistrer.
               $_SESSION['telephone'] = $telephone;  // Envoyer a traitement_stocke.php pour être enregistrer.

               if ($statut == 'professeur') {
                    $matiere = trim($_POST['matiere']);

                    $_SESSION['matiere'] = $matiere;  // Envoyer a traitement_stocke.php pour être enregistrer.


                    $verification_email = $database->prepare("select email from professeur where email=?;");
                    $verification_email->bind_param("s", $email);
                    $verification_email->execute();
                    $verification_email->store_result();
               } else {
                    $fonction = trim($_POST['fonction']);

                    $_SESSION['fonction'] = $fonction;  // Envoyer a traitement_stocke.php pour être enregistrer.

                    $verification_email = $database->prepare("select email from membres_administration where email=?;");
                    $verification_email->bind_param("s", $email);
                    $verification_email->execute();
                    $verification_email->store_result();


                    if ($fonction == 'directeur') {
                         $verification_fonction = $database->prepare("select count(*) from membres_administration where fonction_m_a=?");
                         $verification_fonction->bind_param("s", $fonction);
                         $verification_fonction->execute();
                         $verification_fonction->bind_result($nombre);
                         $verification_fonction->fetch();

                         if ($nombre == 1) {
                              $directeur_disponible = true;
                         }
                    }
               }
               if ($verification_email->num_rows > 0) {
                    $erreur = 2;
               }
          }

          if ($password === $confirmation) {
               $erreur_password = false;
          } else {
               $erreur_password = true;
          }

          if ($erreur == 0 && $erreur_password == false && $directeur_disponible == false) {
               $date = date('Y-m-d');
               $password_cryptee = password_hash($password, PASSWORD_DEFAULT);

               if ($statut === 'eleve') {
                    $data = $database->prepare("insert into eleve (nom_e , prenom_e ,matricule ,niveau, password ,date_enregistrement) values (?,?,?,?,?,?) ");
                    $data->bind_param('ssssss', $nom, $prenom, $matricule, $niveau, $password_cryptee, $date);
                    $data->execute();

                    $data->close();
                    $succes = true;
               } else {
                    $succes = true;
               }
          }
          function generation_clee_statut($longue = 5)
          {
               $caracteres = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
               $clee_generer = '';
               for ($i = 0; $i < $longue; $i++) {
                    $clee_generer .= $caracteres[rand(0, strlen($caracteres) - 1)];
               }

               return $clee_generer;
          }
          $clee_generer_recuperer = generation_clee_statut();
          $_SESSION['clee_generer_recuperer'] = $clee_generer_recuperer;
          if ($succes == true) {
               if ($statut === 'eleve') {
                    header('Location: felicitation.php');
                    exit();
               } else {
                    header('Location: clé_statut.php');
                    exit();
               }
          }
     }
     ?>
   <!DOCTYPE html>
   <html lang="fr">

   <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Inscription <?php echo $statut; ?> </title>
        <link rel="stylesheet" href="style.css?v= <?php echo time(); ?>">
   </head>

   <body>

        <section>
             <div>
                  <h1>
                       📝 Créer Un Compte pour <?php echo $statut; ?>
                  </h1>
             </div>
             <div>
                  <form action="" method="post" class="distinction">

                       <?php if ($succes == true): ?>
                            <div id="succes">
                                 ✅ <?php echo "Compte créé avec succès !"; ?>
                            </div>
                       <?php endif; ?>
                       <p>
                            <label for="nom">Nom</label>
                            <br>
                            <input type="text" required name="nom" id="nom" placeholder="--- Entrer votre nom ---" value="<?php echo htmlspecialchars($nom); ?>">
                       </p>

                       <p>
                            <label for="prenom">Prenom</label>
                            <br>
                            <input type="text" required name="prenom" id="prenom" placeholder="--- Entrer votre prenom ---" value="<?php echo htmlspecialchars($prenom); ?>">
                       </p>

                       <?php if ($statut === 'eleve'): ?>
                            <p>
                                 <label for="matricule">Matricule</label>
                                 <br>
                                 <input type="text" name="matricule" id="matricule" required placeholder="--- Entrer votre matricule ---" value="<?php echo htmlspecialchars($matricule); ?>">
                            </p>
                            <?php if ($erreur == 1): ?>
                                 <div id="erreur">
                                      <?php
                                        echo " ⚠️ Ce matricule est déjà utilisé !";
                                        ?>
                                 </div>
                            <?php endif; ?>
                            <p>
                                 <label for="statut">Niveau</label>
                                 <br>
                                 <select name="niveau" id="statut" required>
                                      <option value="">--------------------Choisir--------------------</option>
                                      <option value="seconde">Seconde</option>
                                      <option value="premiere">Première</option>
                                      <option value="terminale">Terminale</option>
                                 </select>
                            </p>

                       <?php else: ?>

                            <?php if ($statut == 'administrateur'): ?>
                                 <p>
                                      <label for="statut">Fonction</label>
                                      <br>
                                      <select name="fonction" id="statut" required>
                                           <option value="">--------------------Choisir--------------------</option>
                                           <option value="educateur">Educateur/Educatrice</option>
                                           <option value="comptable">Comptable</option>
                                           <option value="directeur">Directeur/Directrice</option>
                                      </select>
                                 </p>
                                 <?php if ($directeur_disponible == true): ?>
                                      <div id="erreur">
                                           <?php
                                             echo " ⚠️ Désolée nous avons déjà un directeur en exercice !";
                                             ?>
                                      </div>
                                 <?php endif; ?>
                            <?php else: ?>
                                 <p>
                                      <label for="statut">Matiere</label>
                                      <br>
                                      <select name="matiere" id="statut" required>
                                           <option value="">--------------------Choisir--------------------</option>
                                           <option value="Developpement Web & Applications">💻 Développement Web & Applications</option>
                                           <option value="Design & Creation Digitale">🎨 Design & Création Digitale</option>
                                           <option value="Marketing Digital & E-commerce"> 📱 Marketing Digital & E-commerce</option>
                                           <option value=" Cybersecurite & Technologies Avancees"> 🔐 Cybersécurité & Technologies Avancées</option>
                                           <option value="Freelancing & Business Digital">💼 Freelancing & Business Digital</option>
                                           <option value="Data & Intelligence d'Affaires">📊 Data & Intelligence d'Affaires</option>
                                      </select>
                                 </p>
                            <?php endif; ?>
                            <p>
                                 <label for="telephone">Télèphone</label>
                                 <br>
                                 <input type="tel" name="telephone" id="telephone" required placeholder="--- Entrer votre numéro de télèphone ---" value="<?php echo htmlspecialchars($telephone); ?>">
                            </p>

                            <p>
                                 <label for="email">Email</label>
                                 <br>
                                 <input type="email" id="email" required name="email" placeholder="Exemple@gmail.com" value="<?php echo htmlspecialchars($email); ?>">
                            </p>
                            <?php if ($erreur == 2): ?>
                                 <div id="erreur">
                                      <?php
                                        echo " ⚠️ Cet email est déjà utilisé !";
                                        ?>
                                 </div>
                            <?php endif; ?>

                       <?php endif; ?>

                       <p>
                            <label for="password">Mot de passe</label>
                            <br>
                            <input type="password" id="password" name="password" required placeholder="--- Entrer un mot de passe ---" minlength="8">
                       </p>

                       <p>
                            <label for="confirmation">Confirmation</label>
                            <br>
                            <input type="password" id="confirmation" name="confirmation" required placeholder="--- Confirmer votre mot de passe ---" minlength="8">
                       </p>
                       <?php if ($erreur_password == true): ?>
                            <div id="erreur">
                                 <?php
                                   echo " ⚠️ Les mots de passe ne correspondent pas !";
                                   ?>
                            </div>
                       <?php endif; ?>

                       <button name="envoyer" type="submit">
                            Envoyer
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