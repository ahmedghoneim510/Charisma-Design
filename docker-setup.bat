@echo off
echo === Product Inventory Docker Setup ===
echo.

REM Copy environment file
if not exist .env (
    echo Creating .env file...
    copy .env.docker .env
    echo [32m✓ .env file created[0m
) else (
    echo [34mℹ .env file already exists[0m
)

REM Build and start containers
echo Building and starting Docker containers...
docker-compose up -d --build

REM Wait for PostgreSQL
echo Waiting for PostgreSQL to be ready...
timeout /t 10 /nobreak > nul

REM Generate application key
echo Generating application key...
docker-compose exec app php artisan key:generate

REM Run migrations
echo Running database migrations...
docker-compose exec app php artisan migrate --force

REM Create storage link
echo Creating storage link...
docker-compose exec app php artisan storage:link

REM Clear and cache config
echo Caching configuration...
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache

echo.
echo === Setup Complete! ===
echo Application is running at: http://localhost:8000
echo API endpoints available at: http://localhost:8000/api/v1/products
echo.
echo Useful commands:
echo   - View logs: docker-compose logs -f
echo   - Run tests: docker-compose exec app php artisan test
echo   - Stop: docker-compose down
echo   - Restart: docker-compose restart
echo.
pause
