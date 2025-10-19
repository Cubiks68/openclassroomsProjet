
const albums_tries = document.getElementById("albums_tries");
const genre_album = document.getElementById("genre");

async function chargerAlbums (id_genre){
try {
    const reponse = await fetch("api/api_genres_albums.php?genre=" + id_genre);
    const data = await reponse.json();

    albums_tries.innerHTML = "";

    if (data.length === 0) {
        albums_tries.innerHTML = "<p>Aucun album trouvé pour ce genre.</p>";
    } else {
        let currentGroup = "";
        let groupDiv = null;

        data.forEach((album) => {
            if (album.groupe_nom !== currentGroup) {
          // Nouveau groupe → créer une nouvelle div pour ce groupe
                currentGroup = album.groupe_nom;

                groupDiv = document.createElement("div");
                groupDiv.classList.add("groupe-section");

                const h2 = document.createElement("h2");
                h2.innerText = currentGroup;
                groupDiv.appendChild(h2);

                albums_tries.appendChild(groupDiv);
            }

        // Créer la card pour l'album
        const card = document.createElement("div");
        card.classList.add("album-card");

        const img = document.createElement("img");
        img.src = album.couverture;
        img.alt = album.album_nom;
        img.onerror = function(){
            this.alt = "Couverture manquante";
        };
        card.appendChild(img);

        const info = document.createElement("div");
        info.classList.add("album-info");

        const h3 = document.createElement("h3");
        h3.innerText = album.album_nom;
        info.appendChild(h3);

        if (album.sortie) {
            const sortie = document.createElement("p");
            sortie.innerText = "Sortie : " + album.sortie;
            info.appendChild(sortie);
        }

        if (album.pistes !== undefined && album.pistes !== null) {
                const pistes = document.createElement('p');
                pistes.textContent = 'Pistes : ' + String(album.pistes);
                info.appendChild(pistes);
            }

        card.appendChild(info);
        groupDiv.appendChild(card);
        });
    }
    } catch (error) {
    console.error("❌ Erreur lors du chargement des albums :", error);
    albums_tries.innerHTML = "<p>Une erreur est survenue. Veuillez réessayer plus tard.</p>";

}
}

document.addEventListener("DOMContentLoaded", function () {
    const genreIdInitial = genre_album.value;
    chargerAlbums(genreIdInitial);
});


genre_album.addEventListener("change", async function () {
const genreId = this.value;
chargerAlbums(genreId);

});

