FROM registry.gitlab.com/102.team/booking-mates-api/cli:latest

COPY . .
COPY .env.example .env

RUN composer install
RUN php artisan key:generate

RUN touch phpunit-report.xml phpunit-coverage.xml

RUN chmod 777 phpunit-report.xml phpunit-coverage.xml
