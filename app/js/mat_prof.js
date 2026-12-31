/* =====================================================
   GESTNOTE — AFFECTATION DES CLASSES ET MATIÈRES
===================================================== */

document.addEventListener('DOMContentLoaded', () => {

    const tbody = document.getElementById('tbody');
    const panneauMatieres = document.getElementById('select_div_matiere');
    const recherche = document.getElementById('search_button_matiere');
    const boutonRecherche = document.getElementById('search_submit_matiere');
    const boutonValider = document.getElementById('accept_matiere');
    const boutonRetourMatiere = document.getElementById('retour_matiere');
    const listeMatieres = document.getElementById('liste_matieres');
    const datalistMatieres = document.getElementById('matieres_options');
    const formulaire = document.querySelector('.container form');

    let champMatiereActif = null;
    let compteurClasse = 1;

    if (!tbody || !panneauMatieres || !listeMatieres) {
        return;
    }

    /* =====================================================
       NORMALISATION DES TEXTES
    ===================================================== */

    const normaliser = (texte) => (texte || '')
        .toString()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .trim();


    /* =====================================================
       ACTUALISATION DU COMPTEUR DES CLASSES
    ===================================================== */

    function actualiserCompteur() {

        const champs = tbody.querySelectorAll('input[name="classe[]"]');

        let maximum = 0;

        champs.forEach((champ) => {

            const match = champ.id.match(/classe_(\d+)/);

            if (match) {
                maximum = Math.max(maximum, Number(match[1]));
            }

        });

        compteurClasse = maximum + 1;
    }


    /* =====================================================
       RÉINITIALISATION DE LA SÉLECTION DES MATIÈRES
    ===================================================== */

    function reinitialiserSelection() {

        listeMatieres.querySelectorAll('.matiere_check').forEach((caseMatiere) => {

            caseMatiere.checked = false;

            caseMatiere.closest('section')
                ?.classList.remove('matiere-selectionnee');

        });

        listeMatieres.querySelectorAll('section').forEach((carte) => {

            carte.classList.remove('matiere-trouvee');

            carte.hidden = false;

        });

    }


    /* =====================================================
       FERMETURE DU PANNEAU DES MATIÈRES
    ===================================================== */

    function fermerPanneau() {

        panneauMatieres.classList.remove('block');

        panneauMatieres.style.display = 'none';

        if (recherche) {
            recherche.value = '';
        }

        reinitialiserSelection();

        champMatiereActif = null;
    }


    /* =====================================================
       OUVERTURE DU PANNEAU DES MATIÈRES
    ===================================================== */

    function ouvrirPanneau(champ) {

        champMatiereActif = champ;

        reinitialiserSelection();

        if (recherche) {
            recherche.value = '';
        }

        panneauMatieres.classList.add('block');

        panneauMatieres.style.display = 'block';

        panneauMatieres.scrollIntoView({
            behavior: 'smooth',
            block: 'nearest'
        });

        recherche?.focus();
    }


    /* =====================================================
       AJOUT D'UNE NOUVELLE LIGNE CLASSE / MATIÈRE
    ===================================================== */

    function ajouterLigneClasse() {

        const numero = compteurClasse++;

        const ligne = document.createElement('tr');

        ligne.innerHTML = `
            <td>
                <label for="classe_${numero}">Classe:</label>

                <input
                    type="search"
                    name="classe[]"
                    id="classe_${numero}"
                    placeholder="Entrer la classe"
                    list="classes_list"
                    required
                >
            </td>

            <td>
                <label for="matiere_${numero}">Matières:</label>

                <div class="champ-matiere-wrapper">

                    <input
                        type="search"
                        name="matiere[]"
                        id="matiere_${numero}"
                        placeholder="Choisir les matières"
                        class="matiere"
                        readonly
                        required
                    >

                    <button
                        type="button"
                        class="btn-supprimer-ligne"
                        aria-label="Supprimer cette ligne"
                        title="Supprimer cette ligne"
                    >
                        &times;
                    </button>

                </div>
            </td>
        `;

        tbody.appendChild(ligne);
    }


    // Fonction appelée par le bouton Ajouter déjà présent dans le HTML.
    window.create_classe = ajouterLigneClasse;


    /* =====================================================
       AJOUT DU BOUTON DE SUPPRESSION À LA PREMIÈRE LIGNE
    ===================================================== */

    const premiereLigne = tbody.querySelector('tr');

    if (premiereLigne) {

        const premierChamp = premiereLigne.querySelector(
            'input[name="matiere[]"]'
        );

        if (
            premierChamp &&
            !premierChamp.parentElement.classList.contains(
                'champ-matiere-wrapper'
            )
        ) {

            const wrapper = document.createElement('div');

            wrapper.className = 'champ-matiere-wrapper';

            premierChamp.parentNode.insertBefore(
                wrapper,
                premierChamp
            );

            wrapper.appendChild(premierChamp);

            const supprimer = document.createElement('button');

            supprimer.type = 'button';

            supprimer.className = 'btn-supprimer-ligne';

            supprimer.setAttribute(
                'aria-label',
                'Supprimer cette ligne'
            );

            supprimer.title = 'Supprimer cette ligne';

            supprimer.innerHTML = '&times;';

            wrapper.appendChild(supprimer);
        }
    }

    actualiserCompteur();


    /* =====================================================
       GESTION DES CLICS DANS LE TABLEAU
    ===================================================== */

    tbody.addEventListener('click', (event) => {

        // Ouverture du sélecteur de matières.
        const champ = event.target.closest(
            'input[name="matiere[]"]'
        );

        if (champ) {
            ouvrirPanneau(champ);
        }


        // Suppression d'une ligne.
        const supprimer = event.target.closest(
            '.btn-supprimer-ligne'
        );

        if (supprimer) {

            const ligne = supprimer.closest('tr');

            if (ligne) {

                if (
                    champMatiereActif &&
                    ligne.contains(champMatiereActif)
                ) {
                    fermerPanneau();
                }

                // Conserver au moins une ligne.
                if (tbody.querySelectorAll('tr').length > 1) {
                    ligne.remove();
                }
            }

            actualiserCompteur();
        }

    });


    /* =====================================================
       BOUTON RETOUR DU SÉLECTEUR DE MATIÈRES

       Ferme le panneau sans attribuer de matière.
    ===================================================== */

    boutonRetourMatiere?.addEventListener(
        'click',
        fermerPanneau
    );


    /* =====================================================
       RECHERCHE D'UNE CARTE MATIÈRE
    ===================================================== */

    function trouverCarte(terme) {

        const rechercheNormalisee = normaliser(terme);

        if (!rechercheNormalisee) {
            return null;
        }

        const cartes = [
            ...listeMatieres.querySelectorAll('section')
        ];

        let carte = cartes.find((element) => {

            return (
                normaliser(element.id) === rechercheNormalisee ||

                normaliser(
                    element.querySelector('input')?.value
                ) === rechercheNormalisee ||

                normaliser(
                    element.querySelector('label')?.textContent
                ) === rechercheNormalisee
            );

        });


        // Recherche également dans la datalist si elle existe.
        if (!carte && datalistMatieres) {

            const option = [
                ...datalistMatieres.options
            ].find((element) => {

                return (
                    normaliser(element.value) === rechercheNormalisee ||

                    normaliser(
                        element.textContent || element.label
                    ) === rechercheNormalisee
                );

            });

            if (option) {

                const libelle = normaliser(
                    option.textContent || option.label
                );

                carte = cartes.find((element) => {

                    return (
                        normaliser(
                            element.querySelector('label')?.textContent
                        ) === libelle ||

                        normaliser(
                            element.querySelector('input')?.value
                        ) === libelle
                    );

                });

            }
        }


        // Recherche approximative si aucune correspondance exacte.
        return carte || cartes.find((element) => {

            return normaliser(
                element.querySelector('label')?.textContent
            ).includes(rechercheNormalisee);

        }) || null;

    }


    /* =====================================================
       FILTRAGE DES MATIÈRES
    ===================================================== */

    function filtrerMatieres() {

        const terme = normaliser(recherche?.value);

        const cartes = [
            ...listeMatieres.querySelectorAll('section')
        ];

        cartes.forEach((carte) => {

            const libelle = normaliser(
                carte.querySelector('label')?.textContent
            );

            const identifiant = normaliser(carte.id);

            const correspond = (
                !terme ||
                libelle.includes(terme) ||
                identifiant.includes(terme)
            );

            carte.hidden = !correspond;

            carte.classList.toggle(
                'matiere-trouvee',
                Boolean(terme && correspond)
            );

        });


        // Mettre en évidence la matière trouvée.
        if (terme) {

            const carte = trouverCarte(terme);

            if (carte) {

                carte.hidden = false;

                carte.classList.add('matiere-trouvee');

                carte.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });

            }
        }

    }


    /* =====================================================
       ÉVÉNEMENTS DE RECHERCHE
    ===================================================== */

    boutonRecherche?.addEventListener(
        'click',
        filtrerMatieres
    );

    recherche?.addEventListener(
        'input',
        filtrerMatieres
    );

    recherche?.addEventListener('keydown', (event) => {

        if (event.key === 'Enter') {

            event.preventDefault();

            filtrerMatieres();
        }

    });


    /* =====================================================
       SÉLECTION / DÉSÉLECTION DES CARTES MATIÈRES
    ===================================================== */

    listeMatieres.addEventListener('click', (event) => {

        const carte = event.target.closest('section');

        if (!carte || !listeMatieres.contains(carte)) {
            return;
        }

        // Ne pas inverser une sélection si l'utilisateur clique
        // directement sur la case ou sur son label.
        if (
            event.target.matches('input[type="checkbox"], label')
        ) {
            return;
        }

        const caseMatiere = carte.querySelector(
            '.matiere_check'
        );

        if (caseMatiere) {

            caseMatiere.checked = !caseMatiere.checked;

            caseMatiere.dispatchEvent(
                new Event('change', {
                    bubbles: true
                })
            );

        }

    });


    /* =====================================================
       MISE À JOUR VISUELLE DES MATIÈRES SÉLECTIONNÉES
    ===================================================== */

    listeMatieres.addEventListener('change', (event) => {

        if (!event.target.matches('.matiere_check')) {
            return;
        }

        event.target.closest('section')
            ?.classList.toggle(
                'matiere-selectionnee',
                event.target.checked
            );

    });


    /* =====================================================
       VALIDATION ET ATTRIBUTION DES MATIÈRES
    ===================================================== */

    boutonValider?.addEventListener('click', () => {

        if (
            !champMatiereActif ||
            !champMatiereActif.isConnected
        ) {

            fermerPanneau();

            return;
        }


        // Récupération des matières cochées.
        const selection = [
            ...listeMatieres.querySelectorAll(
                '.matiere_check:checked'
            )
        ]
            .map((caseMatiere) => caseMatiere.value.trim())
            .filter(Boolean);


        // Vérifier qu'au moins une matière est sélectionnée.
        if (selection.length === 0) {

            alert(
                'Veuillez sélectionner au moins une matière.'
            );

            return;
        }


        // Affecter les matières au champ actif.
        champMatiereActif.value = selection.join(' + ');

        fermerPanneau();

    });


    /* =====================================================
       BOUTON RETOUR DE LA PAGE
    ===================================================== */

    document.getElementById('retour')?.addEventListener(
        'click',
        () => {

            window.location.href = 'acceuil_app.php';

        }
    );


    /* =====================================================
       VÉRIFICATION DU FORMULAIRE AVANT ENVOI
    ===================================================== */

    formulaire?.addEventListener('submit', (event) => {

        const lignes = [
            ...tbody.querySelectorAll('tr')
        ];

        const classes = lignes.map((ligne) => {

            return ligne.querySelector(
                'input[name="classe[]"]'
            )?.value.trim() || '';

        });

        const matieres = lignes.map((ligne) => {

            return ligne.querySelector(
                'input[name="matiere[]"]'
            )?.value.trim() || '';

        });


        // Vérifier que chaque ligne contient une classe et des matières.
        if (
            classes.some((valeur) => !valeur) ||
            matieres.some((valeur) => !valeur)
        ) {

            event.preventDefault();

            alert(
                'Veuillez renseigner une classe et sélectionner ses matières pour chaque ligne.'
            );

            return;
        }


        // Empêcher l'ajout d'une même classe plusieurs fois.
        const classesNormalisees = classes.map(normaliser);

        if (
            new Set(classesNormalisees).size !==
            classesNormalisees.length
        ) {

            event.preventDefault();

            alert(
                'Une même classe ne peut pas être ajoutée plusieurs fois.'
            );

        }

    });

});