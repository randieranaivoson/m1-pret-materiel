<?php    
    require __DIR__ . '/inc/db.php';

    $pdo = connecter();

    $q = isset($_GET['q']) ? $_GET['q'] : null;

    if($q) {
        $stmt = $pdo->prepare("SELECT * from equipements WHERE designation=:q");
        $stmt->execute(['q' => $q]);
        $equipements = $stmt->fetchAll();
    }
    else {
        $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    }

    function getStateClass ($state) {
        $table_etat = ['Disponible' => 'table-success', 'Prêté' => 'table-warning', 'En panne' => 'table-danger'];
        return $table_etat[$state];
    }
?>

<?php 
    $page_title = "Liste Equipements";
    $active_menu = "liste";
    require __DIR__ . '/inc/header.php';
?>  
    <main class="container my-3">
        <h2>Équipements</h2>
        <div class="my-3">
            <form class="d-flex" role="search" action="liste.php" method="get">
                <input class="form-control me-2" type="search" placeholder="Rechercher par designation" aria-label="Search" name="q" value="<?= $q; ?>"/>
                <button class="btn btn-outline-primary" type="submit">Rechercher</button>
            </form>
        </div>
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
                <?php if($equipements):?>
                    <?php foreach ($equipements as $eq): ?>
                        <tr>
                            <td><?= e($eq['reference']) ?></td>
                            <td><?= e($eq['designation']) ?></td>
                            <td class="<?= getStateClass($eq['etat']); ?>"><?= e($eq['etat']) ?></td>
                            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                        <tr>
                            <td colspan="4">Aucun équipement</td>
                        </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

<?php 
    require __DIR__ . '/inc/footer.php';
?>