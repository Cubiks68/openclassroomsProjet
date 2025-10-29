async function affiche_winner (){
    try{
    const reponse = await fetch('api/api_affiche_winner.php');
    const winner = await reponse.json();

    const container = document.getElementById('winner');
    container.innerHTML= "";

    if(!winner.found){ // creation d'un DOM avec div pour PAS ENCORE DE VOTE avec en dessous une photo du trone de fer vide
        const imgtrone = document.createElement('img');
        imgtrone.onerror = () => { imgtrone.alt = "Image manquante"; };
        imgtrone.src = "images/trone.png";
        imgtrone.alt = "image de trone vide"; 
        imgtrone.classList.remove("img");
        imgtrone.classList.add("imgtrone");
        
        container.appendChild(imgtrone);
        
        //container.textContent = "Pas encore de votes."
        return;
    }
    // creation d'une div avec la photo de la couronne puis en dessous l'aimge du groupe gagnant et dessous un texte avec THE WINNER IS winner.nom 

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