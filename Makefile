DOCKER_COMPOSE_FILE = docker compose -f ./docker-compose.yml

up: u
down: d
dn: d

# DEV
u: up
d: down
init: build up
cli: console

# TOOLS
good: clear cda
clear: clean rm-cache
prune: docker-clear

clean:
	$(DOCKER_COMPOSE_FILE) exec api php artisan optimize:clear
rm-cache:
	$(DOCKER_COMPOSE_FILE) exec api php artisan cache:clear
ci:
	$(DOCKER_COMPOSE_FILE) exec api composer install
cda:
	$(DOCKER_COMPOSE_FILE) exec api composer dump-autoload

docker-clear:
	docker image prune -a
	docker system prune -a

# DEV
build:
	$(DOCKER_COMPOSE_FILE) build
bapi:
	$(DOCKER_COMPOSE_FILE) build api
bnc:
	$(DOCKER_COMPOSE_FILE) build --no-cache
banc:
	$(DOCKER_COMPOSE_FILE) build api --no-cache
up:
	$(DOCKER_COMPOSE_FILE) up -d
down:
	$(DOCKER_COMPOSE_FILE) down
stats:
	$(DOCKER_COMPOSE_FILE) ps
console:
	$(DOCKER_COMPOSE_FILE) exec api bash
tinker:
	$(DOCKER_COMPOSE_FILE) exec api php artisan tinker
cli-db:
	$(DOCKER_COMPOSE_FILE) exec mysql bash
migrate:
	$(DOCKER_COMPOSE_FILE) exec api php artisan migrate
fresh:
	$(DOCKER_COMPOSE_FILE) exec api php artisan migrate:fresh --seed


unit-base:
	docker buildx build --platform=linux/amd64,linux/arm64 --push -t registry.gitlab.com/102.team/booking-mates-api/unit:latest ./docker/hub/unit
cli-base:
	docker buildx build --platform=linux/amd64,linux/arm64 --push -t registry.gitlab.com/102.team/booking-mates-api/cli:latest ./docker/hub/cli
