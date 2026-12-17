<?php
    include("./libs/lib_auth.php");
    include("./libs/lib_log.php");
    verifCnx();

    if(isset($_POST["message"])){
        try{
            $message = $_POST["message"];
            var_dump($message);

            $rqt = "INSERT INTO message(id_sender,content,dthr_send)
                    VALUES(:idSender,:contenu,NOW())";

            $stmt = $pdo->prepare($rqt);
            $stmt->execute([
                ":idSender" => $id_user,
                ":contenu" => $message,
            ]);
            echo "true";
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
    <title>Message privé</title>
</head>
<body>
    <div id="content">
        <header>
            <?php require_once('./includes/navbar.php'); ?>
        </header>
        <main>
            <form method="POST">
                <input type="text" name="message">
                <button type="submit" onclick="addMessage()">Envoyer</button>
            </form>
        </main>
    </div>
    
    <?php require_once('./includes/footer.php'); ?>
</body>
</html>