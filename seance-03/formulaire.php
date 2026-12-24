<?php     
    require __DIR__ . '/inc/db.php';

    $pdo = connecter();

    $get_eq_id = isset($_GET['equipement']) ? (int) $_GET['equipement'] : null;
    $errors = [];

    $emprunteur = '';
    $email = '';
    $eq_id = $get_eq_id;
    $date_sortie = '';
    $date_retour = '';
    $remarques = '';

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $emprunteur = isset($_POST['emprunteur']) ? trim($_POST['emprunteur']) : null;
        $email = isset($_POST['email']) ? trim($_POST['email']) : null;
        $eq_id = isset($_POST['equipement']) ? trim($_POST['equipement']) : null;
        $date_sortie = isset($_POST['date_sortie']) ? trim($_POST['date_sortie']) : null;
        $date_retour = isset($_POST['date_retour']) ? trim($_POST['date_retour']) : null;
        $remarques = isset($_POST['remarques']) ? trim($_POST['remarques']) : null;

        $err = validateData($pdo, $emprunteur, $email, $eq_id, $date_sortie, $date_retour);
        $errors = $err;
        if(empty($err)){
            $submit = submitPret($pdo, $emprunteur, $email, $eq_id, $date_sortie, $date_retour, $remarques);
            if(!$submit){
                $errors[] = "L'insertion du prêt a echoué;";
            } else {
                header('Location: detail.php?id='.$eq_id);
            }
        } 
    }

    function insertPret($pdo, $emprunteur, $email, $eq_id, $date_sortie, $date_retour, $remarques) {
        $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) 
        VALUES(
            :equipement_id,
            :emprunteur,
            :email,
            :date_sortie,
            :date_retour_prevue,
            :remarques
        )');

        $stmt->execute(['equipement_id' => $eq_id, 'emprunteur' => $emprunteur, 'email' => $email, 'date_sortie' => $date_sortie, 'date_retour_prevue' => $date_retour, 'remarques' => $remarques]);
    }

    function changeEqState($pdo, $eq_id) {
        $stmt = $pdo->prepare("UPDATE equipements SET etat='Prêté' WHERE id=:eq_id");
        $stmt->execute(['eq_id'=>$eq_id]);
    }

    function submitPret($pdo, $emprunteur, $email, $eq_id, $date_sortie, $date_retour, $remarques) {
        try {
            $pdo->beginTransaction();

            $new_id = insertPret($pdo, $emprunteur, $email, $eq_id, $date_sortie, $date_retour, $remarques);

            changeEqState($pdo, $eq_id);

            $pdo->commit();

            return true;
        } catch (PDOException $e) {
            $pdo->rollback();
            return false;
        }
    }

    function getEqAvailable($pdo) {
        $sql = $pdo->query("SELECT * from equipements WHERE etat='Disponible'");
        $results = $sql->fetchAll();
        return $results;
    }

    function checkEqAvailable($pdo, $eq_id) {
        $stmt = $pdo->prepare("SELECT id from equipements WHERE id=:eq_id AND etat='Disponible'");
        $stmt->execute(['eq_id'=> $eq_id]);
        $result = $stmt->fetchColumn();
        return !empty($result);
    }

    function validateData($pdo, $emprunteur, $email, $eq_id, $date_sortie, $date_retour) {
        $errors = [];
        if($emprunteur === null || empty($emprunteur)){
            $errors[] = "Le nom est vide";
        } 
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $errors[] = "L'email ".$email." est invalide";
        }
        if(!checkEqAvailable($pdo, $eq_id)){
            $errors[] = "L'equipement n'est pas disponible";
        }
        if(empty($date_sortie)){
            $errors[] = "Date de sortie manquante";
        }
        if(empty($date_retour)){
            $errors[] = "Date de retour prévue manquante";
        }
        if(!empty($date_retour) && !empty($date_sortie) && $date_retour < $date_sortie){
            $errors[] = "La date de retour prévue ne peut pas etre antérieure à la date de sortie";
        }
        return $errors;
    }
?>

<?php 
    $page_title = "Nouveau prêt";
    $active_menu = "formulaire";
    require __DIR__ . '/inc/header.php';
?>
    <main class="container my-3">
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
        <h2>Nouveau prêt</h2>
        <form action="formulaire.php" method="post">
            <div class="mb-3">
                <label for="emprunteur">Nom de l'emprunteur</label>
                <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= $emprunteur ?>" required>
            </div>
        
            <div class="mb-3">
                <label for="email">E-mail</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= $email ?>" required>
            </div>

            <div class="mb-3">
                <label for="equipement">Équipement</label>
                <select class="form-select" id="equipement" name="equipement">
                    <?php
                        $equipements = getEqAvailable($pdo);
                        if ($equipements): 
                            foreach($equipements as $eq):
                    ?>
                                <option value="<?= $eq['id']?>" <?php 
                                    if(($get_eq_id && (int)$eq['id'] === $get_eq_id) || (!empty($eq_id) && (int)$eq['id'] === (int)$eq_id)) :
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
    </main>

<?php 
    require __DIR__ . '/inc/footer.php';
?>