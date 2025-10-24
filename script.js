    // Mobile menu toggle
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuButton = document.querySelector('[aria-controls="mobile-menu"]');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuButton.addEventListener('click', function() {
            const expanded = mobileMenuButton.getAttribute('aria-expanded') === 'true';
            mobileMenuButton.setAttribute('aria-expanded', !expanded);
            mobileMenu.classList.toggle('hidden');
        });

        // Register modal functionality
        const openRegisterModal = document.getElementById('openRegisterModal');
        const openRegisterModalMobile = document.getElementById('openRegisterModalMobile');
        const registerModal = document.getElementById('registerModal');
        const closeModal = document.getElementById('closeModal');
        const registerForm = document.getElementById('registerForm');

        // Open modal when Register button is clicked
        if (openRegisterModal) {
            openRegisterModal.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation(); // Prevent event from bubbling up
                registerModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            });
        }

        if (openRegisterModalMobile) {
            openRegisterModalMobile.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation(); // Prevent event from bubbling up
                registerModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
                // Also hide the mobile menu when opening the modal
                const mobileMenu = document.getElementById('mobile-menu');
                if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                    mobileMenu.classList.add('hidden');
                    // Update the mobile menu button aria-expanded attribute
                    const mobileMenuButton = document.querySelector('[aria-controls="mobile-menu"]');
                    if (mobileMenuButton) {
                        mobileMenuButton.setAttribute('aria-expanded', 'false');
                    }
                }
            });
        }

        // Close modal when X button is clicked
        closeModal.addEventListener('click', function() {
            registerModal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        });

        // Close modal when clicking outside the modal
        window.addEventListener('click', function(e) {
            if (e.target === registerModal) {
                registerModal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        });

        // Handle form submission
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const interests = document.getElementById('interests').value;
            
            // Basic validation
            if (!name || !email) {
                alert('Please fill in all required fields (Name and Email).');
                return;
            }
            
            // In a real application, you would send this data to your server
            console.log('Membership Registration data:', { name, email, phone, interests });
            
            // Show success message
            alert('Thank you for registering! We will contact you soon with more information about becoming a member. TeachZani!');
            
            // Close modal and reset form
            registerModal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            registerForm.reset();
        });
    });




            // Simple animation for principle cards on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.animate-slide-up');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animationPlayState = 'running';
                    }
                });
            }, { threshold: 0.1 });
            
            cards.forEach(card => {
                card.style.animation = 'none';
                setTimeout(() => {
                    card.style.animation = '';
                    card.style.animationPlayState = 'paused';
                    observer.observe(card);
                }, 10);
            });
            
            // CTA button animation
            const ctaButtons = document.querySelectorAll('#cta button');
            ctaButtons.forEach(button => {
                button.addEventListener('click', function() {
                    if (this.textContent.includes('Assessment')) {
                        alert('Consider downloading our worksheet to evaluate your business readiness!');
                    } else {
                        alert('Worksheet download will be available soon!');
                    }
                });
            });

            // Additional resources button animation
            const resourceButtons = document.querySelectorAll('section:nth-of-type(2) button');
            resourceButtons.forEach(button => {
                button.addEventListener('click', function() {
                    if (this.textContent.includes('Download')) {
                        alert('Our worksheets will be available for download shortly!');
                    } else if (this.textContent.includes('Learning')) {
                        alert('Our video lessons will be available soon!');
                    } else {
                        alert('Welcome to our community! Registration will be available soon.');
                    }
                });
            });
        });