# Ict_CombinedDiscount

Makes a **FIXED or Staffel (volume) percentage discount** and an **applied percentage coupon** add up, the way
Business Central (BC) calculates them, instead of Magento's default compounding.

---

## 1. Why

When several percentage cart price rules apply to an item, Magento calculates each next rule on the
**already discounted** amount (`ByPercent::_calculate()`):

```
($qty * $itemPrice - $item->getDiscountAmount()) * ($rulePct / 100)
```

BC, which is the source of truth, adds the percentages first and applies them once to the original amount.

| €100 product, Staffel 2% + coupon 20% | Calculation                | Discount   |
|---------------------------------------|----------------------------|------------|
| Magento default (compound)            | 2.00 + (100 − 2) × 20%     | €21.60     |
| BC / this module (additive)           | 100 × (2% + 20%)           | **€22.00** |

| €100 product, FIXED 10% + coupon 20%  | Calculation                | Discount   |
|---------------------------------------|----------------------------|------------|
| Magento default (compound)            | 10.00 + (100 − 10) × 20%   | €28.00     |
| BC / this module (additive)           | 100 × (10% + 20%)          | **€30.00** |

---

## 1a. Configuration

**Stores → Configuration → ICT → Combined Discount → General → Enable Combined Discount**
(`combined_discount/general/enabled`, ACL `Ict_CombinedDiscount::config`).

- **Default: No.** While disabled the observer returns immediately and Magento's default (compound) calculation
  is used everywhere, exactly as if the module were not installed.
- Can be set per default / website / store view. It is read for the quote's store.
- Enable it from the CLI with:
  `bin/magento config:set combined_discount/general/enabled 1 && bin/magento cache:clean config`

---

## 2. When the additive calculation applies

**Only** when the module is enabled (§1a) and, for the same quote item and the same totals pass:

1. a **FIXED/Staffel rule** has been applied, and
2. the **rule behind the applied coupon code** has been applied,
3. **both** have the action *Percent of product price discount* (`by_percent`) with a percentage above 0, and
4. **no other rule** has given that item a discount in between.

In every other case, Magento's own calculation is left untouched:

| Scenario                                              | Result                                   |
|-------------------------------------------------------|------------------------------------------|
| Staffel % + percentage coupon                         | **Additive**                             |
| FIXED % + percentage coupon                           | **Additive**                             |
| Staffel/FIXED only (no coupon)                        | Magento default                          |
| Coupon only                                           | Magento default                          |
| FIXED rule with a *fixed amount* action (€) + coupon  | Magento default                          |
| Staffel/FIXED % + fixed amount coupon                 | Magento default                          |
| Buy X Get Y, cart fixed, etc.                         | Magento default                          |
| Normal (non FIXED/Staffel) % rule + coupon            | Magento default                          |
| Another discounting rule between the pair             | Magento default for the whole item       |
| Two FIXED/Staffel rules on the same item + coupon     | Magento default for the whole item (see §8) |

---

## 3. How rules are identified

### FIXED / Staffel rule — `Model/Rule/FixedOrStaffelRuleIdentifier.php`

There is no attribute in the project or in the BC connector that marks these rules, so the **rule name** is used.
A rule is FIXED/Staffel when its name contains one of the keywords configured in `etc/di.xml` at the **start of a
word**, case-insensitive:

```xml
<argument name="nameKeywords" xsi:type="array">
    <item name="fixed" xsi:type="string">fixed</item>
    <item name="staffel" xsi:type="string">staffel</item>
</argument>
```

| Rule name                                  | Match? |
|--------------------------------------------|--------|
| `FIXED 2`, `FIXED 10 SEPA`                 | yes    |
| `Staffelkorting 2%`, `Staffelkorting 8% SEPA` | yes |
| `Geen Staffel`, `Geen Staffel SEPA`        | yes (but see below) |
| `Prefixed promo`, `Summer sale 20%`        | no     |

On top of the name, `Model/Rule/RuleRoleClassifier.php` also requires:

- action is `by_percent` (the word "FIXED" is a business name, **not** Magento's fixed-amount action),
- percentage > 0, so `Geen Staffel` with 0% is ignored and doesn't block a FIXED + coupon pair,
- coupon type is *No Coupon* (FIXED/Staffel rules are automatic rules).

To change the identification later (e.g. to a custom rule attribute), only this class / its DI argument needs to change.

### Applied coupon rule — `Model/Rule/AppliedCouponRuleResolver.php`

The quote's coupon code (`$quote->getCouponCode()`) is looked up in `salesrule_coupon` to get its `rule_id`.
A rule is only treated as "the coupon" when its ID **equals** that `rule_id`. A rule with a coupon type is not
enough on its own. The lookup is cached per code for the request, and an empty code never queries the DB.

If the coupon rule happens to be named "FIXED …", it is still treated as the coupon.

---

## 4. Flow inside Magento 2.4.6

```
Quote::collectTotals()
 └─ SalesRule\Model\Quote\Discount::collect()
     ├─ [Plugin] ResetAdditiveDiscountStatePlugin::beforeCollect()   → clear pairing state
     ├─ resets item discount_amount / base_discount_amount to 0
     └─ foreach rule (sorted by priority)                           ← Magento decides which rules apply
         └─ foreach item
             └─ Validator::process() → RulesApplier::applyRules()   ← conditions, actions, children
                 └─ RulesApplier::getDiscountData()
                     ├─ qty = min(item qty, rule "Maximum Qty")
                     ├─ ByPercent / ByFixed / … ::calculate()       ← Magento's (compound) result
                     ├─ event "salesrule_validator_process"
                     │    └─ [Observer] ApplyAdditiveDiscountObserver   ← may replace the result
                     ├─ Utility::deltaRoundingFix()                  ← Magento rounding
                     └─ Utility::minFix()                            ← adds to item discount, caps at row price
         └─ stop here if the rule has "Discard subsequent rules" and was applied
```

### What the observer does per (rule, item)

State is kept per item in `Model/AdditiveDiscountState.php`:

```
role = classify(rule)                     // fixed_or_staffel | coupon | null

role is null:
    if the rule gives this item a discount > 0  → item BLOCKED
    return                                      // Magento result untouched

item untouched in this pass:
    remember role                               // first rule of the pair
    return                                      // Magento result already correct (nothing discounted before)

item has the OTHER role open:
    item BLOCKED                                // pair complete, no further combining
    result = qty × price × rule% / 100          // on the ORIGINAL amount
    return

otherwise (same role again, or already BLOCKED):
    item BLOCKED
    return                                      // Magento result untouched
```

The replacement value is the same formula as Magento's `ByPercent::_calculate()`, **without** the
`- $item->getDiscountAmount()` part. Magento's `minFix()` then adds it to the discount the first rule already put
on the item, so the item ends with `share(first rule) + share(second rule)`.

The rule order doesn't matter: coupon first and Staffel second gives the same total.

---

## 5. Worked examples

### Example A: Staffel 2% + coupon 20%, €100, qty 1

| Step | Rule              | Magento would give        | Observer sets          | Item discount |
|------|-------------------|---------------------------|------------------------|---------------|
| 1    | Staffelkorting 2% | 100 × 2% = 2.00           | (untouched, first)     | 2.00          |
| 2    | Coupon 20%        | (100 − 2) × 20% = 19.60   | 100 × 20% = 20.00      | **22.00**     |

Remaining: €78.00.

### Example B: FIXED 10% + coupon 20%, €100

10.00 + 20.00 = **€30.00** discount (Magento default would be €28.00).

### Example C: quantities, €100 × 5, Staffel 2% + coupon 20%

5 × 100 × 2% = 10.00, then 5 × 100 × 20% = 100.00 → **€110.00** (= 22% of €500).

### Example D: multiple products

Staffel only applies to product A (rule conditions), the coupon applies to everything:

- Product A €100: 2.00 + 20.00 = **€22.00**
- Product B €100: coupon only = **€20.00** (Staffel never applied to B, so nothing is combined)

### Example E: coupon "Maximum Qty Discount is Applied To" = 2, €100 × 5, Staffel 2%

5 × 100 × 2% = 10.00, then 2 × 100 × 20% = 40.00 → **€50.00**. Each rule uses its own qty, as Magento already
decided.

### Example F: ticket amounts (€569.25)

| Combination               | Per rule (Magento rounding)  | Discount   | Remaining  |
|---------------------------|------------------------------|------------|------------|
| Staffel 2% + coupon 20%   | 11.39 + 113.85               | €125.24    | €444.01    |
| FIXED 10% + coupon 20%    | 56.93 + 113.85               | €170.78    | €398.47    |

The ticket mentions €444.02 from BC for the first case. The percentages are combined correctly, so the 1 cent
difference is rounding: Magento rounds each rule's share separately (see §6). BC probably rounds per line or per
unit. This module does not change rounding, and the value is not hardcoded.

---

## 6. Currency, rounding, tax, shipping

- **Base currency:** `amount`, `base_amount`, `original_amount` and `base_original_amount` are all set from the
  matching Validator price getter (`getItemPrice`, `getItemBasePrice`, `getItemOriginalPrice`,
  `getItemBaseOriginalPrice`). This is the same as `ByPercent`, so `discount_amount` and `base_discount_amount`
  stay consistent.
- **Rounding:** percentages are never rounded. The observer only sets raw amounts. Magento's
  `deltaRoundingFix()` and `minFix()` run afterwards exactly as before (rounding to 2 decimals, carrying the
  rounding delta across items, capping the discount at the row price).
- **Tax:** the price basis is Magento's own discount calculation price, so the "Apply Discount On Prices"
  (incl./excl. tax) and "Apply Customer Tax" settings are respected and not changed.
- **Shipping:** only item discounts are affected. A rule's "Apply to Shipping Amount" is handled by Magento's
  separate shipping discount collector and is unchanged.
- **Discount breakdown:** Magento still records each rule's own share (e.g. Staffel 2.00, coupon 20.00) in the
  per-rule discount breakdown.

---

## 7. Repeated totals collection (idempotency)

Magento calls `collectTotals()` many times per request. The pairing state is cleared in a `beforeCollect` plugin on
`Magento\SalesRule\Model\Quote\Discount`, at the same moment Magento resets the item discounts to 0. Every pass
therefore starts clean and produces the same total: €22.00, then €22.00 again, never €26.40.

The module deliberately does **not** rely on the item's `applied_rule_ids`. In 2.4.6 that field is merged, not
cleared, between passes, and it is also loaded back from the DB.

---

## 8. Rule priority, "Discard subsequent rules", other rules

- The module never loads, filters or reorders rules. Only rules that Magento itself applied to the item
  (website, customer group, dates, coupon validity, conditions, actions, priority, max qty, discount step) reach
  the observer.
- **Discard subsequent rules:** respected. If the FIXED/Staffel rule has it enabled and runs before the coupon,
  Magento never applies the coupon, so there is nothing to combine. The coupon only works together with
  FIXED/Staffel if **Discard subsequent rules = No** on the FIXED/Staffel rules (or the coupon has a higher priority
  and no discard flag).
- **Another discounting rule between the pair** (e.g. Staffel → "Summer 5%" → coupon): the item falls back to
  Magento's default calculation. This keeps the scope to "FIXED/Staffel + coupon" only.
- **Two FIXED/Staffel rules on the same item** (e.g. `FIXED 10` and `Staffelkorting 2%` both active for the same
  customer): BC's behaviour for this case is not specified, so the item falls back to Magento's default rather
  than summing unrelated rules. 0% rules (`Geen Staffel`) don't count.
- **Rules with 0 discount** (e.g. a free-shipping-only rule) don't block the pair.
- If another module skips a rule before `getDiscountData()`, that rule never reaches the event, so it doesn't
  affect the pairing.

---

## 9. Files

| File | Purpose |
|------|---------|
| `etc/adminhtml/system.xml`, `etc/config.xml`, `etc/acl.xml` | Enable/disable setting (default disabled). |
| `Model/Config.php` | Reads the enable setting. |
| `etc/events.xml` | Observer on `salesrule_validator_process` (global area: frontend, admin, REST, GraphQL). |
| `etc/di.xml` | FIXED/Staffel name keywords, reset plugin on `Quote\Discount`. |
| `Observer/ApplyAdditiveDiscountObserver.php` | Decides per rule/item, replaces the discount result of the second rule of the pair. |
| `Plugin/ResetAdditiveDiscountStatePlugin.php` | Clears pairing state at the start of every discount collection. |
| `Model/AdditiveDiscountState.php` | Per-item state within one totals pass. |
| `Model/Rule/RuleRoleClassifier.php` | FIXED/Staffel role, coupon role, or neither. |
| `Model/Rule/FixedOrStaffelRuleIdentifier.php` | Name-based FIXED/Staffel identification. |
| `Model/Rule/AppliedCouponRuleResolver.php` | Applied coupon code → rule ID. |
| `Test/Unit/...` | Unit tests (see §10). |

No Magento core, vendor or generated files are changed. No database changes.

---

## 10. Tests

```bash
vendor/bin/phpunit -c dev/tests/unit/phpunit.xml.dist app/code/Ict/CombinedDiscount/Test/Unit
```

`ApplyAdditiveDiscountObserverTest` runs Magento's **real** `ByPercent`, `ByFixed` and `Utility`
(`getItemQty`, `fixQuantity`, `deltaRoundingFix`, `minFix`) in the same order as `Discount::collect()` and
`RulesApplier::getDiscountData()`, and calls the observer where the event is dispatched. It covers:

Staffel + coupon (22), FIXED + coupon (30), module disabled (21.60 / 28), SEPA rule names, Staffel only (2), FIXED only (10), coupon only (20),
FIXED € amount + coupon (28), Staffel + € coupon (12), normal rule + coupon (21.60), qty 5 (110), multiple products
(22 / 20), coupon removal (22 → 2), coupon replacement (22 → 17), 3× repeated collection (22 each), base currency
(44 / 22), coupon first (22), discard subsequent rules (2), intervening rule (25.52), two FIXED/Staffel rules
(29.44), Geen Staffel 0% + FIXED + coupon (30), coupon max qty (50), and the ticket amounts (125.24 / 170.78).

**Manual check on staging:** enable the module (§1a), then create `Staffelkorting 2%` (no coupon, by percent 2, discard = No) and a coupon rule
(by percent 20). Add a €100 product and apply the coupon: the discount should be €22.00. Remove the coupon: €2.00.

---

## 11. Deployment

```bash
bin/magento module:enable Ict_CombinedDiscount
bin/magento setup:upgrade
bin/magento setup:di:compile                     # production mode
bin/magento cache:flush
```

The module is installed **disabled**. Turn it on in the admin (§1a) once the FIXED/Staffel rules are set up.

---

## 12. Assumptions / limitations

- FIXED/Staffel identification is **name based**. A rule renamed without "FIXED"/"Staffel" stops combining.
- FIXED/Staffel rules must be `by_percent` rules without a coupon. A FIXED rule configured as a € amount is
  never combined.
- One coupon per quote (Magento 2.4.6 behaviour).
- The final cent can differ from BC when BC rounds per line/unit differently (see Example F).
- "Discard subsequent rules" on FIXED/Staffel rules prevents the coupon from applying at all. This is Magento
  configuration and is intentionally not overridden.
- A third discounting rule on the same item, or two FIXED/Staffel rules on the same item, falls back to Magento's
  default calculation.
