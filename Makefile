### ——————————————————————————————————————————————————————————————————
### —— Paddock Project Makefile
### ——————————————————————————————————————————————————————————————————

include vendor/badpixxel/php-sdk/make/sdk.mk

COMMAND ?= echo "Aucune commande spécifiée"
COLOR_CYAN := $(shell tput setaf 6)
COLOR_RESET := $(shell tput sgr0)

BOX_VERSION ?= 4.7.0

.PHONY: upgrade
upgrade:
	$(MAKE) up
	$(MAKE) all COMMAND="composer update -q || composer update"

.PHONY: verify
verify:	# Verify Code in All Containers
	$(MAKE) up
	$(MAKE) all COMMAND="composer update -q || composer update"
	$(MAKE) all COMMAND="php bin/grumphp run --testsuite=travis"
	$(MAKE) all COMMAND="php bin/grumphp run --testsuite=csfixer"
	$(MAKE) all COMMAND="php bin/grumphp run --testsuite=phpstan"
	$(MAKE) all COMMAND="php bin/phpunit"

.PHONY: phpstan
phpstan:	# Execute Php Stan in All Containers
	$(MAKE) all COMMAND="php bin/grumphp run --testsuite=phpstan"

.PHONY: test
test: 	## Execute Functional Test in All Containers
	$(MAKE) up
	$(MAKE) all COMMAND="php bin/phpunit"

.PHONY: all
all: # Execute a Command in All Containers
	@$(foreach service,$(shell docker compose config --services | grep "^sf" | sort), \
		set -e; \
		echo "$(COLOR_CYAN) >> Executing '$(COMMAND)' in container: $(service) $(COLOR_RESET)"; \
		docker compose exec $(service) bash -c "$(COMMAND)"; \
	)

### ——————————————————————————————————————————————————————————————————
### —— Static Binary Build (builder image: php + composer + box + micro.sfx)
### ——————————————————————————————————————————————————————————————————

.PHONY: builder
builder:	## Build the Paddock Builder Image (only when PHP/extensions change)
	docker compose build builder

.PHONY: binary
binary:	## Build Paddock Standalone Binary => dist/paddock
	docker compose run --rm -u $(shell id -u):$(shell id -g) builder
	@ls -lh dist/paddock
