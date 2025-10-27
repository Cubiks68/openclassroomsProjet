async function affiche_winner (){
    try{
    const reponse = await fetch('api/api_affiche_winner.php');
    const winner = await reponse.json();

    const container = document.getElementById('winner');
    container.innerHTML= "";

    if(!winner.found){
        container.textContent = "Pas encore de votes."
        return;
    }

    const img = document.createElement('img');
    img.src = winner.groupe_image;
    img.alt = winner.groupe_nom;
    img.onerror = () => { img.alt = "Image manquante"; };
    container.appendChild(img);


    }catch (err) {
    console.error(err);
    document.getElementById('winner').textContent = "Erreur lors du chargement du vainqueur.";
    }
}

document.addEventListener('DOMContentLoaded', affiche_winner);