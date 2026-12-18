<?php
include_once("./libs/lib_auth.php");
verifCnx();

$payload = getPayloadJWT($_COOKIE['auth']);
$id_user = $payload["id_user"];
$pdo = getDB();

if(
    isset($_POST["email"]) ||
    isset($_POST["username"]) ||
    isset($_POST["password"]) ||
    isset($_FILES["picture"]) 
){
    try{
        $champs_a_update = "";
        $flag = [];

        if(isset($_POST['email']) && $_POST['email'] != ""){
            $champs_a_update .= "email = :email,";
            $flag[":email"] = $_POST['email'];
        };

        if(isset($_POST['password']) && $_POST['password'] != ""){
            $champs_a_update .= "password = SHA2(:pwd, 256),";
            $flag[":pwd" ] = $_POST['password'];
        };

        if(isset($_POST['username']) && $_POST['username'] != ""){
            $champs_a_update .= "username = :username,";
            $flag[":username"] = $_POST['username'];
        };

        if(isset($_FILES["picture"])){
            $file_type = $_FILES["picture"]["type"];
            $file_name = $_FILES["picture"]["name"];
            $file_tmp_name = $_FILES["picture"]["tmp_name"];

            $isCorrectFileType = false;
            $file_autorisees = ["JPEG","jpeg","png","PNG","jpg","JPG"];

            foreach($file_autorisees as $unType){
                if($file_type == 'image/'.$unType){
                    $isCorrectFileType = true;
                }
            }

            if($isCorrectFileType){
                $file_url = "./IMG/uploads/";
                $chemin_complet = $file_url.$file_name;
                move_uploaded_file($file_tmp_name, $chemin_complet);
            }
            else{
                addLog("Mauvais type de fichier", "WARN");
            }

            $champs_a_update .= "picture_url = :url,";
            $flag[":url"] = $file_name;
        };

        $champs_a_update = rtrim($champs_a_update, ',');

        $flag[':id_user'] = $id_user;
    
        $rqt = "UPDATE users
                SET $champs_a_update
                WHERE id_user = :id_user";

        $stmt = $pdo->prepare($rqt);
        $stmt->execute($flag);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        header("Location: profile.php");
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
    <title> Profile </title>
</head>
<body>
    <div id="content">
        <header>
            <?php require_once('./includes/navbar.php'); ?>
        </header>
        <main>
            <form method="POST" enctype="multipart/form-data">
                <h1>Modifier vos informations</h1>
                <input type="email" name="email" placeholder="<?= $dataUser["email"] ?>">
                <input type="text" name="username" placeholder="<?= $dataUser["username"] ?>">
                <input type="password" name="password" placeholder="*********">
                <input type="file" name="picture">
                <button type="submit">Enregistrer</button>
            </form>
        </main>
    </div>

    <?php require_once('./includes/footer.php'); ?>
</body>
</html>

