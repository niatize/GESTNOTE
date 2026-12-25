
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("../data_base.php");

$nbr_enseignants = 0;
$matière = [];
$string = null;
$nbr_matière = 0;
$matière_tri = [];
$classes_tri = [];
$nbr_classes = 0;
$heure_total = 0;

try {

    // Récupération de tous les enseignants
    $sql = $pdo->query(
        'SELECT * FROM user WHERE statut = "Professeur"'
    );

    $enseignants = $sql->fetchAll(PDO::FETCH_ASSOC);
    $nbr_enseignants = count($enseignants);


    // Récupération de toutes les matières présentes
    $string = "";

    foreach ($enseignants as $prof) {
        $string .= "," . $prof["matieres"];
    }

    $matieres = preg_split('/\s*,\s*|\s*\+\s*/', $string);
    $matieres = array_map('trim', $matieres);
    $matieres = array_filter($matieres);

    $matiere_tri = array_values(array_unique($matieres));

    sort($matiere_tri);

    foreach ($matiere_tri as $mat) {
        $nbr_matière++;
    }


    // Calcul du nombre total d'heures de matière
    foreach ($enseignants as $prof) {
        $heure_total += (float) $prof["durée_total"];
    }


    // Récupération de toutes les classes présentes
    $string = "";

    foreach ($enseignants as $prof) {
        $string .= "," . $prof["classes"];
    }

    $classes = preg_split('/\s*,\s*|\s*\+\s*/', $string);
    $classes = array_map('trim', $classes);
    $classes = array_filter($classes);

    $classes_tri = array_values(array_unique($classes));

    sort($classes_tri);

    foreach ($classes_tri as $classe) {
        $nbr_classes++;
    }


    // Récupération de l'identifiant de l'établissement
    $sql = $pdo->prepare("
        SELECT etablissement_id
        FROM user
        WHERE user.full_name = :nom
    ");

    $sql->execute([
        "nom" => $_SESSION['user_name']
    ]);

    $id_chool = $sql->fetchColumn();


    // Récupération du nombre total de classes de l'établissement
    $sql = $pdo->prepare("
        SELECT id_classes
        FROM etablissement
        WHERE id = :id
    ");

    $sql->execute([
        "id" => $id_chool
    ]);

    $sctring_class = $sql->fetch(PDO::FETCH_ASSOC);

    $classe_table = !empty($sctring_class['id_classes'])
        ? explode(", ", $sctring_class['id_classes'])
        : [];

    $classe_totale = count($classe_table);

} catch (PDOException $th) {

    die("ERREUR : " . $th->getMessage());

}

?>

<link rel="stylesheet" href="css/enseignats.css">

<div id="enseignantApp" class="main\_" v-cloak>

<!-- STATISTIQUES -->
<div class="content_main">

    <div class="cont">
        <p>Total Enseignants</p>

        <p class="white">
            <span class="gold">
                <?= htmlspecialchars((string)$nbr_enseignants) ?>
            </span>
        </p>

        <p>Actifs ce trimestre</p>
    </div>

    <div class="cont">
        <p>Matières Couvertes</p>

        <p class="white">
            <span class="gold">
                <?= htmlspecialchars((string)$nbr_matière) ?>
            </span>
            matières
        </p>

        <p>Tronc commun et spécialités</p>
    </div>

    <div class="cont">
        <p>Heures assignées</p>

        <p class="white">
            <span class="gold">
                <?= htmlspecialchars((string)$heure_total) ?>
            </span>
            h / sem
        </p>

        <p>Volume horaire global</p>
    </div>

    <div class="cont">
        <p>Classes couvertes</p>

        <p class="white">
            <span class="gold">
                <?= htmlspecialchars((string)$nbr_classes) ?>
            </span>
            /
            <?= htmlspecialchars((string)$classe_totale) ?>
            classes
        </p>

        <p>Classes prises en charge</p>
    </div>

</div>


<!-- GESTION DES ENSEIGNANTS -->
<div class="affiche_card_content">

    <div class="enseignants_header" style="background-color: transparent !important;">

        <h2 style="background-color: transparent !important;">Gestion des Enseignants</h2>

        <button class="btn_add" @click="ouvrirAjout">
            <span>＋</span>
            Ajouter un Enseignant
        </button>

    </div>


    <!-- FILTRES -->
    <div class="filter" style="background-color: transparent !important;">

        <div class="filtre_1" style="background-color: transparent !important;">

            <div class="div_filter recherche" style="background-color: transparent !important;">

                <span class="search_icon" style="background-color: transparent !important;">⌕</span>

                <input
                    type="search"
                    v-model="recherche"
                    placeholder="Rechercher un enseignant..."
                >

            </div>


            <div class="div_filter">

                <select v-model="matiereSelectionnee">

                    <option value="">
                        Toutes les matières
                    </option>

                    <?php foreach ($matiere_tri as $mat): ?>

                        <option value="<?= htmlspecialchars($mat) ?>">
                            <?= htmlspecialchars($mat) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <div class="div_filter" style="background-color: transparent !important;">

                <select v-model="classeSelectionnee">

                    <option value="">
                        Toutes les classes
                    </option>

                    <?php foreach ($classes_tri as $classe): ?>

                        <option value="<?= htmlspecialchars($classe) ?>">
                            <?= htmlspecialchars($classe) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

        </div>

    </div>


    <!-- TABLEAU DES ENSEIGNANTS -->
    <div class="table_container" style="background-color: transparent !important;">

        <table class="table_enseignants" style="background-color: transparent !important;">

            <thead style="background-color: transparent !important;">

                <tr style="background-color: transparent !important;">
                    <th style="background-color: transparent !important;">ENSEIGNANT</th>
                    <th style="background-color: transparent !important;">MATIÈRE PRINCIPALE</th>
                    <th style="background-color: transparent !important;">CLASSES ASSIGNÉES</th>
                    <th style="background-color: transparent !important;">VOLUME HORAIRE</th>
                    <th style="background-color: transparent !important;">STATUT</th>
                    <th style="background-color: transparent !important;">ACTIONS</th>
                </tr>

            </thead>


            <tbody style="background-color: transparent !important;">

                <tr
                    v-for="prof in enseignantsAffiches"
                    :key="prof.id || prof.full_name"
                    style="background-color: transparent !important;"
                >

                    <!-- ENSEIGNANT -->
                    <td style="background-color: transparent !important;">

                        <div class="enseignant_identity"style="background-color: transparent !important;">

                            <div class="enseignant_photo"style="background-color: transparent !important;">

                                <img
                                    v-if="prof.profil"
                                    :src="'../' + prof.profil"
                                    alt="Profil"
                                    style="background-color: transparent !important;"
                                >

                                <span v-else style="background-color: transparent !important;">
                                    {{ initiales(prof.full_name) }}
                                </span>

                            </div>

                            <strong style="background-color: transparent !important;">
                                {{ prof.full_name }}
                            </strong>

                        </div>

                    </td>


                    <!-- MATIERE -->
                    <td style="background-color: transparent !important;">
                        {{ premiereMatiere(prof.matieres) }}
                    </td>


                    <!-- CLASSES -->
                    <td style="background-color: transparent !important;">

                        <div class="tags" style="background-color: transparent !important;">

                            <span
                                v-for="classe in liste(prof.classes)"
                                :key="classe"
                                class="tag"
                            >
                                {{ classe }}
                            </span>

                        </div>

                    </td>


                    <!-- HEURES -->
                    <td style="background-color: transparent !important;">
                        {{ prof['durée_total'] || 0 }} h/sem
                    </td>


                    <!-- STATUT -->
                    <td style="background-color: transparent !important;">

                        <span class="statut_badge">
                            Professeur
                        </span>

                    </td>


                    <!-- ACTIONS -->
                    <td style="background-color: transparent !important;">

                        <div class="actions" style="background-color: transparent !important;">

                            <button
                                class="btn_action btn_modifier"
                                title="Consulter"
                                @click="modifier(prof)"
                            >
                                ✎
                            </button>

                            <button
                                style="background-color: transparent !important;"
                                class="btn_action btn_supprimer"
                                title="Supprimer"
                                @click="supprimer(prof)"
                            >
                                🗑
                            </button>

                        </div>

                    </td>

                </tr>


                <!-- AUCUN RESULTAT -->
                <tr v-if="enseignantsAffiches.length === 0" style="background-color: transparent !important;">

                    <td colspan="6" class="empty_table" style="background-color: transparent !important;">

                        Aucun enseignant trouvé.

                    </td>

                </tr>

            </tbody>

        </table>

    </div>


    <!-- PAGINATION -->
    <div class="pagination_container" style="background-color: transparent !important;">

        <div class="pagination_info" style="background-color: transparent !important;">

            Affichage {{ debutAffichage }} -
            {{ finAffichage }}
            sur {{ enseignantsFiltres.length }} enseignants

        </div>


        <div class="pagination" style="background-color: transparent !important;">

            <button
                @click="pageActuelle = 1"
                :disabled="pageActuelle === 1"
            >
                «
            </button>

            <button
                @click="pageActuelle--"
                :disabled="pageActuelle === 1"
            >
                Précédent
            </button>


            <button
                v-for="page in pages"
                :key="page"
                @click="pageActuelle = page"
                :class="{active: pageActuelle === page}"
            >
                {{ page }}
            </button>


            <button
                @click="pageActuelle++"
                :disabled="pageActuelle === nombrePages"
            >
                Suivant
            </button>

            <button
                @click="pageActuelle = nombrePages"
                :disabled="pageActuelle === nombrePages"
            >
                »
            </button>

        </div>

    </div>

</div>


<!-- MODALE DE CONSULTATION -->
<div
    class="modal_overlay"
    v-if="modalVisible"
    @click.self="fermerModal"
>

    <div class="modal_content">

        <div class="modal_header">

            <h3>{{ titreModal }}</h3>

            <button
                class="modal_close"
                @click="fermerModal"
            >
                ×
            </button>

        </div>


        <div class="modal_body" v-if="enseignantSelectionne">

            <div class="modal_profil">

                <div class="enseignant_photo modal_photo">

                    <img
                        v-if="enseignantSelectionne.profil"
                        :src="'../' + enseignantSelectionne.profil"
                        alt="Profil"
                    >

                    <span v-else>
                        {{ initiales(enseignantSelectionne.full_name) }}
                    </span>

                </div>

                <h3>
                    {{ enseignantSelectionne.full_name }}
                </h3>

            </div>


            <form action="#" method="post">
                <div class="modal_info">

                <div>
                    <span>Matières</span>
                    <textarea name="matiere">
                        {{ enseignantSelectionne.matieres || 'Non renseignées' }}
                    </textarea>
                </div>

                <div>
                    <span>Classes</span>
                    <textarea name="classes">
                        {{ enseignantSelectionne.classes || 'Non renseignées' }}
                    </textarea>
                </div>

                <div>
                    <span>Volume horaire</span>
                    <textarea name="periodes">
                        {{ enseignantSelectionne['durée_total'] || 0 }} h/sem
                    </textarea>
                </div>

            </div>

            <div class="modal_footer">

                <button type="submit" class="btn_add">
                    Enregistrer
                </button>

            </div>
            </form>

        </div>

    </div>

</div>

</div>

<!-- TRANSMISSION DES DONNEES PHP A VUE.JS -->

<script>

    const donneesEnseignants = <?= json_encode(
        $enseignants,
        JSON_UNESCAPED_UNICODE |
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_QUOT |
        JSON_HEX_AMP
    ) ?>;


    Vue.createApp({

        data() {

            return {

                enseignants: donneesEnseignants,

                recherche: "",

                matiereSelectionnee: "",

                classeSelectionnee: "",

                pageActuelle: 1,

                parPage: 5,

                modalVisible: false,

                titreModal: "",

                enseignantSelectionne: null

            };

        },


        computed: {

            // FILTRAGE DES ENSEIGNANTS
            enseignantsFiltres() {

                const recherche = this.recherche.toLowerCase().trim();

                return this.enseignants.filter(prof => {

                    const nom = (prof.full_name || "").toLowerCase();

                    const matieres = this.liste(prof.matieres)
                        .map(m => m.toLowerCase());

                    const classes = this.liste(prof.classes)
                        .map(c => c.toLowerCase());


                    const rechercheNom = nom.includes(recherche);

                    const rechercheMatiere =
                        !this.matiereSelectionnee ||
                        matieres.includes(this.matiereSelectionnee.toLowerCase());

                    const rechercheClasse =
                        !this.classeSelectionnee ||
                        classes.includes(this.classeSelectionnee.toLowerCase());


                    return rechercheNom && rechercheMatiere && rechercheClasse;

                });

            },


            // NOMBRE DE PAGES
            nombrePages() {

                return Math.max(
                    1,
                    Math.ceil(this.enseignantsFiltres.length / this.parPage)
                );

            },


            // ENSEIGNANTS DE LA PAGE ACTUELLE
            enseignantsAffiches() {

                const debut = (this.pageActuelle - 1) * this.parPage;

                return this.enseignantsFiltres.slice(
                    debut,
                    debut + this.parPage
                );

            },


            // PREMIER ELEMENT AFFICHÉ
            debutAffichage() {

                if (this.enseignantsFiltres.length === 0) {
                    return 0;
                }

                return (this.pageActuelle - 1) * this.parPage + 1;

            },


            // DERNIER ELEMENT AFFICHÉ
            finAffichage() {

                return Math.min(
                    this.pageActuelle * this.parPage,
                    this.enseignantsFiltres.length
                );

            },


            // PAGES A AFFICHER
            pages() {

                const listePages = [];

                const debut = Math.max(1, this.pageActuelle - 2);

                const fin = Math.min(
                    this.nombrePages,
                    this.pageActuelle + 2
                );

                for (let i = debut; i <= fin; i++) {

                    listePages.push(i);

                }

                return listePages;

            }

        },


        watch: {

            recherche() {

                this.pageActuelle = 1;

            },


            matiereSelectionnee() {

                this.pageActuelle = 1;

            },


            classeSelectionnee() {

                this.pageActuelle = 1;

            },


            nombrePages() {

                if (this.pageActuelle > this.nombrePages) {

                    this.pageActuelle = this.nombrePages;

                }

            }

        },


        methods: {

            // TRANSFORMATION DES CHAINES EN TABLEAUX
            liste(valeur) {

                if (!valeur) {
                    return [];
                }

                return valeur
                    .split(/,|\+/)
                    .map(element => element.trim())
                    .filter(element => element !== "");

            },


            // PREMIERE MATIERE
            premiereMatiere(valeur) {

                const matieres = this.liste(valeur);

                return matieres.length > 0
                    ? matieres[0]
                    : "Non renseignée";

            },


            // GENERATION DES INITIALES
            initiales(nom) {

                if (!nom) {
                    return "?";
                }

                return nom
                    .split(" ")
                    .filter(mot => mot !== "")
                    .map(mot => mot.charAt(0))
                    .slice(0, 2)
                    .join("")
                    .toUpperCase();

            },


            // CONSULTATION
            modifier(prof) {

                this.enseignantSelectionne = prof;

                this.titreModal = "Informations de l'enseignant";

                this.modalVisible = true;

            },


            // SUPPRESSION (A CONNECTER AU PHP)
            supprimer(prof) {

                const confirmation = confirm(
                    "Voulez-vous réellement supprimer l'enseignant " +
                    prof.full_name + " ?"
                );

                if (confirmation) {

                    alert(
                        "Le traitement PHP de suppression reste à connecter."
                    );

                }

            },


            // AJOUT
            ouvrirAjout() {

                window.location.href = "utilisateur.php"

            },


            // FERMETURE DE LA MODALE
            fermerModal() {

                this.modalVisible = false;

                this.enseignantSelectionne = null;

            }

        }

    }).mount("#enseignantApp");

</script>