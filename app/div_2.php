<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/content_2.css">
    <script src="js/div_2.js" defer></script>
</head>
<body>
    <div class="content_2" id="content_2" style="position: relative;"><br>
    <span class="back" id="back"><a href=""><svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8333333333333333" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left-icon lucide-arrow-left"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg></a></span>
    <div class="profile" align="center">
        <div class="user_log" align="center" style="background-color: transparent;"><img src="<?php echo htmlspecialchars("../".$profil) ?>" name="logo_profile" class="logo_profile" alt=""><br>
            <span style="border: none;background-color: transparent;font-size: 40px;"><?php echo htmlspecialchars($user_name)?></span>
        </div>
    </div>
    <div class="theme">
        <ul style="background-color: transparent;">
            <li id="moon" style="cursor: pointer;" class="thème">Thème sombre</li>
            <li id="sun" class="thème">thème clair</li>
        </ul>
    </div>
    <div class="logout_zone" align="center">
        <a href="../connexion.php" class="logout_action" id="logout_btn" role="button">Se déconnecter
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" style="background-color: transparent; color: red !important;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-square-arrow-left-exit preview-icon"><path d="M13 12H3"/><path d="M3 17.67V19a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v1.33"/><path d="m7 8-4 4 4 4"/></svg>
        </a>
    </div><br><br>
</div>
</body>
</html>