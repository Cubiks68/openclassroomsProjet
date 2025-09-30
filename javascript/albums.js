// Récupération des pièces depuis le fichier JSON
const reponse = await fetch("albums.json");
const albums = await reponse.json();

const album = albums[0];
const couvertureAlbum = document.createElement ("img");
couvertureAlbum.src = album.couverture ?? "couverture manquante)";
const nomAlbum = document.createElement ("h2");
nomAlbum.innerText = album.nom ?? "(nom manquant)";
const sortieAlbum = document.createElement ("p");
sortieAlbum.innerText = album.sortie ?? "(année manquante)";
const pistesAlbum = document.createElement ("p");
pistesAlbum.innerText = album.pistes ?? "(nombre de pistes non trouvé)";


const ficheAlbum = document.querySelector(".fiche_album");
ficheAlbum.appendChild(couvertureAlbum);
ficheAlbum.appendChild(nomAlbum);
ficheAlbum.appendChild(sortieAlbum);
ficheAlbum.appendChild(pistesAlbum);
