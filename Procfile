release: php bin/console doctrine:migrations:migrate --no-interaction && php bin/console cache:clear && php bin/console cache:warmup

web: heroku-php-apache2 public/
