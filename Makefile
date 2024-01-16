
####### VARS #######

#include .env
#export $(shell sed 's/=.*//' .env)

#ifeq ($(APP_ENV), production)
# TYPE_ENV := prod
#else
# TYPE_ENV := dev
#endif

####### DOCKER #######



up-swarm: 
	docker compose -f docker-compose.dev.yml  up -d



down-swarm:

	docker compose -f docker-compose.dev.yml stop ${service}


null:
	docker compose build --no-cache

docker-stop:
	docker compose  stop ${service}

docker-down:
	docker compose  down


docker-build:
	docker compose  up --build -d ${service}

build: docker-build

docker-build-no-deps:
	docker-compose  up --build -d --no-deps ${service}

docker-log:
	docker compose  logs ${service}

php:
	docker compose  exec spt-cli bash

queue-restart:
	docker compose  exec -u root -T php-fpm supervisorctl restart queue


node:
	docker compose exec spt-node bash


dev:
	docker compose  exec -it spt-cli  php artisan serve --host 0.0.0.0 --port 8000



php-swarm:
	docker compose  exec spt2-cli bash

node-swarm:     
	docker compose  exec spt2-node bash



rnginx:   docker compose -f docker-compose.dev.yml up   -d --no-deps --build spt2nginx




