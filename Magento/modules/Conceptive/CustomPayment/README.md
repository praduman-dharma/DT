# Conceptive_CustomPayment

Adds an offline payment method called "Custom Payment" to the checkout.

## Main files

| File | Purpose |
|---|---|
| `Model/PaymentMethod.php` | The payment method, code `custompayment` |
| `etc/config.xml` | Default values: enabled, title, order status |
| `etc/adminhtml/system.xml` | Admin settings |
| `view/frontend/layout/checkout_index_index.xml` | Adds the method to the payment step |
| `view/frontend/web/js/view/payment/` | JavaScript that shows the method |
| `view/frontend/web/template/payment/customtemplate.html` | HTML of the method |

Settings: **Stores > Configuration > Sales > Payment Methods > Custom Payment Method**

## Install

Copy the folder to `app/code/Conceptive/CustomPayment/` in a Magento project, then run:

```bash
bin/magento module:enable Conceptive_CustomPayment
bin/magento setup:upgrade
bin/magento cache:flush
```
