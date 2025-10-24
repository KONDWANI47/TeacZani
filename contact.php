<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - TEACHZANI</title>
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
            <h1 class="text-3xl md:text-5xl font-bold mb-6">Contact TEACHZANI</h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">
                We'd love to hear from you. Get in touch with our team.
            </p>
        </div>
    </section>
    
    <!-- Main Content -->
    <main class="py-16 px-4 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <!-- Contact Information -->
            <div class="mb-16">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Get In Touch</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Have questions about our programs or services? Our team is here to help.
                    </p>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Address -->
                    <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-primary text-center">
                        <div class="text-primary text-4xl mb-6">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Our Location</h3>
                        <p class="text-gray-700 mb-2">TEACHZANI Headquarters</p>
                        <p class="text-gray-700 mb-2">Blantyre, Malawi</p>
                        <p class="text-gray-700">Private Bag, Blantyre</p>
                    </div>
                    
                    <!-- Phone -->
                    <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-accent text-center">
                        <div class="text-accent text-4xl mb-6">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Call Us</h3>
                        <p class="text-gray-700 mb-2">+265 123 456 789</p>
                        <p class="text-gray-700 mb-2">Mon-Fri, 8:00 AM - 5:00 PM</p>
                        <p class="text-gray-700">Central Africa Time</p>
                    </div>
                    
                    <!-- Email -->
                    <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-dark text-center">
                        <div class="text-dark text-4xl mb-6">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Email Us</h3>
                        <p class="text-gray-700 mb-2">info@teachzani.com</p>
                        <p class="text-gray-700 mb-2">support@teachzani.com</p>
                        <p class="text-gray-700">partnerships@teachzani.com</p>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form and Map -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
                <!-- Contact Form -->
                <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-primary">
                    <h3 class="text-2xl font-bold text-primary mb-6">Send Us a Message</h3>
                    <form id="contactForm">
                        <div class="mb-6">
                            <label class="block text-gray-700 font-bold mb-2" for="name">Full Name</label>
                            <input class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary" type="text" id="name" placeholder="Enter your name" required>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 font-bold mb-2" for="email">Email Address</label>
                            <input class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary" type="email" id="email" placeholder="Enter your email" required>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 font-bold mb-2" for="subject">Subject</label>
                            <input class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary" type="text" id="subject" placeholder="What is this regarding?" required>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 font-bold mb-2" for="message">Message</label>
                            <textarea class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary" id="message" rows="5" placeholder="How can we help you?" required></textarea>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 font-bold mb-2">
                                <input type="checkbox" class="mr-2" required> 
                                I agree to the <a href="#" class="text-primary hover:underline">Privacy Policy</a>
                            </label>
                        </div>
                        
                        <button class="w-full px-6 py-3 bg-primary hover:bg-emerald-700 text-white font-bold rounded-md text-lg transition duration-300 transform hover:scale-105 shadow-lg" type="submit">
                            Send Message
                        </button>
                    </form>
                </div>
                
                <!-- Map and Additional Info -->
                <div>
                    <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-accent mb-8">
                        <h3 class="text-2xl font-bold text-primary mb-6">Find Us</h3>
                        <div class="bg-gray-200 border-2 border-dashed rounded-xl w-full h-64 flex items-center justify-center text-gray-500 mb-6">
                            Map Location
                        </div>
                        <p class="text-gray-700 mb-4">
                            <i class="fas fa-clock text-accent mr-2"></i>
                            <span class="font-bold">Office Hours:</span> Monday - Friday, 8:00 AM - 5:00 PM
                        </p>
                        <p class="text-gray-700">
                            <i class="fas fa-user-tie text-accent mr-2"></i>
                            <span class="font-bold">Book a Meeting:</span> Schedule a consultation with our founder, Kondwani
                        </p>
                    </div>
                    
                    <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-dark">
                        <h3 class="text-2xl font-bold text-primary mb-6">Connect With Us</h3>
                        <p class="text-gray-700 mb-6">
                            Follow us on social media for the latest updates, business tips, and community news.
                        </p>
                        <div class="flex space-x-4">
                            <a href="#" class="bg-primary text-white p-3 rounded-full hover:bg-emerald-700 transition duration-300">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="bg-accent text-white p-3 rounded-full hover:bg-amber-600 transition duration-300">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="bg-dark text-white p-3 rounded-full hover:bg-blue-900 transition duration-300">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="bg-primary text-white p-3 rounded-full hover:bg-emerald-700 transition duration-300">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- FAQ Section -->
            <div class="mb-16">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Find answers to common questions about our services and programs
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- FAQ 1 -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-primary">
                        <h3 class="text-xl font-bold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-question-circle text-primary mr-3"></i>
                            How can I book a session with Kondwani?
                        </h3>
                        <p class="text-gray-700">
                            You can book a one-on-one session with our founder, Kondwani, through our business advisory 
                            services. Visit our <a href="business.php" class="text-primary hover:underline">Business Services</a> 
                            page to learn more and schedule a consultation.
                        </p>
                    </div>
                    
                    <!-- FAQ 2 -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-accent">
                        <h3 class="text-xl font-bold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-question-circle text-accent mr-3"></i>
                            Do you offer online workshops?
                        </h3>
                        <p class="text-gray-700">
                            Yes, we offer both in-person and online workshops. Our virtual sessions are conducted via 
                            video conferencing platforms and cover the same high-quality content as our in-person events.
                        </p>
                    </div>
                    
                    <!-- FAQ 3 -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-dark">
                        <h3 class="text-xl font-bold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-question-circle text-dark mr-3"></i>
                            What is the cost of your programs?
                        </h3>
                        <p class="text-gray-700">
                            Our pricing varies depending on the program or service. We offer both free resources and 
                            premium programs. For specific pricing information, please contact our team directly or 
                            visit the relevant program page.
                        </p>
                    </div>
                    
                    <!-- FAQ 4 -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-primary">
                        <h3 class="text-xl font-bold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-question-circle text-primary mr-3"></i>
                            How can I become a member?
                        </h3>
                        <p class="text-gray-700">
                            You can become a member by clicking the "Register" button in our navigation menu or by 
                            signing up through any of our program pages. Membership gives you access to exclusive 
                            resources, discounts on workshops, and our community forum.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Support CTA -->
            <section class="py-12 px-6 bg-gradient-to-r from-primary to-emerald-700 text-white rounded-2xl text-center">
                <h2 class="text-2xl md:text-3xl font-bold mb-4">Need Immediate Assistance?</h2>
                <p class="text-lg mb-6 max-w-2xl mx-auto">
                    Our support team is available to help you with any urgent questions or concerns.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <button class="px-6 py-3 bg-accent hover:bg-amber-600 text-white font-bold rounded-full text-lg transition duration-300 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-comments mr-2"></i>Live Chat
                    </button>
                    <button class="px-6 py-3 bg-transparent border-2 border-white hover:bg-white hover:text-primary text-white font-bold rounded-full text-lg transition duration-300 transform hover:scale-105">
                        <i class="fas fa-phone-alt mr-2"></i>Call Support
                    </button>
                </div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <?php include "footer.php"; ?>

    <script>
        // Form submission
        document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.getElementById('contactForm');
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Get form values
                    const name = document.getElementById('name').value;
                    const email = document.getElementById('email').value;
                    
                    // Show confirmation
                    alert(`Thank you, ${name}! Your message has been received. We'll contact you at ${email} within 24 hours.`);
                    
                    // Reset form
                    contactForm.reset();
                });
            }
            
            // CTA button animation
            const ctaButtons = document.querySelectorAll('main > div > section:last-of-type button');
            ctaButtons.forEach(button => {
                button.addEventListener('click', function() {
                    if (this.textContent.includes('Chat')) {
                        alert('Our live chat service will open in a new window.');
                    } else {
                        alert('Our support line is now connecting. Please hold for the next available representative.');
                    }
                });
            });
        });
    </script>

    <script src="script.js"></script>
</body>
</html>