# Create and Apply a Patch in Magento 2

A patch file stores a code change, so you can apply the same change again after `vendor/` is reinstalled. Use it to:

* Fix a bug in Magento core or a third-party module.
* Apply a security patch from Adobe.

Run all commands in the Magento root directory.

For database changes, see [Setup Patch Scripts](setup-patch-scripts.md). They have a similar name but are a different thing.

## Which Way to Use

| Task | Section |
|---|---|
| Create a patch from your own change | [1. Create a Patch File](#1-create-a-patch-file) |
| Apply or undo a patch by hand | [2. Apply a Patch by Hand](#2-apply-a-patch-by-hand) |
| Apply your patch on every `composer install` | [3. Apply a Patch with a Composer Plugin](#3-apply-a-patch-with-a-composer-plugin) |
| Apply Adobe security patches on every `composer install` | [4. Apply Adobe Security Patches with Composer Scripts](#4-apply-adobe-security-patches-with-composer-scripts) |

---

## 1. Create a Patch File

Example: the EU VAT module accepts only Belgian VAT numbers that start with `0`. Numbers that start with `1` are also valid, so we fix the check in this file:

`vendor/geissweb/module-euvat/Validator/Syntax.php`

```php
// Current code
$regex = '(BE)?0[0-9]{9}';

// New code
$regex = '(BE)?[01][0-9]{9}';
```

### Option A: With `diff`

#### Step 1: Copy the File

```sh
cp vendor/geissweb/module-euvat/Validator/Syntax.php vendor/geissweb/module-euvat/Validator/Syntax_new.php
```

#### Step 2: Change the Copy

Make your change in `Syntax_new.php`. Do not change `Syntax.php`.

#### Step 3: Create the Patch

```sh
mkdir -p patches
diff -u vendor/geissweb/module-euvat/Validator/Syntax.php vendor/geissweb/module-euvat/Validator/Syntax_new.php > patches/Belgium-vat-number.patch
```

#### Step 4: Fix the First Two Lines

Open the patch file. The first two lines look like this:

```diff
--- vendor/geissweb/module-euvat/Validator/Syntax.php	2025-03-05 16:03:02
+++ vendor/geissweb/module-euvat/Validator/Syntax_new.php	2025-03-05 16:03:55
```

Add `a/` and `b/`, and change `Syntax_new.php` to `Syntax.php`:

```diff
--- a/vendor/geissweb/module-euvat/Validator/Syntax.php	2025-03-05 16:03:02
+++ b/vendor/geissweb/module-euvat/Validator/Syntax.php	2025-03-05 16:03:55
```

The finished patch looks like this:

```diff
--- a/vendor/geissweb/module-euvat/Validator/Syntax.php	2025-03-05 16:03:02
+++ b/vendor/geissweb/module-euvat/Validator/Syntax.php	2025-03-05 16:03:55
@@ -37,7 +37,7 @@
                     $regex = '(AT)?U[0-9]{8}';
                     break;
                 case 'BE': // Belgium
-                    $regex = '(BE)?0[0-9]{9}';
+                    $regex = '(BE)?[01][0-9]{9}';
                     break;
                 case 'BG': // Bulgaria
                     $regex = '(BG)?[0-9]{9,10}';
```

#### Step 5: Delete the Copy

```sh
rm vendor/geissweb/module-euvat/Validator/Syntax_new.php
```

### Option B: With `git diff`

Git adds `a/` and `b/` for you, so there is nothing to fix by hand.

#### Step 1: Stage the Original File

Git usually ignores `vendor/`, so use `-f`:

```sh
git add -f vendor/geissweb/module-euvat/Validator/Syntax.php
```

#### Step 2: Change the File

Edit and save `Syntax.php` itself.

#### Step 3: Create the Patch

```sh
mkdir -p patches
git diff vendor/geissweb/module-euvat/Validator/Syntax.php > patches/Belgium-vat-number.patch
```

#### Step 4: Restore and Unstage the File

```sh
git restore vendor/geissweb/module-euvat/Validator/Syntax.php
git restore --staged vendor/geissweb/module-euvat/Validator/Syntax.php
```

---

## 2. Apply a Patch by Hand

Check first. This changes nothing, and no output means the patch fits:

```sh
git apply --check patches/Belgium-vat-number.patch
```

Apply it:

```sh
git apply patches/Belgium-vat-number.patch
```

Or use the `patch` command:

```sh
patch -p1 < patches/Belgium-vat-number.patch
```

`-p1` removes the first part of the path (`a/` or `b/`).

Open `Syntax.php` to see the new code, then clear the cache:

```sh
bin/magento cache:flush
```

If the patch changes a constructor or `di.xml`, also run `bin/magento setup:di:compile` in production mode.

To undo the patch:

```sh
git apply -R patches/Belgium-vat-number.patch
```

A patch applied by hand is lost when Composer reinstalls the package. Use section 3 or 4 to keep it.

---

## 3. Apply a Patch with a Composer Plugin

The `cweagans/composer-patches` plugin applies your patches each time Composer installs the package.

### Step 1: Install the Plugin

```sh
composer require cweagans/composer-patches
```

Check which version you have, because versions 1 and 2 work differently:

```sh
composer show cweagans/composer-patches
```

### Step 2: Add the Patch to `composer.json`

Use the package name from the module's own `composer.json`.

**Version 1:**

```json
"extra": {
    "patches": {
        "geissweb/module-euvat": {
            "Updated Belgium VAT number": "patches/Belgium-vat-number.patch"
        }
    }
}
```

**Version 2:**

```json
"extra": {
    "patches": {
        "geissweb/module-euvat": [
            {
                "description": "Updated Belgium VAT number",
                "url": "patches/Belgium-vat-number.patch",
                "depth": 4
            }
        ]
    }
}
```

The plugin applies the patch inside the package folder. `depth: 4` removes `a/vendor/geissweb/module-euvat/` from the path. Version 1 finds this by itself, but version 2 fails without it.

If `composer.json` already has an `extra` section, add `patches` inside it.

### Step 3: Apply the Patch

**Version 1:**

```sh
composer install
```

**Version 2:**

```sh
composer patches-relock
composer patches-repatch
```

In version 2, `composer install` alone does not pick up a new patch. Commit `patches.lock.json` together with `composer.json` and the patch file.

---

## 4. Apply Adobe Security Patches with Composer Scripts

An Adobe security patch often changes many modules in one file, so it does not belong to one package. You can apply it from the Magento root with Composer scripts instead.

This example is from a Magento 2.4.9 project.

### Step 1: Add the Patch Files

Download the patch for your exact Magento version and keep one folder per security bulletin:

```text
patches/magento/
├── apsb26-73/249-2026-07-001-CE.patch
├── apsb26-92/249-2026-08-001-CE.patch
├── apsb26-138/249-2026-09-001-CE.patch
└── apsb26-146/VULN-39341_249.patch
```

### Step 2: Add the Scripts to `composer.json`

```json
"scripts": {
    "apply-249-ce-patch": [
        "sh -c \"[ -f vendor/magento/module-quote/Model/GuestCart/GetGuestCart.php ] || patch -p1 -N -r - < patches/magento/apsb26-73/249-2026-07-001-CE.patch\" || true"
    ],
    "apply-249-ce-patch-2026august": [
        "sh -c \"patch -p1 -R -f -s --dry-run < patches/magento/apsb26-92/249-2026-08-001-CE.patch >/dev/null 2>&1 || patch -p1 -N -r - < patches/magento/apsb26-92/249-2026-08-001-CE.patch\" || true"
    ],
    "apply-249-ce-patch-2026september": [
        "sh -c \"patch -p1 -R -f -s --dry-run < patches/magento/apsb26-138/249-2026-09-001-CE.patch >/dev/null 2>&1 || patch -p1 -N -r - < patches/magento/apsb26-138/249-2026-09-001-CE.patch\" || true"
    ],
    "apply-249-ce-patch-apsb26-146-hotfix": [
        "sh -c \"patch -p1 -R -f -s --dry-run < patches/magento/apsb26-146/VULN-39341_249.patch >/dev/null 2>&1 || patch -p1 -N -r - < patches/magento/apsb26-146/VULN-39341_249.patch\" || true"
    ],
    "post-install-cmd": [
        "@apply-249-ce-patch",
        "@apply-249-ce-patch-2026august",
        "@apply-249-ce-patch-2026september",
        "@apply-249-ce-patch-apsb26-146-hotfix"
    ],
    "post-update-cmd": [
        "@apply-249-ce-patch",
        "@apply-249-ce-patch-2026august",
        "@apply-249-ce-patch-2026september",
        "@apply-249-ce-patch-apsb26-146-hotfix"
    ]
}
```

`post-install-cmd` runs after `composer install`, and `post-update-cmd` runs after `composer update`. Keep the patches in release order, oldest first.

### How a Script Works

Each script has two parts, joined by `||` ("if the first part fails, run the second"):

1. **Is the patch already applied?** `patch -R --dry-run` tests whether the patch could be undone. If it could, it is already applied and the script stops.
2. **If not, apply it** with `patch -p1 -N`.

| Option | Meaning |
|---|---|
| `-p1` | Remove `a/` or `b/` from the path |
| `-R` | Reverse (undo) the patch |
| `--dry-run` | Only test, change nothing |
| `-f` | Do not ask questions |
| `-s` | Show errors only |
| `-N` | Skip changes that are already applied |
| `-r -` | Do not create `.rej` files |
| `\|\| true` | Let Composer continue even if the patch fails |

The July script checks for a file instead. The August patch changes one of the same files (`vendor/bin/patch-status`), so after August the July patch can no longer be undone cleanly and the first check would fail. `GetGuestCart.php` is a new file created by the July patch, so if it exists, the patch is applied.

### Step 3: Run and Check

```sh
composer install
```

Because of `|| true`, Composer does not stop when a patch fails. Read the output for `FAILED`, or test one patch yourself:

```sh
patch -p1 -R -f -s --dry-run < patches/magento/apsb26-146/VULN-39341_249.patch && echo "Applied"
```

Then update Magento:

```sh
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento cache:flush
```

### Add the Next Patch

1. Put the file in a new folder under `patches/magento/`.
2. Copy the newest script, then change its name and both patch paths.
3. Add the new script at the end of `post-install-cmd` and `post-update-cmd`.
4. Run `composer install` and check the output.

When you upgrade Magento, remove the patches that the new version already includes.
