# Commands

Artisan commands registered by this package. All live in `src/Console/`.

| Command | Purpose |
|---|---|
| `laravel-base:install` | Prepare the project: config, locale, `routes/api.php` and the base `Controller` |
| `make:domain {name}` | Generate the Model, Controller, Service, Repository, DTOs and Requests of a domain |
| `domain:docs {name?}` | Regenerate the OpenAPI class of a domain from its Requests and table columns |

## `laravel-base:install`

Class: `InstallCommand`. Safe to run more than once.

| Option | Default | Description |
|---|---|---|
| `--locale=` | `pt_BR` | Default application locale |
| `--fallback=` | `en` | Fallback locale |
| `--with-lang` | off | Publish the translation files to `lang/vendor/laravel-base` |
| `--with-agents` | off | Publish the AI agent guide to `AGENTS.md` |
| `--force` | off | Overwrite already published files |

Details: [install-and-configuration.md](install-and-configuration.md).

## `make:domain`

Class: `MakeDomainCommand`.

| Argument / option | Description |
|---|---|
| `name` | Entity name, e.g. `Post` |
| `--no-routes` | Do not register the routes in `routes/api.php` |
| `--no-docs` | Do not generate the OpenAPI classes in `app/Docs` |
| `--no-migration` | Do not create the migration of the domain |

When `routes/api.php` is missing, the command creates it through `install:api`, adds the shared `v1` group and then registers the routes inside it. Details: [make-domain.md](make-domain.md).

## `domain:docs`

Class: `DomainDocsCommand`.

| Argument | Description |
|---|---|
| `name` (optional) | Entity name, e.g. `Post`. Omit to generate every domain |

It rewrites the whole `{Name}Docs.php`, so manual edits are lost. A domain without a model or table prints an error and is skipped. Details: [make-domain.md](make-domain.md).
