# Docker Containers

A container is a running copy of an image.

## Start a container

```bash
docker run -d -p 8080:80 docker/welcome-to-docker
```

- `-d` runs it in the background.
- `-p 8080:80` connects port 8080 of your computer to port 80 of the container.

The output is the full container ID. Open http://localhost:8080 to see the page.

## List containers

```bash
docker ps       # Running containers
docker ps -a    # All containers, including stopped ones
```

```text
CONTAINER ID   IMAGE                      COMMAND                  CREATED          STATUS          PORTS                  NAMES
a1f7a4bb3a27   docker/welcome-to-docker   "/docker-entrypoint.…"   11 seconds ago   Up 11 seconds   0.0.0.0:8080->80/tcp   gracious_keldysh
```

## Stop a container

```bash
docker stop <container-id-or-name>
```

You don't need the full ID. The first few characters are enough if they are unique, for example `docker stop a1f`.

## Start a stopped container again

```bash
docker start <container-id-or-name>
docker start -ai base-container    # Start it and open its terminal
```

## Remove a container

```bash
docker rm base-container       # Only if it is stopped
docker rm -f base-container    # Stops and removes it
```

## Run a command inside a running container

This example opens MySQL inside the to-do app's database container:

```bash
docker exec -it getting-started-todo-app-mysql-1 mysql -u root -p
```
