UPLOAD_HOST=phpgeo.marcusjaschen.de
UPLOAD_PATH=phpgeo.marcusjaschen.de

PHP ?= php
HUGO ?= hugo

.PHONY: docs
docs:
	rm -Rf build/documentation
	$(HUGO) --source documentation --destination ../build/documentation --minify --printPathWarnings --panicOnWarning

.PHONY: serve-docs
serve-docs:
	$(HUGO) server --source documentation --port 8000 --disableFastRender --renderToMemory

.PHONY: clean
clean:
	rm -Rf build

.PHONY: upload_docs
upload_docs: docs
	rsync --recursive --delete build/documentation/ $(UPLOAD_HOST):$(UPLOAD_PATH)/

.PHONY: ci coding-standards composer-validate lint sniff static-analysis static-analysis-psalm unit-tests
ci:
	composer ci

coding-standards: sniff

composer-validate:
	composer ci:composer-validate

lint:
	composer ci:lint

sniff:
	composer ci:sniff

static-analysis-psalm: static-analysis

static-analysis:
	composer ci:phpstan

unit-tests:
	composer ci:tests
