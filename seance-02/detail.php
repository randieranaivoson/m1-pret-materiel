<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link href="css/style.css" rel="stylesheet">
    <title>Équipements | Prêt de matériel</title>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <button class="navbar-toggler me-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarToggler"
                aria-controls="navbarToggler" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <span class="navbar-brand">Prêt de matériel</span>
            <button type="button" class="btn btn-outline-secondary order-lg-last" onclick="changerTheme()">
                <i class="bi bi-circle-half"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarToggler">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="liste.php">Équipements</a></li>
                    <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-3">
        <a href="liste.php" class="link-underline link-underline-opacity-0"> <i class="bi bi-arrow-left"></i> Retour à la liste </a>

        <section class="mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">VP-001 · Vidéoprojecteur · <span class="text-success"> Disponible </span> </h5>
                    <p class="card-text">Salle B12 · Acheté en 2023</p>
                    <a href="formulaire.php" class="btn btn-primary">Emprunter</a>
                </div>
            </div>
        </section>
        <section class="mb-4">
            <h3>Historique des prêts </h3>
            <ul>
                <li> Rakoto · 12/11 <i class="bi bi-arrow-right"></i> 14/11 </li>
                <li> Rasoa  · 03/11 <i class="bi bi-arrow-right"></i> 05/11 </li>
            </ul>
        </section>
    </main>
    
    <footer>
        <div class=" text-center text-secondary ">
            <p>© 2026 ITUniversity</p>
        </div>
    </footer>

    <script src=" https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const theme = localStorage.getItem("theme") || "light";
        document.documentElement.setAttribute("data-bs-theme", theme);
        const changerTheme = () => {
            let newTheme = "light";
            const stored = localStorage.getItem('theme')
            if (stored == "light") {
                newTheme = "dark"
            }
            localStorage.setItem('theme', newTheme)
            document.documentElement.setAttribute('data-bs-theme', newTheme)
        }
    </script>
</body>

</html>