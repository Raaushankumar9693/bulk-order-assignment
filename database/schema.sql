-- Bulk Order Assignment System Schema

-- Orders Table
CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    order_date DATE NOT NULL,
    delivery_location VARCHAR(255) NOT NULL,
    order_value DECIMAL(10,2) NOT NULL,
    status ENUM('unassigned', 'assigned', 'delivered', 'cancelled') DEFAULT 'unassigned',
    INDEX idx_status (status),
    INDEX idx_location (delivery_location)
);

-- Couriers Table
CREATE TABLE couriers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    serviceable_locations TEXT NOT NULL, -- Comma-separated list of locations
    daily_capacity INT NOT NULL,
    current_assigned_count INT DEFAULT 0,
    INDEX idx_name (name)
);

-- Order Assignments Table
CREATE TABLE order_assignments (
    assignment_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    courier_id INT NOT NULL,
    assignment_date DATE NOT NULL,
    UNIQUE KEY uq_order_courier_date (order_id, assignment_date),
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (courier_id) REFERENCES couriers(id) ON DELETE CASCADE,
    INDEX idx_assignment_date (assignment_date),
    INDEX idx_courier_id (courier_id)
);
