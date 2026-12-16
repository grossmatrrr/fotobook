# Fotobook

Fotobook is a Facebook-inspired personal media gallery built with Laravel. It gives each member a place to shape a simple profile and collect the photos and videos they want to share. The project focuses on the visual experience of a social media profile: a cover image, profile picture, media totals, and a browsable gallery.

## What you can do

- **Create an account and log in.** Sign-up collects a name, username, email, and password. Input is validated, passwords are hashed, and successful sign-up leads to the login page with a small celebration animation.
- **Make your profile your own.** Upload or replace a profile picture and cover photo. Fotobook stores these files in the public uploads area and displays them on your dashboard.
- **Build a photo and video gallery.** Add media with a title and description. The dashboard shows the collection as a grid and reports the number of posts, pictures, and videos.
- **Preview media in place.** Open an image or video in a larger viewer with its title, description, and last-updated time. Images can be zoomed; videos can be played and stopped. Video thumbnails can preview on hover.
- **Manage your collection.** Remove a media item from the gallery when it is no longer wanted.
- **Use a responsive, theme-aware interface.** The interface is styled for desktop and smaller screens and includes dark/light theme controls.

## The problem Fotobook explores

Photos and videos often end up spread across devices and apps, making it harder to present them together in a personal space. Fotobook explores a straightforward solution: a profile organized around a member's own media, with lightweight details and a gallery that is easy to browse. It is a focused foundation for a social-style media experience, rather than a full Facebook replacement.

## Built with

- **Backend:** PHP 8.3+ and Laravel 13
- **Frontend:** Blade templates, Bootstrap, Tailwind CSS, and Vite
- **Interactions:** JavaScript and GSAP
- **Data and files:** Laravel Eloquent and migrations, SQLite by default, and Laravel's public filesystem disk

## Run locally

### Requirements

- PHP 8.3 or newer
- Composer
- Node.js and npm
- SQLite (or another database configured for Laravel)

### Setup

```bash
git clone <your-repository-url>
cd fotobook
composer install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
```

The example environment uses SQLite. Ensure the `DB_CONNECTION=sqlite` setting is enabled in `.env`, then migrate the database and link public file storage:

```bash
php artisan migrate
php artisan storage:link
npm install
```

Start the Laravel server and Vite in separate terminals:

```bash
php artisan serve
```

```bash
npm run dev
```

Visit [http://localhost:8000](http://localhost:8000), create an account, and log in to open the gallery dashboard. For a production frontend build, run `npm run build`.

## Project map

| Location | Purpose |
| --- | --- |
| `routes/web.php` | Web pages and form routes for accounts, profile photos, and gallery media |
| `app/Http/Controllers/` | Account, profile dashboard, photo, and media upload/deletion logic |
| `app/Models/` | Profile, profile-photo, and gallery-media relationships |
| `database/migrations/` | Database structure for profiles, profile photos, and gallery items |
| `resources/views/` | Blade pages and reusable profile, gallery, and upload components |
| `resources/css/` and `resources/js/` | Styling, theme and dialog interactions, gallery viewer, and sign-up animation |

## Current scope

Fotobook currently centers on a member's own profile and media gallery. Features such as a shared news feed, friends/followers, likes, and comments are not part of the implemented feature set yet. Media added to a profile is described in the upload interface as publicly visible.

## License

No project-specific license is currently declared. Add a `LICENSE` file before redistributing the project under an open-source license.
