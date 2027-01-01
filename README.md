# Rasheed

Rasheed is a web system for reporting water and electricity problems. Residents send a report with its location and a photo, and an admin follows it up until it is solved. It was built as a team project for IT320 (Practical Software Engineering) at King Saud University.

**Live demo:** [jood-rasheed.infy.click](https://jood-rasheed.infy.click) (create an account to try it as a resident)

## Why Rasheed

Water leaks and power outages are often reported through phone calls or informal messages, so the location gets lost and the person who reported has no way to follow up. Rasheed puts both kinds of reports in one place, shows the status of each one, and rewards residents for reports that get resolved.

## How it works

1. A resident signs up with a phone number and submits a report: water or electricity, description, address, severity and an optional photo.
2. The report starts as **Pending** and appears on the admin dashboard.
3. The admin reviews it and moves it to **In Progress**, **Completed** or **Deleted**.
4. The resident gets a notification when the status changes.
5. Every completed report adds 10 points. At 100 points the resident earns the Community Guardian badge.

## Screenshots

### Home page

![Home page](docs/screen-home.png)

### Resident

| Dashboard | Add a report |
|---|---|
| ![Dashboard](docs/screen-dashboard.png) | ![Add a report](docs/screen-add-report.png) |

| My reports | Notifications |
|---|---|
| ![My reports](docs/screen-my-reports.png) | ![Notifications](docs/screen-notifications.png) |

| Rewards |
|---|
| ![Rewards](docs/screen-rewards.png) |

### Admin

| Dashboard | Report details |
|---|---|
| ![Admin dashboard](docs/screen-admin-dashboard.png) | ![Report details](docs/screen-admin-report.png) |

## Features

**Resident**

- Sign up and log in with a phone number
- Submit, edit and delete reports while they are still open
- Search reports and filter them by type and severity
- Notifications, points and a badge

**Admin**

- Report counts by status
- Search and filter all reports
- View full report details and update the status

## Built with

| Part | Tools |
|---|---|
| Front end | HTML, CSS, JavaScript |
| Back end | PHP |
| Database | MySQL (tables: user, resident, report, notification) |
| Local development | MAMP, phpMyAdmin |

## Run it locally

1. Copy the project into your MAMP `htdocs` folder.
2. In phpMyAdmin, create a database named `rasheed` and import `database/rasheed_project.sql`.
3. Check the database user and password in `src/db.php` (the MAMP default is `root` / `root`).
4. Open `src/index.php` through your local server.

Sample accounts for local testing:

| Role | Phone number | Password |
|---|---|---|
| Admin | 0555555555 | Admin12345 |
| Resident | 0502743878 | Jood1234 |

## Project structure

```
database/   SQL file and sample accounts
docs/       Course release report and screenshots
src/        PHP pages, style.css, images and uploads
```

## My contribution

Rasheed is a collaborative project, designed and built by a team of four. My work covered:

- Database implementation
- Admin interface
- Backend logic
- Notification system
- Testing

The full team and each member's part are listed in [AUTHORS.md](AUTHORS.md).
