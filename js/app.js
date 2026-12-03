
console.log("Gestion Pressing est opérationnel");

// Recherche des clients
const recherche = document.getElementById("rechercheClient");

if (recherche) {
    recherche.addEventListener("input", function () {
        const texte = this.value.toLowerCase();

        document.querySelectorAll("#tableClients tbody tr")
            .forEach(function (ligne) {
                ligne.style.display =
                    ligne.textContent.toLowerCase().includes(texte)
                    ? ""
                    : "none";
            });
    });
}

// Modification d'un client
function modifierClient(client) {
    document.getElementById("editId").value = client.id;
    document.getElementById("editNom").value = client.nom;
    document.getElementById("editPrenom").value = client.prenom;
    document.getElementById("editTelephone").value = client.telephone;
    document.getElementById("editEmail").value = client.email || "";

    const formulaire = document.getElementById("formModification");
    formulaire.hidden = false;
    formulaire.scrollIntoView({ behavior: "smooth" });
}

// Recherche des commandes
const rechercheCommande = document.getElementById("rechercheCommande");

if (rechercheCommande) {
    rechercheCommande.addEventListener("input", function () {
        const texte = this.value.toLowerCase();

        document.querySelectorAll("#tableCommandes tbody tr")
            .forEach(function (ligne) {
                ligne.style.display =
                    ligne.textContent.toLowerCase().includes(texte)
                    ? ""
                    : "none";
            });
    });
}

// Confirmation des suppressions
document.querySelectorAll(".danger").forEach(function (bouton) {
    bouton.addEventListener("mouseenter", function () {
        this.title = "Attention : cette action est définitive";
    });
});
