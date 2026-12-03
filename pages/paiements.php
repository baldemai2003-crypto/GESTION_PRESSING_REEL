
<?php
require_once "../config/functions.php";

$commandes = lireDonnees("commandes.json");
$paiements = lireDonnees("paiements.json");
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $commandeId = (int) ($_POST["commande_id"] ?? 0);
    $montant = (float) ($_POST["montant"] ?? 0);

    $commandeTrouvee = null;

    foreach ($commandes as $commande) {
        if ($commande["id"] === $commandeId) {
            $commandeTrouvee = $commande;
            break;
        }
    }

    if ($commandeTrouvee !== null && $montant > 0) {

        $dejaPaye = 0;

        foreach ($paiements as $paiement) {
            if ($paiement["commande_id"] === $commandeId) {
                $dejaPaye += $paiement["montant"];
            }
        }

        $reste = $commandeTrouvee["montant"] - $dejaPaye;

        if ($montant <= $reste) {

            $nouveauPaiement = [
                "id" => genererId($paiements),
                "commande_id" => $commandeId,
                "montant" => $montant,
                "date_paiement" => date("Y-m-d H:i:s")
            ];

            $paiements[] = $nouveauPaiement;

            if (enregistrerDonnees("paiements.json", $paiements)) {
                header("Location: paiements.php?message=ajoute");
                exit;
            }

            $message = "Erreur lors de l'enregistrement.";
        } else {
            $message = "Le montant dépasse le reste à payer.";
        }

    } else {
        $message = "Informations de paiement invalides.";
    }
}

$paiements = lireDonnees("paiements.json");

require_once "../includes/header.php";
?>

<h1>Gestion des paiements</h1>

<?php if (isset($_GET["message"])): ?>
    <p class="success">Paiement enregistré avec succès.</p>
<?php endif; ?>

<?php if ($message): ?>
    <p class="error"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<section class="card">
    <h2>Enregistrer un paiement</h2>

    <form method="POST">

        <label>Commande</label>

        <select name="commande_id" required>
            <option value="">Choisir une commande</option>

            <?php foreach ($commandes as $commande): ?>
                <option value="<?= $commande["id"] ?>">
                    Commande #<?= $commande["id"] ?>
                    - <?= number_format($commande["montant"], 0, ',', ' ') ?> FCFA
                </option>
            <?php endforeach; ?>

        </select>

        <label>Montant versé (FCFA)</label>
        <input type="number" name="montant" min="1" required>

        <button type="submit">Enregistrer le paiement</button>

    </form>
</section>

<section class="card">
    <h2>Historique des paiements</h2>

    <table>
        <thead>
            <tr>
                <th>N° paiement</th>
                <th>Commande</th>
                <th>Montant versé</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($paiements as $paiement): ?>
            <tr>
                <td><?= $paiement["id"] ?></td>
                <td>#<?= $paiement["commande_id"] ?></td>
                <td><?= number_format($paiement["montant"], 0, ',', ' ') ?> FCFA</td>
                <td><?= htmlspecialchars($paiement["date_paiement"]) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<section class="card">
    <h2>Situation des commandes</h2>

    <table>
        <thead>
            <tr>
                <th>Commande</th>
                <th>Montant total</th>
                <th>Déjà payé</th>
                <th>Reste à payer</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($commandes as $commande): ?>
            <?php
            $totalPaye = 0;

            foreach ($paiements as $paiement) {
                if ($paiement["commande_id"] === $commande["id"]) {
                    $totalPaye += $paiement["montant"];
                }
            }

            $reste = $commande["montant"] - $totalPaye;
            ?>

            <tr>
                <td>#<?= $commande["id"] ?></td>
                <td><?= number_format($commande["montant"], 0, ',', ' ') ?> FCFA</td>
                <td><?= number_format($totalPaye, 0, ',', ' ') ?> FCFA</td>
                <td><?= number_format($reste, 0, ',', ' ') ?> FCFA</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php require_once "../includes/footer.php"; ?>
