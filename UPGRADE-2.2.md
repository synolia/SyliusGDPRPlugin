# UPGRADE FROM `v2.1.X` TO `v2.2.0`

## Requirements

* Symfony 6.4 is no longer supported: the minimum required version is now Symfony 7.4.
* PHP 8.2 is supported again (with Sylius 2.2 and Symfony 7.4).

## Bundle structure

The resources moved from `src/Resources` to the root of the plugin, like in the other Synolia plugins:
`config/`, `templates/` and `translations/`.

Update the imports of your application:

* `@SynoliaSyliusGDPRPlugin/Resources/config/app/config.yaml` becomes `@SynoliaSyliusGDPRPlugin/config/config.yaml`.
* `@SynoliaSyliusGDPRPlugin/Resources/config/routes.yaml` becomes `@SynoliaSyliusGDPRPlugin/config/routes.yaml`.

The template names (`@SynoliaSyliusGDPRPlugin/...`) do not change.
If you overrode a template in `templates/bundles/SynoliaSyliusGDPRPlugin/`, nothing changes either.
