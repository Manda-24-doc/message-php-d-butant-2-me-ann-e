<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <title>Chat</title>
</head>

<body>
    <?php
    include 'connexionBdd.php';

    session_start();
    
    if (!isset($_SESSION['id_utilisateur']) || !isset($_SESSION['nom'])) {
        header('Location: connexion.php');
        exit;
    }

    if (isset($_GET['id_conversation'])) {
        $id_conversation = $_GET['id_conversation'];
    }

    $id_utilisateur = $_SESSION['id_utilisateur'];

    $nom_utilisateur = $_SESSION['nom'];

    $stmt = $bdd->prepare("SELECT c.id_conversation, c.id_utilisateur, c.message, c.date_envoi
        FROM chat c
        JOIN conversations mess ON c.id_conversation = mess.id_conversation
        WHERE c.id_conversation = :id_conversation
    ");
    $stmt->execute(['id_conversation' => $id_conversation]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $req = $bdd->prepare("SELECT u.nom
        FROM utilisateurs u
        JOIN participants p ON p.id_utilisateur = u.id_utilisateur
        WHERE p.id_utilisateur != :id_utilisateur AND p.id_conversation = :id_conversation
    ");
    $req->execute(['id_utilisateur' => $id_utilisateur,'id_conversation' => $id_conversation]);
    $participants = $req->fetchAll(PDO::FETCH_ASSOC);

    foreach ($participants as $participant) {
        $nom_autre_user = $participant['nom'];
    }
    ?>
    <header class="mb-4 sticky-top z-index-5 bg-secondary">
        <div class="">
            <a href="http:conversation.php" class="btn btn-primary m-3">Liste des conversation</a>
        </header>
    <div class="container mt-4">
        <div class="chat-box p-3 border rounded bg-light" style="max-height: 500px; overflow-y: auto;">
            <?php foreach ($messages as $message): ?>
            <?php if ($message['id_utilisateur'] == $id_utilisateur): ?>
            <div class="d-flex justify-content-end">
                <div class="message bg-primary text-white p-2 rounded" style="max-width: 60%;">
                    <p class="mb-1 fs-5">
                        <?= htmlspecialchars($message['message']); ?>
                    </p>
                    <small class="text-light">
                        <?= htmlspecialchars($message['date_envoi']); ?>
                    </small>
                </div>
            </div>
            <div class="d-flex justify-content-end mb-3">
                <p class="lead fs-6">Vous</p>
            </div>
            <?php else: ?>
            <div class="d-flex justify-content-start">
                <div class="message bg-secondary text-white p-2 rounded" style="max-width: 60%;">
                    <p class="mb-1 fs-5">
                        <?= htmlspecialchars($message['message']); ?>
                    </p>
                    <small class="text-light">
                        <?= htmlspecialchars($message['date_envoi']); ?>
                    </small>
                </div>
            </div>
            <div class="d-flex justify-content-start mb-3">
                <p class="lead fs-6">
                    <?= htmlspecialchars($nom_autre_user);?>
                </p>
            </div>
            <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <div class=" card mt-4 bg-light">
            <?php
                if (isset($_POST['envoyer'])) {
                    $EnvoieMess = $_POST['message'];
                    $date_envoi = date('Y-m-d H:i:s');
                    if (!empty($EnvoieMess)) {
                        $EnvoieChat = $bdd->prepare("INSERT INTO chat(id_conversation, id_utilisateur, message, date_envoi, notification) 
                        VALUES (?, ?, ?, ?, ?)
                        ");
                        $EnvoieChat->execute([$id_conversation, $id_utilisateur, $EnvoieMess, $date_envoi, 'non lu']);
                        
                        // Mis à jour de la page conversation du dernier message.
                        $stmt = $bdd->prepare("UPDATE conversations 
                        SET dernier_message = :message, date_dernier_message = :date_envoi
                        WHERE id_conversation = :id_conversation");
                        $stmt->execute([
                            'message' => $EnvoieMess,
                            'date_envoi' => $date_envoi,
                            'id_conversation' => $id_conversation
                        ]);
                        
                        echo '<script>window.location.href="chat.php?id_conversation='.$id_conversation.'";</script>';
                        //header('location:chat.php?id_conversation='.$id_conversation);
                        exit;
                    }
                }
            ?>
            <div class="card-body">
                <form action="chat.php?id_conversation=<?= $id_conversation?>" method="post">
                    <div class="input-group">
                        <textarea name="message" placeholder="écrivez un message ..." class="form-control w-auto h-auto" rows="2"
                            id="message"></textarea>
                    </div>
                    <input type="submit" class="btn btn-primary  fs-5 mt-4" value="Envoyer" name="envoyer">
                </form>
            </div>
        </div>
    </div>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>