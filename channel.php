<?php
    include_once("./libs/lib_auth.php");
    include_once("./libs/lib_log.php");
    verifCnx();

    $payload = getPayloadJWT($_COOKIE['auth']);
    $id_user = $payload["id_user"];

    $id_channel = null;
    $lesMessages = null;

    $pdo = getDB();
    if(isset($_GET["id"])){
        $id_channel = $_GET["id"];

        try{
            $rqt = "SELECT M.id_message, M.id_sender, M.content, U.username, M.dthr_send
                FROM message M
                INNER JOIN users U
                    ON M.id_sender = U.id_user
                INNER JOIN public P
                    ON M.id_message = P.id_message
                WHERE P.id_channel = :idChannel
                ORDER BY M.dthr_send";

            $stmt = $pdo->prepare($rqt);
            $stmt->execute([
                ":idChannel" => $id_channel
            ]);
            $lesMessages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        catch(PDOException $error){
            addLog($error->getMessage(), "WARN");
        }
    }

    if(isset($_POST["content"])){
        try{
            $content = $_POST["content"];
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
    <title>Accueil</title>
</head>
<body>
    <div id="content">
        <header>
            <?php require_once('./includes/navbar.php'); ?>
        </header>
        <main>
            <div class="section_message">
                    <?php
                        if($lesMessages != null && count($lesMessages) > 0){
                            foreach($lesMessages as $unMessage){
                                $id_message = $unMessage['id_message'];
                                $id_sender = $unMessage['id_sender'];

                                $username = $unMessage['username'];
                                $content = $unMessage['content'];
                                $dtht_send = $unMessage['dthr_send'];

                                $color = "#414141";
                                $align = "flex-start";
                                $border = "border-top-left-radius: 10px;";

                                if($id_sender == $id_user){
                                    $color = "#292929";
                                    $align = "flex-end";
                                    $border = "border-top-right-radius: 10px;";
                                }

                                echo <<<HTML
                                    <div class="message" style="justify-content:{$align};">
                                        <div id="{$id_message}" class="content_message" style="background-color:{$color}; {$border}">
                                            <p><strong>{$username}</strong></p>
                                            <p>{$content}</p>
                                        </div>
                                    </div>
                                HTML;
                            }
                        }
                    ?>
                <form method="POST" class="message">
                    <textarea class="message" name="content"></textarea>
                    <button class="message" type="submit">Envoyer</button>
                </form>
            </div>
        </main>
    </div>

    <?php require_once('./includes/footer.php'); ?>
</body>
</html>