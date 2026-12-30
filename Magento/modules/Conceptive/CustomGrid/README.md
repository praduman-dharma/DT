# Conceptive_CustomGrid

An admin section to list, add, edit and delete schools, with an image and related products for each school.

## Where to find it

Admin menu: **School Information > School Information Grid**

## Main files

| File or folder | Purpose |
|---|---|
| `etc/db_schema.xml` | Tables `school_information` and `school_products` |
| `etc/acl.xml` | Permissions to view, edit and delete schools |
| `etc/adminhtml/menu.xml` | Admin menu |
| `view/adminhtml/ui_component/school_page_listing.xml` | The grid |
| `Block/Adminhtml/School/Edit/` | The edit form with its tabs |
| `Controller/Adminhtml/School/` | List, edit, save, delete and mass delete |

To give a role access, go to **System > Permissions > User Roles** and select **School Information**.

## Install

Copy the folder to `app/code/Conceptive/CustomGrid/` in a Magento project, then run:

```bash
bin/magento module:enable Conceptive_CustomGrid
bin/magento setup:upgrade
bin/magento cache:flush
```
