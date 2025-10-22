

const albums_tries = document.getElementById("albums_tries");
const genre_album = document.getElementById("genre");
const paginationContainer = document.getElementById("pagination");

async function chargerAlbums (id_genre = 0, page = 1){
try {
    const reponse = await fetch(`api/api_genres_albums.php?genre=${id_genre}&page=${page}`);
    const data = await reponse.json();

    albums_tries.innerHTML = "";
    paginationContainer.innerHTML = "";

    if (!data.albums || data.albums.length === 0) {
        albums_tries.innerHTML = "<p>Aucun album trouvé pour ce genre.</p>";
        return;
    } 
        data.albums.forEach((album) => {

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

        const nomGroupe = document.createElement("p")
        nomGroupe.innerText = "Artiste : "+ album.groupe_nom;
        info.appendChild(nomGroupe);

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
        albums_tries.appendChild(card);
        

        });

        const{page: currentPage, total_pages} = data.pagination;

        if (total_pages>1){
            if(currentPage>1){
                const prevButton = document.createElement("button");
                prevButton.textContent = "Précédent";
                prevButton.addEventListener("click",()=>{
                    chargerAlbums(id_genre, currentPage-1);
                });
                paginationContainer.appendChild(prevButton);
            }
            const pageInfo = document.createElement('span');
            pageInfo.textContent = `Page ${currentPage}/${total_pages}`;
            paginationContainer.appendChild(pageInfo);

            if(currentPage<total_pages){
                const nextButton = document.createElement("button");
                nextButton.textContent = "Suivant";
                nextButton.addEventListener("click", () => {
                    chargerAlbums(id_genre, currentPage + 1);
                });
                paginationContainer.appendChild(nextButton);

            }
        }
    
    } catch (error) {
    console.error("❌ Erreur lors du chargement des albums :", error);
    albums_tries.innerHTML = "<p>Une erreur est survenue. Veuillez réessayer plus tard.</p>";

}
}

document.addEventListener("DOMContentLoaded", function () {
    const genreIdInitial = genre_album.value || 0;
    chargerAlbums(genreIdInitial);
});


genre_album.addEventListener("change", async function () {
const genreId = this.value || 0;
chargerAlbums(genreId, 1);

});

