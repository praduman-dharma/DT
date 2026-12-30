# Conceptive_DeliveryDate

Adds a delivery date to the shipping step and an order comment to the payment step.

## How it works

**Delivery date**

1. `Plugin/Checkout/LayoutProcessor.php` adds the date field to the checkout.
2. `set-shipping-information-mixin.js` sends the date with the shipping address.
3. `Plugin/Checkout/ShippingInformationManagementPlugin.php` saves it in the quote.
4. `Observer/SaveDeliveryDateToOrder.php` copies it from the quote to the order.

**Order comment**

1. `Plugin/Checkout/LayoutProcessor.php` also adds the comment field.
2. `place-order-mixin.js` and `set-payment-information-mixin.js` send the comment with the payment data.
3. `Plugin/Checkout/PaymentInformationManagementPlugin.php` adds it to the order history.

`etc/db_schema.xml` adds the `delivery_date` column to `quote`, `sales_order` and `sales_order_grid`.

## Limits

- The order comment is saved only for logged-in customers. Guest checkout uses a different class, which has no plugin here.
- The date is stored in `sales_order`, but it is not shown in the admin and `sales_order_grid` is not filled.

## Install

Copy the folder to `app/code/Conceptive/DeliveryDate/` in a Magento project, then run:

```bash
bin/magento module:enable Conceptive_DeliveryDate
bin/magento setup:upgrade
bin/magento cache:flush
```
