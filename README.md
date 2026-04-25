
# CMS API

This project is a Content Management System (CMS) API built with Laravel 13, providing a robust backend for managing posts, categories, tags, menus, sliders, users, and comments. It supports both admin and public (web) API endpoints, JWT authentication, and file uploads.

## Features

- RESTful API for admin and public (web) access
- JWT authentication for admin endpoints
- CRUD for posts, categories, tags, menus, sliders, users
- File/image upload and storage
- Eloquent models and relationships
- Pagination and search
- Unit tests for core models

## API Overview

### Admin Endpoints (`/api/admin`)
- `POST /login` — Authenticate and receive JWT
- `GET /user` — Get authenticated user info
- `GET /refresh` — Refresh JWT token
- `POST /logout` — Logout
- `apiResource` endpoints for:
  - `/tags`
  - `/categories`
  - `/posts`
  - `/menus`
  - `/sliders`
  - `/users`
- `GET /dashboard` — Dashboard data

### Web Endpoints (`/api/web`)
- `GET /tags`, `/tags/{slug}`
- `GET /categories`, `/categories/{slug}`
- `GET /categorySidebar`
- `GET /posts`, `/posts/{slug}`
- `GET /postHomepage`
- `POST /posts/storeComment` — Add comment
- `POST /posts/storeImage` — Upload post image
- `GET /menus`, `GET /sliders`

## Models & Relationships

- **User**: has many Posts
- **Post**: belongs to User, Category; has many Comments; belongs to many Tags
- **Category**: has many Posts
- **Tag**: belongs to many Posts
- **Menu**: simple model for navigation
- **Slider**: simple model for homepage sliders
- **Comment**: belongs to Post

## Getting Started

### Requirements
- PHP 8.3+
- Composer
- Node.js & npm

### Installation
```bash
git clone <your-repo-url>
cd cms-api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install && npm run build
```

### Running the App
```bash
php artisan serve
```
The API will be available at `http://localhost:8000/api`.

### Running Tests
```bash
php artisan test
```

## Usage

- Use `/api/admin/login` to authenticate and receive a JWT token for admin endpoints.
- Attach the token as `Authorization: Bearer <token>` for protected routes.
- Use `/api/web/*` endpoints for public data (no auth required).
- Upload images via multipart/form-data to the appropriate endpoints.

## Contributing
Pull requests are welcome! Please write tests for new features and follow Laravel best practices.

## License
This project is open-sourced under the MIT license.
