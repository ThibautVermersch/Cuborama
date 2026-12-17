#!/usr/bin/env sh

echo "#begin install"
cd ~/www
if [ ! -d "./vendor" ] ; then
  composer install
else
  composer update
fi
if [ ! -d "./node_modules" ] ; then
  npm install
else
  npm update
fi
npm run build
sudo fixRights $LOGNAME
if [ -f "./.env" ] ; then
  # Applique les migrations qui manquent dans la base du serveur (ne supprime aucune donnée).
  # --force : obligatoire en production, sinon Laravel demande une confirmation.
  php artisan migrate --force

  # Lien public/storage -> storage/app/public (images des œuvres, avatars, plans) : créé s'il manque
  if [ ! -L "./public/storage" ] ; then
    php artisan storage:link
  fi

  # Données de départ (tags, œuvres avec leurs images, salles Paysages et Constructions) :
  # une seule fois par serveur. Le fichier témoin évite d'écraser ensuite les modifications faites
  # depuis le site. Pour les relancer : supprimer storage/app/.donnees-initiales puis redéployer.
  if [ ! -f "./storage/app/.donnees-initiales" ] ; then
    php artisan db:seed --class=TagsSeeder --force
    php artisan db:seed --class=OeuvresSeeder --force
    php artisan db:seed --class=SallesDimensionsSeeder --force
    touch "./storage/app/.donnees-initiales"
  fi

  php artisan view:clear
  php artisan cache:clear
  php artisan config:clear
fi
echo "#end install"
