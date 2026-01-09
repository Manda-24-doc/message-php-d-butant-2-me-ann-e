<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <title>Messagerie</title>
</head>

<body>
    <?php
    include 'connexionBdd.php';
    
    session_start();

    if (!isset($_SESSION['id_utilisateur']) || !isset($_SESSION['nom'])) {
        header('Location: connexion.php'); 
        exit;
    }

    $id_utilisateur = $_SESSION['id_utilisateur'];
    $nom_utilisateur = $_SESSION['nom'];

    $stmt = $bdd->prepare("SELECT c.id_conversation, c.nom_conversation, c.dernier_message, c.date_dernier_message
        FROM conversations c
        JOIN participants p ON c.id_conversation = p.id_conversation 
        WHERE p.id_utilisateur = :id_utilisateur
    ");
    $stmt->execute(['id_utilisateur' => $id_utilisateur]);
    $conversations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <header class="text-center my-4">
        <h1 class="text-primary display-4">Messagerie</h1>
        <p><strong>Bienvenue,
                <?= htmlspecialchars($nom_utilisateur); ?>
            </strong></p>
    </header>
    <section>
    </section>

    <section class="container">
        <?php if (count($conversations) > 0): ?>
        <ul class="list-group">
            <?php foreach ($conversations as $conversation): ?>
            <li class="list-group-item">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="">
                        <a href="chat.php?id_conversation=<?= htmlspecialchars($conversation['id_conversation']); ?>"
                            class="text-decoration-none">
                            <strong>
                                <?= htmlspecialchars($conversation['nom_conversation']); ?>
                            </strong>
                        </a>
                    </div>
                </div>
                <p>
                    <?= htmlspecialchars($conversation['dernier_message']); ?>
                </p>
                <strong>
                    <p>
                        <?= htmlspecialchars($conversation['date_dernier_message']); ?>
                    </p>
                </strong>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <p class="text-center text-muted">Vous n'avez aucune conversation active.</p>
        <?php endif; ?>
        <div class="text-center mt-3 d-flex justify-content-between">
            <a href="creer_conversation.php" class="btn btn-primary">Créer une conversation</a>
            <a href="deconnexion.php" class="btn btn-danger">Déconnexion</a>
        </div>
    </section>
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>