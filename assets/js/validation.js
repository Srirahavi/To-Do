document.addEventListener('DOMContentLoaded', function() {
    const taskForm = document.getElementById('taskForm');
    
    if (taskForm) {
        taskForm.addEventListener('submit', function(event) {
            if (!validateForm()) {
                event.preventDefault();
            }
        });
        
        // Real-time validation for title
        const titleInput = document.getElementById('title');
        if (titleInput) {
            titleInput.addEventListener('input', validateTitle);
            titleInput.addEventListener('blur', validateTitle);
        }
        
        // Real-time validation for due date
        const dateInput = document.getElementById('due_date');
        if (dateInput) {
            dateInput.addEventListener('change', validateDate);
        }
    }
    
    function validateForm() {
        let isValid = true;
        
        // Validate title
        if (!validateTitle()) {
            isValid = false;
        }
        
        // Validate date (if provided)
        if (!validateDate()) {
            isValid = false;
        }
        
        return isValid;
    }
    
    function validateTitle() {
        const titleInput = document.getElementById('title');
        const titleError = document.getElementById('titleError');
        const title = titleInput.value.trim();
        
        if (!title) {
            showError(titleInput, titleError, 'Task title is required');
            return false;
        }
        
        if (title.length < 3) {
            showError(titleInput, titleError, 'Title must be at least 3 characters long');
            return false;
        }
        
        if (title.length > 255) {
            showError(titleInput, titleError, 'Title cannot exceed 255 characters');
            return false;
        }
        
        clearError(titleInput, titleError);
        return true;
    }
    
    function validateDate() {
        const dateInput = document.getElementById('due_date');
        const dateError = document.getElementById('dateError');
        const dueDate = dateInput.value;
        
        // Date is optional, so if empty, it's valid
        if (!dueDate) {
            clearError(dateInput, dateError);
            return true;
        }
        
        const selectedDate = new Date(dueDate);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            showError(dateInput, dateError, 'Due date cannot be in the past');
            return false;
        }
        
        // Check if date is too far in the future (optional constraint)
        const maxDate = new Date();
        maxDate.setFullYear(today.getFullYear() + 1);
        
        if (selectedDate > maxDate) {
            showError(dateInput, dateError, 'Due date cannot be more than 1 year in the future');
            return false;
        }
        
        clearError(dateInput, dateError);
        return true;
    }
    
    function showError(inputElement, errorElement, message) {
        inputElement.classList.add('error-input');
        errorElement.textContent = message;
        errorElement.style.display = 'block';
    }
    
    function clearError(inputElement, errorElement) {
        inputElement.classList.remove('error-input');
        errorElement.textContent = '';
        errorElement.style.display = 'none';
    }
    
    // Description character counter
    const descriptionTextarea = document.getElementById('description');
    if (descriptionTextarea) {
        const charCounter = document.createElement('div');
        charCounter.className = 'char-counter';
        descriptionTextarea.parentNode.appendChild(charCounter);
        
        descriptionTextarea.addEventListener('input', function() {
            const length = this.value.length;
            charCounter.textContent = `${length} characters`;
            
            if (length > 1000) {
                charCounter.style.color = '#dc3545';
            } else {
                charCounter.style.color = '#666';
            }
        });
        
        // Trigger initial count
        descriptionTextarea.dispatchEvent(new Event('input'));
    }
});