// Récupération des pièces depuis le fichier JSON
const reponse = await fetch("https://filrouge.uha4point0.fr/V2/music/albums");
const albums = await reponse.json();

// je recupère la section qui recevra les albums
const ficheAlbum = document.querySelector(".fiche_album");

for ( let i = 0 ; i < albums.length ; i++ ){

const albumData = albums[i];
//conteneur pour un album
const blocAlbum = document.createElement ("div");
blocAlbum.classList.add("albumCard");

const couvertureAlbum = document.createElement ("img");
couvertureAlbum.classList.add("imgCSS");

const listeInfo = document.createElement ("ul");
couvertureAlbum.src = albumData.couverture ?? "couverture manquante";
const nomAlbum = document.createElement ("li");
nomAlbum.innerText = "Nom: "+albumData.nom ?? "(nom manquant)";
const sortieAlbum = document.createElement ("li");
sortieAlbum.innerText = "Sortie en: "+albumData.sortie ?? "(année manquante)";
const pistesAlbum = document.createElement ("li");
pistesAlbum.innerText ="Nd de pistes: "+albumData.pistes ?? "(nombre de pistes non trouvé)";



// Je lie blocAlbum à fiche_album
ficheAlbum.appendChild(blocAlbum);

// je lie la couverture et la liste au bloc
blocAlbum.appendChild(couvertureAlbum);
blocAlbum.appendChild(listeInfo);

// je les elements de la liste a ul

listeInfo.appendChild(nomAlbum);
listeInfo.appendChild(sortieAlbum);
listeInfo.appendChild(pistesAlbum);

}

// Selectioner les albums de l'API en fonction de l'artiste
albums.forEach(album => {
if (album["artiste"]=== 1)
console.log(album)
}); 
