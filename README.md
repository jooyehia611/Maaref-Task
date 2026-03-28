# YouTube Course Scraper

A small Laravel app where you enter a few **categories**, and it:

- asks Groq to come up with course-style titles  
- searches YouTube for matching playlists  
- stores the results in the database  
- shows everything in a simple UI  

---

## Requirements

- PHP 8.2 or higher  
- Composer  

If you're using XAMPP, make sure PHP and Composer are available in your terminal (added to PATH), not just inside the XAMPP panel.

---

## Setup

### 1. Open the project

In your terminal, go to the project root (the folder that contains `artisan`):

```bash
cd path/to/project
```

---

### 2. Install dependencies

```bash
composer install
```

---

### 3. Create `.env`

Copy the example file and generate the app key:

```bash
copy .env.example .env
php artisan key:generate
```

On Mac/Linux:

```bash
cp .env.example .env
```

---

### 4. Add API keys (important)

Open `.env` and set these:

- `GROQ_API_KEY` → used to generate course titles  
- `YOUTUBE_DATA_API_KEY` → used to search playlists  

You can get them from:

- Groq: https://console.groq.com/  
- Google Cloud (YouTube Data API v3)

Just paste the keys directly (no quotes).

Optional settings:

- `GROQ_MODEL`  
- `GROQ_TITLES_MIN` / `GROQ_TITLES_MAX`  

After editing `.env`, run:

```bash
php artisan config:clear
```

---

### 5. Database

The app uses MYSQL by default.

run:

```bash
php artisan migrate
```

### 6. Queue setup

Submitting the form dispatches a job.

Check `QUEUE_CONNECTION` in `.env`:

#### Option A — `database` (recommended)

Run this in a second terminal:

```bash
php artisan queue:work
```

Leave it running while testing. Refresh the page after jobs finish.

#### Option B — `sync`

Runs everything immediately (no worker needed), but requests may take longer.

After changing `.env`, don’t forget:

```bash
php artisan config:clear
```

---

### 7. Run the app

```bash
php artisan serve
```

Then open:

```
http://127.0.0.1:8000
```

Enter some categories and submit.

---

## Troubleshooting

- **Form won’t submit**  
  → Double-check your API keys in `.env`

- **Jobs not working**  
  → Make sure `queue:work` is running  
  → Check logs: `storage/logs/laravel.log`

- **Failed jobs**  

```bash
php artisan queue:failed
```

---

