# LearnHub - Online Learning Platform (PW Clone)

LearnHub is a full-stack web application designed for online learning, similar to platforms like PW (Physics Wallah). It features student and admin roles, course management, enrollments, and a dynamic modern UI.

## Tech Stack
- Frontend: HTML5, CSS3, Vanilla JavaScript
- Backend: PHP (Procedural/PDO)
- Database: MySQL

## Folder Structure
- `/frontend/` - Contains all HTML pages, CSS styles, and JS files. User accesses the app here (e.g., `frontend/index.html`).
- `/backend/` - Contains PHP API endpoints that the frontend talks to via `fetch`.
- `/config/` - Contains database configuration (`db.php`).
- `/database/` - Contains `schema.sql` to initialize the database tables.

## How to Run Locally using XAMPP

1. **Install XAMPP**
   Ensure you have XAMPP installed. Start the **Apache** and **MySQL** modules from the XAMPP Control Panel.

2. **Clone/Move the Project**
   Move the `pw_clone` directory into your XAMPP `htdocs` folder. The final path should look like: `C:\xampp\htdocs\pw_clone\` (or `d:\PT\FSD\pw_clone\` if you configured a virtual host).

3. **Database Setup**
   - Open your browser and go to `http://localhost/phpmyadmin/`.
   - Create a new database named `pw_clone`.
   - Go to the **Import** tab.
   - Choose the file: `pw_clone/database/schema.sql` and click **Import**.
   *(Alternatively, you can copy the contents of `schema.sql` and run them in the SQL tab).*

4. **Access the Application**
   - Open your browser and navigate to: `http://localhost/pw_clone/frontend/index.html` (Adjust the path if your folder name is different).
   - You can interact with the platform now!

## Default Testing
1. **Register a User**: Register a user with the role `Admin (For Testing)` to get access to the Admin Dashboard.
2. Navigate to the Admin Dashboard to create courses and add lessons (with optional YouTube video links).
3. Log out, register a `Student` account, browse courses, and enroll.

## Features implemented
- Clean modern UI similar to PW.live
- Registration, Login, and secure session management.
- Admin dashboard to Create, Read, Update, Delete courses and lessons.
- Student dashboard tracking enrolled courses.
- Lock/Unlock lesson content dynamically based on enrollment status.
- Secure API-based backend communication.
