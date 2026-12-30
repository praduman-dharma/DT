# Docker Images

An image is a read-only template used to create containers. It is made of layers, and each layer is a set of file changes.

## Search for an image

```bash
docker search docker/welcome-to-docker
```

## Download an image

```bash
docker pull docker/welcome-to-docker
```

If you don't give a tag, Docker uses `latest`.

## List downloaded images

```bash
docker image ls
```

```text
REPOSITORY                 TAG       IMAGE ID       CREATED        SIZE
docker/welcome-to-docker   latest    eedaff45e3c7   4 months ago   29.7MB
```

The size shown is the uncompressed size, not the download size.

## See the layers of an image

```bash
docker image history docker/welcome-to-docker
```

Add `--no-trunc` to see the full command of each layer.

## Build an image from a Dockerfile

Run this in the folder that has the `Dockerfile`:

```bash
docker build -t YOUR_DOCKER_USERNAME/docker-quickstart .
```

- `-t` gives the image a name.
- The dot (`.`) at the end tells Docker to use the current folder. Don't forget it.

## Build an image from a container

Usually you should use a Dockerfile. This example is only to understand how layers work.

1. Start a container from Ubuntu:

   ```bash
   docker run --name=base-container -ti ubuntu
   ```

2. Inside the container, install Node.js:

   ```bash
   apt update && apt install -y nodejs
   ```

3. In another terminal, save the container's changes as a new image:

   ```bash
   docker container commit -m "Add node" base-container node-base
   docker image history node-base
   ```

4. Remove the first container:

   ```bash
   docker rm -f base-container
   ```

5. Start a new container from the new image:

   ```bash
   docker run --name=app-container -ti node-base
   ```

6. Inside it, create a small program and run it:

   ```bash
   echo 'console.log("Hello from an app")' > app.js
   node app.js
   ```

7. In another terminal, save this as an app image. `-c` sets the command that runs when a container starts:

   ```bash
   docker container commit -c "CMD node app.js" -m "Add app" app-container node-app
   ```

8. Test it. It should print `Hello from an app`:

   ```bash
   docker run --rm node-app
   ```
