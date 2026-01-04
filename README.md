# 📝 To-Do List CRUD System

A simple, functional CRUD (Create, Read, Update, Delete) system built with PHP, MySQL, and JavaScript for web application development assignment.

## 📋 Features

- ✅ **Create** - Add new tasks with title, description, priority, due date, and status
- ✅ **Read** - View all tasks with visual indicators for priority and status
- ✅ **Update** - Edit existing tasks
- ✅ **Delete** - Remove tasks with confirmation
- ✅ **JavaScript Form Validation** - Real-time client-side validation
- ✅ **Object-Oriented Programming** - Clean OOP structure
- ✅ **Responsive Design** - Works on desktop and mobile
- ✅ **Database Constraints** - Proper MySQL table design with validations

## 🛠️ Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Server**: Apache (XAMPP/WAMP/MAMP)
- **Optional**: Bootstrap Icons for UI elements

## 📁 Project Structure

#### **Core PHP Files**
- **`index.php`** - Displays all tasks in a grid layout with edit/delete options
- **`create.php`** - Form to add new tasks with JavaScript validation
- **`edit.php`** - Form to modify existing tasks with pre-filled data
- **`delete.php`** - Handles task deletion with redirect back to index

#### **PHP Classes (OOP)**
- **`Database.php`** - Manages MySQL connection and queries using OOP
- **`Task.php`** - Contains CRUD methods (create, read, update, delete)

#### **Assets**
- **`style.css`** - Responsive CSS with priority/status color coding
- **`validation.js`** - Real-time form validation for title and date fields

#### **Database**
- **`todo_database.sql`** - Complete SQL schema with sample data for testing
