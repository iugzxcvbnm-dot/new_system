# News Management System
## Project Overview
This is a web-based system for managing news, built with PHP and containerized using Docker.

## Project Structure
- `src/`: Contains the PHP source code.
- `docs/`: Documentation and project notes.
- `Dockerfile`: Configuration for the Docker image.

## How to Run
1. Build the Docker image:
   `docker build -t news-app .`
2. Run the container:
   `docker run -d -p 8080:80 --name my-running-app news-app`

## Access
Visit: `http://localhost:8080/login.php`