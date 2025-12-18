# TEEMS - Team Evaluation & Engagement Management System

A comprehensive web application for managing team evaluations, meetings, action items, and member engagement tracking. Built with Laravel 12 and Tailwind CSS.

## Features

### MVP (Phase 1) ✅

- **User Management**
  - Role-based access control (Admin, Manager, Team Member, HR)
  - User creation, editing, and management
  - Status tracking (Active/Inactive)
  - Skills tracking

- **Meeting Management**
  - Create and manage meetings (Weekly, Review, Client)
  - Link meetings to member reviews and action items
  - Meeting notes and history

- **Member Evaluation**
  - Track member-specific discussions
  - Current focus and work assignments
  - Client and team-side issues
  - Learning plans and deadlines
  - Performance status tracking
  - Tool suggestions

- **Action Items (Critical Module)**
  - Track action items from meetings
  - Assign owners and due dates
  - Status workflow: Pending → In Progress → Resolved / Blocked
  - Overdue item flagging
  - Resolution notes
  - Automatic overdue detection

- **Dashboards**
  - Manager Dashboard: Overview of all action items, overdue items, recent meetings
  - Member Dashboard: Personal action items, learning tasks, deadlines

## Installation

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL/SQLite

### Setup Steps

1. **Clone or navigate to the project directory**

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database in `.env`** (SQLite is used by default)
   ```env
   DB_CONNECTION=sqlite
   # Or use MySQL:
   # DB_CONNECTION=mysql
   # DB_HOST=127.0.0.1
   # DB_PORT=3306
   # DB_DATABASE=teems
   # DB_USERNAME=root
   # DB_PASSWORD=
   ```

6. **Run migrations and seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Build frontend assets**
   ```bash
   npm run build
   # Or for development:
   npm run dev
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

9. **Visit** `http://localhost:8000`

## Default Login Credentials

The seeder creates three default users:

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@teems.com | password |
| Manager | manager@teems.com | password |
| Team Member | member@teems.com | password |

**⚠️ Important:** Change these passwords in production!

## User Roles

### Admin
- Full system control
- User management (create, edit, delete)
- All manager capabilities

### Manager/Lead
- Create and manage meetings
- Create member reviews
- Create and assign action items
- View all team data
- Edit action items

### Team Member
- View assigned action items
- Update status of own action items
- View personal reviews
- View meetings

### HR (Optional)
- Read-only access (can be configured)

## System Workflow

### Meeting Day
1. Manager creates a meeting
2. Adds team members discussed in the meeting
3. Records:
   - Current work/learning
   - Client-side issues
   - Team-side issues
   - Learning plans
   - Performance status
4. Creates action items with owners and deadlines

### Between Meetings
- Owners update action item status
- System automatically flags overdue items
- Members track learning progress

### Next Meeting
- View unresolved action items from previous meetings
- Review repeated issues
- Close or carry forward items

## Database Schema

### Tables
- `users` - User accounts with roles and status
- `meetings` - Meeting records
- `member_reviews` - Member-specific evaluations per meeting
- `action_items` - Trackable action items with ownership

## Technology Stack

- **Backend:** Laravel 12
- **Frontend:** Blade Templates with Tailwind CSS 4.0
- **Database:** SQLite (default) / MySQL
- **Authentication:** Laravel Session-based

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/LoginController.php
│   │   ├── DashboardController.php
│   │   ├── UserController.php
│   │   ├── MeetingController.php
│   │   ├── MemberReviewController.php
│   │   └── ActionItemController.php
│   └── Middleware/
│       └── CheckRole.php
├── Models/
│   ├── User.php
│   ├── Meeting.php
│   ├── MemberReview.php
│   └── ActionItem.php

resources/
└── views/
    ├── layouts/app.blade.php
    ├── auth/login.blade.php
    ├── dashboard/
    ├── users/
    ├── meetings/
    ├── member-reviews/
    └── action-items/

database/
├── migrations/
└── seeders/
```

## Future Enhancements (Phase 2 & 3)

### Phase 2
- Advanced dashboards with filters
- Search functionality
- Reports and exports
- Notifications

### Phase 3
- Analytics and trends
- Performance scoring
- Email notifications
- Advanced reporting

## Contributing

This is an MVP implementation. Future enhancements can be added following the blueprint document.

## License

This project is open-sourced software licensed under the MIT license.
