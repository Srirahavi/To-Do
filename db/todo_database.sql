-- todo_database.sql
CREATE DATABASE IF NOT EXISTS todo_system;
USE todo_system;

CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending',
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    due_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Sample data (optional)
-- INSERT INTO tasks (title, description, priority, due_date, status) VALUES
-- ('Complete Assignment', 'Finish the CRUD system group assignment', 'high', '2025-01-20', 'in_progress'),
-- ('Buy Groceries', 'Milk, Eggs, Bread, Fruits', 'medium', '2025-01-15', 'pending'),
-- ('Call Mom', 'Wish her happy birthday', 'high', '2025-01-12', 'pending'),
-- ('Study for Exam', 'Prepare chapters 1-5 for database exam', 'high', '2025-01-25', 'pending'),
-- ('Clean Room', 'Organize desk and vacuum floor', 'low', NULL, 'completed');