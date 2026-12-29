<?php 
    $active_menu = isset($active_menu) ? $active_menu_menu : null;
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <title><?= e($titre); ?></title>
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
                    <li class="nav-item"><a class="nav-link <?= menu_classe_active('/')?>" href="<?= url('/') ?>">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link <?= menu_classe_active('/equipements')?>" href="<?= url('/equipements') ?>">Équipements</a></li>
                    <li class="nav-item"><a class="nav-link <?= menu_classe_active('/prets/nouveau')?>" href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a></li>
                    <li class="nav-item"><a class="nav-link <?= menu_classe_active('/prets/retards')?>" href="<?= url('/prets/retards') ?>">Prêts en retard</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container my-3">
        <h2><?= e($titre); ?></h2>
        <?= $contenu; ?>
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