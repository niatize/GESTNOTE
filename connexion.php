<?php
session_start();
    include_once("data_base.php");

if(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST["envoyer"])) {

        if(isset($_POST["user_name"]) && $_POST["password"]) {
            if(!empty($_POST["password"]) && !empty($_POST["user_name"])) {
                $password = $_POST["password"];
                $user_name = trim($_POST["user_name"]);

                try{
                    $sql = $pdo->prepare("SELECT full_name,pass_word,profil,statut FROM user WHERE full_name = :full_name");
                    $sql->execute(array("full_name"=>$user_name));
                    $user = $sql->fetch(PDO::FETCH_ASSOC);
                    if($user && password_verify($password,$user["pass_word"])){
                    $_SESSION["user_name"] = $user_name;
                    $_SESSION["profil"] = $user['profil'];
                    $_SESSION["statut"] = $user['statut'];
                    session_write_close();
                    header('location: verification_connexion.php');
                        exit();
                    }else{
                        echo " <script> alert('Echec!!: Nom d\'utilisateur ou mot de passe incorrect')</script>";
                    }
                }catch(PDOException $e){
                    die("Erreur:".$e->getMessage());
                }
            }
        }

    }

?>




<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="css/header_footer.css">
    <link rel="stylesheet" href="css/header_responsive copy.css">
    <link rel="stylesheet" href="css/connexion.css">
    <link rel="stylesheet" href="css/connexion_responsive.css">
    <link rel="stylesheet" href="css/contact.css">
</head>
<body>
     <header>
        <?php require_once("header.php") ?>
     </header>
    <main>
    <div class="content_1" id="contenue_1">
            <fieldset class="fieldset">
                <form action="#" id="connexion_form" method="post">
                    <table>
                    <thead align="center">
                        <th colspan="2" style="padding: 10px;"><p class="p1">CONNECTEZ-VOUS</p></th></thead>
                        <tr>
                            <td><label for="user_name">Nom d'utilisateur:</label></td>
                            
                        </tr>
                        <tr>
                            <td><input type="text" id="user_name" name="user_name" placeholder="nom utilisateur" required></td>
                        </tr>
                        <tr>
                            <td class="input"><label for="password">Mot de passe:</label></td>
                            
                        </tr>
                        <tr>
                            <td class="input"><input type="password" id="password" name="password" placeholder="mot de passe" required></td>
                        </tr>

                    </table>
                    <table>
                        <tr>
                            <td><label for="loock_password">Voir le mot de passe</label></td>
                            <td style="text-align: right;"><input type="checkbox" id="loock_password" name="loock_password" placeholder="mot de passe utilisateur"></td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <label for="a">Je n'ai pas de compte ?</label> 
                            </td>
                            <td><a href="#" id="a">Créer un compte !</a></td>
                        </tr>
                        <tr>
                            <td colspan="3" align="center">
                                <button type="submit" id="sub" name="envoyer">SE CONNECTER</button>
                            </td>
                        </tr>
                    </table>
                            <div class="rotate" id="rotate"></div>
                </form>
            </fieldset>
    </div><br>


    </main>

    <footer >
        <p align="center">
            <span style="color: #00a2ff;font-weight: bolder">GESTNOTE</span> — Douala-Cameroun

                © create by NI PRO DEV 
        </p>
    </footer> 


    <script src="JS/header.js" defer></script>
    <script src="JS/color_pages.js" defer></script>
    <script src="JS/script.js"></script>
    <script src="JS/password.js"></script>
    <script src="JS/connexion.js" defer></script>
</body>
</html>