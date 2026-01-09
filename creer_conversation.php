<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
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
    
    ?>
    <header class="text-center my-4">
        <h1 class="text-primary display-4 fw-normal">Messagerie</h1>
        <p><strong>Bienvenue,
                <?= htmlspecialchars($nom_utilisateur); ?>
            </strong></p>
    </header>

    <section class="container">
        <div class="card">
            <div class="card-body px-auto ms-5">
                <form action="creer_conversation.php" method="post">
                    <div class="list-group mb-3 w-75">
                        <p class="fw-normal fs-4 text-success justify-content-center d-flex">
                            Choisissez un Utilisateur</p>
                        <?php
                                $stmt = $bdd->prepare("SELECT nom, id_utilisateur FROM utilisateurs
                                WHERE id_utilisateur != :id_utilisateur"
                                );
                                $stmt->execute(['id_utilisateur' => $id_utilisateur]);
                                $resultats = $stmt->fetchall(PDO::FETCH_ASSOC);

                                foreach ($resultats as $resultat) {
                            ?>
                        <label class="list-group-item d-flex gap-2">
                            <input class="form-check-input flex-shrink-0" type="radio" name="listautreUtilisateur"
                                id="listGroupRadios1" value="<?= htmlspecialchars($resultat['id_utilisateur']);?>">
                            <span>
                                <?= htmlspecialchars($resultat['nom']);?>
                            </span>
                        </label>
                        <?php } ?>
                    </div>
                    <?php

                    if (isset($_POST['demarrage_discu'])) {
                        $nom_conversation = $_POST['nom_conversation'];
                        $dernier_message = "Démarrer discussion";
                        $date_dernier_message = date('Y-m-d H:i:s');

                        $id_autre_utilisateur = $_POST['listautreUtilisateur'];

                        if (!empty($nom_conversation)) {
                            $stmt = $bdd->prepare("SELECT id_conversation
                            FROM participants 
                            WHERE id_utilisateur IN (:id_utilisateur_1, :id_utilisateur_2)
                            GROUP BY id_conversation HAVING COUNT(id_utilisateur) = 2
                            ");
                            $stmt->execute([
                                'id_utilisateur_1' => $id_utilisateur, 
                                'id_utilisateur_2' => $id_autre_utilisateur
                            ]);

                            $id_conversation_existante = $stmt->fetchColumn();

                            if ($id_conversation_existante) {
                                header('location: chat.php?id_conversation='.$id_conversation_existante);
                                exit;
                            }
                            else {
                                $Creer_discu = $bdd->prepare("INSERT INTO conversations(id_conversation, nom_conversation, dernier_message, date_dernier_message) 
                                VALUES (?, ?, ?, ?)
                                ");
                                $Creer_discu->execute([$id_conversation, $nom_conversation, $dernier_message, $date_dernier_message]);
                                $id_conversation = $bdd->LastInsertId();

                                $stmt = $bdd->prepare("INSERT INTO participants(id_utilisateur, id_conversation, date_rejoindre) 
                                VALUES (:id_utilisateur, :id_conversation, :date_rejoindre)");
                                $stmt->execute([
                                    'id_utilisateur' => $id_utilisateur, 
                                    'id_conversation' => $id_conversation,
                                    'date_rejoindre' => $date_dernier_message
                                ]);
                                
                                $stmt = $bdd->prepare("INSERT INTO participants(id_utilisateur, id_conversation, date_rejoindre) 
                                VALUES (:id_utilisateur, :id_conversation, :date_rejoindre)");
                                $stmt->execute([
                                    'id_utilisateur' => $id_autre_utilisateur, 
                                    'id_conversation' => $id_conversation,
                                    'date_rejoindre' => $date_dernier_message
                                ]);
                                header('location: chat.php?id_conversation='.$id_conversation);
                                exit;   
                            }
                        }
                        else{
                            header('location: creer_conversation.php');
                            exit;
                        }
                    }
                    ?>
                    <div class="w-75">
                        <label for="text">Le nom de la conversation :</label><br>
                        <div class="input-group mb-3 mt-1">
                            <input type="text" name="nom_conversation" id="" class="form-control w-75">
                        </div>
                        <div class="d-flex justify-content-between">
                            <input type="submit" name="demarrage_discu" value="Démarrer la discussion" class="btn btn-primary">
                            <a href="conversation.php" class="btn btn-danger">Retour</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>