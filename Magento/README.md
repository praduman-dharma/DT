# Magento 2

Notes, custom modules, practice code and patches for Magento 2.

| Folder | Content |
|---|---|
| `notes/` | Notes by topic, see below |
| `modules/Conceptive/` | Learning modules, one feature each. Every module has its own README |
| `modules/Ict/` | Complete modules for real store features |
| `app/` | Modules, themes and language packs used for learning. See [app/README.md](app/README.md) |
| `patches/` | Patches for Magento 2.4.7 |
| `scripts/` | PHP scripts to run a Magento command without terminal access and to read an encrypted config value. Browser console scripts to sort attribute options, find missing images and show placeholder images |
| `resources/` | Installation slides and general notes (Word, PowerPoint) |

## Notes

| Folder | Topics |
|---|---|
| `01-setup/` | Install Magento on Windows, Elasticsearch, OpenSearch, Grunt, Hyvä theme, upgrade Magento |
| `02-commands/` | Magento, Linux, Git, MySQL and server commands |
| `03-development/` | Developer guide, training plan, design patterns, plugins, view models, ACL, cron, code patches, setup patches |
| `04-api-and-graphql/` | API permissions, authentication, GraphQL basics and queries |
| `05-interview/` | PHP and Magento questions, job preparation, useful websites |

To install PHP, see [How to Install PHP on Ubuntu](../Ubuntu/guides/how-to-install-php.md).

## Modules

### Conceptive

| Module | Purpose |
|---|---|
| `CheckoutField` | Checkbox in the checkout, saved with the order |
| `CustomApi` | REST API endpoint |
| `CustomCache` | Custom cache type |
| `CustomCommand` | Custom `bin/magento` command |
| `CustomGrid` | Admin grid and form |
| `CustomIndexer` | Custom indexer |
| `CustomPayment` | Payment method |
| `CustomShipping` | Shipping method |
| `DeliveryDate` | Delivery date and order comment in the checkout |
| `GraphQl` | Custom GraphQL queries |
| `NewProductType` | Custom product type |
| `ProductSlider` | Product grid or slider |

### Ict

| Module | Purpose |
|---|---|
| [`CombinedDiscount`](modules/Ict/CombinedDiscount/README.md) | Adds a volume discount and a coupon percentage together, instead of one after the other |
| [`SendPulse`](modules/Ict/SendPulse/README.md) | Sends customers, newsletter subscribers, orders and abandoned carts to SendPulse |

## Patches

| File | Fixes |
|---|---|
| `BUNDLE-3357-unable-to-filter-order-in-admin-by-date.patch` | Error when you filter orders by date in the admin |
| `dev-di-info-command-fix.patch` | Error in the `dev:di:info` command |

## Scripts

Copy a script to the Magento root folder before you run it. Delete it afterwards, because anyone who can open its URL can run the command.
