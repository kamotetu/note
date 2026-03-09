up-build:
	docker compose up --build
up:
	docker compose up
down:
	docker compose down -v
ssh:
	docker compose exec -w /var/www app bash
build:
	docker compose build
build--no-cache:
	docker compose build --no-cache
mac-up-build:
	docker compose -f docker-compose-mac.yml up --build
mac-up:
	docker compose -f docker-compose-mac.yml up
mac-down:
	docker compose -f docker-compose-mac.yml down -v
mac-ssh:
	docker compose -f docker-compose-mac.yml exec -w /var/www app bash
mac-build:
	docker compose -f docker-compose-mac.yml build
mac-build--no-cache:
	docker compose -f docker-compose-mac.yml build --no-cache
