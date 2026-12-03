<?php

require_once "config/functions.php";

$clients = lireDonnees("clients.json");
$commandes = lireDonnees("commandes.json");
$paiements = lireDonnees("paiements.json");

$nombreClients = count($clients);
$nombreCommandes = count($commandes);
$nombrePaiements = count($paiements);

require_once "includes/header.php";

?>

<h1>Tableau de bord</h1>

<div class="dashboard">

    <div class="card">
        <h3>Total clients</h3>
        <p><?= $nombreClients ?></p>
    </div>

    <div class="card">
        <h3>Total commandes</h3>
        <p><?= $nombreCommandes ?></p>
    </div>

    <div class="card">
        <h3>Total paiements</h3>
        <p><?= $nombrePaiements ?></p>
    </div>

</div>

<?php require_once "includes/footer.php"; ?>