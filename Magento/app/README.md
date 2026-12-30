# Learning Code

Modules, themes and language packs used for learning Magento 2. The folders follow the same structure as `app/` in a Magento project, so you can copy a folder to the same place there.

## Modules (`code/`)

Practice modules:

| Module | What it shows |
|---|---|
| `AB/Dharma` | Lists the products of a category with Ajax |
| `Another/HelloWorld` | A simple controller, and an export of products to an Excel file |
| `CC/CustomOrderColumn` | Extra columns in the admin order grid: product image, name, price, quantity and status |
| `Emipro/Custom` | A frontend inquiry form, and an admin grid and form |
| `GT/Evob` | A custom event with an observer |
| `Meetanshi/Extension` | A frontend form that saves records, a list to view and delete them, and an admin grid |
| `RH/UiExample` | An admin grid and form for blog posts built with UI components, plus system settings |
| `Techone/Ajaxtutorial` | Adds two numbers with Ajax |

Ready-made modules:

| Module | What it does |
|---|---|
| `ET/Base`, `ET/Theme` | Base files, settings and demo content for the eTrend theme |
| `Flurrybox/EnhancedPrivacy` | GDPR tools: customers can export or delete their data. It also needs the module `Flurrybox_Core` |
| `Harrigo/EverCrumbs` | Always shows breadcrumbs on product pages. Made for Magento 2.2.5 and older |

Files with `bkp` or `bk` in the name are older versions, kept for reference. Magento does not use them.

## Themes (`design/frontend/Mageplaza/`)

All three themes use `Magento/blank` as the parent.

| Theme | Content |
|---|---|
| `simple` | An extra "About Us" link in the footer |
| `medium` | Logo, banners from CMS blocks, a page layout with a double footer, and its own CSS |
| `advance` | Layout changes, logo and favicon |

## Language Packs (`i18n/Mageplaza/`)

| Folder | Language |
|---|---|
| `ar_SA` | Arabic |
| `fr_FR` | French |
| `he_IL` | Hebrew |
| `ru_RU` | Russian |
