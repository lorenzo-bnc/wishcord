<?php
include("./libs/lib_auth.php");
verifCnx();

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