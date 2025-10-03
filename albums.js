import {afficheDiscographie, appelAPI} from "./functionsAlbums.js";



const albums = await appelAPI("https://filrouge.uha4point0.fr/V2/music/albums");

afficheDiscographie(albums);




// Selectioner les albums de l'API en fonction de l'artiste
// albums.forEach(album => {
//     if (album["artiste"]=== 1)
//     console.log(album)
// }); 
// for