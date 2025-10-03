FROM registry.gitlab.com/102.team/booking-mates-api/composer:latest as vendor
FROM registry.gitlab.com/102.team/booking-mates-api/cli:latest

COPY . .
COPY --from=vendor /var/www/vendor /var/www/vendor

COPY dot.env .env

RUN composer dump-autoload --optimize

RUN php artisan config:clear \
 && php artisan route:clear \
 && php artisan config:cache \
 && php artisan event:cache \
 && php artisan route:cache
