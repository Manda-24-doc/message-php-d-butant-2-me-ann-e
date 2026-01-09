<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <title>Connexion site</title>
</head>

<body>
    <?php

include 'connexionBdd.php';

if (isset($_POST['connexion'])) {
    $nom = $_POST['nom'];
    $mdp = $_POST['mdp'];

    if (!empty($nom) && !empty($mdp)) {
        $stmt = $bdd->prepare("SELECT * FROM utilisateurs WHERE nom = :nom AND mdp = :mdp");
        $stmt->execute(['nom' => $nom, 'mdp' => $mdp]);
        $result = $stmt->fetch();

        if ($result) {
            session_start();
            $_SESSION['id_utilisateur'] = $result['id_utilisateur'];
            $_SESSION['nom'] = $result['nom'];
            header('Location: conversation.php');
            exit();
        } else {
            $erreur = "Utilisateurs inconnus";
        }
    } else {
        $erreur = "Veuillez remplir tous les champs";
    }
}

?>
    <div class="container mt-5">
        <div class="flex-column justify-content-center align-items-center mt-5">
            <div class="container w-75 h-75 ">
                <div class="card p-4">
                    <div class="text-center h3">
                        <strong>Connexion</strong>
                    </div>
                    <div class="text-center h5">
                        <?php if (isset($erreur)): ?>
                        <p>
                            <?php echo $erreur; ?>
                        </p>
                        <?php endif; ?>
                    </div>
                    <form action="connexion.php" method="post">
                        <div class="form-group mt-3 mb-3">
                            <input class="form-control" type="text" name="nom" placeholder="nom" require>
                        </div>
                        <div class="form-group mt-3 mb-3">
                            <input type="password" class="form-control" name="mdp" placeholder="Mot de passe">
                        </div>
                        <div class="mt-3 mb-3">
                            <input type="submit" class="btn btn-success" name="connexion" value="Connexion">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>