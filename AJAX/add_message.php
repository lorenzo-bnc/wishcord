<?php
    include_once("../libs/lib_auth.php");
    verifCnx();

    $payload = getPayloadJWT($_COOKIE['auth']);
    $id_user = $payload["id_user"];
    $pdo = getDB();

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
            $error->getMessage();
        }
    }
    else{
        echo "false";
    }
?>