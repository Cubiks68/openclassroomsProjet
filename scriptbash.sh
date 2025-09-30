#!/bin/bash

# URL du dépôt GitLab
GIT_REPO="https://gitlab.com/utilisateur/mon_site.git"

# Dossier temporaire pour récupérer le projet
PROJECT_DIR="$HOME/mon_site"

# Dossier Apache
APACHE_DIR="/var/www/html/mon_site"

# Fonction pour afficher un message d'erreur
function error_exit {
    echo "❌ Erreur : $1"
    exit 1
}

# Vérifie que git est installé
command -v git >/dev/null 2>&1 || error_exit "git n'est pas installé."

# Téléchargement ou mise à jour du projet
if [ -d "$PROJECT_DIR/.git" ]; then
    echo "🔄 Mise à jour du projet depuis GitLab..."
    cd "$PROJECT_DIR" || error_exit "Impossible d'accéder au dossier $PROJECT_DIR"
    git pull || error_exit "Échec de la mise à jour depuis GitLab."
else
    echo "⬇️ Clonage du projet depuis GitLab..."
    git clone "$GIT_REPO" "$PROJECT_DIR" || error_exit "Échec du clonage depuis GitLab."
fi

# Déploiement dans Apache
echo "📂 Déploiement du site sur Apache..."
sudo rm -rf "$APACHE_DIR"
sudo cp -r "$PROJECT_DIR" "$APACHE_DIR" || error_exit "Impossible de copier les fichiers."
sudo chown -R www-data:www-data "$APACHE_DIR"
sudo chmod -R 755 "$APACHE_DIR"

# Vérifie qu'Apache est actif
if systemctl is-active --quiet apache2; then
    echo "✅ Le site a été déployé avec succès !"
    echo "🌐 Accédez à votre site : http://localhost/mon_site"
else
    error_exit "Apache n'est pas actif. Lancez-le avec : sudo systemctl start apache2"
fi
