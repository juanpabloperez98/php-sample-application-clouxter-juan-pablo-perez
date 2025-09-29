# Variables
DOCKER_COMPOSE = docker-compose
APP_SERVICE = app
IMAGE_NAME = tu_usuario_dockerhub/php_app
TAG = latest

# Instala dependencias PHP (dentro del contenedor)
install:
	$(DOCKER_COMPOSE) run --rm $(APP_SERVICE) composer install --no-dev --optimize-autoloader

# Levanta todo en segundo plano
up:
	$(DOCKER_COMPOSE) up -d

# Baja todo (pero conserva volúmenes)
down:
	$(DOCKER_COMPOSE) down

# Baja todo y limpia volúmenes (DB, etc.)
restart-clean:
	$(DOCKER_COMPOSE) down -v && $(DOCKER_COMPOSE) up --build -d

# Ver logs en vivo de la app
logs:
	$(DOCKER_COMPOSE) logs -f $(APP_SERVICE)

# Ejecuta un bash dentro del contenedor app
shell:
	$(DOCKER_COMPOSE) exec $(APP_SERVICE) bash

# Construye la imagen con nombre y tag
build:
	docker build -t $(IMAGE_NAME):$(TAG) .

# Sube la imagen a Docker Hub
push: build
	docker push $(IMAGE_NAME):$(TAG)
