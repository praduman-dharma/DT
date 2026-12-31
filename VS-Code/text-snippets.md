# VS Code Text Snippets

Snippets for daily task sheets and project notes in `.txt` files. They are defined in [plaintext.json](plaintext.json).

## Install

1. Open the Command Palette: `Ctrl + Shift + P`.
2. Run **Snippets: Configure Snippets** and select **plaintext**.
3. Copy the content of `plaintext.json` into the file that opens.

On Ubuntu the file is `~/.config/Code/User/snippets/plaintext.json`.

## Use

1. Open a `.txt` file.
2. Type a prefix, such as `day`.
3. Press `Ctrl + Space` and select the snippet.
4. Press `Tab` to move to the next field.

To expand a prefix with `Tab` only, add `"editor.tabCompletion": "on"` to your settings.

## Snippets

| Prefix | Inserts |
|---|---|
| `date` | Today's date |
| `day` | Header with today's date |
| `daytask` | Day header, project and first task |
| `project` | Project header |
| `projecttask` | Project header and one task |
| `task` | One task with notes |
| `time` | Time spent |
| `timef` | Time spent, billable and effective |
| `timel` | Time spent, billable and leakage |
| `pending` | Hours still to log for the day |
| `sep` | Separator line |
| `server` | Local, staging and live server details |
| `errsol` | Error and solution |
| `fromto` | From and to |

## Examples

### `date`

```text
Date: 24 December 2025
```

### `daytask`

```text
************************************************************************
Date: 24 December 2025
************************************************************************

## Project A
-----------------------------------------------------------------------

- ABC-101 — Update the product list on mobile
  - Tested on staging
```

### `time`, `timef` and `timel`

```text
Time: ( 2H )
Time: ( 4H | 3H BILL | 1H EFFECTIVE )
Time: ( 4H | 3H BILL | 1H LEAKAGE )
```

### `pending`

```text
REMAINING ENTRY : 6H
```

### `errsol`

```text
ERROR :
Class "Vendor\Module\Model\Item" does not exist

SOLUTION :
Run bin/magento setup:di:compile
```

### `server`

Inserts URL, login and SSH fields for each environment. This is the first part:

```text
======================================================================
Project: Project A
======================================================================

===================== Environment: Local =====================

URLs
----
Admin URL      :
Frontend URL   :
Admin Username :
Admin Password :
```

A filled-in server file contains passwords, so never commit it.

## Example Day

Type `day`, `project`, `time`, `task` and `sep` in that order:

```text
************************************************************************
Date: 24 December 2025
************************************************************************

## Project A
-----------------------------------------------------------------------

Time: ( 2H )
- ABC-101 — Update the product list on mobile
  - Tested on staging

------------------------------------------------------------------------
```
