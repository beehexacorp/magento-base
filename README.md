# Beehexa Magento 2 base module

#### Website: https://www.beehexa.com/

``beehexa/magento-base``

Shared foundation for Beehexa's Magento 2 modules ([HexaSync connector](https://github.com/beehexacorp/magento-hexasync),
[Webhook](https://github.com/beehexacorp/magento2-webhook)). It adds the pieces the other modules plug into:

 - the **Beehexa** configuration tab and the **Beehexa Corp** section (`Stores > Configuration > Beehexa > Beehexa Corp`);
   the other modules add their own groups to this section,
 - the top-level **HexaSync** admin menu that the HexaSync module's pages sit under,
 - a shared logger (`BeehexaVirtualLogger`, writes to `var/log/beehexa.log`) and a small config helper
   (`Beehexa\Base\Helper\Data`).

## Requirements

| | Supported |
|---|---|
| Magento | 2.4 (`magento/framework >= 102.0`) |
| PHP | 8.2, 8.3, 8.4 |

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

## Changelog

### 2.4.3

- Removed the "Fetching Beehexa's News" feature (cron job `beehexa_base_fetching_news`, the admin notification and
  the **Enable** setting). It read posts from the WordPress REST API on beehexa.com, which no longer runs WordPress.
  A data patch removes the stored last post and the old config value on `setup:upgrade`.

## License

See `LICENSE.txt` (OSL-3.0) and `LICENSE_AFL.txt` (AFL-3.0).
