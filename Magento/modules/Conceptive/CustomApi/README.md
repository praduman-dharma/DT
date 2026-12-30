# Conceptive_CustomApi

A simple REST API endpoint that returns the value you send.

## Main files

| File | Purpose |
|---|---|
| `etc/webapi.xml` | Defines the URL and who can use it |
| `Api/CustomInterface.php` | The service contract |
| `Model/Api/Custom.php` | The code that runs |
| `etc/di.xml` | Connects the interface to the class |

## Example

```bash
curl -X POST "https://yourstore.com/rest/V1/custom/custom-api/" \
  -H "Content-Type: application/json" \
  -d '{"value": "Hello"}'
```

The response is a JSON string with `success` and `message`. The endpoint is `anonymous`, so it works without a login.

## Install

Copy the folder to `app/code/Conceptive/CustomApi/` in a Magento project, then run:

```bash
bin/magento module:enable Conceptive_CustomApi
bin/magento setup:upgrade
bin/magento cache:flush
```
