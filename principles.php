<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7 Intrapreneurial Principles - TEACHZANI</title>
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
    
    <!-- Main Content - 7 Intrapreneurial Principles -->
    <main class="py-16 px-4 bg-gray-50" id="principles">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900">The 7 Intrapreneurial Principles</h1>
                <p class="mt-4 text-xl text-gray-600 max-w-3xl mx-auto">
                    Learn how to cultivate an entrepreneurial mindset within established organizations, inspired by the persistence of farmers and the agility of hustlers
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Principle 1 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up">
                    <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                        <div class="flex items-center">
                            <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">1</div>
                            <h2 class="text-2xl font-bold ledger-line">Seasonal Patience</h2>
                        </div>
                        <p class="mt-3 text-secondary font-medium">Like Farmers, Nurture Long-Term Growth</p>
                    </div>
                    <div class="p-6">
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-accent"></i>
                                Strategic Timing
                            </h3>
                            <p class="text-gray-700">
                                Just as farmers understand that crops need time to grow, 
                                intrapreneurs recognize that innovation requires patience. 
                                They plant seeds of ideas, nurture them through organizational processes, 
                                and wait for the right season to harvest results.
                            </p>
                        </div>
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-lightbulb mr-2 text-accent"></i>
                                Real-Life Example
                            </h3>
                            <p class="text-gray-700">
                                An employee at a traditional bank noticed the potential for mobile 
                                banking but knew the organization was conservative. Rather 
                                than pushing aggressively, she patiently built a coalition of supporters, 
                                conducted pilot programs, and waited for regulatory changes before 
                                presenting her fully developed proposal.
                            </p>
                        </div>
                        <div>
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-eye mr-2 text-accent"></i>
                                Visual Concept
                            </h3>
                            <p class="text-gray-700">
                                Calendar with seasons marked, showing how different initiatives 
                                are planted in spring, nurtured through summer, and harvested in fall.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Principle 2 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up delay-100">
                    <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                        <div class="flex items-center">
                            <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">2</div>
                            <h2 class="text-2xl font-bold ledger-line">Resourcefulness</h2>
                        </div>
                        <p class="mt-3 text-secondary font-medium">Like Hustlers, Make the Most of What You Have</p>
                    </div>
                    <div class="p-6">
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-accent"></i>
                                Creative Problem Solving
                            </h3>
                            <p class="text-gray-700">
                                Intrapreneurs adopt the hustler's mindset of making miracles with 
                                minimal resources. They find unconventional solutions, repurpose 
                                existing assets, and leverage informal networks to achieve breakthrough 
                                results without significant budget allocations.
                            </p>
                        </div>
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-lightbulb mr-2 text-accent"></i>
                                Real-Life Example
                            </h3>
                            <p class="text-gray-700">
                                A marketing coordinator with no budget for a campaign used social 
                                media creatively, partnered with local influencers for cross-promotion, 
                                and organized volunteer-driven events to launch a successful brand 
                                awareness initiative that increased engagement by 200%.
                            </p>
                        </div>
                        <div>
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-eye mr-2 text-accent"></i>
                                Visual Concept
                            </h3>
                            <p class="text-gray-700">
                                Toolbox with various everyday items transformed into innovative solutions, 
                                representing creative use of available resources.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Principle 3 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up delay-200">
                    <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                        <div class="flex items-center">
                            <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">3</div>
                            <h2 class="text-2xl font-bold ledger-line">Adaptive Resilience</h2>
                        </div>
                        <p class="mt-3 text-secondary font-medium">Combine Farmer's Persistence with Hustler's Agility</p>
                    </div>
                    <div class="p-6">
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-accent"></i>
                                Weathering Storms
                            </h3>
                            <p class="text-gray-700">
                                Like farmers who adapt to weather changes and hustlers who pivot quickly to 
                                new opportunities, intrapreneurs develop resilience to navigate corporate challenges. 
                                They persist through setbacks while remaining flexible enough to adjust 
                                their approach when circumstances change.
                            </p>
                        </div>
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-lightbulb mr-2 text-accent"></i>
                                Real-Life Example
                            </h3>
                            <p class="text-gray-700">
                                When a product launch faced unexpected regulatory hurdles, an 
                                intrapreneurial team member didn't abandon the project. Instead, 
                                they pivoted to focus on a complementary service offering, leveraged 
                                existing research, and ultimately created a more profitable revenue stream.
                            </p>
                        </div>
                        <div>
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-eye mr-2 text-accent"></i>
                                Visual Concept
                            </h3>
                            <p class="text-gray-700">
                                Tree with deep roots (representing persistence) and flexible 
                                branches (representing adaptability) swaying in wind but remaining firmly grounded.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Principle 4 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up">
                    <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                        <div class="flex items-center">
                            <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">4</div>
                            <h2 class="text-2xl font-bold ledger-line">Soil Preparation</h2>
                        </div>
                        <p class="mt-3 text-secondary font-medium">Build Supportive Groundwork</p>
                    </div>
                    <div class="p-6">
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-accent"></i>
                                Cultivating Organizational Culture
                            </h3>
                            <p class="text-gray-700">
                                Just as farmers prepare soil before planting, intrapreneurs invest 
                                time in preparing their organizational environment. They build 
                                relationships, gain trust, understand decision-making processes, 
                                and create buy-in before proposing major changes.
                            </p>
                        </div>
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-lightbulb mr-2 text-accent"></i>
                                Real-Life Example
                            </h3>
                            <p class="text-gray-700">
                                Before proposing a new customer service approach, an employee spent 
                                months understanding pain points across departments, building 
                                relationships with key stakeholders, and demonstrating small wins 
                                with pilot projects. When she presented her comprehensive solution, 
                                it was readily accepted.
                            </p>
                        </div>
                        <div>
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-eye mr-2 text-accent"></i>
                                Visual Concept
                            </h3>
                            <p class="text-gray-700">
                                Cross-section of healthy soil with layers representing trust, 
                                communication channels, stakeholder relationships, and cultural readiness.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Principle 5 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up delay-100">
                    <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                        <div class="flex items-center">
                            <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">5</div>
                            <h2 class="text-2xl font-bold ledger-line">Market Sensing</h2>
                        </div>
                        <p class="mt-3 text-secondary font-medium">Like Hustlers, Stay Close to Customers</p>
                    </div>
                    <div class="p-6">
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-accent"></i>
                                Continuous Customer Connection
                            </h3>
                            <p class="text-gray-700">
                                Intrapreneurs maintain the hustler's street-level awareness of market dynamics. 
                                They stay close to customers, listen for unmet needs, observe emerging trends, 
                                and translate these insights into internal innovation opportunities.
                            </p>
                        </div>
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-lightbulb mr-2 text-accent"></i>
                                Real-Life Example
                            </h3>
                            <p class="text-gray-700">
                                A customer service representative noticed recurring complaints about a product feature. Rather than just logging tickets, she analyzed patterns, interviewed affected customers directly, and proposed a redesign that not only solved the problem but created a new premium feature option.
                            </p>
                        </div>
                        <div>
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-eye mr-2 text-accent"></i>
                                Visual Concept
                            </h3>
                            <p class="text-gray-700">
                                Radar screen showing customer feedback signals coming from multiple directions, 
                                with an intrapreneur at the center interpreting and responding to the signals.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Principle 6 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up delay-200">
                    <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                        <div class="flex items-center">
                            <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">6</div>
                            <h2 class="text-2xl font-bold ledger-line">Harvest Sharing</h2>
                        </div>
                        <p class="mt-3 text-secondary font-medium">Ensure Collective Success</p>
                    </div>
                    <div class="p-6">
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-accent"></i>
                                Collaborative Recognition
                            </h3>
                            <p class="text-gray-700">
                                Like farmers who share harvest wisdom with neighbors, successful intrapreneurs 
                                ensure their innovations benefit the broader organization. They document learnings, 
                                mentor others, and create systems that enable colleagues to replicate and build 
                                upon their successes.
                            </p>
                        </div>
                        <div class="mb-5">
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-lightbulb mr-2 text-accent"></i>
                                Real-Life Example
                            </h3>
                            <p class="text-gray-700">
                                After developing a successful process improvement, an intrapreneur created a 
                                training program, documented best practices in an internal wiki, and 
                                established a mentorship system. Her innovation spread to four other departments, 
                                multiplying its impact across the organization.
                            </p>
                        </div>
                        <div>
                            <h3 class="font-bold text-primary mb-2 flex items-center">
                                <i class="fas fa-eye mr-2 text-accent"></i>
                                Visual Concept
                            </h3>
                            <p class="text-gray-700">
                                Network diagram showing how one successful innovation spreads through an 
                                organization, with arrows connecting multiple teams and departments.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Principle 7 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-primary transform transition duration-500 hover:scale-105 animate-slide-up md:col-span-2 lg:col-span-3">
                    <div class="bg-gradient-to-r from-primary to-emerald-600 text-white p-6">
                        <div class="flex items-center">
                            <div class="bg-white text-primary font-bold rounded-full h-14 w-14 flex items-center justify-center text-xl mr-4">7</div>
                            <h2 class="text-2xl font-bold ledger-line">Continuous Cultivation</h2>
                        </div>
                        <p class="mt-3 text-secondary font-medium">Maintain Entrepreneurial Mindset</p>
                    </div>
                    <div class="p-8">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div>
                                <h3 class="font-bold text-primary mb-4 flex items-center text-lg">
                                    <i class="fas fa-info-circle mr-2 text-accent"></i>
                                    Never Stop Innovating
                                </h3>
                                <p class="text-gray-700">
                                    The most successful intrapreneurs, like dedicated farmers and 
                                    persistent hustlers, never rest on past successes. They continuously 
                                    scan for new opportunities, experiment with fresh approaches, and 
                                    maintain an entrepreneurial edge even within established organizations.
                                </p>
                            </div>
                            <div>
                                <h3 class="font-bold text-primary mb-4 flex items-center text-lg">
                                    <i class="fas fa-lightbulb mr-2 text-accent"></i>
                                    Real-Life Example
                                </h3>
                                <p class="text-gray-700">
                                    A veteran employee who had already led three successful internal 
                                    ventures continued attending startup events, learning new methodologies, 
                                    and mentoring junior colleagues. His ongoing curiosity and willingness to 
                                    learn kept him relevant and valuable to the organization for decades.
                                </p>
                            </div>
                            <div>
                                <h3 class="font-bold text-primary mb-4 flex items-center text-lg">
                                    <i class="fas fa-eye mr-2 text-accent"></i>
                                    Visual Concept
                                </h3>
                                <p class="text-gray-700">
                                    Spiral growth chart showing continuous cycles of innovation, implementation, 
                                    learning, and new opportunity identification, representing the perpetual 
                                    cultivation cycle.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php include "footer.php"; ?>

    <script>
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
                    if (this.textContent.includes('Journey')) {
                        alert('Consider downloading our intrapreneurship guide to begin your transformation!');
                    } else {
                        alert('Guide download will be available soon!');
                    }
                });
            });

            // Additional resources button animation
            const resourceButtons = document.querySelectorAll('section:nth-of-type(2) button');
            resourceButtons.forEach(button => {
                button.addEventListener('click', function() {
                    if (this.textContent.includes('Toolkit')) {
                        alert('Our toolkit will be available for download shortly!');
                    } else if (this.textContent.includes('Cases')) {
                        alert('Our case studies will be available soon!');
                    } else {
                        alert('Welcome to our community! Registration will be available soon.');
                    }
                });
            });
        });
    </script>

    <script src="script.js"></script>
</body>
</html>