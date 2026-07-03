// ============================================================
// js/main.js
// Main JavaScript for AI Solutions website
// ============================================================

// Run after the page is fully loaded
document.addEventListener('DOMContentLoaded', function () {

    // ---- Animate stats counter on scroll ----
    function animateCounter(el) {
        const target = parseInt(el.getAttribute('data-target'));
        const suffix = el.getAttribute('data-suffix') || '';
        const duration = 1500; // milliseconds
        const step = Math.ceil(target / (duration / 30));
        let current = 0;

        const timer = setInterval(function () {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            el.textContent = current + suffix;
        }, 30);
    }

    // Use IntersectionObserver to trigger counter when visible
    const counters = document.querySelectorAll('.stat-number[data-target]');
    if (counters.length > 0 && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
                    entry.target.classList.add('counted');
                    animateCounter(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(function (counter) {
            observer.observe(counter);
        });
    }

    // ---- Simple form validation ----
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            let valid = true;

            // Check all required fields
            const required = form.querySelectorAll('[required]');
            required.forEach(function (field) {
                field.classList.remove('is-invalid');
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    valid = false;
                }
            });

            // Basic email format check
            const emailField = form.querySelector('input[type="email"]');
            if (emailField && emailField.value.trim()) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailField.value.trim())) {
                    emailField.classList.add('is-invalid');
                    valid = false;
                }
            }

            // Stop form if invalid
            if (!valid) {
                e.preventDefault();
                // Scroll to first error
                const firstError = form.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    });

    // ---- Auto-dismiss alert messages after 5 seconds ----
    const alerts = document.querySelectorAll('.alert-success-custom, .alert-error-custom');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function () {
                alert.remove();
            }, 500);
        }, 5000);
    });

    // ---- Navbar scroll shadow effect ----
    const navbar = document.querySelector('.main-nav');
    if (navbar) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 50) {
                navbar.style.boxShadow = '0 4px 20px rgba(0,0,0,0.35)';
            } else {
                navbar.style.boxShadow = '0 2px 12px rgba(0,0,0,0.18)';
            }
        });
    }

});
