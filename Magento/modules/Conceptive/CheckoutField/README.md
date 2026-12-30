# Conceptive_CheckoutField

Adds a "Check to Agree" checkbox to the payment step of the checkout and saves the answer with the order.

## How it works

1. `view/frontend/web/js/checkout/customJs.js` shows the checkbox and sends its value by Ajax when it changes.
2. `Controller/Checkout/saveInQuote.php` saves the value in the quote.
3. `Observer/PlaceOrder.php` copies it from the quote to the order (event `sales_model_service_quote_submit_before`).
4. `Plugin/OrderGridUpdater.php` copies it to the order grid table.

The admin sees it on the order page and in the order grid, in the column "Agreed To Terms".

`Setup/InstallSchema.php` adds the `agree` column to `quote`, `sales_order` and `sales_order_grid`.

## Install

Copy the folder to `app/code/Conceptive/CheckoutField/` in a Magento project, then run:

```bash
bin/magento module:enable Conceptive_CheckoutField
bin/magento setup:upgrade
bin/magento cache:flush
```
