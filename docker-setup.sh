#!/bin/bash

# Colors for output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}=== Product Inventory Docker Setup ===${NC}"

# Copy environment file
if [ ! -f .env ]; then
    echo -e "${GREEN}Creating .env file...${NC}"
    cp .env.docker .env
    echo -e "${GREEN}✓ .env file created${NC}"
else
    echo -e "${BLUE}ℹ .env file already exists${NC}"
fi

# Build and start containers
echo -e "${GREEN}Building and starting Docker containers...${NC}"
docker-compose up -d --build

# Wait for PostgreSQL to be ready
echo -e "${GREEN}Waiting for PostgreSQL to be ready...${NC}"
sleep 10

# Generate application key
echo -e "${GREEN}Generating application key...${NC}"
docker-compose exec app php artisan key:generate

# Run migrations
echo -e "${GREEN}Running database migrations...${NC}"
docker-compose exec app php artisan migrate --force

# Create storage link
echo -e "${GREEN}Creating storage link...${NC}"
docker-compose exec app php artisan storage:link

# Clear and cache config
echo -e "${GREEN}Caching configuration...${NC}"
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache

echo -e "${GREEN}=== Setup Complete! ===${NC}"
echo -e "${BLUE}Application is running at: http://localhost:8000${NC}"
echo -e "${BLUE}API endpoints available at: http://localhost:8000/api/v1/products${NC}"
echo ""
echo -e "Useful commands:"
echo -e "  - View logs: ${GREEN}docker-compose logs -f${NC}"
echo -e "  - Run tests: ${GREEN}docker-compose exec app php artisan test${NC}"
echo -e "  - Stop: ${GREEN}docker-compose down${NC}"
echo -e "  - Restart: ${GREEN}docker-compose restart${NC}"
