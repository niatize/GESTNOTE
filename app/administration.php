<?php    
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

    if (isset($_SESSION["user_name"]) && isset($_SESSION["profil"]) && $_SESSION["statut"] === "Administrateur" ){
        $user_name = $_SESSION["user_name"];
        $profil= $_SESSION['profil'];
        $tab_name = explode(" ",$user_name);
        $user_name = $tab_name[0];
    }else{
        echo'<script>alert("Vous ne pouvez pas accéder a cette page")
        window.location.href = "../connexion.php"
        </script>';
        $user_name = "Mon profil";
    }

    // récupération du get de l'utilisateur afin de charger la page:
    if(isset($_GET["compte"]) && !empty($_GET["compte"])){

    }



?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration</title>
    <link rel="stylesheet" href="css/all_style.css">
    <link rel="stylesheet" href="css/all_style_responsive.css">
    <link rel="stylesheet" href="css/acceuil.css">
    <link rel="stylesheet" href="css/administration.css">
    <script src="js/header.js" defer></script>
    <script src="js/color.js" defer></script>
</head>
<body>
    <header>
        <div class="header_parent">
            <div class="headerlogo">
                <span class="logo_div gap">
                    <img src="../image/logo.png" class="logo" alt="">
                </span>
                <div class="logo_name gap">GESTNOTE</div>
            </div>
            <div class="auther" id="auther">

            <div class="nav_bar" id="nav_bar" style="background-color: transparent;">
                <nav id="nav" style="background-color: transparent;">
                    <ul id="ul" class="ul" style="background-color: transparent;">
                        <li id="li" class="li"><a href="acceuil_app.php"style="background-color: transparent;">ACCEUIL</a></li>
                        <li class="li"><a href="historique.php" id="a"  style="background-color: transparent;">ADMINISTRATION</a></li>
                        <li class="li"><a href="administration.php"style="background-color: transparent;">INSCRIPTIONS D'ÉLÈVES</a></li>
                        <li class="li"><a href="#" style="background-color: transparent;">SAISIR LES NOTES</a></li>
                        <li class="li"><a href="suivis.php" style="background-color: transparent;">SUIVIS DES NOTES</a></li>
                        <li class="li"><a href="inprimer.php" style="background-color: transparent;">IMPRIMER</a></li>
                        <li class="li"><a href="parent.php" style="background-color: transparent;">RESULTAT</a></li>
                    </ul>
                </nav>
            </div>
            <div class="user_profile" id="user_profile" style="background-color: transparent;">
                <div class="user_logo" style="background-color: transparent;"><img src="<?php echo htmlspecialchars("../".$profil) ?>" class="logo_profile" alt="" style="background-color: transparent;" na></div>
                <div class="user_name" style="background-color: transparent;"><?php echo $user_name; ?></div>
            </div>
            </div>
            <div class="menue_burger" id="menue_burger">
                <div class="burger" id="burger_1"></div>
                <div class="burger" id="burger_2"></div>
                <div class="burger" id="burger_3"></div>
            </div>

        </div>
    </header>
    <main id="main">
        <?php include 'div_2.php'; ?>
        <!-- la table des matières -->
         
        <div class="content_1" id="content_1">

            <div class="dashboad">
                <div class="dash_content">
                    <a href="#?nom=compte" class="dash_a">Comptes</a>
                </div>
            </div>

        </div>

        <!-- Le menue d'affichage -->
         <div class="affiche_card">

         </div>
        <br>
    </main>

    <footer>
        <?php require('footer.php'); ?>
    </footer>
</body>
</html>