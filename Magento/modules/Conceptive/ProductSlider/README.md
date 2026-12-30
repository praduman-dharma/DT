# Conceptive_ProductSlider

Shows configurable products as a grid or a slider at the bottom of the content area on every page.

## Main files

| File | Purpose |
|---|---|
| `Block/ProductList.php` | Loads the products |
| `Helper/Data.php` | Reads the settings |
| `etc/adminhtml/system.xml` | Admin settings |
| `view/frontend/layout/default.xml` | Adds the block and the slider CSS to all pages |
| `view/frontend/templates/product_grid.phtml` | HTML of the product list and the slider options |
| `view/frontend/web/js/slick.js`, `web/css/slick/` | Slick 1.8.1, the slider library (MIT license) |

Settings: **Stores > Configuration > Conceptive Commerce > Product Slider**. You can turn it on or off and set the title, the display mode (grid or slider) and the number of products.

## Install

Copy the folder to `app/code/Conceptive/ProductSlider/` in a Magento project, then run:

```bash
bin/magento module:enable Conceptive_ProductSlider
bin/magento setup:upgrade
bin/magento cache:flush
```
