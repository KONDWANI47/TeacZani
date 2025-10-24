<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-primary to-emerald-600 overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="pattern-bg absolute inset-0"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="text-center md:text-left">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white tracking-tight">
                    7 Financial Counting Principles for Starting Your Business
                </h1>
                <p class="mt-6 text-xl text-secondary font-medium max-w-2xl">
                    Learn the essential foundations of entrepreneurship through 
                    the lens of financial wisdom based on ICT persepective
                </p>
                <p class="mt-6 text-xl text-secondary font-medium max-w-2xl">
                    By kondwani
                </p>
                <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                    <a href="#principles" class="px-8 py-4 border border-transparent text-base font-medium rounded-md text-primary bg-secondary hover:bg-amber-100 md:py-4 md:text-lg md:px-10 transition-all duration-300 transform hover:-translate-y-1">
                        Explore Principles
                    </a>
                    <a href="#cta" class="px-8 py-4 border-2 border-white text-base font-medium rounded-md text-white bg-transparent hover:bg-white hover:text-primary md:py-4 md:text-lg md:px-10 transition-all duration-300 transform hover:-translate-y-1">
                        Start Assessment
                    </a>
                </div>
            </div>
            <div class="flex justify-center">
                <div class="relative">
                    <?php if (file_exists('images/hero-image.png')): ?>
                        <div class="relative rounded-2xl overflow-hidden shadow-2xl transform rotate-3 hover:rotate-0 transition-transform duration-500">
                            <img src="images/hero-image.png" alt="TEACHZANI Business Principles" class="w-full max-w-md h-auto">
                            <div class="absolute inset-0 bg-gradient-to-t from-primary to-transparent opacity-20"></div>
                        </div>
                    <?php elseif (file_exists('images/logo.png')): ?>
                        <div class="relative rounded-2xl overflow-hidden shadow-2xl transform rotate-3 hover:rotate-0 transition-transform duration-500 bg-white p-6">
                            <img src="images/logo.png" alt="TEACHZANI Logo" class="w-full max-w-xs h-auto mx-auto">
                        </div>
                    <?php else: ?>
                        <div class="relative rounded-2xl overflow-hidden shadow-2xl transform rotate-3 hover:rotate-0 transition-transform duration-500 bg-white p-8 border-2 border-dashed border-gray-300">
                            <div class="text-center">
                                <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-primary bg-opacity-10">
                                    <svg class="h-12 w-12 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <h3 class="mt-4 text-lg font-medium text-gray-900">Business Illustration</h3>
                                <p class="mt-2 text-sm text-gray-500">Visual representation of financial principles</p>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="absolute -bottom-4 -right-4 bg-accent text-white py-3 px-6 rounded-lg shadow-lg transform rotate-3">
                        <span class="font-bold text-lg">7 Principles</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="absolute bottom-0 left-0 right-0 h-8 bg-gradient-to-t from-gray-50 to-transparent"></div>
</section>

<!-- Introduction -->
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="p-1 bg-gradient-to-r from-primary to-emerald-500"></div>
            <div class="p-8">
                <h2 class="text-3xl font-bold text-primary mb-6">Welcome to Your Entrepreneurial Journey!</h2>
                <p class="text-lg text-gray-700 leading-relaxed">
                    Just as accountants use systematic methods to track financial health, successful entrepreneurs follow key principles to build sustainable businesses. 
                    This guide walks you through 7 essential stages, each representing a fundamental aspect of business planning. 
                    Whether you're a first-time founder or an experienced entrepreneur, these principles will help you evaluate your readiness and strengthen your foundation.
                </p>
            </div>
        </div>
    </div>
</section>