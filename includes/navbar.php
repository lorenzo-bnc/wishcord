<?php
$payload = getPayloadJWT($_COOKIE['auth']);
$id_user = $payload["id_user"];
$pdo = getDB();

try{
    $rqt = "SELECT * 
        FROM users
        WHERE id_user = :id_user";

    $stmt = $pdo->prepare($rqt);
    $stmt->execute([
        ":id_user" => $id_user
    ]);

    $dataUser = $stmt->fetch(PDO::FETCH_ASSOC);

    $rqt = "SELECT * 
        FROM joined J
        INNER JOIN channel C
            ON J.id_channel = C.id_channel
        WHERE J.id_user = :id_user";

    $stmt = $pdo->prepare($rqt);
    $stmt->execute([
        ":id_user" => $id_user
    ]);

    $channelUser = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
catch(PDOException $error){
    addLog($error->getMessage(), "WARN");
}

?>

<div id="navbar">
    <div id="side">
        <div id="channel">
            <a href="private.php" class="channel" id="private">
                <img src="./IMG/icon.png" alt="icon" class="channel">
            </a>
            <hr>

            <?php
                if($channelUser != null && count($channelUser) >= 0){
                    foreach($channelUser as $aChannel){
                        $id_channel = $aChannel['id_channel'];
                        $channel_image = $aChannel['image_url'];

                        echo <<<HTML
                            <a href="channel.php?id={$id_channel}" class="channel">
                                <img src="{$channel_image}" alt="icon" class="channel">
                            </a>
                        HTML;
                    }
                }
            ?>
        </div>
        <hr>
        <div id="private">
            
        </div>
    </div>
    <div id="profile">
        <div id="info">
            <img src="./IMG/uploads/<?= $dataUser["picture_url"] ?>" alt="user_picture" id="user"/>
            <div>
                <p><strong><?= $dataUser["username"] ?></strong></p>
                <p>Connecté</p>
            </div>
        </div>
        
        <a href="./profile.php" id="settings">
            <i class="fa-solid fa-gear"></i>
        </a>
    </div>
</div>


<script src="./JS/main.js"></script>