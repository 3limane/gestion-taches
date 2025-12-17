<?php
// Inclure la connexion a la db
require "db.php";

// ajouter tache
if (isset($_POST["action"]) && $_POST["action"] == "ajouter") {

    $titre = $_POST["titre"];
    $description = $_POST["description"];
    $statut = $_POST["statut"];

    $sql = "INSERT INTO taches (titre, description, statut) VALUES (?, ?, ?)";
    $req = $pdo->prepare($sql);
    $req->execute([$titre, $description, $statut]);

    header("Location: index.php");
    exit;
}


//supp
if (isset($_POST["action"]) && $_POST["action"] == "supprimer") {

    $id = $_POST["id"];

    $sql = "DELETE FROM taches WHERE id = ?";
    $req = $pdo->prepare($sql);
    $req->execute([$id]);

    header("Location: index.php");
    exit;
}


// formulaire modification
if (isset($_POST["action"]) && $_POST["action"] == "modifier") {

    $id = $_POST["id"];

    $sql = "SELECT * FROM taches WHERE id = ?";
    $req = $pdo->prepare($sql);
    $req->execute([$id]);
    $tache = $req->fetch(PDO::FETCH_ASSOC);
    ?>

    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Modifier tâche</title>
        <link rel="stylesheet" href="bootstrap.min.css">
    </head>
    <body class="bg-light">

    <div class="container py-4">
        <h2 class="mb-4">Modifier la tâche</h2>

        <form action="action.php" method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?php echo $tache['id']; ?>">

            <div class="mb-3">
                <label class="form-label">Titre</label>
                <input type="text" name="titre" class="form-control"
                       value="<?php echo $tache['titre']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control"><?php echo $tache['description']; ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Statut</label>
                <select name="statut" class="form-select">
                    <option value="en cours" <?php if ($tache['statut']=="en cours") echo "selected"; ?>>
                        En cours
                    </option>
                    <option value="terminée" <?php if ($tache['statut']=="terminée") echo "selected"; ?>>
                        Terminée
                    </option>
                </select>
            </div>

            <button class="btn btn-primary">Enregistrer</button>
            <a href="index.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>

    </body>
    </html>

    <?php
    exit;
}


// ce qui me permet de mettre a jour 
if (isset($_POST["action"]) && $_POST["action"] == "update") {

    $id = $_POST["id"];
    $titre = $_POST["titre"];
    $description = $_POST["description"];
    $statut = $_POST["statut"];

    $sql = "UPDATE taches 
            SET titre = ?, description = ?, statut = ?
            WHERE id = ?";
    $req = $pdo->prepare($sql);
    $req->execute([$titre, $description, $statut, $id]);

    header("Location: index.php");
    exit;
}
?>
