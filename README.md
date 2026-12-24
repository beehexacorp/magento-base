# Beehexa Base — Magento 2 module

[![Latest Stable Version](https://img.shields.io/packagist/v/beehexa/magento-base.svg)](https://packagist.org/packages/beehexa/magento-base)
[![Total Downloads](https://img.shields.io/packagist/dt/beehexa/magento-base.svg)](https://packagist.org/packages/beehexa/magento-base)
[![PHP Version](https://img.shields.io/packagist/php-v/beehexa/magento-base.svg)](https://packagist.org/packages/beehexa/magento-base)
[![License](https://img.shields.io/github/license/beehexacorp/magento-base.svg)](LICENSE)

`beehexa/magento-base` is the shared foundation used by Beehexa's Magento 2 extensions
([HexaSync connector](https://packagist.org/packages/beehexa/module-hexasync),
[Webhook](https://packagist.org/packages/beehexa/module-webhook)): it adds the **Beehexa** configuration tab with
the **Beehexa Corp** section that the other modules put their settings in, plus a shared logger and config helper,
so the other modules plug in consistently.

- **Website:** https://www.beehexa.com/
- **Docs:** https://www.beehexa.com/resources/open-source/magento-base/

## Requirements

| | Supported |
|---|---|
| Magento | 2.4 (`magento/framework >= 102.0`) |
| PHP | 8.2, 8.3, 8.4, 8.5 |

## Installation

> In production add the `--keep-generated` option to `setup:upgrade`.

### Composer (recommended)

```bash
composer require beehexa/magento-base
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

`Stores > Configuration > Beehexa > Beehexa Corp`

This module adds no settings of its own. The HexaSync and Webhook modules add their own groups to this section;
Magento hides the section while it has no groups.

## Usage

- **Configuration tab and section:** the `beehexa` tab and section in `etc/adminhtml/system.xml`, shared by all Beehexa
  modules.
- **Shared logger and helper:** the `BeehexaVirtualLogger` virtual type writes to `var/log/beehexa.log`;
  `Beehexa\Base\Helper\Data` reads values under the `beehexa/` config prefix.
- **Admin menu:** the top-level **HexaSync** admin menu (`Beehexa_Base::top_level`) that the HexaSync module's
  Sync Log page sits under.

## Changelog

### 2.4.5

- Allow PHP 8.5 (`~8.5.0`), as required by the Magento Marketplace validator for Magento 2.4.9.

### 2.4.4

- `master` now carries the full module: the `2.4.6` branch (HexaSync admin menu, PHP 8.2+) is merged in and releases
  are cut from `master` from here on.

### 2.4.3 / 2.3.3

- Removed the "Fetching Beehexa's News" feature (cron job `beehexa_base_fetching_news`, the admin notification and
  the **Enable** setting). It read posts from the WordPress REST API on beehexa.com, which no longer runs WordPress.
  A data patch removes the stored last post and the old config value on `setup:upgrade`.

## More from Beehexa

| Module | Purpose |
|---|---|
| [beehexa/module-hexasync](https://github.com/beehexacorp/magento-hexasync) | Connect Magento 2 to the HexaSync integration platform |
| [beehexa/module-webhook](https://github.com/beehexacorp/magento2-webhook) | Push Magento events to any webhook endpoint |
| [beehexa/module-hexasync-metrics](https://github.com/beehexacorp/module-hexasync-metrics) | HexaSync health dashboard and reports |

Part of [Beehexa's open-source work](https://www.beehexa.com/resources/open-source/magento-base/).

## About Beehexa

[Beehexa](https://www.beehexa.com/) builds HexaSync, an integration platform that keeps
e-commerce stores in sync with ERP, CRM, POS and accounting systems.

**[Company profile](https://www.beehexa.com/resources/slides/company-profile/)** · [Website](https://www.beehexa.com/) · support@beehexa.com

## License

[MIT](LICENSE)
