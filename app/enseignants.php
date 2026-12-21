
<?php 
    include_once("../data_base.php");

    $nbr_enseignants = null;
    $matière = [];
    $string = null;
    $nbr_matière = null;
    $matière_tri = null;
    $classes_tri = null;
    $nbr_classes = null;
    try {
    $sql = $pdo->query('SELECT * FROM user WHERE statut = "Professeur"');
    $enseignants = $sql->fetchAll(PDO::FETCH_ASSOC);
    $nbr_enseignants = count($enseignants);


//pour le compte de toutes les matières présentes
    // 1. on concatène toutes les chaînes de matières
    $string = "";
    foreach ($enseignants as $prof) {
        $string .= "," . $prof["matieres"];
    }

    // 2. on coupe sur "," et sur "+" et on nettoie
    $matieres = preg_split('/\s*,\s*|\s*\+\s*/', $string);
    $matieres = array_map('trim', $matieres);
    $matieres = array_filter($matieres); // enlève les vides

    // 3. on garde une seule fois chaque matière
    $matiere_tri = array_values(array_unique($matieres));
    sort($matiere_tri); // optionnel : pour trier par ordre alphabétique
    
    // 4. On détermine ensuite le nombre de matière dans le tableau de matière
    foreach ($matiere_tri as $mat) {
        $nbr_matière++;
    }


// . On récupère le nombre totale d'heures de matière
    $heure_total = null;
    foreach ($enseignants as $prof) {
        $heure_total = $prof["durée_total"] + $heure_total;
    }


// . On détermine le nombres totale de classes couverte

    // 1. On concatène toutes les classes présentes
    $string = "";
    foreach ($enseignants as $prof) {
        $string .= "," . $prof["classes"];
    }
    // 2. on coupe sur "," et sur "+" et on nettoie
    $classes = preg_split('/\s*,\s*|\s*\+\s*/', $string);
    $classes = array_map('trim', $classes);
    $classes = array_filter($classes); // enlève les vides

    // 3. on garde une seule fois chaque matière
    $classes_tri = array_values(array_unique($classes));
    sort($classes_tri); // optionnel : pour trier par ordre alphabétique
    // 4. On compte le nombre de classe couverte par tout les enseignant 
    foreach ($classes_tri as $classe) {
        $nbr_classes++;
    }
// On séléctionne l'id de l'établissement du concerné
$sql = $pdo->prepare("SELECT etablissement_id FROM user WHERE user.full_name = :nom");
$sql->execute(["nom" => $_SESSION['user_name']]);
$id_chool = $sql->fetchColumn(PDO::FETCH_ASSOC);
// . On sélectionne ne nombre totle de classe couverte par l'établissement 
    $sql = $pdo->query("SELECT id_classes FROM etablissement WHERE etablissement_id = $id_chool");
    echo "<pre>";
    var_dump($heure_total, $nbr_classes);
    echo "</pre>";

} catch (PDOException $th) {
    die("ERREUR " . $th->getMessage());
}
?>
<link rel="stylesheet" href="css/enseignats.css">
<div class="main">
    <div class="cont" style="position: relative;">
        <p>Total Enseignants</p>
        <p class="white"><?php echo '<span style="color: goldenrod">'.htmlspecialchars($nbr_enseignants).'</span>' ?></p>
        <p>Actif ce trimestre</p>
    </div>
    <div class="cont">
        <p>Matière Couvertes</p>
        <p class="white"><?php echo '<span style="color: goldenrod">'.htmlspecialchars($nbr_matière).'</span>' ?> matières</p>
       <p> Tronc commun et spécialité</p>
    </div>
    <div class="cont">
        <p>Heures assignées</p>
        <p class="white"><?php echo '<span style="color: goldenrod">'.htmlspecialchars($heure_total).'</span>' ?> h / sem</p>
        <p>Volume horaire global</p>
    </div>
    <div class="cont">
        <p>Classes couvertes</p>
        <p class="white"><?php echo '<span style="color: goldenrod">'. htmlspecialchars($nbr_classes).'</span>'; ?> / 26 classes</p>
        <p>100% couverte</p>
    </div>
</div>