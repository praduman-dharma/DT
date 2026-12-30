# SendPulse Integration
### for Magento 2

---

## User Guide

Developed by iCreative Technologies
[icreativetechnologies.com](https://icreativetechnologies.com)

Keeps Magento customers and newsletter subscribers in sync with SendPulse mailing lists, using the SendPulse REST API with a static API key. Customers, newsletter subscribers, buyers of placed orders and buyers with abandoned carts go to separate mailing lists, and placed orders and abandoned carts can also trigger the SendPulse Purchase and Abandoned cart events.

---

## Installation Guide

### Using Direct Upload in app/code directory

1. Login into the Magento backend, go to **System → Cache Management** and enable all types of cache.
2. Connect to your website source folder using FTP / SFTP / SSH and upload all the extension files to the root folder of your Magento installation:

   Create folder so the path says: `app/code/Ict/SendPulse`

   > Please use the "Merge" upload mode. Do not replace the whole folders, but merge them. This way your FTP/SFTP client will only add new files. This mode is used by default by most FTP/SFTP software. For macOS it is recommended to use Transmit.

3. Run the following commands in the Magento 2 root folder:

   ```
   php bin/magento module:enable Ict_SendPulse
   php bin/magento setup:upgrade
   php bin/magento setup:di:compile
   php bin/magento cache:flush
   ```

   > Run the commands as the web server user (e.g. `sudo -u www-data php bin/magento cache:flush`). If cache files belong to the web server user, running `cache:flush` as another user silently leaves old configuration in place.

### Using Composer

1. Please ensure you are using correct access keys (My Profile - Access Keys).
2. Paste the access keys in your `auth.json` file inside your project.
3. Use the `composer require ict/module-sendpulse` command to add the extension to your project.

---

## General Settings

* Go to **Stores → Configuration → ICT → SendPulse Integration**

Settings can be set at Default, Website and Store View scope.

| Setting | Description |
|---|---|
| **Enable** | Master switch. When off, no data is sent and no API requests are made. |
| **SendPulse API Key** | Static API key from SendPulse: **Account Settings → API → API keys**. Stored encrypted and never written to the log. |
| **Mailing List ID** | ID of the SendPulse mailing list (address book) that customers are synchronized to. |
| **Debug Logging** | Yes/No. When Yes, every API call is logged with its full URL, headers, JSON body (including customer values) and response. Failed calls are always logged in full, whatever this setting is. Enable only while testing. |

### Newsletter Subscribers

| Setting | Description |
|---|---|
| **Mailing List ID** | ID of the SendPulse mailing list (address book) that newsletter subscribers are added to and unsubscribed from, e.g. "New subscribers". Newsletter subscriptions are never sent to the customer mailing list. |

### Orders

| Setting | Description |
|---|---|
| **Mailing List ID** | ID of the SendPulse mailing list (address book) that buyers are added to when an order is placed, e.g. "Customers". When empty, orders are not sent to a mailing list. |
| **Send Purchase Event** | Yes/No. Sends the SendPulse Purchase event when an order is placed. Independent of the Mailing List ID: either can be used without the other. |
| **Purchase Event URL** | Event URL from SendPulse **Automation360 → Events Manager**, e.g. `https://events.sendpulse.com/events/id/{event_id}/{user_id}`. Shown when Send Purchase Event is Yes. Only `https://events.sendpulse.com/` URLs are accepted, because the API key is sent with the event. |

### Abandoned Carts

| Setting | Description |
|---|---|
| **Mailing List ID** | ID of the SendPulse mailing list (address book) that buyers with an abandoned cart are added to, e.g. "Abandoned carts". They are removed from it when they place an order. When empty, abandoned carts are not sent to a mailing list. |
| **Send Abandoned Cart Event** | Yes/No. Sends the SendPulse Abandoned cart event for each abandoned cart. Independent of the Mailing List ID. |
| **Abandoned Cart Event URL** | Event URL from SendPulse **Automation360 → Events Manager**. Shown when Send Abandoned Cart Event is Yes. Only `https://events.sendpulse.com/` URLs are accepted. |
| **Abandoned After (minutes)** | A cart counts as abandoned when it has not changed for this many minutes and no order was placed. Default `60`. |

If the module is enabled but the API key is missing, nothing is sent and a warning is written to the log. If a mailing list ID is missing, only the syncs for that list are skipped (with a warning): without the customer list ID customers are not sent, and without the newsletter list ID newsletter subscriptions are not sent, and without the order list ID orders are not added to a list. A Purchase or Abandoned cart event enabled without its URL is skipped with a warning.

---

## What Is Synchronized

The email address is the unique identifier in SendPulse. Contacts that already exist in the mailing list, including contacts imported by CSV, are updated rather than duplicated.

| SendPulse variable | Magento value |
|---|---|
| `email` | Customer / subscriber email (lowercased) |
| `name` | Customer first name + last name |
| `phone` | Telephone of the customer's default billing address (falls back to default shipping), digits only, e.g. `+34 615 400 599` → `34615400599` |
| `signup_date` | Newsletter list only: date of the subscription in the store's timezone, `YYYY-MM-DD`, e.g. `2026-10-07`. Taken from the subscriber's last status change, so re-saving a subscriber does not move it. |

### Order mailing list

| SendPulse variable | Magento value |
|---|---|
| `email` | Order email (lowercased), logged-in and guest buyers |
| `name` | Buyer first name + last name from the order (falls back to the billing address) |
| `phone` | Billing address telephone (falls back to shipping), digits only |
| `order_id` | Order number, e.g. `000000045` |
| `order_total` | Order grand total in the order currency, two decimals, e.g. `1240.00` |
| `order_date` | Order date in the store's timezone, `YYYY-MM-DD` |
| `order_count` | Number of orders placed with this email (all statuses), including this one |

Repeat buyers stay in the list; each new order updates their order fields.

### Purchase event

Uses the variables of the SendPulse default Purchase event (Standard data structure):

| Event variable | Type | Magento value |
|---|---|---|
| `email` | String | Order email (lowercased) |
| `phone` | String | Billing address telephone (falls back to shipping), digits only |
| `product_name` | String | Product name of the order line |
| `product_id` | Number | Product ID (the configurable/bundle parent for such products) |
| `product_link` | String | Product page URL in the order's store |
| `product_price` | String | Unit price of the order line, two decimals, e.g. `9.50` |
| `product_img_url` | String | Full URL of the product's base image |
| `order_date` | Date | Order date in the store's timezone, `YYYY-MM-DD` |

The Standard data structure holds a single product, so for orders with several products the order line with the highest row total is sent. Sending every product requires a Custom data structure with a Structure (array) variable in SendPulse and a matching change here.

### Abandoned carts

Magento cron (`ict_sendpulse_abandoned_carts`, every 5 minutes) sends every active cart that:

* has an email: logged-in customers, or guests whose email is saved on the cart. Magento saves a guest's email on the cart only when the order is placed, so guest carts are in practice not sent.
* has items and has not changed for **Abandoned After (minutes)**.
* became abandoned within the last 24 hours, so enabling the feature (or a cron outage) does not send old carts.

Each cart is sent once. A cart whose contents change (products or quantities) counts as a new cart and is sent again once it is abandoned again; a cart that was only viewed is not sent again. Sent carts are recorded in the `ict_sendpulse_abandoned_cart` table. A failed cart is not recorded and is retried on the next run. Up to 100 carts per store are sent per run.

Mailing list variables and Abandoned cart event variables:

| Variable | Type | Magento value |
|---|---|---|
| `email` | String | Cart email (lowercased) |
| `phone` | String | Telephone of the customer's default billing/shipping address, falling back to the cart's checkout address, digits only |
| `name` | String | Mailing list only: customer first name + last name, falling back to the cart's checkout address |
| `product_name` | String | Product name of the cart line |
| `product_id` | Number | Product ID (the configurable/bundle parent for such products) |
| `product_link` | String | Product page URL |
| `product_price` | String | Unit price of the cart line, two decimals |
| `product_img_url` | String | Full URL of the product's base image |
| `date` | Date | Date the cart was last changed, in the store's timezone, `YYYY-MM-DD` |

Like the Purchase event, the event holds a single product, so for carts with several products the line with the highest row total is sent.

When the buyer places an order (order success page), they are deleted from the abandoned cart mailing list. They are deleted rather than unsubscribed, so they can be added again for a later abandoned cart.

Empty values are not sent, so an existing value in SendPulse is never blanked. Guest newsletter subscribers are sent with their email and `signup_date` only.

### When data is sent

| Magento action | Event | Mailing list | SendPulse call |
|---|---|---|---|
| Customer created or updated (storefront, admin, REST/GraphQL) | `customer_save_after_data_object` | Customer | Add / update contact |
| Default address saved (e.g. telephone changed in the address book) | `customer_address_save_commit_after` | Customer | Add / update contact |
| Newsletter subscription confirmed (status *Subscribed*), e.g. the footer newsletter form | `newsletter_subscriber_save_commit_after` | Newsletter | Add / update contact |
| Newsletter unsubscribe (status *Unsubscribed*) | `newsletter_subscriber_save_commit_after` | Newsletter | Unsubscribe |
| Subscribed customer changes email | `newsletter_subscriber_save_commit_after` | Newsletter | Unsubscribe old email, add new email |
| Active subscriber deleted (admin grid or customer deletion) | `newsletter_subscriber_delete_commit_after` | Newsletter | Unsubscribe |
| Order placed (order success page shown) | `checkout_onepage_controller_success_action` | Order | Add / update contact, and Purchase event when enabled |
| Order placed (order success page shown) | `checkout_onepage_controller_success_action` | Abandoned cart | Delete contact, when a cart of theirs was sent |
| Cart abandoned | cron `ict_sendpulse_abandoned_carts` | Abandoned cart | Add / update contact, and Abandoned cart event when enabled |

The order success page is shown once per order (a refresh redirects to the cart), so an order is not sent twice.

Subscriptions waiting for confirmation (*Not Activated* / *Unconfirmed*) are skipped until they are confirmed.

### SendPulse API endpoints

All requests go to `https://api.sendpulse.com/` with the header `Authorization: Bearer {API_KEY}`.

| Purpose | Method | Endpoint |
|---|---|---|
| Add / update contacts | `POST` | `/addressbooks/{mailing_list_id}/emails` |
| Unsubscribe contacts | `POST` | `/addressbooks/{mailing_list_id}/emails/unsubscribe` |
| Delete contacts (abandoned cart list, after an order) | `DELETE` | `/addressbooks/{mailing_list_id}/emails` |
| Purchase / Abandoned cart event | `POST` | Configured event URL on `https://events.sendpulse.com/` (same `Authorization` header) |

`{mailing_list_id}` is the customer, newsletter, order or abandoned cart mailing list ID, depending on the action.

Example request body for adding or updating a contact:

```json
{
  "emails": [
    {
      "email": "customer@example.com",
      "variables": {
        "name": "Jane Doe",
        "phone": "34615400599"
      }
    }
  ]
}
```

Successful response: `{"result": true}`

---

## Logging

All messages go to `var/log/ict_sendpulse.log`, not to `system.log`.

Each sync logs when it starts, the API request and response status, and the result. Customer names and phone numbers are only logged when **Debug Logging** is on or a call fails. The API key is always shown as `Bearer ***`.

When a call fails, the error line includes the full request, so it can be replayed in Postman:

```
ict_sendpulse.ERROR: Customer sync failed {"customer_id":2,"email":"customer@example.com",
 "error":"SendPulse request \"addContacts\" returned HTTP 401: Unauthorized! (error_code 401)","retryable":false,
 "request":{"method":"POST","url":"https://api.sendpulse.com/addressbooks/123/emails",
  "headers":{"Authorization":"Bearer ***","Accept":"application/json","Content-Type":"application/json"},
  "body":{"emails":[{"email":"customer@example.com","variables":{"name":"Jane Doe","phone":"34615400599"}}]},
  "response":{"status":401,"body":{"message":"Unauthorized!","error_code":401}}}}
```

`retryable` is `true` for network errors, rate limits (HTTP 429) and SendPulse server errors (HTTP 5xx).

---

## Error Handling

A SendPulse failure never blocks the Magento operation: customers and newsletter subscriptions are still saved, and the error is written to the log. Failed calls are not retried automatically yet.

API calls are made during the save, with a 15-second timeout (5 seconds to connect), so a slow SendPulse API can delay the save by up to that long.

---

## Known Limitations

* All customers are added to the customer mailing list, whether or not they subscribed to the newsletter.
* Saving a customer re-sends the contact to SendPulse, which may re-activate a contact who had unsubscribed there.
* When a customer changes their email, the contact with the old email stays in the mailing list (it is only unsubscribed if it was a newsletter subscriber).
* A subscribed customer's name and phone are only sent to the newsletter list when their subscription is saved, not when the customer account is updated later.
* Newsletter subscribers are not removed from the newsletter list automatically (e.g. after 30 days).
* Orders are only sent when the storefront order success page is shown: orders created in the admin, through the API or by multi-address checkout, and buyers who close the browser before the success page loads, are not sent.
* The Purchase and Abandoned cart events send one product (the highest-value line), see above.
* Guest carts are only sent when Magento has saved the guest's email on the cart, which in practice happens only when the order is placed.
* Abandoned carts are sent by Magento cron, which must be running.
* Adding a contact does not re-activate a contact who unsubscribed from that mailing list in SendPulse; they stay unsubscribed.
* There is no bulk import; existing data was imported into SendPulse by CSV.

---

## Developer Notes

| Class | Responsibility |
|---|---|
| `Helper\Config` | Reads the configuration and decrypts the API key |
| `Model\Api\Client` | The only class that talks to the SendPulse API |
| `Model\ContactSync` | Decides what to send for customers and newsletter subscribers; throws `ApiException` on failure so it can be reused by a future queue or cron retry |
| `Model\OrderSync` | Order mailing list and Purchase event for a placed order; each throws `ApiException` on failure |
| `Model\AbandonedCartSync` | Finds abandoned carts (cron) and sends them to the abandoned cart mailing list and event; removes buyers after an order |
| `Model\ResourceModel\AbandonedCart` | Table `ict_sendpulse_abandoned_cart`: which carts were sent, so each cart is sent once |
| `Model\ProductData`, `Model\Formatter` | Product variables of the highest-value line, and shared price/date/phone/name formats |
| `Model\ContactBuilder` | Builds the contact from the registered variable providers |
| `Observer\*` | Catch Magento events, call `ContactSync`, and log any error without re-throwing |
| `Logger\Logger` | Dedicated logger for `var/log/ict_sendpulse.log` |

### Adding more contact data

To send more variables (for example a customer type or tags), create a class implementing `Ict\SendPulse\Model\Contact\VariableProviderInterface` and register it in `etc/di.xml`:

```xml
<type name="Ict\SendPulse\Model\ContactBuilder">
    <arguments>
        <argument name="variableProviders" xsi:type="array">
            <item name="customer_data" xsi:type="object">Ict\SendPulse\Model\Contact\VariableProvider\CustomerData</item>
            <item name="customer_type" xsi:type="object">Vendor\Module\Model\CustomerTypeProvider</item>
        </argument>
    </arguments>
</type>
```
