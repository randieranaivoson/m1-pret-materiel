<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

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
                    <li class="nav-item"><a class="nav-link active" href="formulaire.php">Nouveau prêt</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-3">
        <h2>Nouveau prêt</h2>
        <form action="#" method="post">
            <div class="mb-3">
                <label for="emprunteur">Nom de l'emprunteur</label>
                <input type="text" class="form-control" id="emprunteur" name="emprunteur" required>
            </div>
        
            <div class="mb-3">
                <label for="email">E-mail</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>

            <div class="mb-3">
                <label for="equipement">Équipement</label>
                <select class="form-select" id="equipement" name="equipement">
                    <option value="VP-001">Vidéoprojecteur</option>
                    <option value="ON-001">Onduleur</option>
                    <option value="MN-001">Moniteur</option>
                    <option value="IP-001">Imprimante</option>
                </select>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="date_sortie">Date de sortie</label>
                    <input type="date" class="form-control" id="date_sortie" name="date_sortie" required>
                </div>
                
                <div class="col-md-6">
                    <label for="date_retour">Retour prévu</label>
                    <input type="date" class="form-control" id="date_retour" name="date_retour" required>
                </div>
            </div>
                
            <div class="mb-3">
                <label for="remarques">Remarques</label>
                <textarea id="remarques" class="form-control" name="remarques" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary mb-3 w-100">Enregistrer le prêt</button>
        </form>
    </main>

    <footer>
        <div class="text-center text-secondary ">
            <p>© 2026 ITUniversity</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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