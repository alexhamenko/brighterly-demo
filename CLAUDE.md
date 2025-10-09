Ось очищений source файлу CLAUDE.md:

```markdown
# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a Laravel 12 + Vue 3 + Inertia.js application for an educational platform (MathKids/Brighterly demo) that manages online math tutoring lessons. The system supports three user roles: teachers, parents, and students, with a complete booking and lesson management workflow.

## Development Commands

### Initial Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
```

Or use the shortcut:
```bash
composer setup
```

### Development
Start all services (Laravel server, queue worker, logs, and Vite):
```bash
composer dev
```

This runs:
- Laravel server on port 80 (default)
- Queue listener for background jobs
- Laravel Pail for log monitoring
- Vite dev server on port 5173

Alternatively, run services individually:
```bash
php artisan serve          # Laravel server
php artisan queue:work     # Queue worker
php artisan pail           # Log viewer
npm run dev                # Vite dev server
```

### Building Assets
```bash
npm run build              # Production build
vue-tsc && vite build      # Full command with type checking
```

### Testing
```bash
composer test              # Clears config and runs PHPUnit
php artisan test          # Run all tests
php artisan test --filter TestName  # Run specific test
```

### Database
```bash
php artisan migrate        # Run migrations
php artisan migrate:fresh --seed  # Fresh database with seeders
php artisan db:seed       # Run seeders only
```

### Code Quality
```bash
vendor/bin/pint           # Laravel Pint (code formatter)
php artisan ide-helper:generate  # Generate IDE helper files
```

### Docker (Laravel Sail)
```bash
./vendor/bin/sail up      # Start Docker containers
./vendor/bin/sail down    # Stop containers
./vendor/bin/sail artisan <command>  # Run artisan commands
```

Services available in Docker:
- MySQL (port 3306)
- Redis (port 6379)
- Meilisearch (port 7700)
- Mailpit (ports 1025, 8025)
- Selenium (for browser testing)

## Architecture

### Backend Structure

**User Roles & Authentication:**
- Three roles: `teacher`, `parent`, `student`
- Role-based access control via `CheckRole` middleware
- Authentication uses Laravel Sanctum for API and Breeze for web
- Parents can have multiple children (students)

**Core Models & Relationships:**
- `User`: Multi-role users with self-referential parent-child relationships
- `Lesson`: Created by teachers, has scheduled times, max students, pricing
- `Booking`: Links students to lessons, tracks status (confirmed/cancelled)
- `Subscription`: Tracks parent subscriptions (active/inactive)

**Key Model Methods:**
- `User::hasActiveSubscription()`: Check if parent has active subscription
- `Lesson::isAvailable()`: Check if lesson has capacity
- `Lesson::canBeCancelled()`: Verify if lesson can be cancelled
- Scopes: `teachers()`, `students()`, `upcoming()`, `available()`

**Controllers:**
- `app/Http/Controllers/Web/`: Inertia.js controllers for web UI
- `app/Http/Controllers/Api/`: RESTful API controllers
- Both share similar logic but different response formats

**Background Jobs:**
- `SendLessonBookedNotification`: Email when lesson is booked
- `SendLessonNotification`: Email when lesson is scheduled
- Queue is configured (use `php artisan queue:work` to process)

**Policies:**
- `BookingPolicy`: Controls who can cancel bookings
- `LessonPolicy`: Controls lesson management permissions

### Frontend Structure

**Tech Stack:**
- Vue 3 with TypeScript
- Inertia.js for server-side routing
- Pinia for state management
- Tailwind CSS for styling
- Vite for bundling

**Directory Structure:**
- `resources/js/Pages/`: Page components (map to Inertia routes)
    - `Auth/`: Authentication pages
    - `Dashboard/`: Role-specific dashboards
    - `Lessons/`: Lesson browsing and creation
    - `Bookings/`: Booking management
- `resources/js/Components/`: Reusable components
- `resources/js/Layouts/`: Layout wrappers (App, Authenticated, Guest)
- `resources/js/Stores/`: Pinia stores (auth, bookings, lessons)
- `resources/js/types/`: TypeScript type definitions

**Inertia Integration:**
- Pages are resolved from `resources/js/Pages/` directory
- Props passed from Laravel controllers are automatically typed
- Uses `resolvePageComponent` from `laravel-vite-plugin`

### Routing

**Web Routes (`routes/web.php`):**
- All web routes use Inertia.js (return Vue components)
- Protected by `auth` and `verified` middleware
- Role restrictions via `role:teacher,admin` or `role:parent` middleware

**API Routes (`routes/api.php`):**
- RESTful API with Sanctum authentication
- Returns JSON responses
- Parallel structure to web routes

**Auth Routes (`routes/auth.php`):**
- Laravel Breeze authentication scaffolding
- Email verification, password reset, etc.

### Database

- Uses SQLite for development (`database/database.sqlite`)
- Migrations in `database/migrations/`
- Key tables: users, lessons, bookings, subscriptions, notifications
- Soft deletes enabled on `lessons` table

## Key Patterns

**Role-Based Access:**
- Use `middleware('role:teacher,admin')` on routes
- Check roles with `$user->isTeacher()`, `$user->isParent()`, `$user->isStudent()`
- Policies define authorization logic

**Inertia Responses:**
- Controllers return `Inertia::render('PageName', ['data' => $data])`
- Page components receive props automatically
- Shared data configured in `HandleInertiaRequests` middleware

**API Resources:**
- Use `LessonResource` for consistent API responses
- Transform models before sending to frontend

**State Management:**
- Pinia stores in `resources/js/Stores/`
- Keep auth state, bookings, and lessons cached
- Sync with backend via Inertia props

**TypeScript Integration:**
- Configure types in `tsconfig.json`
- Type Inertia page props using `defineProps<{ ... }>()`
- Ziggy provides typed route helpers

## Development Notes

- Database uses SQLite by default (check `.env` for `DB_CONNECTION=sqlite`)
- Queue jobs require a running queue worker (`php artisan queue:work`)
- Email testing available via Mailpit at `http://localhost:8025` (when using Sail)
- Laravel Horizon is installed for queue monitoring (`config/horizon.php`)
- IDE helper files are generated for better autocomplete
```

Очищено від номерів рядків та службових символів. Готовий до використання! 🎯