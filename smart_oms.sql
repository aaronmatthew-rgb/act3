


CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150),
    phone VARCHAR(20),
    address TEXT,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    product VARCHAR(150) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    status ENUM('pending','processing','completed','cancelled') DEFAULT 'pending',
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Default admin account (password: Admin@1234)
INSERT INTO users (name, email, password, role) VALUES
('System Admin', 'admin@smartoms.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('John Staff', 'staff@smartoms.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff');

-- Sample customers
INSERT INTO customers (name, email, phone, address, created_by) VALUES
('Maria Santos', 'maria@email.com', '09171234567', 'Makati City, Metro Manila', 1),
('Jose Reyes', 'jose@email.com', '09281234567', 'Quezon City, Metro Manila', 1),
('Ana Cruz', 'ana@email.com', '09391234567', 'Pasig City, Metro Manila', 2);

-- Sample orders
INSERT INTO orders (customer_id, product, quantity, price, status, created_by) VALUES
(1, 'Laptop Stand', 2, 850.00, 'completed', 1),
(1, 'USB Hub', 1, 450.00, 'pending', 2),
(2, 'Wireless Mouse', 3, 350.00, 'processing', 1),
(3, 'Mechanical Keyboard', 1, 2500.00, 'pending', 2);
