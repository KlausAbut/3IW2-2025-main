<?php
/*
Tout le code doit se faire dans ce fichier PHP

Réalisez un formulaire HTML contenant :
- firstname
- lastname
- email
- pwd
- pwdConfirm

Créer une table "user" dans la base de données, regardez le .env à la racine et faites un build de docker
si vous n'arrivez pas à les récupérer pour qu'il les prenne en compte

Lors de la validation du formulaire vous devez :
- Nettoyer les valeurs, exemple trim sur l'email et lowercase (5 points)
- Attention au mot de passe (3 points)
- Attention à l'unicité de l'email (4 points)
- Vérifier les champs sachant que le prénom et le nom sont facultatifs
- Insérer en BDD avec PDO et des requêtes préparées si tout est OK (4 points)
- Sinon afficher les erreurs et remettre les valeurs pertinantes dans les inputs (4 points)

Le design je m'en fiche mais pas la sécurité

Bonus de 3 points si vous arrivez à envoyer un mail via un compte SMTP de votre choix
pour valider l'adresse email en bdd

Pour le : 22 Octobre 2025 - 8h
M'envoyer un lien par mail de votre repo sur y.skrzypczyk@gmail.com
Objet du mail : TP1 - 2IW3 - Nom Prénom
Si vous ne savez pas mettre votre code sur un repo envoyez moi une archive
*/


//Connexion PDO pour PostgreSQL
$DB_HOST = getenv('DB_HOST') ?: 'pg-db';       
$DB_PORT = getenv('DB_PORT') ?: '5432';        
$DB_NAME = getenv('POSTGRES_DB') ?: 'devdb';   
$DB_USER = getenv('POSTGRES_USER') ?: 'devuser';
$DB_PASS = getenv('POSTGRES_PASSWORD') ?: 'devpass';

$dsn = "pgsql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};";

$pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);



// Connection à la base de données
if ($pdo) {
    $sql = <<<SQL
CREATE TABLE IF NOT EXISTS "user" (
  id BIGSERIAL PRIMARY KEY,
  firstname VARCHAR(100) NULL,
  lastname  VARCHAR(100) NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password_hash TEXT NOT NULL,
  email_verified_at TIMESTAMP NULL
  ); 
SQL;
}


if ($_SERVER['REQUEST_METHOD'] === "POST") {
    // Récupération et nettoyage des données
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pwd = $_POST['pwd'] ?? '';
    $pwdConfirm = $_POST['pwdConfirm'] ?? '';
    $errors=[];
    }
    // Email requis + format
    if ($email === '') {
        $errors[] = "L'email est requis.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email invalide'; 
    }
    // Mot de passe : min 8 + confirmation identique
    if !is_string($pwd) || strlen($pwd) < 8 {
        $errors[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }
    if (!hash_equals($pwd, $pwdConfirm)) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    }

    if ($firstname !== '' && mb_strlen($firstname) > 30) {
      $errors[] = "Prénom trop long max 30 caractères.";
    }
    if ($lastname !== '' && mb_strlen($lastname) > 30) {
      $errors[] = "Nom trop long max 30 caractères.";
    }
    if ($email !== '' && mb_strlen($email) > 255) {
      $errors[] = "Email trop long max 255 caractères.";
    }
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Formulaire d'inscription</title>
</head>
<body>

  <h1>Formulaire d'inscription</h1>

  <form method="post" action="">
    <label for="firstname">Prénom :</label><br>
    <input type="text" id="firstname" name="firstname"><br><br>

    <label for="lastname">Nom :</label><br>
    <input type="text" id="lastname" name="lastname"><br><br>

    <label for="email">Email :</label><br>
    <input type="email" id="email" name="email" required><br><br>

    <label for="pwd">Mot de passe :</label><br>
    <input type="password" id="pwd" name="pwd" required><br><br>

    <label for="pwdConfirm">Confirmer le mot de passe :</label><br>
    <input type="password" id="pwdConfirm" name="pwdConfirm" required><br><br>

    <button type="submit">Créer mon compte</button>
  </form>

</body>
</html>

