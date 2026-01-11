  document.addEventListener('DOMContentLoaded', function() {
        // --- Set Current Year ---
        document.getElementById('year').textContent = new Date().getFullYear();

        // --- Toggle Password Visibility ---
        // Updated to work perfectly with the new icon structure
        const toggleBtns = document.querySelectorAll('.toggle-password');
        
        toggleBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const inputGroup = this.closest('.input-group');
                const passwordInput = inputGroup.querySelector('input');
                const icon = this.querySelector('svg');

                // SVG Paths
                const eyeIconHTML = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>`;
                const eyeOffIconHTML = `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>`;

                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.innerHTML = eyeOffIconHTML;
                } else {
                    passwordInput.type = 'password';
                    icon.innerHTML = eyeIconHTML;
                }
            });
        });

        // --- Form Validation Feedback (Bootstrap standard) ---
        const forms = document.querySelectorAll('.needs-validation');

        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                } else {
                    // Prevent actual submission for demo purposes
                    event.preventDefault();
                    const btn = document.getElementById('signInBtn');
                    const originalText = btn.innerText;
                    
                    // Simulate loading
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Signing in...';
                    
                    setTimeout(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                        alert('Sign in logic would trigger here!');
                    }, 1500);
                }

                form.classList.add('was-validated');
            }, false);
        });
    });