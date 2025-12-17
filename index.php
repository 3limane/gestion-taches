<?php
require "db.php";

/* Initialisation du tableau */
$taches = [];

/* Requeete pour recup les taches */
$sql = "SELECT * FROM taches";
$req = $pdo->query($sql);

if ($req) {
    $taches = $req->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des tâches</title>
    <link rel="stylesheet" href="bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container py-4">

    <h1 class="text-center mb-4">Gestion des Tâches</h1>

    <!-- formul ajout -->
    <div class="row justify-content-center mb-4">
        <div class="card col-md-6 p-0">
            <div class="card-header bg-primary text-white">
                Ajouter une tâche
            </div>

            <div class="card-body">
                <form action="action.php" method="POST">
                    <input type="hidden" name="action" value="ajouter">

                    <div class="mb-3">
                        <label class="form-label">Titre</label>
                        <input type="text" class="form-control" name="titre" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Statut</label>
                        <select class="form-select" name="statut">
                            <option value="en cours">En cours</option>
                            <option value="terminée">Terminée</option>
                        </select>
                    </div>

                    <button class="btn btn-success">Ajouter la tâche</button>
                </form>
            </div>
        </div>
    </div>

    <!-- liste tache-->
    <h4 class="mb-3">Liste des tâches</h4>

    <div class="row">

        <?php if (!empty($taches)) { ?>
            <?php foreach ($taches as $tache) { ?>
                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="card-body">

                            <h5><?php echo $tache["titre"]; ?></h5>

                            <p><?php echo $tache["description"]; ?></p>

                            <span class="badge bg-info text-dark">
                                <?php echo $tache["statut"]; ?>
                            </span>

                            <div class="mt-3">

                                <!-- modif -->
                                <form action="action.php" method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="modifier">
                                    <input type="hidden" name="id" value="<?php echo $tache['id']; ?>">
                                    <button class="btn btn-warning btn-sm">Modifier</button>
                                </form>

                                <!-- supp -->
                                <form action="action.php" method="POST" class="d-inline"
                                      onsubmit="return confirm('Voulez-vous supprimer cette tâche ?');">
                                    <input type="hidden" name="action" value="supprimer">
                                    <input type="hidden" name="id" value="<?php echo $tache['id']; ?>">
                                    <button class="btn btn-danger btn-sm">Supprimer</button>
                                </form>

                            </div>

                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <p class="text-muted">Aucune tâche enregistrée.</p>
        <?php } ?>

    </div>

</div>

</body>
</html>
