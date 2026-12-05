# Beehexa Base — Magento 2 module

[![Latest Stable Version](https://img.shields.io/packagist/v/beehexacorp/magento-base.svg)](https://packagist.org/packages/beehexacorp/magento-base)
[![Total Downloads](https://img.shields.io/packagist/dt/beehexacorp/magento-base.svg)](https://packagist.org/packages/beehexacorp/magento-base)
[![PHP Version](https://img.shields.io/packagist/php-v/beehexacorp/magento-base.svg)](https://packagist.org/packages/beehexacorp/magento-base)
[![License](https://img.shields.io/packagist/l/beehexacorp/magento-base.svg)](https://github.com/beehexacorp/magento-base/blob/master/LICENSE)

`beehexacorp/magento-base` is the shared foundation used by Beehexa's Magento 2 extensions
([HexaSync connector](https://packagist.org/packages/beehexacorp/module-hexasync),
[Webhook](https://packagist.org/packages/beehexacorp/module-webhook),
[HexaSync Metrics](https://packagist.org/packages/beehexacorp/module-hexasync-metrics)).
It adds the **Beehexa Corp** admin menu, a shared **Configuration** section, and a news fetcher — so the
other modules plug in consistently.

- **Website:** https://www.beehexa.com/
- **Docs:** https://www.beehexa.com/resources/open-source/magento-base/

## Requirements

| | Supported |
|---|---|
| Magento | 2.3 / 2.4 (`magento/framework >= 102.0`) |
| PHP | 7.2, 8.0, 8.1 |

## What it does

- Registers the **Beehexa Corp** admin menu and shared configuration section used by all Beehexa modules.
- Fetches Beehexa news into the admin (cron `beehexa_base_fetching_news`).

## Installation

> In production add the `--keep-generated` option to `setup:upgrade`.

### Composer (recommended)

```bash
composer require beehexacorp/magento-base
php bin/magento module:enable Beehexa_Base
php bin/magento setup:upgrade
php bin/magento cache:flush
```

### Manual (zip)

1. Unzip into `app/code/Beehexa/Base`.
2. `php bin/magento module:enable Beehexa_Base`
3. `php bin/magento setup:upgrade`
4. `php bin/magento cache:flush`

## Configuration

`Stores > Configuration > Beehexa Corp`

## More from Beehexa

| Module | Purpose |
|---|---|
| [beehexacorp/module-hexasync](https://github.com/beehexacorp/magento-hexasync) | Connect Magento 2 to the HexaSync integration platform |
| [beehexacorp/module-webhook](https://github.com/beehexacorp/magento2-webhook) | Push Magento events to any webhook endpoint |
| [beehexacorp/module-hexasync-metrics](https://github.com/beehexacorp/module-hexasync-metrics) | HexaSync health dashboard and reports |

Part of [Beehexa's open-source work](https://www.beehexa.com/resources/open-source/magento-base/).

## License

OSL-3.0 / AFL-3.0
