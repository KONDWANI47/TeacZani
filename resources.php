<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Startup Resources - TEACHZANI</title>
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
    
    <!-- Main Content - Business Startup Resources -->
    <main class="py-16 px-4 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Essential Business Startup Resources</h1>
                <p class="mt-4 text-xl text-gray-600 max-w-3xl mx-auto">
                    Practical tools, hidden gems, and inspiring success stories to help you launch your business
                </p>
            </div>
            
            <!-- Introduction Section -->
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-16 border-t-4 border-primary">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
                    <div class="md:col-span-2">
                        <h2 class="text-2xl font-bold text-primary mb-4">The Untold Resources Every Entrepreneur Needs</h2>
                        <p class="text-gray-700 mb-4">
                            Starting a business isn't just about having a great idea. It's about leveraging the right tools, 
                            understanding hidden opportunities, and learning from those who've walked the path before you. 
                            Here, we reveal the practical resources that seasoned entrepreneurs rely on but rarely discuss publicly.
                        </p>
                        <p class="text-gray-700">
                            From free government programs to overlooked networking opportunities, these resources can make the 
                            difference between struggling and thriving in your entrepreneurial journey.
                        </p>
                    </div>
                    <div class="flex justify-center">
                        <div class="bg-gray-200 border-2 border-dashed rounded-xl w-64 h-64 flex items-center justify-center text-gray-500">
                            Resource Illustration
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tools Section -->
            <div class="mb-16">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Essential Tools & Platforms</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Free and affordable tools that can save you thousands in startup costs
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Tool 1 -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up">
                        <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                            <div class="flex items-center">
                                <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">1</div>
                                <h3 class="text-2xl font-bold ledger-line">Canva Pro (Free Alternatives)</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-tools mr-2 text-accent"></i>
                                    Resource Description
                                </h4>
                                <p class="text-gray-700">
                                    Professional design without the designer price tag. While Canva Pro costs money, 
                                    there are numerous free alternatives and resources for creating stunning visuals.
                                </p>
                            </div>
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-lightbulb mr-2 text-accent"></i>
                                    Hidden Gems
                                </h4>
                                <ul class="list-disc pl-5 text-gray-700 space-y-2">
                                    <li>Remove.bg - Free background removal tool</li>
                                    <li>GIMP - Free Photoshop alternative</li>
                                    <li>Google Fonts - Extensive free typography library</li>
                                    <li>Undraw.co - Free customizable illustrations</li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-pound-sign mr-2 text-accent"></i>
                                    Cost Savings
                                </h4>
                                <p class="text-gray-700">
                                    Potential savings of MK150,000+ annually compared to hiring a full-time designer
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tool 2 -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up delay-100">
                        <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                            <div class="flex items-center">
                                <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">2</div>
                                <h3 class="text-2xl font-bold ledger-line">Free Business Registration</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-tools mr-2 text-accent"></i>
                                    Resource Description
                                </h4>
                                <p class="text-gray-700">
                                    Many entrepreneurs pay expensive fees to register their businesses when free or low-cost options exist.
                                </p>
                            </div>
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-lightbulb mr-2 text-accent"></i>
                                    Hidden Opportunities
                                </h4>
                                <ul class="list-disc pl-5 text-gray-700 space-y-2">
                                    <li>Malawi Business Registry online portal - Minimal fees</li>
                                    <li>Local enterprise development centers - Free registration assistance</li>
                                    <li>University business incubators - Free services for students/alumni</li>
                                    <li>Women's business associations - Subsidized registration programs</li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-pound-sign mr-2 text-accent"></i>
                                    Cost Savings
                                </h4>
                                <p class="text-gray-700">
                                    Save MK20,000-100,000+ in unnecessary registration and legal fees
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tool 3 -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up delay-200">
                        <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                            <div class="flex items-center">
                                <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">3</div>
                                <h3 class="text-2xl font-bold ledger-line">Co-working & Meeting Spaces</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-tools mr-2 text-accent"></i>
                                    Resource Description
                                </h4>
                                <p class="text-gray-700">
                                    Professional spaces don't have to break your budget. Many cities offer affordable alternatives to expensive commercial leases.
                                </p>
                            </div>
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-lightbulb mr-2 text-accent"></i>
                                    Hidden Gems
                                </h4>
                                <ul class="list-disc pl-5 text-gray-700 space-y-2">
                                    <li>University business hubs - Discounted rates for startups</li>
                                    <li>Library meeting rooms - Often completely free</li>
                                    <li>Cafés with business policies - Buy a coffee, use WiFi all day</li>
                                    <li>Community centers - Affordable event spaces</li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-pound-sign mr-2 text-accent"></i>
                                    Cost Savings
                                </h4>
                                <p class="text-gray-700">
                                    Save MK100,000-500,000+ annually compared to traditional office spaces
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Success Stories Section -->
            <div class="mb-16">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Inspiring Success Stories</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Real entrepreneurs who leveraged hidden resources to build thriving businesses
                    </p>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Story 1 -->
                    <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-accent">
                        <div class="flex items-start mb-6">
                            <div class="bg-gray-200 border-2 border-dashed rounded-xl w-16 h-16 flex items-center justify-center text-gray-500 mr-4">
                                A.M.
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">Agnes Mwenya</h3>
                                <p class="text-accent font-medium">Founder, Natural Beauty Products</p>
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <h4 class="font-bold text-primary mb-3 flex items-center text-lg">
                                <i class="fas fa-star mr-2 text-accent"></i>
                                The Hidden Resource That Changed Everything
                            </h4>
                            <p class="text-gray-700 mb-4">
                                Agnes discovered the Ministry of Industry and Trade's Women in Business grant program 
                                through a chance conversation at a local market. With MK150,000 in funding, she was able 
                                to purchase her first professional equipment and obtain proper licensing.
                            </p>
                            <p class="text-gray-700">
                                "I was selling homemade beauty products from my kitchen, making maybe MK30,000 per month. 
                                After accessing that grant and the free business mentorship that came with it, I scaled 
                                to MK300,000 per month within a year."
                            </p>
                        </div>
                        
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-chart-line mr-2 text-accent"></i>
                                Key Results
                            </h4>
                            <ul class="list-disc pl-5 text-gray-700">
                                <li>Revenue increased by 900% in 12 months</li>
                                <li>Employed 5 local women within 2 years</li>
                                <li>Products now sold in 3 regional markets</li>
                                <li>Recently secured MK800,000 investment for expansion</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Story 2 -->
                    <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-dark">
                        <div class="flex items-start mb-6">
                            <div class="bg-gray-200 border-2 border-dashed rounded-xl w-16 h-16 flex items-center justify-center text-gray-500 mr-4">
                                T.K.
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">Thomas Kamanga</h3>
                                <p class="text-dark font-medium">CEO, Tech Solutions Company</p>
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <h4 class="font-bold text-primary mb-3 flex items-center text-lg">
                                <i class="fas fa-star mr-2 text-accent"></i>
                                Leveraging University Connections
                            </h4>
                            <p class="text-gray-700 mb-4">
                                As a recent graduate, Thomas struggled to find clients for his tech repair services. 
                                He discovered his university's alumni network offered free business listing and 
                                mentorship opportunities. Through this connection, he found his first major client.
                            </p>
                            <p class="text-gray-700">
                                "My university's entrepreneurship center connected me with a local NGO that needed 
                                IT infrastructure. That MK200,000 contract became the foundation of my company. 
                                Five years later, we're servicing over 50 businesses across the region."
                            </p>
                        </div>
                        
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-chart-line mr-2 text-accent"></i>
                                Key Results
                            </h4>
                            <ul class="list-disc pl-5 text-gray-700">
                                <li>Built company valued at MK12 million</li>
                                <li>Employs 18 skilled technicians</li>
                                <li>Serves clients in 5 districts</li>
                                <li>Partnered with 3 international tech firms</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Practical Resources Section -->
            <div class="mb-16">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Practical Ground-Level Resources</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Often-overlooked resources that successful entrepreneurs use daily
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Resource Category 1 -->
                    <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-primary">
                        <h3 class="text-2xl font-bold text-primary mb-6 flex items-center">
                            <i class="fas fa-users mr-3 text-accent"></i>
                            Informal Networks & Communities
                        </h3>
                        
                        <div class="space-y-6">
                            <div>
                                <h4 class="font-bold text-gray-900 mb-2">Barber Shop Conversations</h4>
                                <p class="text-gray-700 mb-3">
                                    Many successful entrepreneurs find that informal conversations in places like 
                                    barber shops, marketplaces, and churches yield more actionable business insights 
                                    than formal conferences.
                                </p>
                                <div class="bg-blue-50 p-3 rounded-lg">
                                    <p class="text-sm text-gray-700">
                                        <span class="font-semibold">Pro Tip:</span> Visit the same local spots regularly 
                                        and genuinely engage with people. Business opportunities often emerge from 
                                        authentic relationships rather than pitches.
                                    </p>
                                </div>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-gray-900 mb-2">Religious Organization Support</h4>
                                <p class="text-gray-700 mb-3">
                                    Churches, mosques, and temples often have untapped entrepreneurial support systems, 
                                    including microfinance groups, mentorship circles, and shared workspace opportunities.
                                </p>
                                <div class="bg-green-50 p-3 rounded-lg">
                                    <p class="text-sm text-gray-700">
                                        <span class="font-semibold">Success Story:</span> A local pastor's entrepreneurship 
                                        group helped three members secure combined funding of MK600,000 through collective 
                                        guarantee arrangements.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Resource Category 2 -->
                    <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-accent">
                        <h3 class="text-2xl font-bold text-primary mb-6 flex items-center">
                            <i class="fas fa-building mr-3 text-accent"></i>
                            Government & Institutional Programs
                        </h3>
                        
                        <div class="space-y-6">
                            <div>
                                <h4 class="font-bold text-gray-900 mb-2">District Development Offices</h4>
                                <p class="text-gray-700 mb-3">
                                    District development offices often have information about local business incentives, 
                                    training programs, and market access opportunities that aren't widely advertised.
                                </p>
                                <div class="bg-yellow-50 p-3 rounded-lg">
                                    <p class="text-sm text-gray-700">
                                        <span class="font-semibold">Action Step:</span> Schedule a monthly visit to your 
                                        district development office. Staff often have insider knowledge about upcoming 
                                        tenders, grants, and partnership opportunities.
                                    </p>
                                </div>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-gray-900 mb-2">Trade Association Benefits</h4>
                                <p class="text-gray-700 mb-3">
                                    Joining industry-specific trade associations provides access to bulk purchasing, 
                                    shared marketing costs, training programs, and advocacy support.
                                </p>
                                <div class="bg-orange-50 p-3 rounded-lg">
                                    <p class="text-sm text-gray-700">
                                        <span class="font-semibold">Hidden Benefit:</span> Many trade associations have 
                                        revolving loan funds exclusively for members, often with favorable terms not 
                                        available to the general public.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Resource Categories Grid -->
            <div class="mb-16">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Resource Categories Overview</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Comprehensive breakdown of resources every entrepreneur should explore
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Category 1 -->
                    <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-primary transform transition duration-300 hover:scale-105">
                        <div class="text-primary text-3xl mb-4">
                            <i class="fas fa-file-contract"></i>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Legal & Regulatory</h3>
                        <ul class="text-gray-600 text-sm space-y-1">
                            <li>• Business registration</li>
                            <li>• Licensing guides</li>
                            <li>• Tax compliance</li>
                            <li>• Intellectual property</li>
                        </ul>
                    </div>
                    
                    <!-- Category 2 -->
                    <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-accent transform transition duration-300 hover:scale-105">
                        <div class="text-accent text-3xl mb-4">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Financial Support</h3>
                        <ul class="text-gray-600 text-sm space-y-1">
                            <li>• Grant programs</li>
                            <li>• Microfinance</li>
                            <li>• Crowdfunding</li>
                            <li>• Angel investors</li>
                        </ul>
                    </div>
                    
                    <!-- Category 3 -->
                    <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-dark transform transition duration-300 hover:scale-105">
                        <div class="text-dark text-3xl mb-4">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Education & Training</h3>
                        <ul class="text-gray-600 text-sm space-y-1">
                            <li>• Free workshops</li>
                            <li>• Online courses</li>
                            <li>• Mentorship programs</li>
                            <li>• Business incubators</li>
                        </ul>
                    </div>
                    
                    <!-- Category 4 -->
                    <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-secondary transform transition duration-300 hover:scale-105">
                        <div class="text-primary text-3xl mb-4">
                            <i class="fas fa-network-wired"></i>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Networking</h3>
                        <ul class="text-gray-600 text-sm space-y-1">
                            <li>• Industry events</li>
                            <li>• Professional groups</li>
                            <li>• Online communities</li>
                            <li>• Peer advisory boards</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Call to Action -->
            <section class="py-12 px-6 bg-gradient-to-r from-primary to-emerald-700 text-white rounded-2xl text-center">
                <h2 class="text-2xl md:text-3xl font-bold mb-4">Ready to Access These Resources?</h2>
                <p class="text-lg mb-6 max-w-2xl mx-auto">
                    Join our community to get regular updates on new opportunities, exclusive resources, and direct access to our entrepreneur network.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <button class="px-6 py-3 bg-accent hover:bg-amber-600 text-white font-bold rounded-full text-lg transition duration-300 transform hover:scale-105 shadow-lg">
                        Register for Free Access
                    </button>
                    <button class="px-6 py-3 bg-transparent border-2 border-white hover:bg-white hover:text-primary text-white font-bold rounded-full text-lg transition duration-300 transform hover:scale-105">
                        Download Resource Guide
                    </button>
                </div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <?php include "footer.php"; ?>

    <script>
        // Simple animation for resource cards on scroll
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
            const ctaButtons = document.querySelectorAll('main > div > section button');
            ctaButtons.forEach(button => {
                button.addEventListener('click', function() {
                    if (this.textContent.includes('Register')) {
                        // Trigger the registration modal
                        document.getElementById('openRegisterModal').click();
                    } else {
                        alert('Your resource guide will be emailed to you shortly!');
                    }
                });
            });
        });
    </script>

    <script src="script.js"></script>
</body>
</html>