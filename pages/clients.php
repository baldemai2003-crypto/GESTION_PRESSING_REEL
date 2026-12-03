
<?php
require_once "../config/functions.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "ajouter") {
        $nom = trim($_POST["nom"] ?? "");
        $prenom = trim($_POST["prenom"] ?? "");
        $telephone = trim($_POST["telephone"] ?? "");
        $email = trim($_POST["email"] ?? "");

        if ($nom && $prenom && $telephone) {
            $clients = lireDonnees("clients.json");

            $clients[] = [
                "id" => genererId($clients),
                "nom" => $nom,
                "prenom" => $prenom,
                "telephone" => $telephone,
                "email" => $email
            ];

            if (enregistrerDonnees("clients.json", $clients)) {
                header("Location: clients.php?message=ajoute");
                exit;
            }

            $message = "Erreur lors de l'enregistrement.";
        } else {
            $message = "Veuillez remplir les champs obligatoires.";
        }
    }

    if ($action === "supprimer") {
        supprimerClient((int) $_POST["id"]);
        header("Location: clients.php?message=supprime");
        exit;
    }

    if ($action === "modifier") {
        $clients = lireDonnees("clients.json");
        $id = (int) $_POST["id"];

        foreach ($clients as &$client) {
            if ($client["id"] === $id) {
                $client["nom"] = trim($_POST["nom"]);
                $client["prenom"] = trim($_POST["prenom"]);
                $client["telephone"] = trim($_POST["telephone"]);
                $client["email"] = trim($_POST["email"]);
                break;
            }
        }
        unset($client);

        enregistrerDonnees("clients.json", $clients);
        header("Location: clients.php?message=modifie");
        exit;
    }
}

$clients = lireDonnees("clients.json");

require_once "../includes/header.php";
?>

<h1>Gestion des clients</h1>

<?php if (isset($_GET["message"])): ?>
    <p class="success">Opération effectuée avec succès.</p>
<?php endif; ?>

<?php if ($message): ?>
    <p class="error"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<section class="card">
    <h2>Ajouter un client</h2>

    <form method="POST">
        <input type="hidden" name="action" value="ajouter">

        <input type="text" name="nom" placeholder="Nom" required>
        <input type="text" name="prenom" placeholder="Prénom" required>
        <input type="tel" name="telephone" placeholder="Téléphone" required>
        <input type="email" name="email" placeholder="Email">

        <button type="submit">Enregistrer le client</button>
    </form>
</section>

<section class="card">
    <h2>Liste des clients</h2>

    <input type="search" id="rechercheClient"
           placeholder="Rechercher un client...">

    <table id="tableClients">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($clients as $client): ?>
            <tr>
                <td><?= $client["id"] ?></td>
                <td><?= htmlspecialchars($client["nom"]) ?></td>
                <td><?= htmlspecialchars($client["prenom"]) ?></td>
                <td><?= htmlspecialchars($client["telephone"]) ?></td>
                <td><?= htmlspecialchars($client["email"]) ?></td>
                <td>
                    <button type="button" onclick="modifierClient(
                        <?= htmlspecialchars(json_encode($client), ENT_QUOTES, 'UTF-8') ?>
                    )">Modifier</button>

                    <form method="POST" class="inline-form"
                          onsubmit="return confirm('Supprimer ce client ?')">
                        <input type="hidden" name="action" value="supprimer">
                        <input type="hidden" name="id" value="<?= $client["id"] ?>">
                        <button type="submit" class="danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<section class="card" id="formModification" hidden>
    <h2>Modifier un client</h2>

    <form method="POST">
        <input type="hidden" name="action" value="modifier">
        <input type="hidden" name="id" id="editId">

        <input type="text" name="nom" id="editNom" required>
        <input type="text" name="prenom" id="editPrenom" required>
        <input type="tel" name="telephone" id="editTelephone" required>
        <input type="email" name="email" id="editEmail">

        <button type="submit">Enregistrer les modifications</button>
        <button type="button" onclick="document.getElementById('formModification').hidden=true">
            Annuler
        </button>
    </form>
</section>

<?php require_once "../includes/footer.php"; ?>
