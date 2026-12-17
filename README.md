<div align="center">

<img src="docs/fotobook-banner.svg" alt="Fotobook — your memories, beautifully in one place" width="100%">

<h1>📸 Fotobook</h1>

<p><strong>A personal media gallery with a familiar social profile feel.</strong><br>
Create your profile, share your moments, and explore your photos and videos in one polished space.</p>

<p>
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3 or newer">
  <img src="https://img.shields.io/badge/Frontend-Blade%20%7C%20Vite-7C3AED?style=for-the-badge" alt="Blade and Vite">
  <img src="https://img.shields.io/badge/Status-Portfolio%20Project-06B6D4?style=for-the-badge" alt="Portfolio project">
</p>

</div>

<h2>🌈 A gallery built around people</h2>

Fotobook is a Facebook-inspired personal media gallery built with Laravel. It brings a member's profile and photos and videos together in a dedicated space, combining familiar profile elements with a visual, easy-to-browse collection.

<h2>✨ What makes Fotobook shine</h2>

| | Feature | What it does |
|:---:|---|---|
| 🔐 | **Account creation and login** | Validates sign-up details, hashes passwords, and shows a loading transition while signing up or logging in. |
| 🧑‍🎨 | **Personal profiles** | Add or replace a profile picture and cover photo to make the gallery feel like your own. |
| 🖼️ | **Photo and video collection** | Upload media with a title and description; see post, picture, and video totals on your dashboard. |
| 🎬 | **Immersive media viewer** | Open photos and videos in a larger view with their details; zoom images and play or stop videos. |
| 🧹 | **Gallery management** | Remove media from your collection when you no longer want it there. |
| 🌙 | **Responsive, theme-aware design** | Browse a layout designed for different screen sizes with dark and light theme controls. |

<h2>💡 The idea behind the project</h2>

Photos and videos can become scattered across devices and apps. Fotobook explores a simple way to bring them together: a personal profile where people can present their media with a little context and browse it in one place. It is a focused starting point for a social-style media experience, rather than a full Facebook replacement.

<h2>🧰 Technology</h2>

| Layer | Tools |
|---|---|
| **Application** | PHP 8.3+, Laravel 13, Blade |
| **Interface** | Bootstrap, Tailwind CSS, Vite |
| **Motion and interaction** | JavaScript, accessible loading transitions, native media dialogs |
| **Data and uploads** | Eloquent, Laravel migrations, SQLite by default, Laravel public filesystem |

<h2>🚀 Get Fotobook running locally</h2>

<h3>Prerequisites</h3>

- PHP 8.3 or newer
- Composer
- Node.js and npm
- SQLite (or another database configured for Laravel)

<h3>1. Install dependencies and prepare the app</h3>

```bash
git clone <your-repository-url>
cd fotobook
composer install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
```

The example environment uses SQLite. Ensure `DB_CONNECTION=sqlite` is enabled in `.env`, then create the tables and link public file storage:

```bash
php artisan migrate
php artisan storage:link
npm install
```

<h3>2. Start the app</h3>

Run these commands in separate terminals:

```bash
php artisan serve
```

```bash
npm run dev
```

Open [localhost:8000](http://localhost:8000), create an account, and log in to see your gallery dashboard. To build frontend assets for deployment, run `npm run build`.

<h2>🗺️ Explore the codebase</h2>

| Location | Purpose |
| --- | --- |
| `routes/web.php` | Web pages and form routes for accounts, profile photos, and gallery media |
| `app/Http/Controllers/` | Account, profile dashboard, photo, and media upload/deletion logic |
| `app/Models/` | Profile, profile-photo, and gallery-media relationships |
| `database/migrations/` | Database structure for profiles, profile photos, and gallery items |
| `resources/views/` | Blade pages and reusable profile, gallery, and upload components |
| `resources/css/` and `resources/js/` | Styling, theme and dialog interactions, gallery viewer, and account transition states |

<h2>🧭 Current project scope</h2>

Fotobook currently centers on a member's own profile and media gallery. A shared news feed, friends or followers, likes, and comments are not part of the implemented feature set yet. The upload interface describes profile media as publicly visible.

<h2>📄 License</h2>

No project-specific license has been declared yet. Add a `LICENSE` file before redistributing Fotobook under an open-source license.
