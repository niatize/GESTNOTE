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

require_once("../data_base.php");

$message = "";
$message_type = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {

    if (
        isset($_POST['nom']) &&
        isset($_POST['mot_de_passe']) &&
        isset($_POST['email']) &&
        isset($_POST['telephone']) &&
        isset($_POST['statut']) &&
        isset($_POST['ecole']) &&
        isset($_FILES['logo_profile']) &&
        isset($_POST['serie'])
    ) {

        if (
            !empty($_POST['nom']) &&
            !empty($_POST['mot_de_passe']) &&
            !empty($_POST['email']) &&
            !empty($_POST['telephone']) &&
            !empty($_POST['statut']) &&
            !empty($_POST['ecole']) &&
            !empty($_POST['serie']) &&
            $_FILES['logo_profile']['error'] === 0
        ) {

            $nom = trim($_POST['nom']);
            $mot_de_passe = password_hash(
                $_POST['mot_de_passe'],
                PASSWORD_DEFAULT
            );

            $email = trim($_POST['email']);
            $telephone = trim($_POST['telephone']);
            $statut = $_POST['statut'];
            $ecole = $_POST['ecole'];

            // Conversion de la série en chaîne de caractères
            $serie = $_POST["serie"];
            $serie = implode(',', $serie);

            // Récupération de la photo
            $logo = $_FILES['logo_profile'];

            $logo_name = $logo['name'];
            $logo_server_space = $logo['tmp_name'];
            $logo_erreur = $logo['error'];

            $chemin_finale = null;

            // Vérification du transfert de l'image
            if ($logo_erreur === 0) {

                $receive_folders = "app/profiles/";

                // Création du dossier s'il n'existe pas
                if (!is_dir($receive_folders)) {
                    mkdir($receive_folders, 0777, true);
                }

                $logo_extension = strtolower(
                    pathinfo($logo_name, PATHINFO_EXTENSION)
                );

                $extensions_autorisees = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

                if (!in_array($logo_extension, $extensions_autorisees)) {

                    $message = "Format de photo non autorisé.";
                    $message_type = "error";

                } else {

                    $new_logo_name = uniqid('img_', true) . '.' . $logo_extension;

                    $chemin_finale = $receive_folders . $new_logo_name;

                    // Déplacement de l'image vers le dossier final
                    if (move_uploaded_file($logo_server_space, $chemin_finale)) {

                        $_SESSION['profil'] = $chemin_finale;
                        $_SESSION['name'] = $nom;

                        try {

                            // Recherche de l'établissement
                            $select_school = $pdo->prepare(
                                "SELECT id FROM etablissement WHERE school_name = :ecole"
                            );

                            $select_school->execute([
                                "ecole" => $ecole
                            ]);

                            $etabissement = $select_school->fetch(PDO::FETCH_ASSOC);

                            if ($etabissement) {

                                $etablissement_id = $etabissement["id"];

                                try {

                                    // Insertion de l'utilisateur
                                    $requette_user = $pdo->prepare(
                                        "INSERT INTO user 
                                        (full_name,pass_word,email,telephone,statut,etablissement_id,profil,serie) 
                                        VALUES 
                                        (:nom,:mot_de_passe,:email,:telephone,:statut,:etablissement_id,:chemin,:serie)"
                                    );

                                    $requette_user->execute([
                                        "nom" => $nom,
                                        "mot_de_passe" => $mot_de_passe,
                                        "email" => $email,
                                        "telephone" => $telephone,
                                        "statut" => $statut,
                                        "etablissement_id" => $etablissement_id,
                                        "chemin" => $chemin_finale,
                                        "serie" => $serie
                                    ]);

                                    // Redirection selon le statut
                                    if (
                                        $statut === "Administrareur" ||
                                        $statut === "Élève"
                                    ) {

                                        header('location: connexion.php');

                                    } else if ($statut === "Professeur") {

                                        header("location: app/matière_prof.php");
                                    }

                                    exit();

                                } catch (PDOException $e) {

                                    // Suppression de la photo si l'insertion échoue
                                    if (file_exists($chemin_finale)) {
                                        unlink($chemin_finale);
                                    }

                                    $message = "Erreur SQL : " . $e->getMessage();
                                    $message_type = "error";
                                }

                            } else {

                                if (file_exists($chemin_finale)) {
                                    unlink($chemin_finale);
                                }

                                $message = "Établissement " . htmlspecialchars($ecole) . " non trouvé.";
                                $message_type = "error";
                            }

                        } catch (PDOException $e) {

                            $message = "Erreur lors de la recherche de l'établissement : " . $e->getMessage();
                            $message_type = "error";
                        }

                    } else {

                        $message = "Impossible d'enregistrer la photo de profil.";
                        $message_type = "error";
                    }
                }

            } else {

                $message = "Une erreur est survenue lors du transfert de la photo.";
                $message_type = "error";
            }

        } else {

            $message = "Veuillez remplir tous les champs obligatoires.";
            $message_type = "error";
        }
    }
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
    <link rel="stylesheet" href="css/inscription_professeur.css">
    <link rel="stylesheet" href="css/admin_responsive.css">
    <script src="js/vue.global.js"></script>
    <script src="js/header.js" defer></script>
    <script src="js/color.js" defer></script>
    <script src="js/vue.global.js"></script>
</head>

<body>

    <!-- EN-TÊTE -->
    <header>

        <div class="header_parent">

            <div class="headerlogo">

                <span class="logo_div gap">
                    <img src="../image/logo.png" class="logo" alt="Logo GESTNOTE">
                </span>

                <div class="logo_name gap">
                    GESTNOTE
                </div>

            </div>

            <div class="auther" id="auther">

                <div class="nav_bar" id="nav_bar" style="background-color: transparent;">

                    <nav id="nav" style="background-color: transparent;">

                        <ul id="ul" class="ul" style="background-color: transparent;">

                            <li class="li">
                                <a href="acceuil_app.php">ACCUEIL</a>
                            </li>

                            <li class="li">
                                <a href="administration.php">ADMINISTRATION</a>
                            </li>

                            <li class="li">
                                <a href="inscription.php">INSCRIPTIONS D'ÉLÈVES</a>
                            </li>

                            <li class="li">
                                <a href="#">SAISIR LES NOTES</a>
                            </li>

                            <li class="li">
                                <a href="suivis.php">SUIVIS DES NOTES</a>
                            </li>

                            <li class="li">
                                <a href="inprimer.php">IMPRIMER</a>
                            </li>

                            <li class="li">
                                <a href="parent.php">RÉSULTATS</a>
                            </li>

                        </ul>

                    </nav>

                </div>

                <div class="user_profile" id="user_profile">

                    <div class="user_logo">

                        <img
                            src="<?php echo htmlspecialchars('../' . ($profil ?? '')); ?>"
                            class="logo_profile"
                            alt="Profil utilisateur"
                        >

                    </div>

                    <div class="user_name">
                        <?php echo htmlspecialchars($user_name ?? ''); ?>
                    </div>

                </div>

            </div>

            <div class="menue_burger" id="menue_burger">

                <div class="burger" id="burger_1"></div>
                <div class="burger" id="burger_2"></div>
                <div class="burger" id="burger_3"></div>

            </div>

        </div>

    </header>


    <!-- CONTENU PRINCIPAL -->
    <main class="container inscription_container">

        <div class="inscription_wrapper">

            <!-- TITRE -->
            <div class="inscription_heading">

                <div class="heading_icon">
                    <span>+</span>
                </div>

                <div>
                    <h1>Créer un compte enseignant</h1>

                    <p>
                        Veuillez renseigner les informations nécessaires
                        à la création du compte professeur.
                    </p>
                </div>

            </div>


            <!-- MESSAGE PHP -->
            <?php if (!empty($message)) : ?>

                <div class="message_form <?php echo $message_type; ?>">

                    <?php echo $message; ?>

                </div>

            <?php endif; ?>


            <!-- FORMULAIRE UNIQUE -->
            <form
                action=""
                method="post"
                enctype="multipart/form-data"
                id="form_inscription"
            >

                <!-- INFORMATIONS PERSONNELLES -->
                <section class="form_section">

                    <div class="section_heading">

                        <div class="section_number">01</div>

                        <div> 
                            <h2>Informations personnelles</h2>
                            <p>Identité et sécurité du compte enseignant.</p>
                        </div>

                    </div>


                    <div class="form_grid">

                        <div class="form_group">

                            <label for="nom_utilisateur">
                                Nom complet <span>*</span>
                            </label>

                            <input
                                type="text"
                                name="nom"
                                id="nom_utilisateur"
                                placeholder="Ex. Jean Dupont"
                                required
                            >

                        </div>


                        <div class="form_group">

                            <label for="statut">
                                Statut <span>*</span>
                            </label>

                            <select name="statut" id="statut" required>

                                <option value="Professeur">
                                    Professeur
                                </option>

                            </select>

                        </div>


                        <div class="form_group">

                            <label for="mot_de_passe">
                                Mot de passe <span>*</span>
                            </label>

                            <input
                                type="password"
                                name="mot_de_passe"
                                id="mot_de_passe"
                                placeholder="Saisir un mot de passe"
                                required
                            >

                        </div>


                        <div class="form_group">

                            <label for="password_verif">
                                Confirmer le mot de passe <span>*</span>
                            </label>

                            <input
                                type="password"
                                id="password_verif"
                                placeholder="Confirmer le mot de passe"
                                required
                            >

                            <small id="password_message"></small>

                        </div>

                    </div>

                </section>


                <!-- COORDONNÉES -->
                <section class="form_section">

                    <div class="section_heading">

                        <div class="section_number">02</div>

                        <div>
                            <h2>Coordonnées</h2>
                            <p> Informations permettant de contacter l'enseignant.</p>
                        </div>

                    </div>


                    <div class="form_grid">

                        <div class="form_group">

                            <label for="email_utilisateur">
                                Adresse e-mail <span>*</span>
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email_utilisateur"
                                placeholder="exemple@email.com"
                                required
                            >

                        </div>


                        <div class="form_group">

                            <label for="numéro_de_telephone">
                                Numéro de téléphone <span>*</span>
                            </label>

                            <input
                                type="tel"
                                pattern="[0-9]{9}"
                                name="telephone"
                                id="numéro_de_telephone"
                                placeholder="Ex. 690000000"
                                title="Veuillez saisir un numéro camerounais de 9 chiffres."
                                required
                            >

                        </div>

                    </div>

                </section>


                <!-- INFORMATIONS PROFESSIONNELLES -->
                <section class="form_section">

                    <div class="section_heading">

                        <div class="section_number">03</div>

                        <div>
                            <h2>Informations professionnelles</h2>
                            <p>Établissement et série d'enseignement.</p>
                        </div>

                    </div>


                    <div class="form_grid">

                        <div class="form_group">

                            <label for="ecole">
                                Établissement <span>*</span>
                            </label>

                            <select name="ecole" id="ecole" required>

                                <option value="" disabled selected >
                                    Choisir un établissement
                                </option>

                                <option value="CEFTI">CEFTI</option>

                                <option value="RAPHA">RAPHA</option>

                            </select>

                        </div>


                        <div class="form_group" >

                            <label for="serie" >
                                Série(s) enseignée(s) <span>*</span>
                            </label>

                            <input
                                type="text"
                                name="serie[]"
                                id="serie"
                                placeholder="Ex. TI"
                                required
                            >

                            <small >
                                Saisissez la série concernée. Pour plusieurs séries,
                                vous pourrez les séparer par des virgules.
                            </small>

                        </div>

                    </div>

                </section>


                <!-- PHOTO DE PROFIL -->
                <section class="form_section" >

                    <div class="section_heading" >

                        <div class="section_number" >04</div>

                        <div >
                            <h2 >Photo de profil</h2>
                            <p >Ajoutez une photo pour identifier le compte enseignant.</p>
                        </div>

                    </div>


                    <div class="photo_upload_container" >

                        <div class="photo_preview_container" id="image_de_profile" >

                            <img
                                src=""
                                alt="Aperçu de la photo"
                                id="logo_profile"
                            >

                            <strong id="nom_de_l_utilisateur" >
                                Aperçu du profil
                            </strong>

                        </div>


                        <div class="form_group photo_input_group" id="profile_input" >

                            <label for="logo_profile_input" >
                                Choisir une photo de profil <span>*</span>
                            </label>

                            <input
                                type="file"
                                accept="image/*"
                                name="logo_profile"
                                id="logo_profile_input"
                                required
                            >

                            <small>
                                Formats acceptés : JPG, JPEG, PNG, GIF et WEBP.
                            </small>

                        </div>

                    </div>

                </section>


                <!-- BOUTON DE VALIDATION -->
                <div class="form_actions"> 

                    <button
                        type="reset"
                        class="btn_reset"
                    >
                        Réinitialiser
                    </button>


                    <button
                        type="submit"
                        name="submit"
                        value="TERMINER"
                        class="btn_submit"
                    >

                        Créer le compte

                    </button>

                </div>

                <p class="required_info">
                    <span>*</span> Champs obligatoires
                </p>

            </form>

        </div>

    </main>


    <!-- PIED DE PAGE -->

    <!-- SCRIPTS EXISTANTS -->
    <script src="../JS/header.js" defer></script>
    <script src="../JS/index.js" defer></script>
    <script src="../JS/color_pages.js" defer></script>


    <!-- APERÇU PHOTO ET VÉRIFICATION DU MOT DE PASSE -->
    <script>

        const inputPhoto = document.getElementById("logo_profile_input");

        const imagePreview = document.getElementById("logo_profile");

        const previewContainer = document.getElementById("image_de_profile");

        const nomUtilisateur = document.getElementById("nom_utilisateur");

        const nomPreview = document.getElementById("nom_de_l_utilisateur");


        // Aperçu de la photo
        inputPhoto.addEventListener("change", function () {

            const fichier = this.files[0];

            if (fichier) {

                imagePreview.src = URL.createObjectURL(fichier);

                previewContainer.style.display = "flex";

                nomPreview.textContent = nomUtilisateur.value || "Profil enseignant";

            }

        });


        // Mise à jour du nom dans l'aperçu
        nomUtilisateur.addEventListener("input", function () {

            nomPreview.textContent = this.value || "Profil enseignant";

        });


        // Vérification des mots de passe
        const password = document.getElementById("mot_de_passe");

        const passwordVerif = document.getElementById("password_verif");

        const passwordMessage = document.getElementById("password_message");

        const formulaire = document.getElementById("form_inscription");


        function verifierMotDePasse() {

            if (passwordVerif.value === "") {

                passwordMessage.textContent = "";

                return false;
            }

            if (password.value === passwordVerif.value) {

                passwordMessage.textContent = "Les mots de passe correspondent.";

                passwordMessage.style.color = "#18da6f";

                return true;

            } else {

                passwordMessage.textContent = "Les mots de passe ne correspondent pas.";

                passwordMessage.style.color = "#dc3545";

                return false;
            }

        }


        password.addEventListener("input", verifierMotDePasse);

        passwordVerif.addEventListener("input", verifierMotDePasse);


        formulaire.addEventListener("submit", function (event) {

            if (password.value !== passwordVerif.value) {

                event.preventDefault();

                alert("Les deux mots de passe ne correspondent pas.");

                passwordVerif.focus();

            }

        });

    </script>

</body>

</html>