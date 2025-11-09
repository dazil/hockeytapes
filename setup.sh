#!/bin/bash

echo "HockeyTapes Setup Script"
echo "========================"
echo ""

# Check if Docker is running
if ! docker info > /dev/null 2>&1; then
    echo "Error: Docker is not running. Please start Docker and try again."
    exit 1
fi

echo "1. Starting Docker containers..."
docker-compose up -d

echo "2. Waiting for database to be ready..."
sleep 10

echo "3. Installing Composer dependencies..."
docker-compose exec -T web composer install --no-interaction

echo "4. Setting up environment..."
if [ ! -f .env ]; then
    echo "Creating .env file..."
    cat > .env << EOF
APP_NAME="HockeyTapes"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8080

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=hockeytapes
DB_USERNAME=hockeytapes
DB_PASSWORD=hockeytapes
EOF
fi

echo "5. Generating application key..."
docker-compose exec -T web php artisan key:generate --force

echo "6. Running database migrations..."
docker-compose exec -T web php artisan migrate --force

echo ""
echo "Setup complete!"
echo ""
echo "Next steps:"
echo "1. Import NHL games: docker-compose exec web php artisan import:nhl-games nhlgamedata.csv"
echo "2. Access the application at: http://localhost:8080"
echo ""

