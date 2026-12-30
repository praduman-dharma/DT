# Docker Compose

Docker Compose runs an application that has more than one container. All the services are written in one file, `compose.yaml`, with their images, ports, volumes and networks.

This example is a to-do app with Node.js and a MySQL database.

## Start the application

```bash
git clone https://github.com/dockersamples/todo-list-app
cd todo-list-app
docker compose up -d --build
```

This command:

- downloads the Node.js and MySQL images
- creates a network for the application
- creates a volume, so the database data is kept between restarts
- starts both containers

Open http://localhost:3000 to use the app.

## Stop and start again

```bash
docker compose stop     # Stops the containers but keeps them
docker compose start    # Starts the same containers again
```

## Remove everything

```bash
docker compose down
```

This removes the containers and the network. The volume is kept, so your data is still there next time.

To delete the volume and its data as well:

```bash
docker compose down --volumes
```
