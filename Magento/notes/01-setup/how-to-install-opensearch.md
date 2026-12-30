# How to Install Opensearch for Magento 2 on Ubuntu

---

## 📥 Step 1: Download the Debian Package

Download the Opensearch `.deb` package:

[Download Opensearch](https://opensearch.org/downloads/)

---

## 📦 Step 2: Install Opensearch

Install the package using `dpkg`:

**Note:** For new installations of OpenSearch 2.12 and later, you must define a custom admin password in order to set up a demo security configuration. Use one of the following commands to define a custom admin password:

```bash
# Example for Debian/Ubuntu with initial admin password
sudo env OPENSEARCH_INITIAL_ADMIN_PASSWORD=<custom-admin-password> dpkg -i opensearch-3.3.2-linux-x64.deb
```

---

## ⚙️ Step 3: Enable and Start the Service

Reload systemd daemon and enable Opensearch on startup:

```bash
sudo /bin/systemctl daemon-reload
sudo /bin/systemctl enable opensearch.service
```

Start the Opensearch service:

```bash
sudo systemctl start opensearch
```


### To check what services are enabled to start on boot in your system (systemd), you can use a few commands:

#### List all enabled services
```bash
systemctl list-unit-files --type=service --state=enabled
```

#### List only running services
```bash
systemctl list-units --type=service --state=running
```

---

## 🔧 Step 4: Configure Opensearch

Open the file `/etc/opensearch/opensearch.yml`:

```bash
sudo nano /etc/opensearch/opensearch.yml
```

### Disable Authentication and Change Port

The default port is 9200. This guide uses 9400. Disable authentication only on a local machine.

```yaml
plugins.security.disabled: true
http.port: 9400
```

### hostname

Only change it if needed.

```yaml
network.host: 0.0.0.0
discovery.type: single-node
```

### Apply the changes

```bash
sudo systemctl restart opensearch
```

---

## ✅ Step 5: Test Opensearch

You can test if Opensearch is running with:

```bash
curl -X GET 'http://localhost:9400'
```

If `curl` is not installed, simply visit the following URL in your browser:

```
http://localhost:9400
```

You should see a JSON response containing version details and status.

---

🎉 Opensearch is now installed and running on your system, ready to be used with Magento 2!
