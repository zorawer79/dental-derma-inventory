# Dental & Derma Inventory System - InfinityFree Setup Guide

## Prerequisites

- InfinityFree Account (https://infinityfree.net)
- FTP Client (FileZilla recommended)
- Text Editor (VS Code recommended)
- Node.js installed locally for building React app

## Step 1: Create InfinityFree Account

1. Go to https://infinityfree.net
2. Sign up for free account
3. Verify email
4. Create a new account (free plan)

## Step 2: Get Database Credentials

1. Log in to InfinityFree Control Panel
2. Go to **Databases** section
3. Create new MySQL database
4. Note down:
   - Database Name: `zxxxx_xxxx`
   - Database User: `zxxxx_xxxx`
   - Database Password: (set by you)
   - Database Host: `mysql.infinityfree.com`

## Step 3: Get FTP Credentials

1. In Control Panel, go to **FTP Accounts**
2. Create FTP account
3. Note down:
   - FTP Host: `ftpupload.net`
   - FTP Username: (your account email)
   - FTP Password: (your account password)

## Step 4: Upload Database Schema

1. In Control Panel, go to **Databases** → **phpMyAdmin**
2. Select your database
3. Go to **Import** tab
4. Import `database/schema.sql` file
5. Click **Go**

## Step 5: Configure Backend

1. Edit `backend/config/Database.php`:
   ```php
   private $host = 'mysql.infinityfree.com';
   private $db_name = 'zxxxx_xxxx';        // Your database name
   private $user = 'zxxxx_xxxx';           // Your database user
   private $password = 'your_password';    // Your password
   ```

2. Edit `backend/config/JWT.php`:
   ```php
   private static $secret = 'your_unique_secret_key_here';
   ```

## Step 6: Upload Backend Files

1. Connect via FTP using FileZilla:
   - Host: `ftpupload.net`
   - Username: `your_email@domain.com`
   - Password: `your_password`

2. Navigate to `/htdocs` folder

3. Create these folders:
   - `/htdocs/api/`
   - `/htdocs/api/auth/`
   - `/htdocs/api/items/`
   - `/htdocs/api/suppliers/`
   - `/htdocs/api/opening-balance/`
   - `/htdocs/api/purchase/`
   - `/htdocs/api/requests/`
   - `/htdocs/api/issuance/`
   - `/htdocs/api/stock/`
   - `/htdocs/api/year-end/`
   - `/htdocs/config/`
   - `/htdocs/uploads/`

4. Upload all PHP files to corresponding folders

5. Set permissions:
   - Right-click `/htdocs/uploads/`
   - Set permissions to `777`

## Step 7: Build Frontend

1. In your local machine:
   ```bash
   cd frontend
   npm install
   ```

2. Create/edit `.env` file:
   ```env
   REACT_APP_API_URL=https://your-domain.infinityfree.nf/api
   REACT_APP_ENV=production
   ```

3. Build the application:
   ```bash
   npm run build
   ```

## Step 8: Upload Frontend

1. Connect via FTP again
2. Navigate to `/htdocs/`
3. Upload all files from `frontend/build/` folder to `/htdocs/`
4. Upload `index.php` if needed for routing

## Step 9: Configure Domain

1. In InfinityFree Control Panel, go to **Domains**
2. Add your free domain or custom domain
3. Point to your account

## Step 10: Test the Application

1. Access your application at: `https://your-domain.infinityfree.nf`
2. Register a new admin account
3. Login to test
4. Create initial items and suppliers
5. Set opening balance

## Troubleshooting

### Database Connection Error
- Verify database credentials in `Database.php`
- Check if database is created in phpMyAdmin
- Ensure database user has all permissions

### FTP Upload Issues
- Use passive mode in FTP client
- Check file permissions (PHP files need 644, folders need 755)
- Verify FTP credentials

### API Not Responding
- Check if PHP files are in correct folders
- Verify CORS headers are set
- Check browser console for errors
- Verify JWT secret is set

### Frontend Not Loading
- Verify React build files are uploaded
- Check if index.html is in root `/htdocs/`
- Clear browser cache
- Check API URL in .env file

## API Endpoints (InfinityFree)

All endpoints follow this pattern:
```
https://your-domain.infinityfree.nf/api/{endpoint}.php
```

Example:
```
POST https://your-domain.infinityfree.nf/api/auth/login.php
```

## Creating Index.php for Frontend Routing

Create `index.php` in `/htdocs/`:
```php
<?php
$requested_file = $_SERVER['REQUEST_URI'];

if (file_exists(__DIR__ . '/' . $requested_file) && $requested_file !== '/') {
    return false;
}

include_once __DIR__ . '/index.html';
?>
```

## Performance Tips

1. Enable gzip compression in `.htaccess`
2. Minimize React app before uploading
3. Use lazy loading for routes
4. Cache API responses on frontend

## Security Considerations

1. Change JWT secret immediately
2. Use strong passwords
3. Enable HTTPS (free with InfinityFree)
4. Regularly backup database
5. Use environment variables for sensitive data
6. Validate all inputs
7. Use prepared statements (ready in PHP files)

## Backup & Maintenance

### Daily Backup
1. Go to phpMyAdmin
2. Select database
3. Export as SQL file

### Auto Backup Script
Create `backup.php` to run daily via cron job:
```php
<?php
$backup_file = 'backup_' . date('Y-m-d-H-i-s') . '.sql';
$command = "mysqldump -h mysql.infinityfree.com -u user -p'password' database_name > " . $backup_file;
exec($command);
?>
```

## Support Resources

- InfinityFree Help: https://www.infinityfree.net/help/
- InfinityFree Forum: https://infinityfree.net/forum/
- MySQL Help: https://dev.mysql.com/doc/
- PHP Manual: https://www.php.net/manual/

## Next Steps

1. Add more items to the database
2. Create suppliers
3. Set opening balance for current fiscal year
4. Invite users (doctors, nurses, staff)
5. Configure authorization rules
6. Schedule year-end closing
