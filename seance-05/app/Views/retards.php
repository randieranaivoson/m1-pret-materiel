<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Emprunteur</th>
                <th>Email</th>
                <th>Equipement</th>
                <th>Date de sortie </th>
                <th>Date de retour prévue</th>
            </tr>
        </thead>
        <tbody>
        <?php if($prets):?>
            <?php foreach ($prets as $pret): ?>
                <tr>
                    <td><?= e($pret['emprunteur']) ?></td>
                    <td><?= e($pret['email']) ?></td>
                    <td><?= e($pret['eq']) ?></td>
                    <td><?= e($pret['date_sortie']) ?></td>
                    <td><?= e($pret['date_retour_prevue']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">Aucun prêt en retard</td>
                </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>