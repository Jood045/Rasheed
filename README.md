# Rasheed

Rasheed is a web system where residents report water and electricity problems in their neighborhood and follow each report until it is solved. It was built as a team project for IT320 (Practical Software Engineering) at King Saud University.

This repository is my fork of the team's repository, with fixes and cleanup that I added afterwards.

## Features

**Resident**

- Sign up and log in with a phone number
- Submit a water or electricity report with location, severity and an optional photo
- Search and filter reports, and edit or delete a report while it is still open
- Get a notification when a report changes status
- Earn 10 points for every completed report, and the Community Guardian badge at 100 points

**Admin**

- See all reports with counts by status
- Search and filter reports
- Open a report and change its status (Pending, In Progress, Completed, Deleted)

## My role

I worked on the database implementation, the admin interface, backend logic, the notification system and testing. The full team and each member's part are listed in [AUTHORS.md](AUTHORS.md).

## Changes in this fork

- Fixed editing a report, which sent the user back to the login page
- Only an admin can open admin report pages or change a report status
- Fixed report photos not showing for the admin
- Fixed notification icons after a status change
- Used prepared statements, escaped user text and limited uploads to PNG and JPG up to 5 MB
- Corrected the sample accounts file

## Built with

PHP, MySQL, HTML, CSS and JavaScript, developed locally with MAMP and phpMyAdmin.

## Run it locally

1. Copy the project into your MAMP `htdocs` folder.
2. In phpMyAdmin, create a database named `rasheed` and import `database/rasheed_project.sql`.
3. Check the database user and password in `src/db.php` (the MAMP default is `root` / `root`).
4. Open `src/index.php` through your local server.

### Sample accounts

These are test accounts for running the project locally.

| Role | Phone number | Password |
|---|---|---|
| Admin | 0555555555 | Admin12345 |
| Resident | 0502743878 | Jood1234 |

## Project structure

```
database/   SQL file and sample accounts
docs/       Course release report
src/        PHP pages, style.css, images and uploads
```
