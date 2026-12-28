
<div class="mb-4"><a href="<?= e(url("/equipements")); ?>" class="link-underline link-underline-opacity-0"> <i class="bi bi-arrow-left"></i> Retour à la liste </a></div>
<section class="mb-4">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title"><?= e($equipement['reference'])?> · <?= e($equipement['designation'])?></h5>
            <p>Etat : <span class="text-<?= classe_etat($equipement['etat'])?>"> <?= e($equipement['etat'])?> </span></p>
            <?php
                if($equipement['etat']=='Disponible'): 
            ?>
                <a href="<?= e(url('/prets/nouveau') . '?equipement=' . $equipement['id']) ?>" class="btn btn-primary">Emprunter</a>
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
                <li class="mb-2">
                    <?= e($h['emprunteur']) ?> · <?= e($h['date_sortie']) ?>
                    <i class="bi bi-arrow-right"></i> <?= e($h['date_retour_prevue']) ?>

                    <?php if (!empty($h['date_retour_effective'])): ?>
                        · Date retour effective : <?= e($h['date_retour_effective']) ?> 
                    <?php else: ?>
                        <form action="<?= e(url('/prets/' . $h['id'] . '/retour')) ?>" method="post" class="d-inline">
                            <button type="submit" class="btn btn-sm btn-warning">Enregistrer le retour</button>
                        </form>
                    <?php endif; ?>
                </li>
            <?php endforeach;?>
        </ul>
        <?php else: ?>
            <p>Aucun historique disponible</p> 
    <?php endif;?>
</section>