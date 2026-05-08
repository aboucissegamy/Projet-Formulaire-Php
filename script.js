document.getElementById("formulaire").addEventListener("submit", function(e) 
{

    let nom = document.getElementById("nom").value.trim();
    let email = document.getElementById("email").value.trim();
    let message = document.getElementById("message").value.trim();

    let erreur = document.getElementById("erreur");

    if(nom === "" || email === "" || message === "" || prenom === "" || telephone === "" ) 
    {
        e.preventDefault();
        erreur.textContent = "Tous les champs sont obligatoires.";
    }

});