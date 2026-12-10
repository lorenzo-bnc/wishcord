<?php
include("./libs/lib_bdd.php");
include("./libs/lib_token.php");
include("./libs/lib_log.php");

if(isset($_COOKIE['auth'])){
   if(checkJWT($_COOKIE['auth'])){
        header('Location: index.php');
    }
}

if(isset($_POST["email"]) && isset($_POST["password"])){
    try{
        $pdo = getDB();

        $email = $_POST["email"];
        $password = $_POST["password"];

        $rqt = "SELECT COUNT(*) AS nb, id_user, username
                FROM users 
                WHERE email = :email 
                AND password = SHA2(:pwd, 256)";

        $stmt = $pdo->prepare($rqt);
        $stmt->execute([
            ":email" => $email,
            ":pwd" => $password
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if($result["nb"] == 1){
            echo "connexion réussie";

            $idUser = $result["id_user"];
            $username = $result["username"];
            $expiration = date("Y-m-d H:i:s", strtotime("+15 minutes"));

            $header = [
                "alg" => "sha256",
                "typ" => "JWT"
            ];

            $payload = [
                "id_user" => "$idUser",
                "expiration" => "$expiration"
            ];

            $jwt = makeJWT($header, $payload);
            setcookie("auth", $jwt);

            addLog("$username s'est connecté", "INFO");

            header('Location: index.php');
        }
        else{
            echo "connexion échouée";
        }
    }
    catch(PDOException $error){
        addLog($error->getMessage(), "WARN");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php require_once('./includes/header.php'); ?>
    <title>Connexion</title>
</head>
<body>
    <header style="display: none">
    </header>
    <main class="auth">
        <form method="POST">
            <h1>Se connecter</h1>
            <input type="email" name="email" placeholder="Entrez votre email" required>
            <input type="password" name="password" placeholder="Entrez votre mot de passe" required>
            <button type="submit">Se connecter</button>
            <hr>
            <p>Pas encore de compte ? <a href="signup.php">S'inscrire</a></p>
        </form>
    </main>
    <footer>
    <?php require_once('./includes/footer.php'); ?>
    </footer>
</body>
</html>