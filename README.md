````md
# Weather App CLI

## Setup

Clone project:

```bash
git clone <repository-url>
cd weather-app
````

Install dependencies:

```bash
composer install
```

Create `.env` file:

```bash
cp .env.example .env
```

Add OpenWeather API key to `.env`:

```env
OPENWEATHER_API_KEY=your_api_key_here
```

## Run

Run with a city name:

```bash
php weather.php Hanoi
```

City name with spaces:

```bash
php weather.php "Ho Chi Minh"
```

## Useful Commands

Install dependencies:

```bash
composer install
```

Update dependencies:

```bash
composer update
```

Regenerate autoload:

```bash
composer dump-autoload
```

Install required packages manually if needed:

```bash
composer require guzzlehttp/guzzle vlucas/phpdotenv
```

## Required Files

`.env.example`:

```env
OPENWEATHER_API_KEY=
```

`.gitignore`:

```gitignore
.env
/vendor
```

## Notes

Do not commit `.env` to GitHub.

If you clone the project on another machine, run:

```bash
composer install
cp .env.example .env
```

Then add your API key to `.env`.