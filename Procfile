release: php bin/console cache:clear && php bin/console cache:warmup && php bin/console asset-map:compile --env=prod  && php bin/console assets:install && php bin/console importmap:install && php bin/console asset-map:compile --env=prod && php bin/console doctrine:migrations:migrate --no-interaction

web: heroku-php-apache2 public/
