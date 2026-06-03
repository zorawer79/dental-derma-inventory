-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'authorizer', 'doctor', 'nurse', 'staff', 'warehouse_manager', 'accountant') DEFAULT 'staff',
    department VARCHAR(100),
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- Items Table
CREATE TABLE IF NOT EXISTS items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    category ENUM('instruments', 'consumables', 'medicines', 'equipment', 'other') NOT NULL,
    unit ENUM('piece', 'box', 'bottle', 'pack', 'kg', 'litre') NOT NULL,
    reorder_level INT DEFAULT 10,
    current_stock INT DEFAULT 0,
    min_price DECIMAL(10, 2),
    max_price DECIMAL(10, 2),
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_active (is_active)
);

-- Suppliers Table
CREATE TABLE IF NOT EXISTS suppliers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    contact_person VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    zip_code VARCHAR(10),
    gst_number VARCHAR(50),
    bank_account VARCHAR(50),
    bank_name VARCHAR(100),
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_active (is_active)
);

-- Opening Balances Table
CREATE TABLE IF NOT EXISTS opening_balances (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fiscal_year INT NOT NULL,
    item_id INT NOT NULL,
    opening_quantity INT NOT NULL,
    rate DECIMAL(10, 2) NOT NULL,
    total_value DECIMAL(15, 2) NOT NULL,
    remarks TEXT,
    created_by INT NOT NULL,
    is_locked BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (item_id) REFERENCES items(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_fiscal_year (fiscal_year),
    INDEX idx_locked (is_locked)
);

-- Purchases Table
CREATE TABLE IF NOT EXISTS purchases (
    id INT PRIMARY KEY AUTO_INCREMENT,
    purchase_number VARCHAR(50) UNIQUE NOT NULL,
    supplier_id INT NOT NULL,
    total_amount DECIMAL(15, 2) NOT NULL,
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expected_delivery DATE,
    actual_delivery DATE,
    status ENUM('pending', 'confirmed', 'delivered', 'cancelled') DEFAULT 'pending',
    gst_amount DECIMAL(10, 2),
    invoice VARCHAR(100),
    notes TEXT,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_status (status),
    INDEX idx_purchase_date (purchase_date)
);

-- Purchase Items Table
CREATE TABLE IF NOT EXISTS purchase_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    purchase_id INT NOT NULL,
    item_id INT NOT NULL,
    quantity INT NOT NULL,
    rate DECIMAL(10, 2) NOT NULL,
    total DECIMAL(15, 2) NOT NULL,
    FOREIGN KEY (purchase_id) REFERENCES purchases(id),
    FOREIGN KEY (item_id) REFERENCES items(id)
);

-- Requests Table
CREATE TABLE IF NOT EXISTS requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    request_number VARCHAR(50) UNIQUE NOT NULL,
    requested_by INT NOT NULL,
    user_role ENUM('doctor', 'nurse', 'staff') NOT NULL,
    department VARCHAR(100),
    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expected_date DATE,
    status ENUM('submitted', 'approved', 'rejected', 'partially_approved', 'issued') DEFAULT 'submitted',
    approved_by INT,
    approval_date DATETIME,
    rejection_reason TEXT,
    notes TEXT,
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (requested_by) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id),
    INDEX idx_status (status),
    INDEX idx_requested_by (requested_by)
);

-- Request Items Table
CREATE TABLE IF NOT EXISTS request_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    request_id INT NOT NULL,
    item_id INT NOT NULL,
    requested_quantity INT NOT NULL,
    approved_quantity INT,
    reason TEXT,
    FOREIGN KEY (request_id) REFERENCES requests(id),
    FOREIGN KEY (item_id) REFERENCES items(id)
);

-- Issuances Table
CREATE TABLE IF NOT EXISTS issuances (
    id INT PRIMARY KEY AUTO_INCREMENT,
    issuance_number VARCHAR(50) UNIQUE NOT NULL,
    request_id INT NOT NULL,
    issued_by INT NOT NULL,
    issuance_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    received_by VARCHAR(255),
    signature LONGBLOB,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES requests(id),
    FOREIGN KEY (issued_by) REFERENCES users(id)
);

-- Issuance Items Table
CREATE TABLE IF NOT EXISTS issuance_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    issuance_id INT NOT NULL,
    item_id INT NOT NULL,
    issued_quantity INT NOT NULL,
    batch_number VARCHAR(100),
    expiry_date DATE,
    FOREIGN KEY (issuance_id) REFERENCES issuances(id),
    FOREIGN KEY (item_id) REFERENCES items(id)
);

-- Stock Movements Table
CREATE TABLE IF NOT EXISTS stock_movements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    item_id INT NOT NULL,
    movement_type ENUM('opening_balance', 'purchase', 'issuance', 'adjustment', 'return') NOT NULL,
    reference VARCHAR(255) NOT NULL,
    reference_id INT,
    quantity_in INT DEFAULT 0,
    quantity_out INT DEFAULT 0,
    balance_quantity INT NOT NULL,
    rate DECIMAL(10, 2),
    value DECIMAL(15, 2),
    remarks TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (item_id) REFERENCES items(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_item_id (item_id),
    INDEX idx_movement_type (movement_type),
    INDEX idx_created_at (created_at)
);

-- Year End Table
CREATE TABLE IF NOT EXISTS year_ends (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fiscal_year INT UNIQUE NOT NULL,
    closing_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    closed_by INT NOT NULL,
    total_stock_value DECIMAL(15, 2),
    total_purchases INT DEFAULT 0,
    total_issuances INT DEFAULT 0,
    total_requests INT DEFAULT 0,
    approved_requests INT DEFAULT 0,
    rejected_requests INT DEFAULT 0,
    remarks TEXT,
    is_archived BOOLEAN DEFAULT 0,
    archived_date DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (closed_by) REFERENCES users(id),
    INDEX idx_fiscal_year (fiscal_year)
);

-- Year End Stock Table
CREATE TABLE IF NOT EXISTS year_end_stock (
    id INT PRIMARY KEY AUTO_INCREMENT,
    year_end_id INT NOT NULL,
    item_id INT NOT NULL,
    quantity INT NOT NULL,
    rate DECIMAL(10, 2),
    value DECIMAL(15, 2),
    FOREIGN KEY (year_end_id) REFERENCES year_ends(id),
    FOREIGN KEY (item_id) REFERENCES items(id)
);
