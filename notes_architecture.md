# Architectural Notes - Product Inventory Microservice

> Note: I have a basic understanding of Docker. I referred to online resources to dockerize the project after completing the task, and I tested everything locally to ensure it works properly.
> Note: I also use some Chat GPT to fix some issues while i was decorize this tast

---

**Tech Stack**
- PHP 8.2-FPM, Laravel 11
- PostgreSQL 15
- Redis 7
- Nginx

**Design Patterns**
- Repository Pattern: abstracts database operations
- Service Layer: business logic separation
- Event/Listener: stock threshold alerts
- Resource Pattern: transforms API responses

**Caching & Performance**
- Redis cache for product list & rate-limited endpoints
- Pagination for API responses to optimize DB queries

**Docker**
- Containers: app, nginx, postgres, redis
- Health checks & network isolation
- Easy setup via docker-compose

**Other Notes**
- Routes versioned under `/api/v1`
- Middleware for auth and rate limiting
