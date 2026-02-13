# Product Task

## Setup Instructions

1. Clone repository:
   git clone <repo-url>
2. Copy environment:
   cp .env.docker .env
3. Start Docker containers:
   docker-compose up -d --build
4. Initialize Laravel:
   docker-compose exec app php artisan key:generate
   docker-compose exec app php artisan migrate
   docker-compose exec app php artisan storage:link
5. API Base URL:
   http://localhost:8000/api/v1
