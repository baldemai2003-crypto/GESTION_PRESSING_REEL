<?php

// Lire les données JSON
function lireDonnees($fichier) {
    $chemin = __DIR__ . "/../data/" . $fichier;

    if (!file_exists($chemin)) {
        return [];
    }

    $contenu = file_get_contents($chemin);

    return json_decode($contenu, true) ?? [];
}

// Enregistrer les données JSON
function enregistrerDonnees($fichier, $donnees) {
    $chemin = __DIR__ . "/../data/" . $fichier;

    $contenu = json_encode(
        $donnees,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    return file_put_contents($chemin, $contenu, LOCK_EX) !== false;
}

// Générer un nouvel identifiant
function genererId($donnees) {
    if (empty($donnees)) {
        return 1;
    }

    $identifiants = array_column($donnees, 'id');

    return max($identifiants) + 1;
}

// Ajouter un client
function ajouterClient($client) {
    $clients = lireDonnees("clients.json");

    $client['id'] = genererId($clients);

    $clients[] = $client;

    return enregistrerDonnees("clients.json", $clients);
}

// Supprimer un client
function supprimerClient($id) {
    $clients = lireDonnees("clients.json");

    $clients = array_filter($clients, function ($client) use ($id) {
        return $client['id'] != $id;
    });

    return enregistrerDonnees("clients.json", array_values($clients));
}