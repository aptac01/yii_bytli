# установка зависимостей
composer install --no-interaction --optimize-autoloader

## получение фалов yii из темплейта проекта
#composer create-project --prefer-dist yiisoft/yii2-app-basic /var/www/composer_template

cp config/params.example.php config/params.php

source .deploy_scripts/wait_for_db.sh
wait_for_db

# Миграции и сидеры
php yii migrate --interactive=0
