<?php
require_once 'class/Message.php';
$error = null ;
// verifier si le formulaire est valide
if (isset($_POST['username'], $_POST['message'])) {
    // le ttraitement du formulaire
    $message = new Message($_POST['username'], $_POST['message']);
    if ($message->isValid()) {
        // Ici tu pourras enregistrer le message (fichier, BDD, etc.)
    } else {
        $error = $message->getErrors();
    }
}

$title = "Livre d'or";
require 'elements/header.php';
?>


    <div class="container mt-5">
        <h1>Livre d'or</h1>
        <?php if(!empty($error)) : ?>
            <div class="alert alert-danger">
                Formulaire Invalid
            </div>
        <?php endif; ?>
        <form action="" method="post">
            <div class="form-group">
                <input type="text" name="username" placeholder="Votre pseudo" class="form-control <?= isset($error['username']) ? 'is-invalid' : '' ?>">
                <?php if(isset($error['username'])) : ?>
                    <div class="invalid-feeback">
                        <?= $error['username'] ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <textarea name="message" placeholder="Votre message" class="form-control <?= isset($error['message']) ? 'is-invalid' : '' ?>"></textarea>
                <?php if(isset($error['message'])) : ?>
                    <div class="invalid-feeback">
                        <?= $error['message'] ?>
                    </div>
                <?php endif; ?>
            </div>
            <button class="btn btn-primary" type="submit">Envoyer</button>
        </form>
    </div>

<?php require 'elements/footer.php'; ?>
