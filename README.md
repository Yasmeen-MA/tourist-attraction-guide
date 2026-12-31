# Tourist Attraction Guide - Jordan

## About the Project

A Laravel web application for exploring tourist attractions in Jordan and filtering them by governorate.

## Requirements

- PHP
- Composer
- Node.js and npm
- SQLite

## Installation

Clone the project:

```bash
git clone https://github.com/Yasmeen-MA/tourist-attraction-guide.git
cd tourist-attraction-guide
```

Install dependencies:

```bash
composer install
npm install
```

## Environment Setup

Copy `.env.example` to `.env`.

Generate the application key:

```bash
php artisan key:generate
```

## Database Setup

Set `DB_CONNECTION=sqlite` in the `.env` file.

Create `database/database.sqlite` if it does not exist.

For a new database, run:

```bash
php artisan migrate --seed
```

The SiteFactory uses Faker to generate sample tourist attractions. DatabaseSeeder creates 15 tourist attraction records.

## Build Assets

```bash
npm run build
```

CSS and JavaScript are loaded using Vite in the shared Blade layout.

On Windows, if PowerShell blocks npm scripts, use:

```bash
npm.cmd run build
```

## Run the Project

```bash
php artisan serve
```

Open http://127.0.0.1:8000 in your browser.

## Features

- Tourist attraction listing
- Governorate filtering
- Attraction details
- Automatic sample data generation
- Shared Blade layout
- CSS and JavaScript integration using Vite