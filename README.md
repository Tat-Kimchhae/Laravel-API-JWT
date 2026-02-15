# Laravel JWT Authentication API

A complete **JWT-based authentication** built with Laravel and [tymon/jwt-auth](https://github.com/tymondesigns/jwt-auth).  
This project provides endpoints for user registration, login, logout, token refresh, and protected resource access, with clean JSON exception handling.

---

## 🚀 Features

- User registration & login
- JWT authentication with access tokens
- Token refresh & logout
- Protected routes
- Centralized exception handling for consistent JSON responses

---

## 📦 Installation

1. **Clone the repository**

    ```bash
    git clone https://github.com/Tat-Kimchhae/Laravel-API-JWT
    cd <your-repo>
    ```

2. **Install dependencies** <br>

    ```bash
    composer install
    ```

3. **Environment setup** <br>

    ```bash
    php artisan jwt:secret
    ```

4. **Run migrations** <br>

    ```bash
    php artisan migrate
    ```

5. **Start server** <br>

    ```bash
    php artisan serve
    ```
