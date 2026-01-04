<?php
require_once 'Database.php';

class Task {
    private $db;
    private $table = 'tasks';
    
    public function __construct() {
        $this->db = new Database();
    }
    
    // CREATE: Add new task
    public function create($title, $description, $priority, $due_date, $status = 'pending') {
        $title = $this->db->escape($title);
        $description = $this->db->escape($description);
        $priority = $this->db->escape($priority);
        $due_date = $this->db->escape($due_date);
        $status = $this->db->escape($status);
        
        $sql = "INSERT INTO {$this->table} (title, description, priority, due_date, status) 
                VALUES ('$title', '$description', '$priority', '$due_date', '$status')";
        
        return $this->db->query($sql);
    }
    
    // READ: Get all tasks
    public function getAll() {
        $sql = "SELECT * FROM {$this->table} ORDER BY due_date ASC, priority DESC";
        $result = $this->db->query($sql);
        
        $tasks = [];
        while ($row = $result->fetch_assoc()) {
            $tasks[] = $row;
        }
        return $tasks;
    }
    
    // READ: Get single task by ID
    public function getById($id) {
        $id = $this->db->escape($id);
        $sql = "SELECT * FROM {$this->table} WHERE id = '$id'";
        $result = $this->db->query($sql);
        
        return $result->fetch_assoc();
    }
    
    // UPDATE: Modify task
    public function update($id, $title, $description, $priority, $due_date, $status) {
        $id = $this->db->escape($id);
        $title = $this->db->escape($title);
        $description = $this->db->escape($description);
        $priority = $this->db->escape($priority);
        $due_date = $this->db->escape($due_date);
        $status = $this->db->escape($status);
        
        $sql = "UPDATE {$this->table} SET 
                title = '$title',
                description = '$description',
                priority = '$priority',
                due_date = '$due_date',
                status = '$status'
                WHERE id = '$id'";
        
        return $this->db->query($sql);
    }
    
    // DELETE: Remove task
    public function delete($id) {
        $id = $this->db->escape($id);
        $sql = "DELETE FROM {$this->table} WHERE id = '$id'";
        
        return $this->db->query($sql);
    }
}
?>