# How to Install PHP on Ubuntu

The examples use PHP 7.4 and 8.1. Replace these numbers with the version you need.

---

## Step 1: Add the PHP Repository

```bash
sudo apt-get install software-properties-common
sudo add-apt-repository ppa:ondrej/php
sudo apt-get update
```

---

## Step 2: Install PHP and the Required Extensions

PHP 7.4:

```bash
sudo apt install php7.4 libapache2-mod-php7.4 php7.4-curl php7.4-intl php7.4-zip php7.4-soap php7.4-xml php7.4-gd php7.4-mbstring php7.4-bcmath php7.4-common php7.4-mysqli
```

PHP 8.1:

```bash
sudo apt install php8.1 libapache2-mod-php8.1 php8.1-curl php8.1-intl php8.1-zip php8.1-soap php8.1-xml php8.1-gd php8.1-mbstring php8.1-bcmath php8.1-common php8.1-mysqli
```

---

## Step 3: Switch the PHP Version for Apache

You can install more than one PHP version, but Apache uses only one at a time. To switch from 7.4 to 8.1:

```bash
sudo a2dismod php7.4              # disable the old version
sudo a2enmod php8.1               # enable the new version
sudo systemctl restart apache2    # apply the change
```

---

## Step 4: Switch the PHP Version for the Command Line

The command line (CLI) has its own PHP version. If `php -v` still shows the old version after Step 3, run:

```bash
sudo update-alternatives --config php
```

This lists the installed PHP versions with a number for each. Enter the number of the version you want and press Enter.

---

## Step 5: Check the Version

```bash
php -v
```

This shows the command line version. To see the version Apache uses, open a page that contains `<?php phpinfo();` in the browser, and delete that page afterwards.

---

## Summary: Commands to Change the PHP Version

```bash
# From PHP 8.1 to PHP 7.4
sudo a2dismod php8.1
sudo a2enmod php7.4

# From PHP 7.4 to PHP 8.1
sudo a2dismod php7.4
sudo a2enmod php8.1

# Command line version
sudo update-alternatives --config php

# Restart Apache
sudo systemctl restart apache2

# Optional: restart Elasticsearch if you use it locally
sudo service elasticsearch restart
```
