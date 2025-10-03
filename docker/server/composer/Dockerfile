FROM registry.gitlab.com/102.team/booking-mates-api/cli:latest

COPY . .

COPY dot.env /var/www/.env

RUN composer install --optimize-autoloader --no-dev
