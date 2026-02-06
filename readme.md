# Simple PHP/Vue/Bootstrap Blog Configuration

## Requirements
1. A local server environment (XAMPP, WAMP, or MAMP).
2. PHP 7.4 or higher.
3. MySQL Database.

## Installation Steps
1. Create a folder named `blog_demo` inside your `htdocs` (XAMPP) or `www` (WAMP) folder.
2. Place `index.php`, `api.php`, and `db.php` inside this folder.
3. Open your database management tool (e.g., phpMyAdmin).
4. Create a new database named `simple_blog`.
5. Import the `database.sql` file content or run the SQL query manually.
6. Open `db.php` and ensure the `$user` and `$pass` match your database credentials (default is usually root/empty).

## Usage
1. Open your browser and go to `http://localhost/blog_demo`.
2. **Public Mode:** You will see the blog post and can add comments.
3. **Admin Mode:** Use the dropdown in the top right corner to switch to "Admin User".
   - This will reveal "Edit" and "Delete" buttons on existing comments.
   - Note: In a real app, this would be secured by a login session. Here it is a UI toggle for demonstration.

## Technologies Used
- Frontend: Bootstrap 5, Vue.js (v2), jQuery
- Backend: PHP (Vanilla)
- Database: MySQL