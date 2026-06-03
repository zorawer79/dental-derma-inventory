# Dental & Derma Inventory Management System

A comprehensive inventory management system for dental and dermatology clinics with purchase management, request workflows, authorization, and detailed reporting with year-end closing functionality.

## Features

### 📦 Inventory Management
- **Opening Balance Setup**: Initialize stock for each item at system start
- **Purchase Management**: Add items with supplier details
- **Stock Tracking**: Real-time stock levels in warehouse/store
- **Item Categorization**: Organize items by category

### 📋 Request Management
- **Doctor Request Form**: Request items by doctors
- **Nurse Request Form**: Request items by nurses
- **Staff Request Form**: Request items by support staff
- **Authorization Workflow**: Multi-level approval process

### ✅ Approval & Issuance
- **Authorization**: Approved personnel review requests
- **Approval/Rejection**: Accept or reject requests
- **Warehouse Issuance**: Issue approved items from warehouse

### 📊 Reporting
- **Daily Stock Reports**: Real-time inventory snapshot
- **Monthly Stock Reports**: Aggregated monthly data
- **Stock Movement Logs**: Track all transactions
- **Request History**: Monitor all requests and approvals
- **Year-End Reports**: Comprehensive closing reports

### 🔐 Year-End Closing
- **Opening Balance Reset**: Set opening balance for new year
- **Year Close**: Archive current period and lock data
- **Historical Access**: View previous years' data
- **Audit Trail**: Complete transaction history

## Technology Stack

- **Frontend**: React.js with Material-UI
- **Backend**: PHP 7.4+
- **Database**: MySQL (InfinityFree compatible)
- **Authentication**: JWT Tokens
- **API**: RESTful API with JSON

## System Architecture

```
Dental & Derma Inventory System (InfinityFree)
├── React Frontend
├── PHP Backend API
└── MySQL Database
```

## User Roles

- **Admin**: System administration, user management
- **Authorizer**: Approve/reject requests
- **Doctor**: Submit item requests
- **Nurse**: Submit item requests
- **Staff**: Submit item requests
- **Warehouse Manager**: Manage stock and issue items
- **Accountant**: View reports and close year

## Installation Guide

### Prerequisites
- InfinityFree Account (Free Hosting)
- PHP 7.4+
- MySQL Database (Included with InfinityFree)
- Node.js v14+ (for frontend development)

### Backend Setup on InfinityFree

1. **Upload Files via FTP**
   - Connect via FTP using InfinityFree credentials
   - Upload all PHP files to `htdocs` directory
   - Create `uploads` folder with write permissions

2. **Database Setup**
   - Go to InfinityFree Control Panel
   - Create MySQL database
   - Import `database/schema.sql`
   - Note database credentials

3. **Configure Connection**
   - Edit `backend/config/Database.php`
   - Update database credentials
   - Update JWT_SECRET

### Frontend Setup

```bash
cd frontend
npm install
# Update API_URL in .env to your InfinityFree domain
npm run build
```

### Deploy Frontend

- Build React app: `npm run build`
- Upload `build` folder contents to `public_html` via FTP
- Or use InfinityFree's static hosting

## API Endpoints

### Authentication
- `POST /api/auth/register.php` - Register user
- `POST /api/auth/login.php` - Login user
- `GET /api/auth/profile.php` - Get user profile

### Items
- `POST /api/items/create.php` - Create item
- `GET /api/items/list.php` - Get all items
- `POST /api/items/update.php` - Update item
- `POST /api/items/delete.php` - Delete item

### Opening Balance
- `POST /api/opening-balance/create.php` - Create opening balance
- `GET /api/opening-balance/list.php` - Get all balances
- `GET /api/opening-balance/year.php` - Get balance by year
- `POST /api/opening-balance/update.php` - Update balance

### Suppliers
- `POST /api/suppliers/create.php` - Create supplier
- `GET /api/suppliers/list.php` - Get all suppliers
- `POST /api/suppliers/update.php` - Update supplier
- `POST /api/suppliers/delete.php` - Delete supplier

### Purchase
- `POST /api/purchase/create.php` - Create purchase order
- `GET /api/purchase/list.php` - Get all purchases
- `POST /api/purchase/update-status.php` - Update status
- `GET /api/purchase/by-supplier.php` - Get purchases by supplier

### Requests
- `POST /api/requests/create.php` - Create request
- `GET /api/requests/list.php` - Get all requests
- `POST /api/requests/approve.php` - Approve request
- `POST /api/requests/reject.php` - Reject request
- `GET /api/requests/user.php` - Get user's requests

### Issuance
- `POST /api/issuance/create.php` - Create issuance
- `GET /api/issuance/list.php` - Get all issuances
- `GET /api/issuance/by-request.php` - Get issuance for request

### Stock/Reports
- `GET /api/stock/list.php` - Get current stock
- `GET /api/stock/daily.php` - Get daily report
- `GET /api/stock/monthly.php` - Get monthly report
- `GET /api/stock/movement.php` - Get stock movement log

### Year End
- `POST /api/year-end/close.php` - Close fiscal year
- `GET /api/year-end/reports.php` - Get year-end reports
- `GET /api/year-end/history.php` - Get closing history
- `POST /api/year-end/archive.php` - Archive year data

## Configuration

### InfinityFree Credentials
```
InfinityFree Account: your_email@domain.com
Database Name: zxxxx_xxxx (provided by InfinityFree)
Database User: zxxxx_xxxx (provided by InfinityFree)
Database Password: (provided by InfinityFree)
Database Host: mysql.infinityfree.com
FTP Host: ftpupload.net
```

## Database Tables

- **users** - System users with roles
- **items** - Medical items/supplies
- **suppliers** - Supplier information
- **purchases** - Purchase orders
- **opening_balances** - Initial stock for period
- **requests** - Item requests from staff
- **request_items** - Items in requests
- **issuances** - Item issuance records
- **issuance_items** - Items in issuances
- **stock_movements** - Transaction log
- **year_ends** - Year closing records

## Usage

1. **Setup Opening Balance**: Admin sets opening balance for items at year start
2. **Add Purchases**: Create purchase orders with suppliers
3. **Request Items**: Doctors/Nurses/Staff submit requests
4. **Authorize**: Approver reviews and approves requests
5. **Issue Items**: Warehouse manager issues approved items
6. **Monitor Stock**: View real-time stock levels
7. **Generate Reports**: Daily and monthly stock reports
8. **Year End Close**: Close fiscal year and archive data

## Security Features

- JWT Token-based authentication
- Password hashing with bcrypt
- CORS protection
- SQL injection prevention
- Input validation and sanitization
- Role-based access control

## Support

For InfinityFree issues:
- Visit: https://infinityfree.net/forum/
- Knowledge Base: https://www.infinityfree.net/help/

For application support, contact admin@dental-derma-inventory.local

## License

MIT
