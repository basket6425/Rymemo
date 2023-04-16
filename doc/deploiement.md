# Deploiement sur gandalf

1) naviguez vers /var/www/php et git clone le projet.

2) lancez mysql -u root -p 

3) créer un utilisateur pour acceder a adminer (dans notre cas, 'admin' et 'password')

4) créer une base de donnée 'rymemo'

5) executez toutes les commandes de dump.sql sur la base en question.

6) modifiez config.php avec le nouveau nom d'utilisateur et le prefixe d'installation.

7) ajouter les permissions 777 au dossiers et au sous-dossiers recursivement avec chmod -R 777 /var/www

8) activez le .htaccess avec les commandes suivantes :
- a2enmod rewrite
- nano /etc/apache2/sites-available/000-default.conf

<Directory /var/www> 
   Options Indexes FollowSymLinks 
   AllowOverride All 
   Require all granted 
</Directory>


- service apache2 restart