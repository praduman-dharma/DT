# How to Install the Hyvä Theme

> Reference: [Hyvä - Getting Started](https://docs.hyva.io/hyva-themes/getting-started/index.html)

Run all commands in the Magento root directory.

## Requirements

* Magento 2.4.4-p9, 2.4.5-p8, 2.4.6-p7, 2.4.7-p1 or higher.
* PHP 8.1 to 8.4.
* Node.js 20 or higher on the development machine, to build the Tailwind CSS.
* A Hyvä licence key. Register at [hyva.io](https://www.hyva.io) and create the key in your account.

If your default PHP version does not match the project, put the correct one in front of each command:

```sh
php8.4 /usr/bin/composer require hyva-themes/magento2-default-theme
php8.4 bin/magento setup:upgrade
```

## Step 1: Add the Licence Key

Replace `YOUR_LICENCE_KEY` with your own key:

```sh
composer config --auth http-basic.hyva-themes.repo.packagist.com token YOUR_LICENCE_KEY
```

This saves the key in `auth.json`. Do not commit that file.

## Step 2: Add the Hyvä Repository

Replace `YOUR_PROJECT_NAME` with the project name from your Hyvä account:

```sh
composer config repositories.private-packagist composer https://hyva-themes.repo.packagist.com/YOUR_PROJECT_NAME/
```

## Step 3: Install the Theme

```sh
composer require hyva-themes/magento2-default-theme
```

To use the standard Luma checkout with Hyvä, also install:

```sh
composer require hyva-themes/magento2-luma-checkout
```

This also installs `hyva-themes/magento2-theme-fallback`, so you do not need to add it yourself.

## Step 4: Update Magento

```sh
bin/magento setup:upgrade
bin/magento cache:flush
```

In production mode, also run:

```sh
bin/magento setup:di:compile
bin/magento setup:static-content:deploy
```

## Step 5: Select the Theme

1. Go to **Content > Design > Configuration**.
2. Edit the store view and select `Hyva/default`.
3. Make sure a theme is also selected at the website level. Hyvä says that leaving it at "No Theme" causes problems on the storefront.
4. Save and run `bin/magento cache:flush`.

## Step 6: Change the Recommended Settings

Hyvä does not need Magento's own minify and bundle settings, so turn them off:

```sh
bin/magento config:set dev/template/minify_html 0
bin/magento config:set dev/js/merge_files 0
bin/magento config:set dev/js/enable_js_bundling 0
bin/magento config:set dev/js/minify_files 0
bin/magento config:set dev/js/move_script_to_bottom 0
bin/magento config:set dev/css/merge_css_files 0
bin/magento config:set dev/css/minify_files 0
```

If another store view still uses Luma, keep these settings on for that store view.

Turn off the old Magento captcha. Hyvä supports Google reCAPTCHA instead:

```sh
bin/magento config:set customer/captcha/enable 0
```

## Luma Checkout Settings

The settings are in the admin under **Hyvä Themes > Theme Fallback > General Settings**:

| Setting | Default |
|---|---|
| Enable | Yes, when `magento2-luma-checkout` is installed |
| Theme full path | `frontend/Magento/luma` |
| The list of URL's parts | Pages that use the Luma theme, such as `checkout/index` |
