# Magento Open Source readiness

Check an idle local copy before planning a move to Magento Open Source 2.4.9. The command reads Composer inventories and looks for local customizations. It makes no requests, runs no store code, changes no files and does not access the database. Use an isolated tools directory outside the store. Requires PHP 8.2 or newer in the PHP 8 series and Composer 2.

## Install with Composer

Create a separate directory outside the store for the [Packagist package](https://packagist.org/packages/ironlined/magento-readiness). Installation downloads dependencies. The inspection runs offline.

```sh
mkdir magento-tools
cd magento-tools
composer require --no-plugins --no-scripts ironlined/magento-readiness:1.0.0
php vendor/bin/ironlined-magento check /path/to/store --target=2.4.9 --json
```

Keep the JSON private. For a repeatable inventory check, see the [GitHub Actions example](https://github.com/Ironlined/magento-readiness-action). Use the [printable client checklist](https://ironlined.dev/magento-checker.html) for the remaining manual checks.

## Run from a tagged GitHub release

```sh
git clone --branch v1.0.0 --depth 1 https://github.com/Ironlined/magento-readiness.git
cd magento-readiness
composer install --no-plugins --no-scripts --no-dev
php bin/ironlined-magento check /path/to/store --target=2.4.9 --php=8.5.0 --database=mariadb:12.3 --opensearch=3.0
```

Run with `--help` for options or add `--json` for CI. The PHP option describes your planned destination, default 8.5.0. Choose the exact patch you intend to deploy. The database and search versions are supplied by you. If omitted, they remain manual checks.

## Read the report

* **0** means the automated checks found no issues. Manual checks still apply.
* **1** calls for review. Existing packages that reject the target PHP or Magento version may need an update. A different stock lock is expected on customized installations. Never overwrite your lock to force a match.
* **2** means incomplete inspection, unsupported option or missing data. Use a trusted local copy with readable composer.json, composer.lock and vendor/composer/installed.json. Avoid symbolic links.

This is a static preflight. It checks production lock constraints against the planned PHP and Magento versions, counts modules and themes, compares installed versions with the lock and flags files in custom code and design directories. It does not solve dependencies, execute extensions, certify compatibility, or verify production capacity. Review any differences with your developer. Check the [Adobe requirements](https://experienceleague.adobe.com/en/docs/commerce-operations/installation-guide/system-requirements) for other services. Keep package names private.

The optional Ironlined EC2 import is tested for a stock Bitnami Lightsail 2.4.8-p3 store with local media. Other versions, custom extensions, payment history and Page Builder dependencies require separate review. Use the [free checklist](https://ironlined.dev/magento-checker.html) and [rehearse checkout](https://ironlined.dev/magento-checkout-test.html). No purchase is needed to use this tool.

Run `php tests/check.php` after installing the tool dependencies. Report security issues privately to security@ironlined.dev. Independent software from Ironlined LLC, unaffiliated with Adobe.
