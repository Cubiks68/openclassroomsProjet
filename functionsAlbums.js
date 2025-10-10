const { createElement } = require("react");

function afficheAlbum(albumData){

    //conteneur pour un album
    const blocAlbum = document.createElement("div");
    blocAlbum.classList.add("albumCard");

    const couvertureAlbum = document.createElement("img");
    couvertureAlbum.classList.add("imgCSS");
    couvertureAlbum.src = albumData.couverture ??"";
    couvertureAlbum.onerror = function() {
        this.alt = "Couverture manquante";
    };
    blocAlbum.appendChild(couvertureAlbum);

    const listeInfo = document.createElement("ul");
    
    blocAlbum.appendChild(listeInfo);

    const nomAlbum = document.createElement("li");
    nomAlbum.innerText = "Nom: " + (albumData.nom ?? "(nom manquant)");
    listeInfo.appendChild(nomAlbum);

    const sortieAlbum = document.createElement("li");
    sortieAlbum.innerText =
    "Sortie en: " + (albumData.sortie ?? "(année manquante)");
    listeInfo.appendChild(sortieAlbum);

    const pistesAlbum = document.createElement("li");
    pistesAlbum.innerText =
    "Nd de pistes: " + (albumData.pistes ?? "(nombre de pistes non trouvé)");
    listeInfo.appendChild(pistesAlbum);
    

    return blocAlbum;
}

function afficheDiscographie(albums, id_group) {
    const ficheAlbum = document.querySelector("#fiche_album");
    ficheAlbum.innerHTML = ""; //vide avant d'ajouter
    let j_ai_un_album = 0;
    for (let i = 0; i < albums.length; i++) {
        const albumData = albums[i];
        if ( id_group == albumData['artiste']){
            const album = afficheAlbum(albumData);
            ficheAlbum.appendChild(album);
            j_ai_un_album = 1;

        }
        
    }
    if (j_ai_un_album == 0){
        const afficheAlbumError = document.createElement ("p");
        afficheAlbumError.innerText = "Album introuvable 😕";
        ficheAlbum.appendChild(afficheAlbumError);

    }


}

async function appelAPI (url){
    const reponse = await fetch(url);
    const albums = await reponse.json();
    return albums;
}


async function openPopup(id_group){
    const popup = document.querySelector(".overlay_popup");
    popup.classList.add('activePopup')

    try{
        const albums = await appelAPI("https://filrouge.uha4point0.fr/V2/music/albums");
        afficheDiscographie(albums,id_group);

    }
    catch (error){
        //ficheAlbum.innerHTML = "<p>Erreur de chargement des albums 😕</p>";
        console.error(error)

    }
    

}
function closePopup (){
    const popup = document.querySelector(".overlay_popup");
    popup.classList.remove('activePopup')
    
}

