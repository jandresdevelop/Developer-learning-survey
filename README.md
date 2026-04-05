# Developer Learning Survey

A portfolio-ready PHP + MySQL web application for collecting and analyzing data about web development learning goals, experience levels, and technologies currently being studied.

This project began as a basic survey form and was progressively upgraded into a more complete product-style application with a secure backend, accessible user experience, protected admin area, analytics dashboard, and export capabilities.

---

## Live Highlights

- Accessible public survey form
- Secure server-side validation
- Relational database design with normalized tables
- Admin authentication and protected dashboard
- Response filtering, detail views, and CSV export
- Product-style UI with responsive layout
- Portfolio-focused code organization and good practices

---

## Features

### Public Survey Experience

- Responsive and accessible survey form
- Semantic HTML structure
- Labels, fieldsets, legends, and skip links
- Real-time client-side enhancement with JavaScript
- Full server-side validation with PHP
- Field-level error feedback
- Preserved form values after validation errors
- Submission success page
- Character counter for comments
- Required field indicators and accessible status messages

### Security Features

- CSRF protection on public and admin forms
- Honeypot anti-bot field
- Secure session configuration
- Rate limiting on survey submission
- Admin login rate limiting
- Secure logout via POST + CSRF
- PDO prepared statements
- Output escaping with `htmlspecialchars`
- Basic security headers
- Transactional inserts for relational consistency

### Admin Panel

- Protected admin login
- Admin dashboard with premium metrics
- Recent responses overview
- Search and filters by:
  - name/email
  - current level
  - learning goal
- Paginated responses listing
- Detailed response view
- CSV export using active filters
- Styled badges, chips, and data summaries

### Dashboard Metrics

- Total responses
- Responses from the last 30 days
- Average experience years
- Unique technologies selected
- Most selected learning goal
- Most selected technology
- Distribution of responses by level
- Top goals and top technologies

### Accessibility

- Skip-to-content links
- Visible keyboard focus states
- Accessible error messages
- `aria-invalid`, `aria-describedby`, and `aria-live`
- Accessible form grouping with `fieldset` and `legend`
- Reduced motion support
- Accessible admin tables with captions
- Responsive layout for desktop and mobile

---

## Tech Stack

- **Backend:** PHP 8+
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Architecture style:** Structured PHP application with separated concerns

---

## Project Structure

```bash
developer-learning-survey/
├── app/
│   ├── config/
│   ├── helpers/
│   ├── repositories/
│   ├── validation/
│   └── views/
├── database/
├── public/
│   ├── admin/
│   └── assets/
├── storage/
├── .env.example
├── .gitignore
└── README.md
```

## Architecture Overview

The application is organized to keep responsibilities separated:

- config/: application bootstrap and database connection
- helpers/: reusable utility functions such as CSRF, auth, flash messages, old input, and security helpers
- repositories/: database access logic
- validation/: input validation rules
- views/: public pages, admin pages, and reusable layout partials
- public/: browser-accessible entry points and assets
- database/: schema and admin upgrade scripts
- storage/logs/: application error logs

## Database Design

The database uses a normalized relational structure.

### Main tables:

- learning_goals
- technologies
- survey_responses
- response_technologies
- admins

### Relationships:

- A survey response has one primary learning goal
- A survey response can have many technologies
- Technologies can belong to many responses

### Additional file

The database folder also contains sample data to help you better understand certain features

## Setup

1. Clone the repository

git clone <your-repository-url>
cd developer-learning-survey

2. Create your environment file
   Copy:

.env.example
to:
.env
Then update your local configuration.

Example:
env
APP_URL=http://localhost/developer-learning-survey/public

DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=developer_learning_survey
DB_USER=root
DB_PASS=

SESSION_NAME=dev_survey_session
ADMIN_SESSION_KEY=admin_user_id

3. Import the database

Import:
database/schema.sql
database/v2_admin_upgrade.sql 4. Configure your local server
Your document root should point to:
/public

5. Open the application
   Public form:

http://localhost/developer-learning-survey/public/

Admin login:

http://localhost/developer-learning-survey/public/admin/login.php

### Admin Setup

To create an admin user, generate a password hash in PHP:

echo password_hash('YourSecurePassword', PASSWORD_DEFAULT);

Then insert a record into the admins table:

INSERT INTO admins (name, email, password_hash)
VALUES ('Admin User', 'admin@example.com', 'YOUR_GENERATED_HASH');

Use those credentials to log in to the admin panel.

## Example User Flow

### Public side

- User opens the survey form
- Completes the fields
- Client-side JavaScript improves UX and validates basic input
- Server validates everything again
- Data is stored using transactional inserts
- User is redirected to a thank-you page

### Admin side

- Admin logs in securely
- Dashboard displays metrics and recent activity
- Admin filters and reviews responses
- Admin opens a response detail page
- Admin can export filtered results as CSV

## Security Highlights

This project includes several practical security measures:

- CSRF tokens on public and admin forms
- Secure logout using POST
- Honeypot spam protection
- Session hardening with httponly and samesite
- Login rate limiting for the admin area
- Prepared statements with PDO
- Output escaping to reduce XSS risk
- Basic security headers
- Server-side validation of all submitted data
- Verification of foreign key IDs against the database
- Database transactions for multi-table writes

## Accessibility Highlights

The project was intentionally improved with accessibility in mind:

- Semantic HTML structure
- Proper form labels
- Grouped radio and checkbox controls
- Visible focus states
- Live error announcements
- Skip links
- Reduced motion support
- Accessible feedback and form status messages
- Table captions for screen reader users
- Mobile-friendly responsive layout

## UI / UX Improvements

Compared to a basic practice form, this project includes:

- Product-style hero section
- Cleaner information hierarchy
- Polished cards, badges, and chips
- Responsive admin dashboard
- Richer visual summaries
- Empty states
- Confirmation and error pages
- Improved filters and listing flows
- Consistent spacing and visual feedback

## Error Handling

The application includes custom pages for:

- 404 Not Found
- 500 Internal Server Error

## Export Functionality

The admin panel includes CSV export for response data.

Exports respect active filters, allowing data extraction based on:

- Search term
- Level
- Learning goal

## Screenshots

### Main View

![Main View](public/assets/images/Form.png)

### Responses

![Responses](public/assets/images/Responses.png)

### Admin Dashboard

![Admin Dashboard](public/assets/images/Dashboard.png)

### Admin Dashboard 2

![Responses List](public/assets/images/Dashboard2.png)
