
<?php
require_once "../config/functions.php";

$clients = lireDonnees("clients.json");
$commandes = lireDonnees("commandes.json");
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "ajouter") {
        $clientId = (int) ($_POST["client_id"] ?? 0);
        $description = trim($_POST["description"] ?? "");
        $quantite = (int) ($_POST["quantite"] ?? 0);
        $prixUnitaire = (float) ($_POST["prix_unitaire"] ?? 0);
        $dateRetrait = $_POST["date_retrait"] ?? "";

        $clientExiste = false;

        foreach ($clients as $client) {
            if ($client["id"] === $clientId) {
                $clientExiste = true;
                break;
            }
        }

        if ($clientExiste && $description !== "" &&
            $quantite > 0 && $prixUnitaire > 0) {

            $commande = [
                "id" => genererId($commandes),
                "client_id" => $clientId,
                "description" => $description,
                "quantite" => $quantite,
                "prix_unitaire" => $prixUnitaire,
                "montant" => $quantite * $prixUnitaire,
                "statut" => "En attente",
                "date_depot" => date("Y-m-d"),
                "date_retrait" => $dateRetrait
            ];

            $commandes[] = $commande;

            if (enregistrerDonnees("commandes.json", $commandes)) {
                header("Location: commandes.php?message=ajoute");
                exit;
            }

            $message = "Erreur lors de l'enregistrement.";
        } else {
            $message = "Vérifiez les informations de la commande.";
        }
    }

    if ($action === "statut") {
        $id = (int) $_POST["id"];
        $nouveauStatut = $_POST["statut"] ?? "";

        $statutsAutorises = [
            "En attente",
            "En traitement",
            "Terminee",
            "Recuperee"
        ];

        if (in_array($nouveauStatut, $statutsAutorises, true)) {
            foreach ($commandes as &$commande) {
                if ($commande["id"] === $id) {
                    $commande["statut"] = $nouveauStatut;
                    break;
                }
            }
            unset($commande);

            enregistrerDonnees("commandes.json", $commandes);
            header("Location: commandes.php?message=modifie");
            exit;
        }
    }

    if ($action === "supprimer") {
        $id = (int) $_POST["id"];

        $paiements = lireDonnees("paiements.json");

        // Une commande ayant des paiements ne peut pas être supprimée.
        $aDesPaiements = false;

        foreach ($paiements as $paiement) {
            if ($paiement["commande_id"] === $id) {
                $aDesPaiements = true;
                break;
            }
        }

        if (!$aDesPaiements) {
            $commandes = array_values(array_filter(
                $commandes,
                fn($c) => $c["id"] !== $id
            ));

            enregistrerDonnees("commandes.json", $commandes);
            header("Location: commandes.php?message=supprime");
            exit;
        }

        $message = "Impossible : cette commande possède déjà un paiement.";
    }
}

$commandes = lireDonnees("commandes.json");

require_once "../includes/header.php";
?>

<h1>Gestion des commandes</h1>

<?php if (isset($_GET["message"])): ?>
    <p class="success">Opération effectuée avec succès.</p>
<?php endif; ?>

<?php if ($message): ?>
    <p class="error"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<section class="card">
    <h2>Nouvelle commande</h2>

    <?php if (empty($clients)): ?>
        <p>Ajoutez d'abord un client avant de créer une commande.</p>
    <?php else: ?>

    <form method="POST">
        <input type="hidden" name="action" value="ajouter">

        <label>Client</label>
        <select name="client_id" required>
            <option value="">Choisir un client</option>
            <?php foreach ($clients as $client): ?>
                <option value="<?= $client["id"] ?>">
                    <?= htmlspecialchars($client["nom"] . " " . $client["prenom"]) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Vêtements / Désignation</label>
        <input type="text" name="description" placeholder="Ex : Chemises" required>

        <label>Quantité</label>
        <input type="number" name="quantite" min="1" required>

        <label>Prix unitaire (FCFA)</label>
        <input type="number" name="prix_unitaire" min="1" required>

        <label>Date de retrait prévue</label>
        <input type="date" name="date_retrait">

        <button type="submit">Enregistrer la commande</button>
    </form>

    <?php endif; ?>
</section>

<section class="card">
    <h2>Liste des commandes</h2>

    <input type="search" id="rechercheCommande"
           placeholder="Rechercher une commande...">

    <table id="tableCommandes">
        <thead>
            <tr>
                <th>N°</th>
                <th>Client</th>
                <th>Vêtement</th>
                <th>Quantité</th>
                <th>Montant</th>
                <th>Statut</th>
                <th>Retrait</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($commandes as $commande): ?>
            <?php
            $nomClient = "Client inconnu";

            foreach ($clients as $client) {
                if ($client["id"] === $commande["client_id"]) {
                    $nomClient = $client["nom"] . " " . $client["prenom"];
                    break;
                }
            }
            ?>

            <tr>
                <td><?= $commande["id"] ?></td>
                <td><?= htmlspecialchars($nomClient) ?></td>
                <td><?= htmlspecialchars($commande["description"]) ?></td>
                <td><?= $commande["quantite"] ?></td>
                <td><?= number_format($commande["montant"], 0, ',', ' ') ?> FCFA</td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="action" value="statut">
                        <input type="hidden" name="id" value="<?= $commande["id"] ?>">

                        <select name="statut" onchange="this.form.submit()">
                            <?php foreach (["En attente", "En traitement", "Terminee", "Recuperee"] as $statut): ?>
                                <option value="<?= $statut ?>"
                                    <?= $commande["statut"] === $statut ? "selected" : "" ?>>
                                    <?= $statut ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </td>
                <td><?= htmlspecialchars($commande["date_retrait"] ?? "") ?></td>
                <td>
                    <form method="POST" class="inline-form"
                          onsubmit="return confirm('Supprimer cette commande ?')">
                        <input type="hidden" name="action" value="supprimer">
                        <input type="hidden" name="id" value="<?= $commande["id"] ?>">
                        <button type="submit" class="danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>
</section>

<?php require_once "../includes/footer.php"; ?>
