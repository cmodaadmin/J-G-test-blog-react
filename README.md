# Full-Stack Web App (React, PHP, MySQL)

This is a simple full-stack web application built with React for the frontend, PHP for the backend, and MySQL for the database.

## Prerequisites

- PHP
- MySQL
- Node.js and npm

## Setup Instructions

### 1. Database Setup

1.  Open your MySQL client (e.g., phpMyAdmin, MySQL Workbench).
2.  Create a new database named `fullstack_app`.
3.  Import the `backend/database.sql` file to create the `users` and `articles` tables and insert some sample data.

### 2. Backend Setup

1.  Navigate to the `backend` directory.
2.  Open `backend/api/db.php` and update the database credentials if necessary:

    ```php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "fullstack_app";
    ```

3.  Start the PHP development server:

    ```bash
    php -S localhost:8000 -t backend/api
    ```

### 3. Frontend Setup

1.  Navigate to the `frontend` directory.
2.  Install the necessary dependencies:

    ```bash
    npm install
    ```

3.  Start the React development server:

    ```bash
    npm start
    ```

4.  The application will be running at `http://localhost:3000`.

## API Endpoints

-   `POST /api/register.php` - Register a new user.
-   `POST /api/login.php` - Login an existing user.
-   `GET /api/logout.php` - Logout the current user.
-   `GET /api/articles.php` - Get a list of articles (protected).
-   `GET /api/me.php` - Get the current user's session information.
