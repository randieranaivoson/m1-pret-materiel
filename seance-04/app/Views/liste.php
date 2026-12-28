<div class="my-3">
    <form class="d-flex" role="search" action="<?= url('/equipements')?>" method="get">
        <input class="form-control me-2" type="search" placeholder="Rechercher par designation" aria-label="Search" name="q" value="<?= e($q); ?>"/>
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
                    <td class="table-<?= classe_etat($eq['etat']); ?>"><?= e($eq['etat']) ?></td>
                <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/'.$eq['id'])) ?>">Voir</a></td>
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