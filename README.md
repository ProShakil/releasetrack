# ReleaseTrack

**A deployment change tracker for development teams.** Record exactly what changed in each release (files, database, server config) and track it through ordered environments such as Local, UAT and Production.

Built with Laravel, Inertia.js, Vue 3 and Tailwind CSS.

## Why

On release day, "what do I need to deploy?" usually lives in chat messages and memory. ReleaseTrack replaces that with one checklist per deployment: which files changed, which migrations and data fixes to run, which `.env`, cron or queue changes the server needs, and who deployed it to which environment.

## Features

- **Deployments** with auto-numbering (`DEP-00001`), priority, change type, module, scheduled release time and rollback notes.
- **Three kinds of change records** per deployment:
  - **File changes** - path, file type and added/modified/deleted (only the path is recorded; no files are uploaded).
  - **Database changes** - table, column and change type.
  - **Server changes** - env variables, cron jobs, queue workers, permissions, optionally per environment.
- **Ordered environments** per project. A deployment cannot be started or completed on an environment until the earlier ones are completed, and its overall status updates automatically.
- **Activity history** for every deployment (who did what, when) and **email on failure** to the deployment creator.
- **Printable release checklist** for each deployment.
- **Search and filters** by keyword, project, status, priority and date range.
- **Role-based access**
  - *Admin*: manage projects, environments, users, and which users can access which project.
  - *User*: work on deployments, only for projects they are assigned to.
- **User management**: create, edit, deactivate/activate and delete users. Deactivated users are signed out and cannot log in.
- Soft-deleted deployments, dashboards with live counts, modern login/registration pages.

## Tech stack

| Layer    | Tools                                  |
| -------- | -------------------------------------- |
| Backend  | PHP 8.3+, Laravel                      |
| Frontend | Vue 3, Inertia.js, Tailwind CSS, Vite  |
| Database | MySQL / MariaDB / SQLite               |
| Tests    | Pest                                   |

## Getting started

Requirements: PHP 8.3+, Composer, Node.js 20+, and a database.

```bash
git clone <your-repo-url> releasetrack
cd releasetrack

composer install
npm install

cp .env.example .env
php artisan key:generate
# set DB_* in .env (SQLite works out of the box: touch database/database.sqlite)

php artisan migrate
php artisan releasetrack:create-admin     # creates your first administrator

npm run build        # or `npm run dev` while developing
php artisan serve
```

Open <http://localhost:8000> and sign in with the admin you just created.

### First-time setup flow

1. **Projects** - create a project, then add its **environments** and set each one's *Deployment Order* (1 = first).
2. **Users** - add users (or let people register; new accounts are standard users).
3. **Project Access** - choose which users can see each project. Users see nothing until they are assigned.
4. Users create deployments, add their changes and move them through the environments.

## Roles at a glance

| Action                                         | Admin | User                       |
| ---------------------------------------------- | :---: | :------------------------: |
| Manage projects, environments, users, access   |  yes  |             no             |
| See deployments                                |  all  | assigned projects only     |
| Create deployment                              |   -   | assigned projects only     |
| Edit / delete a deployment and its changes     |   -   | creator only               |
| Update environment status                      |   -   | anyone assigned            |

## Testing

```bash
php artisan test
```

## Production notes

- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Configure a real `MAIL_MAILER` so failure notifications are delivered (the default `log` driver only writes to the log).
- Run `php artisan config:cache route:cache view:cache` and `npm run build`.
- Open registration is enabled. If you prefer invite-only, remove the register routes in `routes/auth.php` and create users from the admin panel.

## License

Released under the [MIT License](LICENSE).
