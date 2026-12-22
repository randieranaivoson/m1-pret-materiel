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
                    <li class="nav-item"><a class="nav-link active" href="liste.php">Équipements</a></li>
                    <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
                </ul>
            </div>
        </div>
    </nav>
    
    <main class="container my-3">
        <h2>Équipements</h2>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Désignation</th>
                        <th>État</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>VP-001</td>
                        <td>Vidéoprojecteur</td>
                        <td class="table-success">Disponible</td>
                        <td><a href="detail.html" role="button" class="btn btn-outline-primary btn-sm">Voir</a></td>
                    </tr>
                    <tr>
                        <td>ON-001</td>
                        <td>Onduleur</td>
                        <td class="table-success">Disponible</td>
                        <td><a href="detail.html" role="button" class="btn btn-outline-primary btn-sm"">Voir</a></td>
                            </tr>
                            <tr>
                                <td>MN-001</td>
                                <td>Moniteur</td>
                                <td class=" table-warning">Pr&ecirc;t&eacute;</td>
                        <td><a href="detail.html" role="button" class="btn btn-outline-primary btn-sm"">Voir</a></td>
                            </tr>
                            <tr>
                                <td>IP-001</td>
                                <td>Imprimante</td>
                                <td class=" table-danger">En panne</td>
                        <td><a href="detail.html" role="button" class="btn btn-outline-primary btn-sm"">Voir</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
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
            if(stored == "light") {
                newTheme = "dark"
            }
            localStorage.setItem('theme', newTheme)
            document.documentElement.setAttribute('data-bs-theme', newTheme)
        }
    </script>
</body>

</html>