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
    
    $link = "activité";
    // récupération du get de l'utilisateur afin de charger la page:
    if(isset($_GET["link"]) && !empty($_GET["link"])){
        $link = $_GET['link'].".php";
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
    <link rel="stylesheet" href="css/admin_responsive.css">
    <script src="js/vue.global.js"></script>
    <script src="js/header.js" defer></script>
    <script src="js/color.js" defer></script>
    <script src="js/vue.global.js"></script>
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
                        <li class="li"><a href="administration.php" id="a"  style="background-color: transparent;">ADMINISTRATION</a></li>
                        <li class="li"><a href="inscription.php"style="background-color: transparent;">INSCRIPTIONS D'ÉLÈVES</a></li>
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
                <span  id="bord">Tableau de bord
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-panel-right preview-icon"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M15 3v18"/></svg>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-panel-left preview-icon"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M9 3v18"/></svg>
                </span>
               <div class="content_content">
                 <div class="dash_content">
                    <p>Système</p>
                    <a href="?link=activité" class="dash_a">Journale d'activité</a>
                 </div>
                </div>
                 <div class="content_content">
                    <div class="dash_content">
                    <p>Gestion des comptes</p>
                    <a href="?link=comptes" class="dash_a">Comptes</a>
                    <a href="?link=enseignants" class="dash_a">Enseignants</a>
                    <a href="?link=elèves" class="dash_a">Elèves</a>
                    </div>
                 </div>
                <div class="content_content">
                    <div class="dash_content">
                    <p>Structure colaire</p>
                    <a href="?link=classes" class="dash_a">Classes & niveau</a>
                    <a href="?link=matière" class="dash_a">Matière et coefficients</a>
                    <a href="?link=notes" class="dash_a">Notes saisis</a>
                    </div>
                </div>
                <div class="content_content">
                    <div class="dash_content">
                    <p>Configuration</p>
                    <a href="?link=période" class="dash_a">Période & Séquence</a>
                    <a href="?link=année" class="dash_a">Année académique</a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Le menue d'affichage -->
         <div class="affiche_card">
            <?php include_once $link; ?>
         </div>
        <br>
    </main>

    <footer>
        <?php require('footer.php'); ?>
    </footer>
</body>
</html>