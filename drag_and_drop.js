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

dropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    e.stopPropagation();
    dropZone.classList.remove('shadow');

    const idGroupe = e.dataTransfer.getData('idGroupe');
    console.log("ID du groupe déposé :", idGroupe);

    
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
