# Docker Registry

A registry is a place to store and share images. Docker Hub is the default one.

## Create a repository on Docker Hub

1. Sign in to [Docker Hub](https://hub.docker.com/) and select **Create repository**.
2. Enter a name, for example `docker-quickstart`.
3. Add a short description if you want.
4. Select **Public** if other people should be able to pull the image.

## Build, tag and push an image

Replace `YOUR_DOCKER_USERNAME` with your own username.

1. Sign in from the terminal:

   ```bash
   docker login
   ```

2. Get the sample project:

   ```bash
   git clone https://github.com/dockersamples/helloworld-demo-node
   cd helloworld-demo-node
   ```

3. Build the image and check that it exists:

   ```bash
   docker build -t YOUR_DOCKER_USERNAME/docker-quickstart .
   docker image ls
   ```

4. Test it, then open http://localhost:8080:

   ```bash
   docker run -d -p 8080:8080 YOUR_DOCKER_USERNAME/docker-quickstart
   ```

5. Add a version tag:

   ```bash
   docker tag YOUR_DOCKER_USERNAME/docker-quickstart YOUR_DOCKER_USERNAME/docker-quickstart:1.0
   ```

6. Push it to Docker Hub:

   ```bash
   docker push YOUR_DOCKER_USERNAME/docker-quickstart:1.0
   ```

The new image is now in the **Tags** section of your repository.

You can practise the same steps with Docker's to-do app: https://github.com/docker/getting-started-todo-app
