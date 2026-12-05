<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tableau</title>
</head>
<body>
    <?php
        $tableau = [
            "nom"=>"Teukeu",
            "Prenom"=>"leuck",
            "Age"=>18,
            "Ecole"=>"Cefti"
        ];
        foreach($tableau as $tb){
            echo $tb.'<br>';
        }
        echo '<pre>';
    ?>
</body>
</html>