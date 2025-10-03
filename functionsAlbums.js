export function afficheDiscographie(albums) {
    const ficheAlbum = document.querySelector(".fiche_album");
    for (let i = 0; i < albums.length; i++) {
        const albumData = albums[i];

        // Je lie blocAlbum à fiche_album
        let album = afficheAlbum(albumData)
        ficheAlbum.appendChild(album);
    }
}

export async function appelAPI (url){
    const reponse = await fetch(url);
    const albums = await reponse.json();
    return albums;
}

function afficheAlbum(albumData){
    //conteneur pour un album
    const blocAlbum = document.createElement("div");
    blocAlbum.classList.add("albumCard");

    const couvertureAlbum = document.createElement("img");
    couvertureAlbum.classList.add("imgCSS");
    blocAlbum.appendChild(couvertureAlbum);

    const listeInfo = document.createElement("ul");
    couvertureAlbum.src = albumData.couverture ?? "couverture manquante";
    blocAlbum.appendChild(listeInfo);

    const nomAlbum = document.createElement("li");
    nomAlbum.innerText = "Nom: " + albumData.nom ?? "(nom manquant)";
    listeInfo.appendChild(nomAlbum);

    const sortieAlbum = document.createElement("li");
    sortieAlbum.innerText =
    "Sortie en: " + albumData.sortie ?? "(année manquante)";
    listeInfo.appendChild(sortieAlbum);

    const pistesAlbum = document.createElement("li");
    pistesAlbum.innerText =
    "Nd de pistes: " + albumData.pistes ?? "(nombre de pistes non trouvé)";
    listeInfo.appendChild(pistesAlbum);

    return blocAlbum;
}
