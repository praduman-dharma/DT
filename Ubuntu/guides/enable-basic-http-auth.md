# Apache 2 – Enable HTTP Basic Authentication using `.htpasswd`

This document explains how to enable HTTP Basic Authentication in Apache 2 using the `.htpasswd` method, including the purpose of the `-c` flag in the `htpasswd` command.

---

## Prerequisites

* Apache 2 installed
* Sudo or root access
* `apache2-utils` package installed

```bash
sudo apt install apache2-utils
```

---

## Enable Required Apache Modules

Ensure the authentication modules are enabled:

```bash
sudo a2enmod auth_basic
sudo a2enmod authn_file
sudo systemctl restart apache2
```

---

## Create the `.htpasswd` File

The `.htpasswd` file stores usernames and encrypted passwords.
It should always be created **outside the web root** for security reasons.

### Create the file and add the first user

```bash
sudo htpasswd -c /etc/apache2/.htpasswd username
```

You will be prompted to enter and confirm the password.

### Purpose of the `-c` flag

* `-c` means **create**
* Creates a new `.htpasswd` file
* Adds the specified user
* **Overwrites the file if it already exists**

Important:

* The `-c` flag should be used **only once**
* Using `-c` on an existing file will remove all previously added users

---

## Add Additional Users

To add more users or update passwords, run the command **without** the `-c` flag:

```bash
sudo htpasswd /etc/apache2/.htpasswd anotheruser
```

### Purpose without the `-c` flag

* Uses the existing `.htpasswd` file
* Adds a new user or updates an existing user’s password
* Preserves all existing users

---

## Summary of `htpasswd` Command Usage

| Command                 | Description          | Effect                   |
| ----------------------- | -------------------- | ------------------------ |
| `htpasswd -c file user` | Create password file | Overwrites existing file |
| `htpasswd file user`    | Add or update user   | Keeps existing users     |

---

## Configure `.htaccess`

Create or edit the `.htaccess` file in the directory you want to protect:

```apache
AuthType Basic
AuthName "Restricted Area"
AuthUserFile /etc/apache2/.htpasswd
Require valid-user
```

---

## Allow `.htaccess` Overrides in Apache

Edit the VirtualHost configuration:

```bash
sudo nano /etc/apache2/sites-available/000-default.conf
```

Ensure the directory block allows overrides:

```apache
<Directory /var/www/html>
    AllowOverride All
    Require all granted
</Directory>
```

Reload Apache:

```bash
sudo systemctl reload apache2
```

---

## File Permissions

Set secure permissions for the `.htpasswd` file:

```bash
sudo chown www-data:www-data /etc/apache2/.htpasswd
sudo chmod 640 /etc/apache2/.htpasswd
```

---

## Verification

Access the protected URL in a browser.
A username and password prompt should appear.

---

## Best Practices

* Use the `-c` flag only when creating the file for the first time
* Store `.htpasswd` outside the document root
* Use HTTPS when enabling HTTP Basic Authentication
* Regularly rotate passwords if used in production environments

