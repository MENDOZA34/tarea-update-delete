@echo off

echo "Ocnfigurado variable de entorno de php"
setx PATH "%PATH%;C:\xampp\php"

echo "Instalando la extension de PHP Intelephense"
call code --install-extension bmewburn.vscode-intelephense-client

echo "variable de rntorno configurado"
echo "configurara composer"

php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"

php -r "if (hash_file('sha384', 'composer-setup.php') === 'c8b085408188070d5f52bcfe4ecfbee5f727afa458b2573b8eaaf77b3419b0bf2768dc67c86944da1544f06fa544fd47') { echo 'Installer verified'.PHP_EOL; } else { echo 'Installer corrupt'.PHP_EOL; unlink('composer-setup.php'); exit(1); }"

php composer-setup.php

php -r "unlink('composer-setup.php');"

ren "composer.phar" "composer"

echo "Iniciando configuracon de proyecto"

php composer init --name="oscar/clase16" --description="Proyecto FlightPHP" --author="Oscar Cristino Mendoza Pablo" --require="php:>=8.0" --no-interaction

echo "Creando carpeta public"
md public

echo "Instalando flightPHP"
php composer require flightphp/core

echo "Inicializando servidor de Desarrollo"

echo '<?php declare(strict_types=1);' | Set-Content -Path .\public\index.php

echo Oscar Cristino Mendoza Pablo > soy.txt

php -S localhost:8000 -t ./public/