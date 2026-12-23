<?php 
    $page_title = "Accueil";
    $active_menu = "home";
    require __DIR__ . '/inc/header.php';
    require __DIR__ . '/inc/db.php';

    $pdo = connecter();

    function getNbEqParEtat($pdo) {
        $res = $pdo->query("SELECT temp.column1 as etat, COUNT(id) as nb from equipements e RIGHT JOIN(VALUES('Disponible'), ('En panne'), ('Prêté')) AS temp ON temp.column1=e.etat GROUP BY temp.column1")->fetchAll();
        return $res;
    }

    $data = getNbEqParEtat($pdo);
?>
    <main class="container my-3">
        <?php
            if($data):     
        ?>
            <h2>Nombre d'équipements pour chaque état : </h2>
            <ul>
                <?php
                    foreach($data as $d): 
                ?>
                    <li><?= e($d['etat'])?> : <?= e($d['nb'])?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </main>
<?php 
    require __DIR__ . '/inc/footer.php';
?>