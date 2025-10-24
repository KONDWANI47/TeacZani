<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - TEACHZANI</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2c6e49',
                        secondary: '#fefee3',
                        accent: '#d68c45',
                        dark: '#1d3557',
                        light: '#f0f0f0'
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'bounce-slow': 'bounce 3s infinite'
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' }
                        }
                    }
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer utilities {
            .pattern-bg {
                background-image: radial-gradient(#d68c45 1px, transparent 1px);
                background-size: 20px 20px;
            }
            .ledger-line {
                position: relative;
            }
            .ledger-line::after {
                content: "";
                position: absolute;
                left: 0;
                right: 0;
                bottom: -5px;
                height: 2px;
                background: repeating-linear-gradient(90deg, #2c6e49, #2c6e49 5px, transparent 5px, transparent 10px);
            }
        }
    </style>
</head>
<body class="bg-gray-50 font-sans pt-20">
    <!-- Navigation -->
    <?php include "navbar.php"; ?>
    
    <!-- Hero Section -->
    <section class="py-16 px-4 bg-gradient-to-r from-primary to-emerald-700 text-white">
        <div class="max-w-7xl mx-auto text-center">
            <h1 class="text-3xl md:text-5xl font-bold mb-6">About TEACHZANI</h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">
                Empowering entrepreneurs through financial wisdom and practical business education
            </p>
        </div>
    </section>
    
    <!-- Main Content -->
    <main class="py-16 px-4 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <!-- Our Story -->
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-16 border-t-4 border-primary">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="text-3xl font-bold text-primary mb-6">Our Story</h2>
                        <p class="text-gray-700 mb-6">
                            TEACHZANI was founded with a simple yet powerful mission: to make business education accessible, 
                            practical, and relevant to entrepreneurs in Malawi and beyond. We believe that financial literacy 
                            shouldn't be reserved for the privileged few, but should be a fundamental skill available to all 
                            aspiring business owners.
                        </p>
                        <p class="text-gray-700 mb-6">
                            Our journey began when our founder, Kondwani, recognized a critical gap in the entrepreneurial 
                            ecosystem - while there was no shortage of business ideas, there was a significant lack of 
                            practical guidance on how to turn those ideas into sustainable, profitable ventures.
                        </p>
                        <p class="text-gray-700">
                            Today, TEACHZANI continues to grow and evolve, reaching thousands of entrepreneurs through our 
                            online resources, workshops, and mentorship programs. We remain committed to our founding 
                            principle that every entrepreneur deserves access to quality business education.
                        </p>
                    </div>
                    <div class="flex justify-center">
                        <div class="bg-gray-200 border-2 border-dashed rounded-xl w-full h-96 flex items-center justify-center text-gray-500">
                            Our Journey Illustration
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Founder Section -->
            <div class="mb-16">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Meet Our Founder</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        The visionary behind TEACHZANI's mission to empower entrepreneurs
                    </p>
                </div>
                
                <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-accent">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
                        <div class="flex justify-center">
                            <div class="bg-gray-200 border-2 border-dashed rounded-full w-64 h-64 flex items-center justify-center text-gray-500">
                                Kondwani's Photo
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <h3 class="text-2xl font-bold text-primary mb-2">Kondwani</h3>
                            <p class="text-accent font-medium text-lg mb-6">Founder & CEO, TEACHZANI</p>
                            
                            <div class="space-y-4">
                                <p class="text-gray-700">
                                    Kondwani's entrepreneurial journey began in his early twenties when he started his first small business 
                                    with limited resources but big dreams. Through years of trial, error, and continuous learning, he 
                                    developed a deep understanding of the challenges facing entrepreneurs in Malawi.
                                </p>
                                
                                <p class="text-gray-700">
                                    His experience spans multiple industries, from retail and hospitality to technology and education. 
                                    Along the way, he discovered that the most successful entrepreneurs weren't necessarily those with 
                                    the most capital, but those with the best financial literacy and business acumen.
                                </p>
                                
                                <p class="text-gray-700">
                                    This realization led him to create TEACHZANI - a platform dedicated to providing practical, 
                                    accessible business education that speaks directly to the needs of Malawian entrepreneurs. 
                                    His approach combines traditional business principles with local context and real-world applications.
                                </p>
                                
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <p class="text-gray-700 italic">
                                        "I founded TEACHZANI because I believe every entrepreneur deserves the tools and knowledge 
                                        to succeed. Financial literacy isn't just about numbers - it's about empowerment, confidence, 
                                        and the ability to create sustainable change in our communities."
                                    </p>
                                    <p class="text-gray-700 font-bold mt-2">- Kondwani, Founder</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Our Mission & Vision -->
            <div class="mb-16">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Mission -->
                    <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-primary">
                        <h3 class="text-2xl font-bold text-primary mb-6 flex items-center">
                            <i class="fas fa-bullseye mr-3 text-accent"></i>
                            Our Mission
                        </h3>
                        <p class="text-gray-700 mb-6">
                            To empower entrepreneurs with practical financial knowledge and business skills that enable them 
                            to build sustainable, profitable ventures that contribute to economic growth in Malawi and beyond.
                        </p>
                        <ul class="list-disc pl-5 text-gray-700 space-y-2">
                            <li>Demystify complex financial concepts for everyday entrepreneurs</li>
                            <li>Provide actionable, locally-relevant business advice</li>
                            <li>Create accessible learning opportunities for all income levels</li>
                            <li>Build a community of informed, confident business owners</li>
                        </ul>
                    </div>
                    
                    <!-- Vision -->
                    <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-dark">
                        <h3 class="text-2xl font-bold text-primary mb-6 flex items-center">
                            <i class="fas fa-eye mr-3 text-accent"></i>
                            Our Vision
                        </h3>
                        <p class="text-gray-700 mb-6">
                            A thriving entrepreneurial ecosystem where every business owner has the knowledge and tools to 
                            succeed, contributing to sustainable economic development and improved livelihoods across Malawi.
                        </p>
                        <ul class="list-disc pl-5 text-gray-700 space-y-2">
                            <li>Economic empowerment through business education</li>
                            <li>Reduced business failure rates through better preparation</li>
                            <li>Increased innovation and job creation</li>
                            <li>Stronger, more resilient local economies</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Values Section -->
            <div class="mb-16">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Core Values</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        The principles that guide everything we do at TEACHZANI
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Value 1 -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-primary transform transition duration-300 hover:scale-105">
                        <div class="text-primary text-3xl mb-4">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Accessibility</h3>
                        <p class="text-gray-700">
                            We believe quality business education should be available to everyone, regardless of their 
                            background or financial situation.
                        </p>
                    </div>
                    
                    <!-- Value 2 -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-accent transform transition duration-300 hover:scale-105">
                        <div class="text-accent text-3xl mb-4">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Practicality</h3>
                        <p class="text-gray-700">
                            Our content focuses on real-world applications rather than abstract theories, ensuring 
                            immediate value for entrepreneurs.
                        </p>
                    </div>
                    
                    <!-- Value 3 -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-dark transform transition duration-300 hover:scale-105">
                        <div class="text-dark text-3xl mb-4">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Community</h3>
                        <p class="text-gray-700">
                            We foster connections between entrepreneurs, creating a supportive network for learning 
                            and growth.
                        </p>
                    </div>
                    
                    <!-- Value 4 -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-primary transform transition duration-300 hover:scale-105">
                        <div class="text-primary text-3xl mb-4">
                            <i class="fas fa-sync-alt"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Continuous Learning</h3>
                        <p class="text-gray-700">
                            We embrace lifelong learning and constantly evolve our content to meet the changing 
                            needs of entrepreneurs.
                        </p>
                    </div>
                    
                    <!-- Value 5 -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-accent transform transition duration-300 hover:scale-105">
                        <div class="text-accent text-3xl mb-4">
                            <i class="fas fa-globe-africa"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Local Relevance</h3>
                        <p class="text-gray-700">
                            Our content is specifically tailored to address the unique challenges and opportunities 
                            facing Malawian entrepreneurs.
                        </p>
                    </div>
                    
                    <!-- Value 6 -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-dark transform transition duration-300 hover:scale-105">
                        <div class="text-dark text-3xl mb-4">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Sustainability</h3>
                        <p class="text-gray-700">
                            We promote business practices that are financially sustainable and contribute to 
                            long-term economic development.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Team CTA -->
            <section class="py-12 px-6 bg-gradient-to-r from-primary to-emerald-700 text-white rounded-2xl text-center">
                <h2 class="text-2xl md:text-3xl font-bold mb-4">Join Our Community</h2>
                <p class="text-lg mb-6 max-w-2xl mx-auto">
                    Connect with other entrepreneurs and continue learning with TEACHZANI
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <button class="px-6 py-3 bg-accent hover:bg-amber-600 text-white font-bold rounded-full text-lg transition duration-300 transform hover:scale-105 shadow-lg">
                        Become a Member
                    </button>
                    <button class="px-6 py-3 bg-transparent border-2 border-white hover:bg-white hover:text-primary text-white font-bold rounded-full text-lg transition duration-300 transform hover:scale-105">
                        Join Our Workshops
                    </button>
                </div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <?php include "footer.php"; ?>

    <script>
        // Simple animation for value cards on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.transform');
            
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
            const ctaButtons = document.querySelectorAll('main > div > section:last-of-type button');
            ctaButtons.forEach(button => {
                button.addEventListener('click', function() {
                    if (this.textContent.includes('Member')) {
                        // Trigger the registration modal
                        document.getElementById('openRegisterModal').click();
                    } else {
                        alert('Information about our upcoming workshops will be sent to your email!');
                    }
                });
            });
        });
    </script>

    <script src="script.js"></script>
</body>
</html>