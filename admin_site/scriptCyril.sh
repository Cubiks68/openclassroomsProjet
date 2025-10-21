#!/usr/bin/bash

GIT_REPO="ssh://git@git.uha4point0.fr:22222/UHA40/fil-rouge-2024/4.0.1/cyril.baque.git"
DEPLOY_SITE="/opt/lampp/htdocs/Fil_Rouge_Cyril"
XAMPP_PATH="/opt/lampp"
SSH_KEY_PATH="${HOME}/.ssh/id_rsa"
BRANCH="PRO401-9"


#copier clé SSH sur le serveur 
#vérifier quelle a bien été copiée
if [ ! -f "$SSH_KEY_PATH" ]; then 
        echo " Clef SSH absente"
        exit 1
    else 
        echo " Clef SSH présente"
fi


#vérifier que Xampp est présent sur le serveur 
if [ ! -d "$XAMPP_PATH" ]; then 
        echo "XAMPP absent "
        exit 1
    else 
        echo "Démarrage de XAMPP"
        sudo /opt/lampp/lampp start
fi

#vérifier que Git est présent

if  command -v git >/dev/null 2>&1; then 
        echo "Git présent"
else 
    echo "Git absent"
    exit 1
fi


if [ ! -d "$DEPLOY_SITE" ]; then
    git clone -b "$BRANCH" "$GIT_REPO" "$DEPLOY_SITE"
        if [ "$?" -eq 0 ]; then
            echo "Le projet a bien été cloné"
            echo " Le projet est accessible a l'adresse : http://localhost/Fil_Rouge_Cyril"
        else 
            echo "Le projet n'a pas pu être cloné" 
            exit 1
        fi 
    else 
        echo "Mise à jour du projet dans $DEPLOY_SITE..."
            cd "$DEPLOY_SITE" || exit 1
            git fetch origin "$BRANCH"
            git checkout "$BRANCH"
            git pull origin "$BRANCH"
        if [ "$?" -eq 0 ]; then
            echo "Le projet a été mis à jour avec succés"
            echo " Le projet est accessible a l'adresse : http://localhost/Fil_Rouge_Cyril"
        else echo "Le projet n'a pas pu être mis à jour"
        fi
fi 





#permet d'ouvrir le projet dans le navigateur par defaut en arrière plan
xdg-open "http://localhost/Fil_Rouge_Cyril/admin_site/init_db.php" >/dev/null 2>&1 &
xdg-open "http://localhost/Fil_Rouge_Cyril/accueil.php" >/dev/null 2>&1 &







