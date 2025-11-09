# HockeyTapes - NHL Game Library Manager

A web-based application built with Laravel, PHP, and MySQL to manage and browse your NHL hockey game recording library.

## Features

- **Complete NHL Game Database**: Import and browse all NHL games ever played
- **Recording Management**: Import your recordings and automatically match them to games
- **Smart Matching**: Intelligent filename parsing and matching algorithm
- **Browse & Search**: Filter games by team, season, type, and date range
- **VLC Integration**: Direct links to open recordings in VLC player
- **Dashboard**: Statistics and visualizations of your library

## Requirements

- Docker and Docker Compose
- PHP 8.2+
- MySQL 8.0+
- Composer (for Laravel dependencies)

## Installation

1. **Clone the repository** (or navigate to the project directory)

2. **Start Docker containers**:
   ```bash
   docker-compose up -d
   ```

3. **Install PHP dependencies** (inside the web container):
   ```bash
   docker-compose exec web composer install
   ```

4. **Set up environment file**:
   ```bash
   cp .env.example .env
   ```

5. **Generate application key**:
   ```bash
   docker-compose exec web php artisan key:generate
   ```

6. **Run database migrations**:
   ```bash
   docker-compose exec web php artisan migrate
   ```

7. **Import NHL games**:
   ```bash
   docker-compose exec web php artisan import:nhl-games nhlgamedata.csv
   ```

8. **Import recordings** (when you have a CSV file):
   ```bash
   docker-compose exec web php artisan import:recordings recordings.csv
   ```

## Usage

### Access the Application

Open your browser and navigate to: `http://localhost:8080`

### Import NHL Games

The application comes with a CSV file (`nhlgamedata.csv`) containing all NHL games. Import it using:

```bash
docker-compose exec web php artisan import:nhl-games nhlgamedata.csv
```

### Import Recordings

Create a CSV file with your recordings. The format should be:
```csv
filename,path
game1.mp4,/path/to/game1.mp4
game2.mkv,/path/to/game2.mkv
```

Then import:
```bash
docker-compose exec web php artisan import:recordings recordings.csv
```

The import command will automatically:
- Parse filenames to extract dates and team names
- Match recordings to games using intelligent algorithms
- Store match confidence scores

### Manual Matching

If automatic matching doesn't work, you can manually match recordings to games through the web interface:
1. Go to Recordings
2. Click on a recording
3. Select a game from the potential matches list
4. Click "Match Recording"

## Docker Commands

- **Start containers**: `docker-compose up -d`
- **Stop containers**: `docker-compose down`
- **View logs**: `docker-compose logs -f`
- **Access web container**: `docker-compose exec web bash`
- **Access database**: `docker-compose exec db mysql -u hockeytapes -phockeytapes hockeytapes`

## Database Schema

- **nhl_games**: All NHL games with metadata
- **recordings**: Your personal recordings with match information
- **teams**: Normalized team names (for future use)

## Development

The application uses Laravel 10 with:
- Server-side rendering with Blade templates
- Bootstrap 5 for UI
- MySQL for data storage

## License

MIT

