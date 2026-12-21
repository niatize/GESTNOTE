document.addEventListener("DOMContentLoaded", () => {
    // Gestion du thème (clair / sombre)
    const couleur = localStorage.getItem("color");
    const moon = document.getElementById("moon");
    const sun = document.getElementById("sun");
    const body = document.body;

    if (couleur === "black") {
        body.classList.add("black");
    }

    if (moon && sun) {
        if (couleur === "white") {
            sun.style.display = "none";
            moon.style.display = "block";
        } else {
            sun.style.display = "block";
            moon.style.display = "none";
        }

        sun.addEventListener("click", () => {
            sun.style.display = "none";
            moon.style.display = "block";
            localStorage.setItem("color", "white");
        });

        moon.addEventListener("click", () => {
            sun.style.display = "block";
            moon.style.display = "none";
            localStorage.setItem("color", "black");
        });
    }

    const themes = document.querySelectorAll(".thème");
    themes.forEach((item) => {
        item.addEventListener("click", () => {
            body.classList.toggle("black");
        });
    });

    // Gestion de l'affichage du profil et du symbole du nom d'utilisateur
    const userProfile = document.getElementById("user_profile");
    const content1 = document.getElementById("content_1");
    const content2 = document.getElementById("content_2");
    const sub = document.getElementById("sub");
    const auther = document.getElementById("auther");
    const burger1 = document.getElementById("burger_1");
    const burger2 = document.getElementById("burger_2");
    const burger3 = document.getElementById("burger_3");

    function setSubSymbol(isOpen) {
        if (sub) {
            sub.textContent = isOpen ? "︿" : "﹀";
        }
    }

    if (userProfile) {
        userProfile.addEventListener("click", (e) => {
            e.stopPropagation();

            const isProfileOpen = content2 && content2.style.display === "block";

            if (content1 && content2) {
                if (isProfileOpen) {
                    content2.style.display = "none";
                    content1.style.display = "";
                    setSubSymbol(false);
                } else {
                    content1.style.display = "none";
                    content2.style.display = "block";
                    setSubSymbol(true);
                }
            } else if (sub) {
                setSubSymbol(sub.textContent.trim() === "﹀");
            }

            if (auther && e.target !== auther) {
                auther.classList.remove("flex");
                if (burger1) burger1.classList.remove("burger_1");
                if (burger2) burger2.classList.remove("burger_2");
                if (burger3) burger3.classList.remove("burger_3");
            }
        });
    }

    // Bouton retour depuis la vue profil
    const back = document.getElementById("back");
    if (back) {
        back.addEventListener("click", (e) => {
            e.preventDefault();
            if (content1) content1.style.display = "";
            if (content2) content2.style.display = "none";
            setSubSymbol(false);
        });
    }

    // Menu burger responsive
    const menuBurger = document.getElementById("menue_burger");
    if (menuBurger) {
        menuBurger.addEventListener("click", (e) => {
            e.stopPropagation();
            if (burger1) burger1.classList.toggle("burger_1");
            if (burger2) burger2.classList.toggle("burger_2");
            if (burger3) burger3.classList.toggle("burger_3");
            setTimeout(() => {
                if (auther) auther.classList.toggle("flex");
            }, 100);
        });
    }

    // Fermeture du tiroir au clic en dehors
    body.addEventListener("click", (e) => {
        if (
            auther &&
            auther.classList.contains("flex") &&
            !auther.contains(e.target) &&
            (!menuBurger || !menuBurger.contains(e.target))
        ) {
            e.stopPropagation();
            auther.classList.remove("flex");
            if (burger1) burger1.classList.remove("burger_1");
            if (burger2) burger2.classList.remove("burger_2");
            if (burger3) burger3.classList.remove("burger_3");
        }
    });
});