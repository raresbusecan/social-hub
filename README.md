"# Activitio — Social Activity Platform (Laravel 11)

A modern social platform that helps people find and connect over shared interests. Discover and join activities, chat in groups, send DMs, manage friends, and run your own meetups.


---

## ✨ Features

- Email/password authentication (register, login, logout)
- User profiles (avatar, bio, location) — editable
- **Activities**: create with category, title, description, location, max participants, optional start date. Browse, search, filter by category, join/leave.
- **Activity admin**: creator can edit, delete, remove participants, moderate comments
- **Friends**: send/accept/decline requests, remove friends, discover users
- **Direct messages**: 1-to-1 private conversations
- **Groups**: create, edit, join/leave, private/public groups
- **Group chat** with admin moderation, multiple admins (promote/demote/remove members)
- Clean dark-themed UI using Tailwind (via CDN) + Font Awesome
- Pluggable architecture (controllers, models, middleware) — ready to scale

## 🛠 Tech stack

- PHP 8.2+
- Laravel 11
- SQLite by default (easy), MySQL/Postgres ready (see `.env.example`)
- Blade templates + TailwindCSS (CDN)

## 🚀 Local setup

```bash
# 1. Install dependencies
composer install

# 2. Set up environment
cp .env.example .env
php artisan key:generate

# 3. Create sqlite db
touch database/database.sqlite

# 4. Migrate + seed (creates categories + a demo user)
php artisan migrate --seed

# 5. (For avatar uploads) link storage
php artisan storage:link

# 6. Run the dev server
php artisan serve
```

Then open <http://localhost:8000>.

**Demo account**
- Email: `demo@activitio.test`
- Password: `password`

## 🗂 Project structure

```
app/
  Http/
    Controllers/     # Activity, Group, Friend, Message, Profile, Auth
    Middleware/      # EnsureActivityAdmin, EnsureGroupAdmin, EnsureGroupMember
  Models/            # User, Activity, ActivityComment, Category,
                     # Friendship, Group, GroupMember, GroupMessage, Message
database/
  migrations/        # Schema for users, activities, groups, messages, friendships
  seeders/           # DatabaseSeeder (categories + demo user)
resources/views/
  layouts/app.blade.php       # Main layout with top nav
  auth/                       # login + register
  activities/                 # index, show, create, edit
  groups/                     # index, show (with chat), create, edit
  friends/                    # index (manage + discover)
  messages/                   # threads list + 1:1 chat
  profile/                    # show + edit
routes/web.php                # All routes (protected by auth + admin middleware)
```

## 🔐 Authorization rules

- **Activity admin** = the creator. Only they can edit, delete, remove participants, or remove any comment.
- **Group admin** = the creator + any member promoted to `admin`. Group admins can edit the group, remove members, promote/demote others, and delete any message in chat.
- **Group member** = required to post in group chat.

## 🗃 Deploying

### Option A — Shared/VPS hosting
1. Upload the project
2. Run `composer install --no-dev --optimize-autoloader`
3. Set `.env` for production (set `APP_ENV=production`, `APP_DEBUG=false`, real DB credentials, a real `APP_KEY`)
4. `php artisan migrate --force --seed`
5. Point your web server to `public/`

### Option B — Railway / Render / Heroku
- Add a Procfile: `web: vendor/bin/heroku-php-apache2 public/`
- Set all `.env` vars on the platform dashboard
- Use MySQL/Postgres add-on, update `DB_*` env vars

### Option C — Docker
A minimal Dockerfile sketch:
```Dockerfile
FROM php:8.2-apache
RUN docker-php-ext-install pdo pdo_mysql
COPY . /var/www/html
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/*.conf
RUN a2enmod rewrite
```

## 🧭 Next steps you could add

- **Real-time chat** via Laravel Reverb / Pusher (replace polling)
- **Email verification** + password reset (Laravel's built-in MustVerifyEmail trait)
- **Geo search** for activities (lat/lng + radius)
- **Notifications** (in-app + email) for friend requests, activity joins, comments
- **Tags** in addition to categories
- **Reporting/moderation** queue
- **REST/JSON API** for a future mobile app

## 📄 License
MIT — do whatever you want.
"