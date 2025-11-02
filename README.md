# 🧩 Osman Events API

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8+-777BB4?logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/Slenix-Framework-blueviolet" />
  <img src="https://img.shields.io/badge/MySQL-Database-00618A?logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/JWT-Auth-orange?logo=jsonwebtokens&logoColor=white" />
  <img src="https://img.shields.io/badge/Docker-Optional-2496ED?logo=docker&logoColor=white" />
  <img src="https://img.shields.io/badge/Status-Active-success" />
  <img src="https://img.shields.io/badge/License-MIT-green" />
</p>


Osman Events API is a RESTful backend service built with **PHP** and **Slenix Framework**.
It provides a clean and scalable structure for managing events, categories, and users with **JWT authentication.**

### ⚙️ Installation

#### 1. Clone the repository
```bash
git clone https://github.com/claudiovictors/api-events.git

cd api-events
```

#### 2. Install dependencies (Composer)

```bash
composer install
```

#### 3. Configure environment

Create a `.env` file and set up your database and JWT key:

```bash
DB_CONNECTION=mysql
DB_HOSTNAME=localhost
DB_PORT=3306
DB_NAME=osman
DB_USERNAME=your_user
DB_PASSWORD=your_password
DB_CHARSET=utf8mb4
DB_COLLATION=utf8mb4_general_ci

# API Token JWT
JWT_SECRET_TOKEN=your_jwt_secret_key

```

#### 5. Start the server
```bash
php celestial serve
```
Now open 👉 <a href="http://localhost:8080/api/events">http://localhost:8080/api/events</a>


### 🧠 Authentication Routes

| Method | Endpoint | Description|
|--------|----------|------------|
| `POST` | `/api/register` | Register a new user |
| `POST` | `/api/login` | Authenticate and get JWT |
| `POST` | `/api/logout` | Invalidate JWT (protected) |
| `GET` | `/api/profile` | Get user profile (protected) |

---- 

### 🎟️ Event Routes

| Method | Endpoint	| Description |
|--------|----------|-------------|
| `GET`	 | `/api/events` | List all events |
| `GET`	 | `/api/event/{id}` | 	Get event details |
| `GET`	 | `/api/events/search?query=` | 	Search events |
| `POST`	 | `/api/event` | 	Create new event (protected) |
| `PUT`	 | `/api/event/{id}` | 	Update event (protected) |
| `DELETE`	 | `/api/event/{id}` | 	Delete event (protected) |

---

### 🗂️ Category Routes
|Method |	Endpoint |	Description |
|-------|------------|--------------|
|`GET` |	`/api/categories` |	List all categories |
|`GET` |	`/api/category/{id}` |	Get single category |

---

### 🏷️ Preloaded Categories

There are **61 predefined categories** (Technology, Sports, Culture, Music, AI, Cloud Computing, Blockchain, etc).
Example response:

```json
{
  "status": "success",
  "count": 25,
  "categories": [
    { "id": 1, "name": "Development" },
    { "id": 3, "name": "Artificial Intelligence" },
    { "id": 24, "name": "Music" },
    { "id": 56, "name": "Shows and Festivals" },
    { "id": 61, "name": "Tourism and Travel" }
  ]
}
```

---

### 🔐 JWT Authentication Example

**Login Request**

```json
POST /api/login
{
  "email": "user@example.com",
  "password": "123456"
}
```

**Response**

```json
{
	"status": "success",
	"message": "User logged in successfully!",
	"user": {
		"id": 1,
		"full_name": "Maria Santos",
		"email": "mariasantos@gmail.com",
		"token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyX2lkIjoxLCJlbWFpbCI6Im1hcmlhcGF1..."
	},
	"redirect": "/api/events"
}
```

#### 🔒 Protected Route Example

```bash
GET /api/profile
Authorization: Bearer your.jwt.token
```

#### 🧪 Search Example
```bash
GET /api/events/search?query=tech
```

#### Response

```json
{
  "status": "success",
  "count": 2,
  "events": [
    {
      "id": 1,
      "title": "Music Festival 2025",
      "description": "An open-air concert in Luanda",
      "location": "Luanda",
      "category": { "id": 24, "name": "Music" }
    }
  ]
}
```

---

### 🧰 Tech Stack

1. Language: PHP 8+
2. Framework: <a href="https://www.github.com/claudiovictors/slenix" target="_blanck">Slenix</a>
3. Database: MySQL / MariaDB
4. Auth: JSON Web Token (JWT)
5. Container: Docker (optional)