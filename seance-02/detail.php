<?php 
    require __DIR__ . '/inc/db.php';

    $id = isset($_GET['id']) ? (int) $_GET['id'] : null;

    $pdo = connecter();
    $notFound = false;
    
    function getEqById($pdo, $id) {
        $stmt = $pdo->prepare('SELECT * from equipements WHERE id=:id');
        $stmt->execute(['id'=> $id]);
        $result = $stmt->fetch();
        return $result;
    }

    function getStateClass ($state) {
        $etats = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'];
        return $etats[$state];
    }

    function getHistorique($pdo, $id) {
        $stmt = $pdo->prepare('SELECT * from prets WHERE equipement_id=:id ORDER BY date_sortie DESC');
        $stmt->execute(['id' => $id]);
        $results = $stmt->fetchAll();
        return $results;
    }

    $equipement = getEqById($pdo, $id);

    if(empty($id) || empty($equipement)) {
        http_response_code(404);
        $notFound = true;
    }
    
    if(!$notFound) {
        $historiques = getHistorique($pdo, $id);
    }
?>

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
        <div class="mb-4"><a href="liste.php" class="link-underline link-underline-opacity-0"> <i class="bi bi-arrow-left"></i> Retour à la liste </a></div>
        <?php
            if($notFound): 
        ?>
            <div class="alert alert-warning" role="alert">
                <p class="text-center">Equipement introuvable, l'identifiant est invalide ou n'existe pas.</p>
            </div>
        <?php else: ?>
            <section class="mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?= e($equipement['reference'])?> · <?= e($equipement['designation'])?></h5>
                        <p>Etat : <span class="text-<?= getStateClass($equipement['etat'])?>"> <?= e($equipement['etat'])?> </span></p>
                        <?php
                            if($equipement['etat']=='Disponible'): 
                        ?>
                            <a href="formulaire.php?equipement=<?= $equipement['id']; ?>" class="btn btn-primary">Emprunter</a>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
            <section class="mb-4">
                <h3>Historique des prêts </h3>
                <?php
                    if(!empty($historiques)): 
                ?>
                    <ul>
                        <?php
                            foreach($historiques as $h): 
                        ?>
                            <li> 
                                <?= e($h['emprunteur']) ?> · <?= e($h['date_sortie']) ?> <i class="bi bi-arrow-right"></i> <?= e($h['date_retour_prevue']) ?> · <?php
                                    if(!empty($h['date_retour_effective'])): 
                                ?>Date retour effective : <?= e($h['date_retour_effective'])?><?php endif; ?>
                            </li>
                        <?php endforeach;?>
                    </ul>
                    <?php else: ?>
                        <p>Aucun historique disponible</p> 
                <?php endif;?>
            </section>
        <?php endif; ?>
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