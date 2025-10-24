<nav class="bg-white shadow-md fixed w-full top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center">
                <div class="flex-shrink-0 flex items-center">
                    <?php if (file_exists('images/logo.png')): ?>
                        <img class="h-12 w-auto" src="images/logo.png" alt="TEACHZANI">
                    <?php endif; ?>
                </div>
            </div>
            <div class="hidden lg:flex items-center justify-center">
                <div class="hidden lg:ml-10 lg:flex lg:space-x-8">
                    <a href="index.php" class="border-transparent text-black-500 hover:border-black-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 text-sm font-medium <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'border-b-2 border-primary text-gray-900' : ''; ?>">Home</a>
                    <a href="principles.php" class="border-transparent text-black-500 hover:border-black-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 text-sm font-medium <?php echo (basename($_SERVER['PHP_SELF']) == 'principles.php') ? 'border-b-2 border-primary text-gray-900' : ''; ?>">Principles</a>
                    <a href="resources.php" class="border-transparent text-black-500 hover:border-black-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 text-sm font-medium <?php echo (basename($_SERVER['PHP_SELF']) == 'resources.php') ? 'border-b-2 border-primary text-gray-900' : ''; ?>">Resources</a>
                    <a href="business.php" class="border-transparent text-black-500 hover:border-black-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 text-sm font-medium <?php echo (basename($_SERVER['PHP_SELF']) == 'business.php') ? 'border-b-2 border-primary text-gray-900' : ''; ?>">Business</a>
                    <a href="about.php" class="border-transparent text-black-500 hover:border-black-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 text-sm font-medium <?php echo (basename($_SERVER['PHP_SELF']) == 'about.php') ? 'border-b-2 border-primary text-gray-900' : ''; ?>">About</a>
                    <a href="contact.php" class="border-transparent text-black-500 hover:border-black-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 text-sm font-medium <?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'border-b-2 border-primary text-gray-900' : ''; ?>">Contact</a>
                </div>
            </div>
            <div class="hidden lg:flex items-center">
                <a href="#" id="openRegisterModal" class="mx-4 inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-primary hover:bg-emerald-700">Register</a>
                <?php include "social-icons.php"; ?>
            </div>
            <div class="-mr-2 flex items-center lg:hidden">
                <button type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary" aria-controls="mobile-menu" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div class="hidden lg:hidden" id="mobile-menu">
        <div class="pt-2 pb-3 space-y-1">
            <a href="index.php" class="border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'bg-primary text-white border-l-4 border-primary' : ''; ?>">Home</a>
            <a href="principles.php" class="border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium <?php echo (basename($_SERVER['PHP_SELF']) == 'principles.php') ? 'bg-primary text-white border-l-4 border-primary' : ''; ?>">Principles</a>
            <a href="resources.php" class="border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium <?php echo (basename($_SERVER['PHP_SELF']) == 'resources.php') ? 'bg-primary text-white border-l-4 border-primary' : ''; ?>">Resources</a>
            <a href="business.php" class="border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium <?php echo (basename($_SERVER['PHP_SELF']) == 'business.php') ? 'bg-primary text-white border-l-4 border-primary' : ''; ?>">Business</a>
            <a href="about.php" class="border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium <?php echo (basename($_SERVER['PHP_SELF']) == 'about.php') ? 'bg-primary text-white border-l-4 border-primary' : ''; ?>">About</a>
            <a href="contact.php" class="border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium <?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'bg-primary text-white border-l-4 border-primary' : ''; ?>">Contact</a>
        </div>
            <div class="mt-3 space-y-1">
                <a href="#" id="openRegisterModalMobile" class="block px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-100">Register</a>
                <div class="flex justify-center py-4">
                    <?php include "social-icons.php"; ?>
                </div>
            </div>
        </div>
    </div>
</nav>

<!--Register Modal-->
<div id="registerModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
                <i class="fas fa-user-plus text-green-600"></i>
            </div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 mt-4">Membership Registration</h3>
            <div class="mt-4 px-7 py-3">
                <form id="registerForm">
                    <div class="mb-4 text-left">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
                            Full Name *
                        </label>
                        <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="name" type="text" placeholder="John Doe" required>
                    </div>
                    <div class="mb-4 text-left">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                            Email Address *
                        </label>
                        <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="email" type="email" placeholder="john@example.com" required>
                    </div>
                    <div class="mb-4 text-left">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="phone">
                            Phone Number
                        </label>
                        <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="phone" type="tel" placeholder="+1 (555) 123-4567">
                    </div>
                    <div class="mb-6 text-left">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="interests">
                            Areas of Interest
                        </label>
                        <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="interests" placeholder="What topics are you interested in?" rows="3"></textarea>
                    </div>
                    <div class="items-center">
                        <button class="w-full bg-primary hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                            Register for Membership
                        </button>
                    </div>
                </form>
            </div>
            <div class="absolute top-0 right-0 mt-4 mr-4">
                <button id="closeModal" class="text-gray-400 hover:text-gray-500">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Hamburger menu functionality
    document.addEventListener('DOMContentLoaded', function() {
        const hamburgerButton = document.querySelector('.lg\:hidden button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (hamburgerButton && mobileMenu) {
            hamburgerButton.addEventListener('click', function() {
                const isExpanded = this.getAttribute('aria-expanded') === 'true';
                this.setAttribute('aria-expanded', !isExpanded);
                mobileMenu.classList.toggle('hidden');
            });
        }
    });
</script>