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

dropZone.addEventListener('drop', async(e) => {
    e.preventDefault();
    e.stopPropagation();
    dropZone.classList.remove('shadow');

    const idGroupe = e.dataTransfer.getData('idGroupe');
    console.log("ID du groupe déposé :", idGroupe);
        if(idGroupe){
            try {
                const response = await fetch('api/api_votes.php',{
                    method: 'POST',
                    headers: {
                    'Content-Type': 'application/x-www-form-urlencoded', 
                    },
                    body: new URLSearchParams({
                    id_groupe: idGroupe
                    })
                });
            if (!response.ok) {
                throw new Error('Erreur lors du vote');
            }
            
            const result = await response.text();
            console.log('Réponse API vote :', result);
            } catch (error) {
            console.error('Erreur fetch API vote :', error);
            }
        }

    
        
    

    
    const img = document.getElementById(idGroupe);
    if (img) {
        const clone = img.cloneNode(true);
        clone.draggable = false; // empêche de redragger l’image
        dropZone.innerHTML = ''; // vide la zone
        dropZone.appendChild(clone); // ajoute la copie
    }
});

document.querySelectorAll('.img_groupe').forEach(img => {
    img.addEventListener('dragstart', e => {
        e.dataTransfer.setData('idGroupe', e.target.id);
    });
});
