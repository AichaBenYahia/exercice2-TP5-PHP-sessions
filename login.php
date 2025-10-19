<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php


    if (isset($_GET['etat'])) {
        if ($_GET['etat'] == 1){
            echo "<script>alert('Vous devez vous identifier avant !!')</script>";
        }elseif ($_GET['etat'] == 2){
            echo "<script>alert('Accès refusé : vous n’avez pas les droits pour accéder à cette page !!')</script>";
        }elseif ($_GET['etat'] == 3){
            echo "<script>alert('Vous avez été déconnecté avec succès !!')</script>";
        }
    }

    if(isset($_SESSION['log'])){
        echo "<h3>Bienvenue " . $_SESSION['log'] . "</h3>";
        echo '<a href="logout.php" >Se déconnecter</a>';
        exit;
    }
     ?>

    <form action="<?=$_SERVER['PHP_SELF']?>" method="post">
        Login :<input type="text" placeholder="Login" name="log">
        Mot de passe : <input type="text" placeholder="Mot de passe" name="pw">
        <input type="submit" value="Envoyer" name="ok">
    </form>
    <?php
    if (isset($_POST['ok'])) {
        $log=htmlspecialchars($_POST['log']);
        $pw=htmlspecialchars($_POST['pw']);
        if($log == "User" && $pw == "User123"){
            $_SESSION['log']=$log;
            $_SESSION['pw']= $pw;
            header("location: page1_user.php");
            exit;
        }
        if($log == "Admin" && $pw == "Admin123"){
            $_SESSION['log']=$log;
            $_SESSION['pw']= $pw;
            header("location: page1_admin.php");
            exit;
        }
        else{
            echo " <script> alert('Votre login et/ou mot de passe sont incorrects')</script>" ;
        }
    }
    ?>
</body>
</html>