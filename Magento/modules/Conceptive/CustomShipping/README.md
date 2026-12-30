# Conceptive_CustomShipping

Adds a shipping method with a fixed price to the checkout.

## Main files

| File | Purpose |
|---|---|
| `Model/Carrier/Custom.php` | Calculates the shipping price in `collectRates()` |
| `etc/config.xml` | Default values: enabled, title, price 15.00 |
| `etc/adminhtml/system.xml` | Admin settings |

The carrier code is `customshipping`.

Settings: **Stores > Configuration > Sales > Delivery Methods > Custom Shipping**

## Install

Copy the folder to `app/code/Conceptive/CustomShipping/` in a Magento project, then run:

```bash
bin/magento module:enable Conceptive_CustomShipping
bin/magento setup:upgrade
bin/magento cache:flush
```
