<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7 Financial Counting Principles for Starting Your Business - TEACHZANI</title>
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
    <?php include "hero-section.php"; ?>

    <!-- Main Content - 7 Principles -->
    <main class="py-16 px-4 bg-gray-50" id="principles">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900">The 7 Financial Counting Principles</h2>
                <p class="mt-4 text-xl text-gray-600 max-w-3xl mx-auto">
                    Master these essential principles to build a strong foundation for your business
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Principle 1 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up">
                    <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                        <div class="flex items-center">
                            <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">1</div>
                            <h2 class="text-2xl font-bold ledger-line">Opening Balance</h2>
                        </div>
                        <p class="mt-3 text-secondary font-medium">Know Your Starting Point</p>
                    </div>
                    <div class="p-6">
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-accent"></i>
                                Your Current Position
                            </h3>
                            <p class="text-gray-700">
                                Every financial journey begins with knowing what you have. In business, this means taking inventory of your skills, resources, networks, and financial capacity. 
                                Just as an accountant records opening balances to establish a baseline, you need to honestly assess where you stand before planning your business moves.
                            </p>
                        </div>
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-lightbulb mr-2 text-accent"></i>
                                Real-Life Example
                            </h3>
                            <p class="text-gray-700">
                                Sarah wants to start a bakery. She lists her assets: MK500,000 savings, 
                                baking skills from 5 years at a café, family oven she can borrow, and a 
                                friend who's a great marketer. 
                                Her liabilities: student loan payments of MK20,000/month. 
                                This clear picture 
                                becomes her starting balance sheet.
                            </p>
                        </div>
                        <div>
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-eye mr-2 text-accent"></i>
                                Visual Concept
                            </h3>
                            <p class="text-gray-700">
                                Balance scale icon showing assets on one side and liabilities on the other, with a marker indicating the current equilibrium point.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Principle 2 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up delay-100">
                    <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                        <div class="flex items-center">
                            <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">2</div>
                            <h2 class="text-2xl font-bold ledger-line">Assets & Liabilities</h2>
                        </div>
                        <p class="mt-3 text-secondary font-medium">Map Your Resources</p>
                    </div>
                    <div class="p-6">
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-accent"></i>
                                What You Bring vs. What You Owe
                            </h3>
                            <p class="text-gray-700">
                                In business finance, assets are what you own or control that have value, while liabilities are obligations you must fulfill. 
                                Entrepreneurs often focus on assets but neglect liabilities. Understanding both gives you a realistic view of your net worth and risk exposure before launching.
                            </p>
                        </div>
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-lightbulb mr-2 text-accent"></i>
                                Real-Life Example
                            </h3>
                            <p class="text-gray-700">
                                David plans to open a tutoring service. His assets include teaching certification (MK0 cost but high value), laptop (MK80,000), and car for travel (MK300,000). 
                                His liabilities include credit card debt (MK200,000) and monthly expenses (MK120,000). His net worth affects how much he can invest in his business.
                            </p>
                        </div>
                        <div>
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-eye mr-2 text-accent"></i>
                                Visual Concept
                            </h3>
                            <p class="text-gray-700">
                                Two columns with icons: one for assets (house, car, computer, diploma) and one for liabilities (credit card, loan document, bills).
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Principle 3 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up delay-200">
                    <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                        <div class="flex items-center">
                            <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">3</div>
                            <h2 class="text-2xl font-bold ledger-line">Cash Flow</h2>
                        </div>
                        <p class="mt-3 text-secondary font-medium">Plan Your Money Movement</p>
                    </div>
                    <div class="p-6">
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-accent"></i>
                                Money In vs. Money Out
                            </h3>
                            <p class="text-gray-700">
                                Cash flow is the lifeblood of any business. It tracks when money enters and exits your venture. 
                                Many profitable businesses fail due to poor cash flow management. Before starting, map out expected income sources and timing against expenses to ensure you won't run dry.
                            </p>
                        </div>
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-lightbulb mr-2 text-accent"></i>
                                Real-Life Example
                            </h3>
                            <p class="text-gray-700">
                                Maria opens a dog-walking service. She expects MK80,000/week from clients paid weekly, but her expenses include MK10,000 for marketing (monthly), MK5,000 for insurance (quarterly), and MK20,000 for supplies (as needed). 
                                She creates a timeline to ensure she always has enough cash on hand.
                            </p>
                        </div>
                        <div>
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-eye mr-2 text-accent"></i>
                                Visual Concept
                            </h3>
                            <p class="text-gray-700">
                                Flow diagram with arrows: income streams entering a central wallet icon, with expense arrows exiting at various intervals (daily, weekly, monthly).
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Principle 4 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up">
                    <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                        <div class="flex items-center">
                            <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">4</div>
                            <h2 class="text-2xl font-bold ledger-line">Double-Entry</h2>
                        </div>
                        <p class="mt-3 text-secondary font-medium">Every Action Has Two Sides</p>
                    </div>
                    <div class="p-6">
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-accent"></i>
                                Balancing Every Business Decision
                            </h3>
                            <p class="text-gray-700">
                                In double-entry bookkeeping, every transaction affects two accounts. Similarly, every business decision has multiple implications. 
                                For each choice, consider both the immediate benefits and potential drawbacks. This balanced approach prevents overlooking consequences that could derail your venture.
                            </p>
                        </div>
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-lightbulb mr-2 text-accent"></i>
                                Real-Life Example
                            </h3>
                            <p class="text-gray-700">
                                Tom decides to quit his job to focus on his app full-time. Positive entry: More time to develop his product. 
                                Negative entry: Loss of steady income and benefits. He plans for 6 months of expenses and secures health insurance before making the switch.
                            </p>
                        </div>
                        <div>
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-eye mr-2 text-accent"></i>
                                Visual Concept
                            </h3>
                            <p class="text-gray-700">
                                Two-sided scale with plus/minus signs, showing that every business decision has positive and negative aspects that must be weighed.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Principle 5 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up delay-100">
                    <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                        <div class="flex items-center">
                            <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">5</div>
                            <h2 class="text-2xl font-bold ledger-line">Ledger Entries</h2>
                        </div>
                        <p class="mt-3 text-secondary font-medium">Track Your Progress</p>
                    </div>
                    <div class="p-6">
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-accent"></i>
                                Document Your Journey
                            </h3>
                            <p class="text-gray-700">
                                Ledgers record every transaction chronologically. As an entrepreneur, systematically track your milestones, decisions, and outcomes. 
                                This creates a valuable record for learning from mistakes, identifying patterns, and demonstrating progress to potential investors or partners.
                            </p>
                        </div>
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-lightbulb mr-2 text-accent"></i>
                                Real-Life Example
                            </h3>
                            <p class="text-gray-700">
                                Jennifer keeps a business journal noting when she contacted suppliers, received feedback from customers, and achieved sales targets. 
                                When applying for a small business loan, she presents this detailed record showing her methodical approach and early traction.
                            </p>
                        </div>
                        <div>
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-eye mr-2 text-accent"></i>
                                Visual Concept
                            </h3>
                            <p class="text-gray-700">
                                Notebook or digital log with dated entries, checkboxes, and progress markers showing a chronological record of business activities.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Principle 6 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up delay-200">
                    <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                        <div class="flex items-center">
                            <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">6</div>
                            <h2 class="text-2xl font-bold ledger-line">Trial Balance</h2>
                        </div>
                        <p class="mt-3 text-secondary font-medium">Test Your Assumptions</p>
                    </div>
                    <div class="p-6">
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-accent"></i>
                                Verify Before You Commit
                            </h3>
                            <p class="text-gray-700">
                                Accountants prepare trial balances to check if debits equal credits. Entrepreneurs should regularly test their business assumptions to ensure they balance. 
                                Validate your ideas with potential customers, test pricing models, and confirm supplier reliability before full commitment.
                            </p>
                        </div>
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-lightbulb mr-2 text-accent"></i>
                                Real-Life Example
                            </h3>
                            <p class="text-gray-700">
                                Kevin wants to sell organic snacks. Before investing in inventory, he conducts a trial balance: He surveys 50 people about interest (positive response), 
                                checks wholesale prices (affordable), and tests a small batch at a farmers market (good sales). Only then does he proceed confidently.
                            </p>
                        </div>
                        <div>
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-eye mr-2 text-accent"></i>
                                Visual Concept
                            </h3>
                            <p class="text-gray-700">
                                Checklist with balance scale icon, showing validation points for market demand, costs, competition, and customer feedback all checking out positively.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Principle 7 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up md:col-span-2 lg:col-span-3">
                    <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                        <div class="flex items-center">
                            <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">7</div>
                            <h2 class="text-2xl font-bold ledger-line">Final Statement</h2>
                        </div>
                        <p class="mt-3 text-secondary font-medium">Prepare Your Business Report</p>
                    </div>
                    <div class="p-8">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div>
                                <h3 class="font-bold text-primary mb-4 flex items-center text-lg">
                                    <i class="fas fa-info-circle mr-2 text-accent"></i>
                                    Summarize Your Readiness
                                </h3>
                                <p class="text-gray-700">
                                    Financial statements present a company's overall health. Create your entrepreneurial final statement by consolidating all previous steps into a clear assessment of your preparedness. 
                                    This includes your financial runway, validated business model, competitive advantages, and risk mitigation strategies.
                                </p>
                            </div>
                            <div>
                                <h3 class="font-bold text-primary mb-4 flex items-center text-lg">
                                    <i class="fas fa-lightbulb mr-2 text-accent"></i>
                                    Real-Life Example
                                </h3>
                                <p class="text-gray-700">
                                    Lisa prepares her business report: She has 8 months of personal expenses covered, validated market demand for her eco-friendly cleaning products, 
                                    identified suppliers, trademarked her brand name, and created a professional website. Her "financial statement" shows she's ready to launch.
                                </p>
                            </div>
                            <div>
                                <h3 class="font-bold text-primary mb-4 flex items-center text-lg">
                                    <i class="fas fa-eye mr-2 text-accent"></i>
                                    Visual Concept
                                </h3>
                                <p class="text-gray-700">
                                    Professional report layout with sections for executive summary, financial projections, market analysis, and risk assessment, 
                                    resembling a formal business plan document.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Business Fundamentals Section -->
    <section class="py-16 px-4 bg-gradient-to-br from-gray-50 to-secondary">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Business Fundamentals & Strategies</h2>
                <p class="mt-4 text-xl text-gray-600 max-w-3xl mx-auto">
                    Master the essential skills and strategies to build a successful business
                </p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Skills, Basics & Fundamentals -->
                <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-primary">
                    <h3 class="text-2xl font-bold text-primary mb-6 flex items-center">
                        <i class="fas fa-graduation-cap mr-3 text-accent"></i>
                        Essential Skills & Fundamentals
                    </h3>
                    
                    <div class="space-y-8">
                        <div>
                            <h4 class="font-bold text-lg text-gray-900 mb-3 flex items-center">
                                <i class="fas fa-calculator text-accent mr-2"></i>
                                Financial Literacy
                            </h4>
                            <p class="text-gray-700 mb-3">
                                Understanding basic financial concepts is crucial for business success. This includes:
                            </p>
                            <ul class="list-disc pl-5 text-gray-700 space-y-1 mb-3">
                                <li>Reading and interpreting financial statements</li>
                                <li>Basic bookkeeping and record keeping</li>
                                <li>Budgeting and cash flow management</li>
                                <li>Understanding profit margins and pricing strategies</li>
                            </ul>
                            <div class="bg-blue-50 p-3 rounded-lg">
                                <p class="text-sm text-gray-700">
                                    <span class="font-semibold">Pro Tip:</span> Start with simple tools like spreadsheets to track income and expenses before moving to complex accounting software.
                                </p>
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="font-bold text-lg text-gray-900 mb-3 flex items-center">
                                <i class="fas fa-bullhorn text-accent mr-2"></i>
                                Marketing Basics
                            </h4>
                            <p class="text-gray-700 mb-3">
                                Effective marketing doesn't require a huge budget. Key fundamentals include:
                            </p>
                            <ul class="list-disc pl-5 text-gray-700 space-y-1 mb-3">
                                <li>Identifying your target audience</li>
                                <li>Creating a unique value proposition</li>
                                <li>Building a brand identity</li>
                                <li>Utilizing social media and word-of-mouth marketing</li>
                            </ul>
                            <div class="bg-green-50 p-3 rounded-lg">
                                <p class="text-sm text-gray-700">
                                    <span class="font-semibold">Success Story:</span> A local bakery increased sales by 150% simply by engaging with customers on Facebook and offering referral discounts.
                                </p>
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="font-bold text-lg text-gray-900 mb-3 flex items-center">
                                <i class="fas fa-users text-accent mr-2"></i>
                                Customer Service Excellence
                            </h4>
                            <p class="text-gray-700 mb-3">
                                Exceptional customer service creates loyal customers and positive word-of-mouth. Focus on:
                            </p>
                            <ul class="list-disc pl-5 text-gray-700 space-y-1 mb-3">
                                <li>Active listening to customer needs</li>
                                <li>Responding promptly to inquiries and complaints</li>
                                <li>Going above and beyond when possible</li>
                                <li>Following up to ensure satisfaction</li>
                            </ul>
                            <div class="bg-amber-50 p-3 rounded-lg">
                                <p class="text-sm text-gray-700">
                                    <span class="font-semibold">Key Insight:</span> It costs 5 times more to acquire a new customer than to retain an existing one.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Business Strategies & Demand/Supply -->
                <div class="space-y-8">
                    <!-- Business Strategies -->
                    <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-accent">
                        <h3 class="text-2xl font-bold text-primary mb-6 flex items-center">
                            <i class="fas fa-chess mr-3 text-accent"></i>
                            Effective Business Strategies
                        </h3>
                        
                        <div class="space-y-6">
                            <div>
                                <h4 class="font-bold text-lg text-gray-900 mb-3">Competitive Advantage</h4>
                                <p class="text-gray-700 mb-3">
                                    Identify what makes your business unique in the marketplace:
                                </p>
                                <ul class="list-disc pl-5 text-gray-700 space-y-1">
                                    <li>Cost leadership - offering lower prices</li>
                                    <li>Differentiation - unique features or services</li>
                                    <li>Focus strategy - targeting a specific niche</li>
                                    <li>Innovation - introducing new products or methods</li>
                                </ul>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-lg text-gray-900 mb-3">Growth Strategies</h4>
                                <p class="text-gray-700 mb-3">
                                    Plan for sustainable business expansion:
                                </p>
                                <ul class="list-disc pl-5 text-gray-700 space-y-1">
                                    <li>Market penetration - increasing market share in existing markets</li>
                                    <li>Market development - entering new markets with existing products</li>
                                    <li>Product development - introducing new products to existing markets</li>
                                    <li>Diversification - entering new markets with new products</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Demand & Supply -->
                    <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-dark">
                        <h3 class="text-2xl font-bold text-primary mb-6 flex items-center">
                            <i class="fas fa-balance-scale mr-3 text-accent"></i>
                            Understanding Demand & Supply
                        </h3>
                        
                        <div class="space-y-6">
                            <div>
                                <h4 class="font-bold text-lg text-gray-900 mb-3">Theory in Practice</h4>
                                <p class="text-gray-700 mb-3">
                                    Demand and supply are fundamental economic principles that directly impact your business:
                                </p>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div class="bg-blue-50 p-4 rounded-lg">
                                        <h5 class="font-bold text-primary mb-2">Demand Factors</h5>
                                        <ul class="list-disc pl-5 text-gray-700 text-sm space-y-1">
                                            <li>Consumer preferences</li>
                                            <li>Income levels</li>
                                            <li>Prices of related goods</li>
                                            <li>Population demographics</li>
                                        </ul>
                                    </div>
                                    <div class="bg-amber-50 p-4 rounded-lg">
                                        <h5 class="font-bold text-primary mb-2">Supply Factors</h5>
                                        <ul class="list-disc pl-5 text-gray-700 text-sm space-y-1">
                                            <li>Production costs</li>
                                            <li>Technology</li>
                                            <li>Number of suppliers</li>
                                            <li>Government policies</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <p class="text-sm text-gray-700">
                                        <span class="font-semibold">Equilibrium Point:</span> Where demand meets supply determines your optimal pricing and production levels.
                                    </p>
                                </div>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-lg text-gray-900 mb-3">Ground-Level Application</h4>
                                <p class="text-gray-700 mb-3">
                                    Apply demand and supply principles in your daily business operations:
                                </p>
                                <ul class="list-disc pl-5 text-gray-700 space-y-2">
                                    <li>
                                        <span class="font-semibold">Monitor Market Trends:</span> 
                                        Regularly observe customer behavior in your local market to understand demand patterns.
                                    </li>
                                    <li>
                                        <span class="font-semibold">Adjust Inventory:</span> 
                                        Use demand forecasts to optimize stock levels and reduce waste.
                                    </li>
                                    <li>
                                        <span class="font-semibold">Dynamic Pricing:</span> 
                                        Adjust prices based on seasonal demand fluctuations (e.g., higher prices during peak seasons).
                                    </li>
                                    <li>
                                        <span class="font-semibold">Supplier Relationships:</span> 
                                        Maintain good relationships with multiple suppliers to ensure consistent supply and negotiate better terms.
                                    </li>
                                    <li>
                                        <span class="font-semibold">Local Competition Analysis:</span> 
                                        Understand what competitors offer and how you can differentiate your products/services.
                                    </li>
                                </ul>
                            </div>
                            
                            <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-4 rounded-lg">
                                <h4 class="font-bold mb-2 flex items-center">
                                    <i class="fas fa-lightbulb mr-2"></i>
                                    Real-World Example
                                </h4>
                                <p class="text-sm">
                                    A street vendor noticed that demand for grilled meat increased during lunch hours and weekends. 
                                    By adjusting his supply (preparing more meat during these times) and pricing (slightly higher during peak hours), 
                                    he increased his daily revenue by 60% without significantly increasing his costs.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- CTA Section -->
            <div class="mt-16 text-center">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Ready to Master These Fundamentals?</h3>
                <p class="text-gray-700 mb-6 max-w-2xl mx-auto">
                    Join our community to get practical guides, worksheets, and expert advice on implementing these business strategies.
                </p>
                <button class="px-6 py-3 bg-primary hover:bg-emerald-700 text-white font-bold rounded-full text-lg transition duration-300 transform hover:scale-105 shadow-lg">
                    Access Free Resources
                </button>
            </div>
        </div>
    </section>

    <!-- Additional Resources -->
    <section class="py-16 px-4 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Expand Your Financial Knowledge</h2>
                <p class="mt-4 text-xl text-gray-600 max-w-3xl mx-auto">
                    Deepen your understanding with our curated resources and tools
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Resource 1 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-accent transform transition duration-500 hover:scale-105">
                    <div class="bg-gradient-to-r from-accent to-amber-600 text-white p-6">
                        <div class="flex items-center">
                            <div class="bg-white text-accent font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">1</div>
                            <h3 class="text-2xl font-bold">Interactive Worksheets</h3>
                        </div>
                        <p class="mt-3 text-secondary font-medium">Hands-on Learning Tools</p>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-700 mb-5">
                            Apply the 7 principles with our downloadable worksheets and templates. Practice makes perfect when it comes to financial planning.
                        </p>
                        <button class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-accent hover:bg-amber-600">
                            Download Now <i class="fas fa-download ml-2"></i>
                        </button>
                    </div>
                </div>

                <!-- Resource 2 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105">
                    <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                        <div class="flex items-center">
                            <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">2</div>
                            <h3 class="text-2xl font-bold">Video Lessons</h3>
                        </div>
                        <p class="mt-3 text-secondary font-medium">Visual Learning Experience</p>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-700 mb-5">
                            Watch our expert-led video series that breaks down complex financial concepts into easy-to-understand lessons.
                        </p>
                        <button class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-primary hover:bg-emerald-700">
                            Start Learning <i class="fas fa-play-circle ml-2"></i>
                        </button>
                    </div>
                </div>

                <!-- Resource 3 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-dark transform transition duration-500 hover:scale-105">
                    <div class="bg-gradient-to-r from-dark to-blue-900 text-white p-6">
                        <div class="flex items-center">
                            <div class="bg-white text-dark font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">3</div>
                            <h3 class="text-2xl font-bold">Community Forum</h3>
                        </div>
                        <p class="mt-3 text-secondary font-medium">Connect & Share</p>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-700 mb-5">
                            Join our community of entrepreneurs to share experiences, ask questions, and get feedback on your financial strategies.
                        </p>
                        <button class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-dark hover:bg-blue-900">
                            Join Community <i class="fas fa-users ml-2"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-20 px-4 bg-gradient-to-r from-primary to-emerald-700 text-white text-center" id="cta">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">Create Your Business Balance Sheet Today</h2>
            <p class="text-xl mb-10 max-w-2xl mx-auto">
                Before you take the leap, reflect on your own entrepreneurial readiness using these seven principles.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <button class="px-8 py-4 bg-accent hover:bg-amber-600 text-white font-bold rounded-full text-lg transition duration-300 transform hover:scale-105 shadow-lg">
                    Start Your Assessment
                </button>
                <button class="px-8 py-4 bg-transparent border-2 border-white hover:bg-white hover:text-primary text-white font-bold rounded-full text-lg transition duration-300 transform hover:scale-105">
                    Download Worksheet
                </button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include "footer.php"; ?>

    <script src="script.js"></script>
</body>
</html>