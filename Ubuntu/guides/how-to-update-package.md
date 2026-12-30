# How to Update Packages

## Update All Packages

```bash
sudo apt update
sudo apt upgrade
```

---

## Update a Snap App

Replace `app_name` with the name of the app. To see the names, run `snap list`.

```bash
sudo snap refresh app_name
```

To update all snap apps, run `sudo snap refresh`.

### If You Encounter an Error

If the app is open, the command can fail with an error that lists the running process IDs (pids).

1. Close the app and run the command again.

2. If the app is still running, find its process ID:

    ```bash
    ps -A | grep app_name
    ```

3. Stop the process with its ID, then run `snap refresh` again. For example:

    ```bash
    kill 10276
    ```

---

## Update Google Chrome

To update Google Chrome, follow these steps:

1. First, update the package list:

    ```bash
    sudo apt-get update
    ```

2. Then, upgrade Google Chrome:

    ```bash
    sudo apt-get --only-upgrade install google-chrome-stable
    ```
