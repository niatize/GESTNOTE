document.addEventListener("DOMContentLoaded", () => {
    const logoutBtn = document.getElementById("logout_btn");

    if (logoutBtn) {
        logoutBtn.addEventListener("click", (event) => {
            event.preventDefault();

            const confirmLogout = window.confirm("Voulez-vous vraiment vous déconnecter ?");
            if (!confirmLogout) {
                return;
            }

            // Nettoyage éventuel des données locales côté client si utilisées
            try {
                sessionStorage.clear();
            } catch (e) {
                // Ignorer si le stockage n'est pas accessible
            }

            const targetUrl = logoutBtn.getAttribute("href") || "../logout.php";
            window.location.href = targetUrl;
        });
    }
}); 