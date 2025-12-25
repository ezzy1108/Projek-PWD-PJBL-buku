// Form Validation dan Enhancement
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.contact-form');
    const submitBtn = document.querySelector('.submit-btn');
    const inputs = document.querySelectorAll('input, textarea');
    
    // Real-time validation
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            validateField(this);
        });
        
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        // Add focus effect
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    });
    
    // Form submission dengan loading state
    if (form) {
        form.addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
                return false;
            }
            
            // Show loading state
            submitBtn.innerHTML = '<div class="loading"></div> Mengirim...';
            submitBtn.disabled = true;
        });
    }
    
    // Fungsi validasi individual field
    function validateField(field) {
        const value = field.value.trim();
        const fieldName = field.name;
        let isValid = true;
        let errorMessage = '';
        
        // Remove existing error
        removeError(field);
        
        switch(fieldName) {
            case 'nama':
                if (value.length < 2) {
                    isValid = false;
                    errorMessage = 'Nama harus minimal 2 karakter';
                }
                break;
                
            case 'email':
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(value)) {
                    isValid = false;
                    errorMessage = 'Format email tidak valid';
                }
                break;
                
            case 'telepon':
                if (value && !/^[0-9+\-\s()]+$/.test(value)) {
                    isValid = false;
                    errorMessage = 'Format nomor telepon tidak valid';
                }
                break;
                
            case 'pesan':
                if (value.length < 10) {
                    isValid = false;
                    errorMessage = 'Pesan harus minimal 10 karakter';
                }
                break;
        }
        
        if (!isValid) {
            showError(field, errorMessage);
        }
        
        return isValid;
    }
    
    // Fungsi validasi form keseluruhan
    function validateForm() {
        let isFormValid = true;
        const requiredFields = ['nama', 'email', 'pesan'];
        
        requiredFields.forEach(fieldName => {
            const field = document.querySelector(`[name="${fieldName}"]`);
            if (!field.value.trim()) {
                showError(field, `${getFieldLabel(fieldName)} wajib diisi`);
                isFormValid = false;
            } else if (!validateField(field)) {
                isFormValid = false;
            }
        });
        
        return isFormValid;
    }
    
    // Show error message
    function showError(field, message) {
        removeError(field);
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message-field';
        errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
        
        field.parentElement.appendChild(errorDiv);
        field.classList.add('error');
    }
    
    // Remove error message
    function removeError(field) {
        const existingError = field.parentElement.querySelector('.error-message-field');
        if (existingError) {
            existingError.remove();
        }
        field.classList.remove('error');
    }
    
    // Get field label
    function getFieldLabel(fieldName) {
        const labels = {
            'nama': 'Nama',
            'email': 'Email',
            'telepon': 'Telepon',
            'pesan': 'Pesan'
        };
        return labels[fieldName] || fieldName;
    }
    
    // Character counter untuk textarea
    const textarea = document.querySelector('textarea[name="pesan"]');
    if (textarea) {
        const maxLength = 500;
        const counter = document.createElement('div');
        counter.className = 'char-counter';
        counter.innerHTML = `0/${maxLength} karakter`;
        textarea.parentElement.appendChild(counter);
        
        textarea.addEventListener('input', function() {
            const currentLength = this.value.length;
            counter.innerHTML = `${currentLength}/${maxLength} karakter`;
            
            if (currentLength > maxLength * 0.9) {
                counter.style.color = '#ff6b6b';
            } else {
                counter.style.color = '#ffd700';
            }
        });
    }
    
    // Auto-resize textarea
    if (textarea) {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
    }
    
    // Smooth scroll untuk hasil
    const resultContainer = document.querySelector('.result-container');
    if (resultContainer) {
        resultContainer.scrollIntoView({ behavior: 'smooth' });
    }
    
    // Add animation classes
    const animateElements = document.querySelectorAll('.form-container, .result-container, .header');
    animateElements.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        
        setTimeout(() => {
            element.style.transition = 'all 0.6s ease';
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, index * 200);
    });
});

// CSS untuk error styling
const errorStyles = `
    .error-message-field {
        color: #ff6b6b;
        font-size: 0.85rem;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .form-group input.error,
    .form-group textarea.error {
        border-color: #ff6b6b;
        background: rgba(255, 107, 107, 0.1);
    }
    
    .char-counter {
        font-size: 0.8rem;
        color: #ffd700;
        text-align: right;
        margin-top: 5px;
    }
    
    .focused {
        transform: scale(1.02);
    }
`;

// Inject error styles
const styleSheet = document.createElement('style');
styleSheet.textContent = errorStyles;
document.head.appendChild(styleSheet);