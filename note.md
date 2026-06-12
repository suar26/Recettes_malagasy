
Arrêter mariadb (libérer le port 3306):
    -sudo systemctl stop mariadb

vérifier qu’aucun autre serveur n’occupe le port 3306 :
    -sudo lsof -i :3306

Se connecter mysql:
    -sudo /opt/lampp/bin/mysql -u root

Lancer fenêtre xampp:
    -sudo /opt/lampp/manager-linux-x64.run