<footer class="bg-dark text-white">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center">
                    <?php if (file_exists('images/logo.png')): ?>
                        <img class="h-10 w-auto" src="images/logo.png" alt="TEACHZANI">
                    <?php else: ?>
                        <span class="text-2xl font-bold text-white">TEACHZANI</span>
                    <?php endif; ?>
                </div>
                <p class="mt-4 text-gray-300 max-w-md">
                    Empowering entrepreneurs through financial wisdom and practical business education.
                </p>
                <div class="mt-6">
                    <?php include "social-icons.php"; ?>
                </div>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-400 tracking-wider uppercase">Resources</h3>
                <ul class="mt-4 space-y-4">
                    <li><a href="#" class="text-base text-gray-300 hover:text-white">Blog</a></li>
                    <li><a href="#" class="text-base text-gray-300 hover:text-white">Templates</a></li>
                    <li><a href="#" class="text-base text-gray-300 hover:text-white">Workshops</a></li>
                    <li><a href="#" class="text-base text-gray-300 hover:text-white">Podcast</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-400 tracking-wider uppercase">Company</h3>
                <ul class="mt-4 space-y-4">
                    <li><a href="#" class="text-base text-gray-300 hover:text-white">About</a></li>
                    <li><a href="#" class="text-base text-gray-300 hover:text-white">Contact</a></li>
                    <li><a href="#" class="text-base text-gray-300 hover:text-white">Privacy Policy</a></li>
                    <li><a href="#" class="text-base text-gray-300 hover:text-white">Terms of Service</a></li>
                </ul>
            </div>
        </div>
        <div class="mt-12 border-t border-gray-700 pt-8">
            <p class="text-base text-gray-400 text-center">
                &copy; 2023 TEACHZANI. All rights reserved. Empowering Entrepreneurs Through Financial Wisdom.
            </p>
        </div>
    </div>
</footer>