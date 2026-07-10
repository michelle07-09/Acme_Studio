# Project Management Tool (Laravel 11 + React 18)

This is a Project Management Tool template prepared specifically based on the provided Master Prompt. It is designed to be a clean, minimalist B2B dashboard with a distinct aesthetic (anti-AI-slop) and is ready to be used with AI builder tools like v0, Lovable, or Cursor.

## Architecture

The project is split into two separate directories:
1. **`/backend`**: Laravel 11 REST API (Sanctum Auth)
2. **`/frontend`**: React 18 + Vite + TypeScript (Tailwind CSS v4)

---

## 1. Backend (Laravel 11)

### Features Configured
- **Sanctum Auth:** Manual SPA token-based authentication (no Breeze/Fortify).
- **Database Schema (MySQL):** All migrations created according to the schema (users, teams, projects, tasks, comments, attachments, etc.).
- **Eloquent Models:** Created with correct `$fillable` properties and relationships configured.
- **API Routes:** Endpoints for Auth, Teams, Projects, Tasks, and Notifications defined in `routes/api.php`.
- **API Resources & Controllers:** Base scaffolding created.

### How to Run
1. Navigate to the backend folder:
   ```bash
   cd backend
   ```
2. Make sure your MySQL server is running (e.g., via XAMPP/Laragon).
3. The `.env` file is already configured for `DB_DATABASE=acme_pm` and `DB_CONNECTION=mysql`.
4. Run migrations:
   ```bash
   php artisan migrate
   ```
5. Start the server:
   ```bash
   php artisan serve
   ```
   *The API will be available at `http://127.0.0.1:8000/api`*

---

## 2. Frontend (React 18)

### Features Configured
- **Tailwind CSS v4:** Configured via `@theme` variables in `src/index.css`.
- **Custom Aesthetic:** 
  - Burnt orange accent (`#C2410C`)
  - Strict border and shadow constraints
  - Typography powered by `@fontsource/geist-sans` and `@fontsource/geist-mono`
- **Dependencies Installed:** 
  - `react-router-dom` for routing
  - `@tanstack/react-query` & `axios` for server state and data fetching
  - `zustand` for global UI state
  - `@dnd-kit/core` for the Kanban board drag-and-drop
  - `@phosphor-icons/react` for icons (specifically avoiding generic Lucide icons)
- **Alias Path:** `vite.config.ts` configured to map `@/` to `./src/`

### How to Run
1. Navigate to the frontend folder:
   ```bash
   cd frontend
   ```
2. Start the development server:
   ```bash
   npm run dev
   ```
   *The app will be available at `http://localhost:5173`*

---

## AI Builder Instructions (Cursor / v0)
This repository is pre-configured with the foundation. If you are continuing the development using an AI assistant like Cursor:
1. **Frontend Components:** Ask the AI to generate UI components (like Kanban Board, Sidebar, TaskDetailDrawer) using `shadcn/ui` logic but strictly utilizing the custom CSS variables in `index.css` (e.g. `bg-[var(--bg)]`, `text-[var(--text-primary)]`, `border-[var(--border)]`).
2. **Backend Controllers:** The controllers in `app/Http/Controllers/Api` are scaffolded. Ask the AI to fill in the CRUD logic inside them as needed by the frontend.
