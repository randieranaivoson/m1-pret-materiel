<?php
    if(!empty($errors)): 
?>
    <div class="alert alert-danger" role="alert">
        <p>Une ou plusieurs erreurs sont survenues lors du traitement de votre demande: </p>
        <ul>
            <?php foreach($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?= url("/prets/nouveau")?>" method="post">
    <div class="mb-3">
        <label for="emprunteur">Nom de l'emprunteur</label>
        <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($emprunteur) ?>" required>
    </div>

    <div class="mb-3">
        <label for="email">E-mail</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required>
    </div>

    <div class="mb-3">
        <label for="equipement">Équipement</label>
        <select class="form-select" id="equipement" name="equipement">
            <?php
                if ($equipements): 
                    foreach($equipements as $eq):
            ?>
                        <option value="<?= $eq['id']?>" <?php 
                            if(($eq_id && (int)$eq['id'] === $get_eq_id) || (!empty($eq_id) && (int)$eq['id'] === (int)$eq_id)) :
                                echo 'selected';
                            endif;
                        ?> ><?= e($eq['designation'])?></option>
                    <?php endforeach;?>
                <?php endif;?>
        </select>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="date_sortie">Date de sortie</label>
            <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= $date_sortie ?>" required>
        </div>
        
        <div class="col-md-6">
            <label for="date_retour">Retour prévu</label>
            <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= $date_retour ?>" required>
        </div>
    </div>
        
    <div class="mb-3">
        <label for="remarques">Remarques</label>
        <textarea id="remarques" class="form-control" name="remarques" rows="3" value="<?= $remarques ?>"></textarea>
    </div>

    <button type="submit" class="btn btn-primary mb-3 w-100">Enregistrer le prêt</button>
</form>