document.addEventListener("DOMContentLoaded", function () {
    fetch('api/api_persistance_vote.php')
    .then(response => response.json())
    .then(data => {
        if (data.has_voted) {
            console.log(data);
            createDeleteVoteButton();
              dropZone.innerHTML = ''; // clear zone
            disableAllDraggableImages();
            if(data.image){
                const img = document.createElement('img');
                img.src = data.image; 
                img.classList.add('img_groupe')
                console.log(img.src);
                img.draggable = false;
                dropZone.appendChild(img);
            }

        } else {
        }
    });
});



const btnDelete = document.querySelector('.btnDelete');

const dropZone = document.getElementById('dropZone');

dropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    e.stopPropagation();
    dropZone.classList.add('shadow');
});

dropZone.addEventListener('dragleave', (e) => {
    e.preventDefault();
    e.stopPropagation();
    dropZone.classList.remove('shadow');
});

function createDeleteVoteButton() {
    // Vérifie s’il existe déjà pour éviter les doublons
    if (document.getElementById('deleteVoteButton')) return;

    const btn = document.createElement('button');
    btn.id = 'deleteVoteButton';
    btn.className = "deleteVoteButton"
    btn.textContent = "[Supprimer mon vote]";
    btn.onclick = async () => {
        try {
            const response = await fetch('api/api_delete_vote.php', { method: 'POST' });
            const result = await response.json();
            if (result.success) {
                alert("[Vote supprimé.]") ;
                btn.remove();
                dropZone.innerHTML = '';
                enableAllDraggableImages();
            } else {
                alert("[Erreur de suppression : ]" + result.message);
            }
        } catch (err) {
            alert("[Erreur lors de la suppression.]");
        }
    };
    btnDelete.appendChild(btn);
}


dropZone.addEventListener('drop', async(e) => {
    e.preventDefault();
    e.stopPropagation();
    dropZone.classList.remove('shadow');

    const idGroupe = e.dataTransfer.getData('idGroupe');
    console.log("ID du groupe déposé :", idGroupe);
        if(idGroupe){
            try {
                createDeleteVoteButton();
                const response = await fetch('api/api_votes.php',{
                    method: 'POST',
                    headers: {
                    'Content-Type': 'application/x-www-form-urlencoded', 
                    },
                    body: new URLSearchParams({
                    id_groupe: idGroupe
                    })
                });
                const data = await response.json(); // recup l'obj json
                    if (response.ok && data.success) {
                        const img = document.getElementById(idGroupe);
                            if (img) {
                                const clone = img.cloneNode(true);
                                clone.draggable = false; // empêche de redragger l’image
                                dropZone.innerHTML = ''; // vide la zone
                                dropZone.appendChild(clone); // ajoute la copie
                            }
                        alert("succes : "+ data.message);

                        const animImg = document.createElement('img');
                            animImg.src = 'images/pierre.png'; // ton image d’animation
                            animImg.classList.add('animate-image');
                            document.body.appendChild(animImg);

                            // Retire l’image après 3 secondes
                            setTimeout(() => animImg.remove(), 3000);

                            disableAllDraggableImages();
        
                        
                        console.log (data.message);
                    }else {
                        alert ("erreur : "+ data.message);
                        console.log (data.message);
                    }
            

            } catch (error) {
            console.error('Erreur fetch API vote :', error);
            }
        }

    
});

document.querySelectorAll('.img_groupe').forEach(img => {
    img.addEventListener('dragstart', e => {
        e.dataTransfer.setData('idGroupe', e.target.id);
    });
});

function disableAllDraggableImages() {
    document.querySelectorAll('.img_groupe').forEach(img => {
        img.draggable = false;      // désactive le drag natif
        img.classList.add('disabled'); // optionnel : pour un style visuel (curseur grisé, etc.)
    });
}

function enableAllDraggableImages() {
    document.querySelectorAll('.img_groupe').forEach(img => {
        img.draggable = true;          // réactive le drag
        img.classList.remove('disabled'); // enlève le style grisé
    });
}


