
-- Use Database
USE grocery_store;

-- Create Grocery Items Table
CREATE TABLE grocery_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL
);

-- Insert Sample Records onthe Table
INSERT INTO grocery_items (item_name, category, price, quantity) VALUES
('Apples', 'Fruits', 0.50, 100),
('Bread', 'Bakery', 1.20, 50),
('Milk', 'Dairy', 0.99, 200),
('Eggs', 'Dairy', 2.50, 75),
('Chicken Breast', 'Meat', 5.99, 30),
('Bananas', 'Fruits', 0.30, 120),
('Rice', 'Grains', 1.00, 150),
('Pasta', 'Grains', 1.50, 80),
('Tomatoes', 'Vegetables', 0.70, 90),
('Cucumbers', 'Vegetables', 0.60, 60),
('Cheese', 'Dairy', 3.50, 40),
('Yogurt', 'Dairy', 1.20, 100),
('Orange Juice', 'Beverages', 2.00, 70),
('Coffee', 'Beverages', 5.00, 50),
('Butter', 'Dairy', 2.75, 45),
('Potatoes', 'Vegetables', 0.40, 200),
('Onions', 'Vegetables', 0.30, 150),
('Garlic', 'Vegetables', 0.80, 100),
('Frozen Peas', 'Frozen', 1.25, 55),
('Ice Cream', 'Frozen', 4.00, 25);