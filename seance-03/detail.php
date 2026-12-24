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

<?php 
    $page_title = "Détail Equipement";
    require __DIR__ . '/inc/header.php';
?>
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

<?php 
    require __DIR__ . '/inc/footer.php';
?>