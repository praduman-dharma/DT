# Shopify App Development

## Useful npm commands

```bash
npm list -g                  # Globally installed packages
shopify version              # Shopify CLI version
npm view @shopify/polaris    # Details of a package
```

## Create an app

```bash
shopify app init
```

Or without installing the CLI globally:

```bash
npm init @shopify/app@latest
```

To choose a template directly, use `reactRouter` or `none`:

```bash
shopify app init --template=reactRouter
```

## Run the app

```bash
npm install
npm run dev
```

## If the dashboard shows "The app couldn't be loaded"

```bash
npm run dev -- --reset
```

The extra `--` is needed so that npm passes `--reset` to the Shopify CLI.

## Links

- Partners portal: https://partners.shopify.com/
- Demo store: https://smartcodingtest.myshopify.com/
- Dev docs: https://shopify.dev/docs
- Tailwind CSS integration: https://www.youtube.com/watch?v=DwQVP1nKkAk
- Skeleton theme: https://github.com/Shopify/skeleton-theme/tree/main
