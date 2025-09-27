// Theme Toggle
const themeToggle = document.getElementById('themeToggle');
const body = document.body;

// Check for saved theme preference or respect OS preference
const savedTheme = localStorage.getItem('theme');
const prefersDarkScheme = window.matchMedia('(prefers-color-scheme: dark)');

if (savedTheme === 'dark' || (!savedTheme && prefersDarkScheme.matches)) {
    body.classList.add('dark-mode');
    if (themeToggle) {
        themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
    }
} else {
    if (themeToggle) {
        themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
    }
}

// Theme toggle event listener
if (themeToggle) {
    themeToggle.addEventListener('click', () => {
        body.classList.toggle('dark-mode');
        
        if (body.classList.contains('dark-mode')) {
            themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
            localStorage.setItem('theme', 'dark');
        } else {
            themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
            localStorage.setItem('theme', 'light');
        }
    });
}

// Order Modal
const orderButtons = document.querySelectorAll('.order-btn');
const orderModal = document.getElementById('orderModal');
const closeModal = document.getElementById('closeModal');
const orderForm = document.getElementById('orderForm');
const articleIdInput = document.getElementById('articleId');

if (orderButtons.length > 0) {
    orderButtons.forEach(button => {
        button.addEventListener('click', () => {
            const articleId = button.getAttribute('data-article-id');
            if (articleIdInput) {
                articleIdInput.value = articleId;
            }
            if (orderModal) {
                orderModal.style.display = 'block';
            }
        });
    });
}

if (closeModal) {
    closeModal.addEventListener('click', () => {
        if (orderModal) {
            orderModal.style.display = 'none';
        }
    });
}

window.addEventListener('click', (e) => {
    if (e.target === orderModal) {
        if (orderModal) {
            orderModal.style.display = 'none';
        }
    }
});

// Order Form Submission
if (orderForm) {
    orderForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        const formData = new FormData(orderForm);
        
        fetch('order.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('تم إرسال طلبك بنجاح! سنقوم بالتواصل معك قريباً.');
                orderForm.reset();
                if (orderModal) {
                    orderModal.style.display = 'none';
                }
            } else {
                alert('حدث خطأ أثناء إرسال الطلب. الرجاء المحاولة مرة أخرى.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('حدث خطأ أثناء إرسال الطلب. الرجاء المحاولة مرة أخرى.');
        });
    });
}

// Form validation
const phoneInput = document.getElementById('phone');
if (phoneInput) {
    phoneInput.addEventListener('input', function() {
        // Allow only numbers and + sign
        this.value = this.value.replace(/[^0-9+]/g, '');
    });
}

// Newsletter Form Submission
const newsletterForm = document.getElementById('newsletterForm');
if (newsletterForm) {
    newsletterForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        const emailInput = newsletterForm.querySelector('input[type="email"]');
        const email = emailInput.value;
        
        // Simple email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            showNewsletterMessage('يرجى إدخال بريد إلكتروني صحيح', 'error');
            return;
        }
        
        // In a real application, you would send this to your server
        // For now, we'll just show a success message
        showNewsletterMessage('تم الاشتراك بنجاح! شكراً لك.', 'success');
        emailInput.value = '';
    });
}

function showNewsletterMessage(message, type) {
    const existingMessage = document.querySelector('.newsletter-message');
    if (existingMessage) {
        existingMessage.remove();
    }
    
    const messageDiv = document.createElement('div');
    messageDiv.className = `newsletter-message newsletter-${type}`;
    messageDiv.textContent = message;
    
    const form = document.getElementById('newsletterForm');
    if (form) {
        form.parentNode.insertBefore(messageDiv, form.nextSibling);
        
        // Remove message after 5 seconds
        setTimeout(() => {
            messageDiv.remove();
        }, 5000);
    }
}

// Ensure proper styling when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Apply dark mode if previously set
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark-mode');
        const toggle = document.getElementById('themeToggle');
        if (toggle) {
            toggle.innerHTML = '<i class="fas fa-sun"></i>';
        }
    }
    
    // Fix any potential text color issues
    const allElements = document.querySelectorAll('*');
    allElements.forEach(element => {
        if (element.classList.contains('dark-mode')) {
            // Ensure text is readable in dark mode
            const computedStyle = window.getComputedStyle(element);
            if (computedStyle.color === 'rgb(30, 41, 59)' || computedStyle.color === 'rgb(15, 23, 42)') {
                element.style.color = '#F8FAFC';
            }
        }
    });
});