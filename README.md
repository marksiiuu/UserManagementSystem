# Nepomuceno UMS — User Management System
## Setup Instructions

### 1. Database Setup
1. Open phpMyAdmin
2. Create a new database named: `usermgmt`
3. Import the provided `users.sql` file into `usermgmt`

### 2. Configure Database Connection
Edit `components/pdo.php` and update:
```php
define('DB_HOST', '127.0.0.1');  // usually 127.0.0.1 or localhost
define('DB_NAME', 'usermgmt');
define('DB_USER', 'root');        // your MySQL username
define('DB_PASS', '');            // your MySQL password
```

### 3. Place Files
Copy the `usermgmt/` folder into your web server root:
- XAMPP: `C:/xampp/htdocs/usermgmt/`
- WAMP:  `C:/wamp64/www/usermgmt/`

### 4. Open in Browser
Navigate to: `http://localhost/usermgmt/public/`

---

## Test Credentials

| Role  | Username      | Password   |
|-------|---------------|------------|
| Admin | mcruz_admin   | password   |
| Admin | jreyes_admin  | password   |
| User  | aramos        | password   |
| User  | pjimenez      | password   |

---

## File Structure
```
usermgmt/
  components/
    pdo.php          ← PDO database connection
    auth.php         ← Session & access control helpers
    layout.php       ← Bootstrap 5 shared layout helpers
  public/
    index.php              ← Redirects based on role
    login.php              ← Login (username OR email)
    logout.php             ← Destroys session
    admin_users.php        ← Admin: view all users + search/filter
    admin_user_create.php  ← Admin: add new user
    admin_user_edit.php    ← Admin: edit any user + reset password
    admin_user_delete.php  ← Admin: delete user (cannot delete self)
    profile.php            ← User: view & edit own profile
    change_password.php    ← User: change own password
```
