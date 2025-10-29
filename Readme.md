Le site permet aux utilisateurs de découvrir plusieurs groupes de musique ainsi que leur discographie.  

Après inscription, chaque utilisateur peut voter pour son groupe préféré.

Fonctionnalités principales : 

- Consultation des groupes et de leur discographie  
- Système d’inscription et de connexion utilisateur  
- Possibilité de voter pour un groupe  
- Suppression de son vote
-Possibilité de se connecter en tant que « superadmin » pour accéder à la réinitialisation de la        base de donnée.

Avant de cloner le projet, assurez-vous d’avoir les éléments suivants installés sur votre machine :

- Un ordinateur sous Linux (Ubuntu recommandé)
-  XAMPP (ou équivalent Apache + PHP + MySQL)
-  Un éditeur de code (VS Code, Sublime Text, PhpStorm, etc.)
-  Un compte GitLab avec accès au dépôt du projet

Étape 1 : 

- Si vous n’en possédez pas déjà une, générer une clef SSH en tapant la commande suivante dans le terminal :

                              ssh-keygen -t ed25519 -C "votre.email@example.com"

- Puis appuyer sur la touche « entrée » à chaque question.

- Une fois générée, copier la clef publique et connectez-vous à votre compte Gitlab.

- Allez dans Paramètres → SSH Keys puis cliquez sur le bouton Add new Key
    • Collez la clé copiée et suivez les instructions 
    • Cliquez sur Add key

Etape 2 :

Dans votre terminal, placez vous dans le dossier htdocs de XAMPP en tapant :
 
                                                  cd/opt/lampp/htdocs

Puis clonez le projet en tapant : 

git clone ssh://git@git.uha4point0.fr:22222/UHA40/fil-rouge-2024/4.0.1/cyril.baque.git





Etape 3 :

Le projet se trouve dans le dossier :  Fil_Rouge_Cyril.

Avant de lancer le site assurez vous que XAMPP est bien démarrer sinon tapez ceci dans le terminal :

			sudo /opt/lampp/lampp start 

Dans le dossier Admin vous trouverez le fichier pour initialiser la base de donnée : connectDB.php 

Vous pouvez consulter ou modifier les identifiants et mots de passe en ouvrant ce document dans un éditeur de code.

Au lancement ce fichier créé un nouvel utilisateur MySQL, la base de donnée du site ainsi qu’un utilisateur « superadmin » avec lequel vous pourrez vous connecter au site et accéder au bouton de réinitialisation. 
Une fois ce fichier exécuté vous pouvez lancer le site en exécutant la page accueil.php.

Vous pouvez désormais vous connecter en tant que « superadmin » ou créer un nouveau profil. 

Une fois connecter essayez de voter pour un des groupes proposé. 

La page d’accueil se mettra a jour en affichant l’image du groupe ayant reçu le plus de vote.
 











