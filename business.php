<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Ideas & Entrepreneurship - TEACHZANI</title>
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
            <h1 class="text-3xl md:text-5xl font-bold mb-6">Business Ideas & Entrepreneurship</h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">
                Discover practical business ideas and learn how to turn your entrepreneurial dreams into reality
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <button class="px-6 py-3 bg-accent hover:bg-amber-600 text-white font-bold rounded-full text-lg transition duration-300 transform hover:scale-105 shadow-lg">
                    Explore Business Ideas
                </button>
                <button class="px-6 py-3 bg-transparent border-2 border-white hover:bg-white hover:text-primary text-white font-bold rounded-full text-lg transition duration-300 transform hover:scale-105">
                    Start Your Journey
                </button>
            </div>
        </div>
    </section>
    
    <!-- Main Content -->
    <main class="py-16 px-4 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <!-- Introduction -->
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">The Foundation of Successful Business</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Building a successful business requires more than just a great idea. It demands understanding market needs, 
                    developing practical skills, and implementing proven strategies.
                </p>
            </div>
            
            <!-- What is Business Section -->
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-16 border-t-4 border-primary">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="text-3xl font-bold text-primary mb-6">Understanding Business</h2>
                        <p class="text-gray-700 mb-6">
                            At its core, business is about solving problems and fulfilling needs in exchange for value. 
                            Whether you're selling products, providing services, or creating experiences, successful businesses 
                            identify gaps in the market and deliver solutions that customers are willing to pay for.
                        </p>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="bg-primary text-white rounded-full p-2 mr-4">
                                    <i class="fas fa-lightbulb"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg text-gray-900">Value Creation</h3>
                                    <p class="text-gray-700">
                                        Every successful business creates value for its customers, whether through products, services, or experiences.
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="bg-accent text-white rounded-full p-2 mr-4">
                                    <i class="fas fa-exchange-alt"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg text-gray-900">Exchange of Value</h3>
                                    <p class="text-gray-700">
                                        Business involves the exchange of value - customers provide money in exchange for your offerings.
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="bg-dark text-white rounded-full p-2 mr-4">
                                    <i class="fas fa-sync-alt"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg text-gray-900">Sustainable Operations</h3>
                                    <p class="text-gray-700">
                                        A successful business must generate enough revenue to cover costs and reinvest in growth.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-center">
                        <div class="bg-gray-200 border-2 border-dashed rounded-xl w-full h-96 flex items-center justify-center text-gray-500">
                            Business Concept Illustration
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Business Ideas Section -->
            <div class="mb-16">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Practical Business Ideas</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Explore business ideas that can be started with minimal investment and have strong potential in the Malawian market
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Idea 1 -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up">
                        <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                            <div class="flex items-center">
                                <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">1</div>
                                <h3 class="text-2xl font-bold ledger-line">Agro-Processing</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-seedling mr-2 text-accent"></i>
                                    Business Concept
                                </h4>
                                <p class="text-gray-700">
                                    Process raw agricultural products into value-added goods like dried fruits, groundnuts, or cassava chips.
                                </p>
                            </div>
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-coins mr-2 text-accent"></i>
                                    Investment Required
                                </h4>
                                <p class="text-gray-700">
                                    MK50,000 - MK200,000 for basic equipment and initial stock
                                </p>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-chart-line mr-2 text-accent"></i>
                                    Market Potential
                                </h4>
                                <p class="text-gray-700">
                                    High demand in local markets, supermarkets, and for export
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Idea 2 -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-accent transform transition duration-500 hover:scale-105 animate-slide-up delay-100">
                        <div class="bg-gradient-to-r from-accent to-amber-600 text-white p-6">
                            <div class="flex items-center">
                                <div class="bg-white text-accent font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">2</div>
                                <h3 class="text-2xl font-bold ledger-line">Mobile Services</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-mobile-alt mr-2 text-accent"></i>
                                    Business Concept
                                </h4>
                                <p class="text-gray-700">
                                    Offer mobile phone repair, airtime sales, or mobile money services in underserved areas.
                                </p>
                            </div>
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-coins mr-2 text-accent"></i>
                                    Investment Required
                                </h4>
                                <p class="text-gray-700">
                                    MK20,000 - MK80,000 for tools and initial stock
                                </p>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-chart-line mr-2 text-accent"></i>
                                    Market Potential
                                </h4>
                                <p class="text-gray-700">
                                    Growing mobile phone usage with limited service points in rural areas
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Idea 3 -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-dark transform transition duration-500 hover:scale-105 animate-slide-up delay-200">
                        <div class="bg-gradient-to-r from-dark to-blue-900 text-white p-6">
                            <div class="flex items-center">
                                <div class="bg-white text-dark font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">3</div>
                                <h3 class="text-2xl font-bold ledger-line">Catering Services</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-utensils mr-2 text-accent"></i>
                                    Business Concept
                                </h4>
                                <p class="text-gray-700">
                                    Provide catering services for events, weddings, and corporate functions.
                                </p>
                            </div>
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-coins mr-2 text-accent"></i>
                                    Investment Required
                                </h4>
                                <p class="text-gray-700">
                                    MK30,000 - MK150,000 for equipment and initial ingredients
                                </p>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-chart-line mr-2 text-accent"></i>
                                    Market Potential
                                </h4>
                                <p class="text-gray-700">
                                    Consistent demand for events with limited quality options in many areas
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Idea 4 -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up">
                        <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                            <div class="flex items-center">
                                <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">4</div>
                                <h3 class="text-2xl font-bold ledger-line">Eco-Tourism</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-tree mr-2 text-accent"></i>
                                    Business Concept
                                </h4>
                                <p class="text-gray-700">
                                    Develop guided tours to local natural attractions, cultural sites, or wildlife areas.
                                </p>
                            </div>
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-coins mr-2 text-accent"></i>
                                    Investment Required
                                </h4>
                                <p class="text-gray-700">
                                    MK40,000 - MK100,000 for transportation and basic facilities
                                </p>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-chart-line mr-2 text-accent"></i>
                                    Market Potential
                                </h4>
                                <p class="text-gray-700">
                                    Growing interest in local tourism and sustainable travel experiences
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Idea 5 -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-accent transform transition duration-500 hover:scale-105 animate-slide-up delay-100">
                        <div class="bg-gradient-to-r from-accent to-amber-600 text-white p-6">
                            <div class="flex items-center">
                                <div class="bg-white text-accent font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">5</div>
                                <h3 class="text-2xl font-bold ledger-line">Handicrafts</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-paint-brush mr-2 text-accent"></i>
                                    Business Concept
                                </h4>
                                <p class="text-gray-700">
                                    Create and sell traditional crafts, pottery, or woodwork to tourists and local markets.
                                </p>
                            </div>
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-coins mr-2 text-accent"></i>
                                    Investment Required
                                </h4>
                                <p class="text-gray-700">
                                    MK15,000 - MK50,000 for materials and basic tools
                                </p>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-chart-line mr-2 text-accent"></i>
                                    Market Potential
                                </h4>
                                <p class="text-gray-700">
                                    Strong demand from tourists and export markets for authentic local crafts
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Idea 6 -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-dark transform transition duration-500 hover:scale-105 animate-slide-up delay-200">
                        <div class="bg-gradient-to-r from-dark to-blue-900 text-white p-6">
                            <div class="flex items-center">
                                <div class="bg-white text-dark font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">6</div>
                                <h3 class="text-2xl font-bold ledger-line">Digital Services</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-laptop mr-2 text-accent"></i>
                                    Business Concept
                                </h4>
                                <p class="text-gray-700">
                                    Offer services like social media management, basic website design, or digital marketing.
                                </p>
                            </div>
                            <div class="mb-4">
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-coins mr-2 text-accent"></i>
                                    Investment Required
                                </h4>
                                <p class="text-gray-700">
                                    MK10,000 - MK30,000 for a basic computer and internet connection
                                </p>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary mb-2 flex items-center">
                                    <i class="fas fa-chart-line mr-2 text-accent"></i>
                                    Market Potential
                                </h4>
                                <p class="text-gray-700">
                                    Increasing demand for digital presence among local businesses
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Computer Skills Section -->
            <div class="mb-16" id="computer-skills">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Essential Computer Skills for Business</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        In today's digital economy, computer literacy is not optional—it's essential for business success
                    </p>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    <!-- Why Computer Skills Matter -->
                    <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-primary">
                        <h3 class="text-2xl font-bold text-primary mb-6 flex items-center">
                            <i class="fas fa-laptop mr-3 text-accent"></i>
                            Why Computer Skills Are Critical
                        </h3>
                        
                        <div class="space-y-6">
                            <div>
                                <h4 class="font-bold text-lg text-gray-900 mb-3">Digital Transformation</h4>
                                <p class="text-gray-700 mb-3">
                                    Even traditional businesses are increasingly reliant on digital tools for operations, marketing, and customer service.
                                </p>
                                <div class="bg-blue-50 p-3 rounded-lg">
                                    <p class="text-sm text-gray-700">
                                        <span class="font-semibold">Statistic:</span> 78% of successful small businesses in developing economies use digital tools for basic operations.
                                    </p>
                                </div>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-lg text-gray-900 mb-3">Competitive Advantage</h4>
                                <p class="text-gray-700 mb-3">
                                    Businesses with strong digital capabilities can reach more customers, operate more efficiently, and adapt faster to market changes.
                                </p>
                                <div class="bg-green-50 p-3 rounded-lg">
                                    <p class="text-sm text-gray-700">
                                        <span class="font-semibold">Example:</span> A local boutique that started using social media for marketing saw a 120% increase in sales within 6 months.
                                    </p>
                                </div>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-lg text-gray-900 mb-3">Cost Efficiency</h4>
                                <p class="text-gray-700 mb-3">
                                    Digital tools can automate repetitive tasks, reduce errors, and eliminate the need for expensive specialized services.
                                </p>
                                <div class="bg-amber-50 p-3 rounded-lg">
                                    <p class="text-sm text-gray-700">
                                        <span class="font-semibold">Savings:</span> Basic computer skills can save MK50,000+ annually in outsourcing costs.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Essential Computer Skills -->
                    <div class="space-y-8">
                        <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-accent">
                            <h3 class="text-2xl font-bold text-primary mb-6 flex items-center">
                                <i class="fas fa-graduation-cap mr-3 text-accent"></i>
                                Core Computer Skills for Entrepreneurs
                            </h3>
                            
                            <div class="space-y-6">
                                <div>
                                    <h4 class="font-bold text-lg text-gray-900 mb-2 flex items-center">
                                        <i class="fas fa-file-alt text-primary mr-2"></i>
                                        Document Creation & Management
                                    </h4>
                                    <p class="text-gray-700 mb-2">
                                        Proficiency in word processing, spreadsheets, and presentation software:
                                    </p>
                                    <ul class="list-disc pl-5 text-gray-700 space-y-1">
                                        <li>Creating professional business documents and proposals</li>
                                        <li>Managing financial records with spreadsheets</li>
                                        <li>Developing presentations for investors or clients</li>
                                        <li>Storing and organizing digital files effectively</li>
                                    </ul>
                                </div>
                                
                                <div>
                                    <h4 class="font-bold text-lg text-gray-900 mb-2 flex items-center">
                                        <i class="fas fa-envelope text-primary mr-2"></i>
                                        Communication Tools
                                    </h4>
                                    <p class="text-gray-700 mb-2">
                                        Professional digital communication skills:
                                    </p>
                                    <ul class="list-disc pl-5 text-gray-700 space-y-1">
                                        <li>Email management and professional correspondence</li>
                                        <li>Video conferencing for remote meetings</li>
                                        <li>Using messaging platforms for customer service</li>
                                        <li>Social media for marketing and networking</li>
                                    </ul>
                                </div>
                                
                                <div>
                                    <h4 class="font-bold text-lg text-gray-900 mb-2 flex items-center">
                                        <i class="fas fa-shopping-cart text-primary mr-2"></i>
                                        E-commerce & Online Platforms
                                    </h4>
                                    <p class="text-gray-700 mb-2">
                                        Selling online and managing digital marketplaces:
                                    </p>
                                    <ul class="list-disc pl-5 text-gray-700 space-y-1">
                                        <li>Setting up online stores or social media shops</li>
                                        <li>Processing digital payments and managing transactions</li>
                                        <li>Using delivery and logistics platforms</li>
                                        <li>Managing online customer reviews and feedback</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-dark">
                            <h3 class="text-2xl font-bold text-primary mb-6 flex items-center">
                                <i class="fas fa-lightbulb mr-3 text-accent"></i>
                                Getting Started with Computer Skills
                            </h3>
                            
                            <div class="space-y-4">
                                <div class="flex items-start">
                                    <div class="bg-primary text-white rounded-full h-8 w-8 flex items-center justify-center flex-shrink-0 mr-3 mt-1">
                                        1
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">Assess Your Current Skills</h4>
                                        <p class="text-gray-700">
                                            Identify gaps in your knowledge and prioritize areas for improvement.
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start">
                                    <div class="bg-accent text-white rounded-full h-8 w-8 flex items-center justify-center flex-shrink-0 mr-3 mt-1">
                                        2
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">Take Advantage of Free Resources</h4>
                                        <p class="text-gray-700">
                                            Many organizations offer free computer literacy training for entrepreneurs.
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start">
                                    <div class="bg-dark text-white rounded-full h-8 w-8 flex items-center justify-center flex-shrink-0 mr-3 mt-1">
                                        3
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">Practice Regularly</h4>
                                        <p class="text-gray-700">
                                            Consistent practice is key to building and maintaining computer skills.
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start">
                                    <div class="bg-primary text-white rounded-full h-8 w-8 flex items-center justify-center flex-shrink-0 mr-3 mt-1">
                                        4
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">Stay Updated</h4>
                                        <p class="text-gray-700">
                                            Technology evolves rapidly, so continuous learning is essential.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Business Development Framework -->
            <div class="mb-16">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Developing Your Business Idea</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        A structured approach to turning your business idea into a successful venture
                    </p>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    <!-- Framework Steps -->
                    <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-primary">
                        <h3 class="text-2xl font-bold text-primary mb-6">The Business Development Process</h3>
                        
                        <div class="space-y-8">
                            <div class="flex">
                                <div class="bg-primary text-white rounded-full h-10 w-10 flex items-center justify-center flex-shrink-0 mr-4">
                                    1
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-gray-900 mb-2">Identify Market Needs</h4>
                                    <p class="text-gray-700">
                                        Observe your community to identify problems that need solutions or gaps in existing services. 
                                        Talk to potential customers to understand their pain points and desires.
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex">
                                <div class="bg-accent text-white rounded-full h-10 w-10 flex items-center justify-center flex-shrink-0 mr-4">
                                    2
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-gray-900 mb-2">Validate Your Idea</h4>
                                    <p class="text-gray-700">
                                        Before investing heavily, test your concept with a small group of potential customers. 
                                        Gather feedback and make necessary adjustments to ensure there's real demand.
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex">
                                <div class="bg-dark text-white rounded-full h-10 w-10 flex items-center justify-center flex-shrink-0 mr-4">
                                    3
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-gray-900 mb-2">Create a Business Plan</h4>
                                    <p class="text-gray-700">
                                        Develop a clear plan outlining your business model, target market, financial projections, 
                                        and growth strategy. This will guide your decisions and help attract potential investors.
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex">
                                <div class="bg-primary text-white rounded-full h-10 w-10 flex items-center justify-center flex-shrink-0 mr-4">
                                    4
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-gray-900 mb-2">Secure Funding</h4>
                                    <p class="text-gray-700">
                                        Determine how much capital you need to start and grow. Explore options like personal savings, 
                                        family loans, microfinance institutions, or government grants.
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex">
                                <div class="bg-accent text-white rounded-full h-10 w-10 flex items-center justify-center flex-shrink-0 mr-4">
                                    5
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-gray-900 mb-2">Launch and Iterate</h4>
                                    <p class="text-gray-700">
                                        Start small, learn from your customers, and continuously improve your offering. 
                                        Be prepared to pivot based on market feedback and changing conditions.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Success Factors -->
                    <div class="space-y-8">
                        <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-accent">
                            <h3 class="text-2xl font-bold text-primary mb-6 flex items-center">
                                <i class="fas fa-check-circle mr-3 text-accent"></i>
                                Key Success Factors
                            </h3>
                            
                            <div class="space-y-6">
                                <div>
                                    <h4 class="font-bold text-lg text-gray-900 mb-2">Market Research</h4>
                                    <p class="text-gray-700 mb-3">
                                        Understanding your target customers, their needs, and purchasing behaviors is crucial for success.
                                    </p>
                                    <div class="bg-blue-50 p-3 rounded-lg">
                                        <p class="text-sm text-gray-700">
                                            <span class="font-semibold">Tip:</span> Spend at least 20% of your planning time on market research before launching.
                                        </p>
                                    </div>
                                </div>
                                
                                <div>
                                    <h4 class="font-bold text-lg text-gray-900 mb-2">Financial Management</h4>
                                    <p class="text-gray-700 mb-3">
                                        Keeping accurate financial records and managing cash flow effectively are essential for long-term sustainability.
                                    </p>
                                    <div class="bg-green-50 p-3 rounded-lg">
                                        <p class="text-sm text-gray-700">
                                            <span class="font-semibold">Advice:</span> Start with simple bookkeeping and upgrade as your business grows.
                                        </p>
                                    </div>
                                </div>
                                
                                <div>
                                    <h4 class="font-bold text-lg text-gray-900 mb-2">Customer Focus</h4>
                                    <p class="text-gray-700 mb-3">
                                        Building strong relationships with customers through excellent service leads to repeat business and referrals.
                                    </p>
                                    <div class="bg-amber-50 p-3 rounded-lg">
                                        <p class="text-sm text-gray-700">
                                            <span class="font-semibold">Insight:</span> A satisfied customer will tell 3 people, but an unsatisfied customer will tell 10.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-dark">
                            <h3 class="text-2xl font-bold text-primary mb-6 flex items-center">
                                <i class="fas fa-exclamation-triangle mr-3 text-accent"></i>
                                Common Pitfalls to Avoid
                            </h3>
                            
                            <ul class="list-disc pl-5 text-gray-700 space-y-3">
                                <li>Starting without adequate market research</li>
                                <li>Underestimating the capital needed to launch and sustain the business</li>
                                <li>Trying to do everything alone without building a support network</li>
                                <li>Ignoring financial management and record keeping</li>
                                <li>Expanding too quickly before establishing a solid foundation</li>
                                <li>Failing to adapt to changing market conditions</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Booking Section -->
            <div class="mb-16" id="booking">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Book Your Business Advisory Session</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Get personalized guidance on entrepreneurship, financial management, and business growth
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Entrepreneurship Session -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105">
                        <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                            <div class="flex items-center">
                                <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">
                                    <i class="fas fa-lightbulb"></i>
                                </div>
                                <h3 class="text-2xl font-bold">Entrepreneurship Guidance</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <p class="text-gray-700 mb-4">
                                One-on-one sessions to help you start or grow your business with expert advice tailored to your specific needs.
                            </p>
                            <ul class="list-disc pl-5 text-gray-700 space-y-2 mb-6">
                                <li>Business planning and strategy</li>
                                <li>Market analysis and positioning</li>
                                <li>Funding and investment guidance</li>
                                <li>Legal and regulatory compliance</li>
                            </ul>
                            <button class="w-full px-4 py-2 bg-primary hover:bg-emerald-700 text-white font-bold rounded-md transition duration-300">
                                Book Session - MK15,000
                            </button>
                        </div>
                    </div>
                    
                    <!-- Public Lecture -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-accent transform transition duration-500 hover:scale-105">
                        <div class="bg-gradient-to-r from-accent to-amber-600 text-white p-6">
                            <div class="flex items-center">
                                <div class="bg-white text-accent font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                </div>
                                <h3 class="text-2xl font-bold">Public Lectures</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <p class="text-gray-700 mb-4">
                                Group sessions covering essential business topics for entrepreneurs at all stages.
                            </p>
                            <ul class="list-disc pl-5 text-gray-700 space-y-2 mb-6">
                                <li>Financial management basics</li>
                                <li>Marketing and customer acquisition</li>
                                <li>Digital tools for business</li>
                                <li>Scaling your business</li>
                            </ul>
                            <button class="w-full px-4 py-2 bg-accent hover:bg-amber-600 text-white font-bold rounded-md transition duration-300">
                                Book Lecture - MK5,000
                            </button>
                        </div>
                    </div>
                    
                    <!-- Community Advisory -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-dark transform transition duration-500 hover:scale-105">
                        <div class="bg-gradient-to-r from-dark to-blue-900 text-white p-6">
                            <div class="flex items-center">
                                <div class="bg-white text-dark font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h3 class="text-2xl font-bold">Community Advisory</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <p class="text-gray-700 mb-4">
                                Learn how to manage money professionally and build sustainable business practices.
                            </p>
                            <ul class="list-disc pl-5 text-gray-700 space-y-2 mb-6">
                                <li>Personal finance for entrepreneurs</li>
                                <li>Business accounting fundamentals</li>
                                <li>Cash flow management</li>
                                <li>Investment and savings strategies</li>
                            </ul>
                            <button class="w-full px-4 py-2 bg-dark hover:bg-blue-900 text-white font-bold rounded-md transition duration-300">
                                Book Advisory - MK10,000
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Booking Form -->
                <div class="mt-16 bg-white rounded-2xl shadow-lg p-8 max-w-4xl mx-auto">
                    <h3 class="text-2xl font-bold text-primary mb-6 text-center">Request a Custom Session</h3>
                    <form class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2" for="name">Full Name</label>
                            <input class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary" type="text" id="name" placeholder="Enter your name">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2" for="email">Email Address</label>
                            <input class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary" type="email" id="email" placeholder="Enter your email">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2" for="phone">Phone Number</label>
                            <input class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary" type="tel" id="phone" placeholder="Enter your phone number">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2" for="service">Service Type</label>
                            <select class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary" id="service">
                                <option value="">Select a service</option>
                                <option value="entrepreneurship">Entrepreneurship Guidance</option>
                                <option value="lecture">Public Lecture</option>
                                <option value="advisory">Community Advisory</option>
                                <option value="custom">Custom Session</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-gray-700 font-bold mb-2" for="message">Your Business Needs</label>
                            <textarea class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary" id="message" rows="4" placeholder="Tell us about your business and what you'd like to focus on during the session"></textarea>
                        </div>
                        <div class="md:col-span-2 text-center">
                            <button class="px-6 py-3 bg-primary hover:bg-emerald-700 text-white font-bold rounded-full text-lg transition duration-300 transform hover:scale-105 shadow-lg" type="submit">
                                Submit Booking Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Booking Modal -->
            <div id="bookingModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
                <div class="relative top-20 mx-auto p-5 border w-96 max-w-md shadow-lg rounded-md bg-white">
                    <div class="mt-3 text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
                            <i class="fas fa-calendar-check text-green-600"></i>
                        </div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mt-4">Book Your Session</h3>
                        <div class="mt-2 px-7 py-3">
                            <p class="text-sm text-gray-500 mb-4">
                                You've selected <span id="serviceType" class="font-bold text-primary"></span> for <span id="servicePrice" class="font-bold text-primary"></span>
                            </p>
                            <form id="sessionBookingForm">
                                <div class="mb-4 text-left">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="modalName">
                                        Full Name *
                                    </label>
                                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="modalName" type="text" placeholder="John Doe" required>
                                </div>
                                <div class="mb-4 text-left">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="modalEmail">
                                        Email Address *
                                    </label>
                                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="modalEmail" type="email" placeholder="john@example.com" required>
                                </div>
                                <div class="mb-4 text-left">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="modalPhone">
                                        Phone Number *
                                    </label>
                                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="modalPhone" type="tel" placeholder="+265 " required>
                                </div>
                                <div class="mb-4 text-left">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="modalDate">
                                        Preferred Date *
                                    </label>
                                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="modalDate" type="date" required>
                                </div>
                                <div class="mb-6 text-left">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="modalMessage">
                                        Additional Information
                                    </label>
                                    <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="modalMessage" placeholder="Tell us more about your business needs" rows="3"></textarea>
                                </div>
                                <div class="items-center">
                                    <button class="w-full bg-primary hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                                        Confirm Booking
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
            
            <!-- Call to Action -->
            <section class="py-12 px-6 bg-gradient-to-r from-primary to-emerald-700 text-white rounded-2xl text-center">
                <h2 class="text-2xl md:text-3xl font-bold mb-4">Ready to Start Your Business Journey?</h2>
                <p class="text-lg mb-6 max-w-2xl mx-auto">
                    Join our community to get access to business templates, mentorship opportunities, and exclusive resources.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <button class="px-6 py-3 bg-accent hover:bg-amber-600 text-white font-bold rounded-full text-lg transition duration-300 transform hover:scale-105 shadow-lg">
                        Register for Free Access
                    </button>
                    <button class="px-6 py-3 bg-transparent border-2 border-white hover:bg-white hover:text-primary text-white font-bold rounded-full text-lg transition duration-300 transform hover:scale-105">
                        Download Business Starter Kit
                    </button>
                </div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <?php include "footer.php"; ?>

    <script>
        // Simple animation for business cards on scroll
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
            const ctaButtons = document.querySelectorAll('main > div > section:last-of-type button');
            ctaButtons.forEach(button => {
                button.addEventListener('click', function() {
                    if (this.textContent.includes('Register')) {
                        // Trigger the registration modal
                        document.getElementById('openRegisterModal').click();
                    } else {
                        alert('Your business starter kit will be emailed to you shortly!');
                    }
                });
            });
            
            // Hero button animation
            const heroButtons = document.querySelectorAll('section:first-of-type button');
            heroButtons.forEach(button => {
                button.addEventListener('click', function() {
                    if (this.textContent.includes('Explore')) {
                        document.querySelector('#business-ideas').scrollIntoView({ behavior: 'smooth' });
                    } else {
                        document.querySelector('main').scrollIntoView({ behavior: 'smooth' });
                    }
                });
            });
            
            // Booking buttons functionality
            const bookingButtons = document.querySelectorAll('#booking button');
            bookingButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Get the service type from the button's parent card
                    const card = this.closest('.bg-white');
                    const serviceType = card.querySelector('h3').textContent;
                    const servicePrice = this.textContent.match(/MK[\d,]+/)[0];
                    
                    // Update modal content
                    document.getElementById('serviceType').textContent = serviceType;
                    document.getElementById('servicePrice').textContent = servicePrice;
                    
                    // Show the modal
                    document.getElementById('bookingModal').classList.remove('hidden');
                });
            });
            
            // Close modal functionality
            document.getElementById('closeModal').addEventListener('click', function() {
                document.getElementById('bookingModal').classList.add('hidden');
            });
            
            // Close modal when clicking outside
            window.addEventListener('click', function(event) {
                const modal = document.getElementById('bookingModal');
                if (event.target === modal) {
                    modal.classList.add('hidden');
                }
            });
            
            // Form submission for page form
            const bookingForm = document.querySelector('#booking form');
            if (bookingForm) {
                bookingForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    alert('Thank you for your booking request! Our team will contact you within 24 hours to confirm your session.');
                    this.reset();
                });
            }
            
            // Form submission for modal form
            const modalForm = document.getElementById('sessionBookingForm');
            if (modalForm) {
                modalForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Get form values
                    const name = document.getElementById('modalName').value;
                    const email = document.getElementById('modalEmail').value;
                    
                    // Show confirmation
                    alert(`Thank you, ${name}! Your booking for ${document.getElementById('serviceType').textContent} has been received. We'll contact you at ${email} within 24 hours to confirm your session.`);
                    
                    // Reset form and hide modal
                    modalForm.reset();
                    document.getElementById('bookingModal').classList.add('hidden');
                });
            }
        });
    </script>

    <script src="script.js"></script>
</body>
</html>