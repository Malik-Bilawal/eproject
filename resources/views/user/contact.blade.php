@extends("user.layouts.master")

<title>Contact | Sound</title>




@push("styles")
<style>
         :root {
            --bg-main: rgba(17, 17, 17, 1);
            --card-bg: rgba(255, 255, 255, 0.05);
            --accent: rgba(124, 58, 237, 1);
            --text-main: rgba(255, 255, 255, 0.9);
            --text-muted: rgba(255, 255, 255, 0.6);
            --hover-glow: rgba(124, 58, 237, 0.6);
        }
        
        body {
            background-color: var(--bg-main);
            color: var(--text-main);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

                /* Hero section */
                .contact-hero {
            background: linear-gradient(135deg, rgba(30, 15, 60, 0.7) 0%, rgba(17, 17, 17, 0.9) 100%), 
                        url('https://images.unsplash.com/photo-1511379938547-c1f69419868d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80');
            background-size: cover;
            background-position: center;
            min-height: 50vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 5rem 0;
        }
        
        .contact-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at center, transparent 0%, var(--bg-main) 150%);
        }
        
        .hero-content {
            z-index: 2;
            text-align: center;
            max-width: 700px;
            margin: 0 auto;
        }
        
        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        
        .hero-content p {
            font-size: 1.3rem;
            color: var(--text-muted);
            margin-bottom: 2rem;
        }
        
        /* Button styles */
        .btn-primary {
            background-color: var(--accent);
            border: none;
            border-radius: 30px;
            padding: 0.8rem 2.5rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: rgba(104, 48, 217, 1);
            box-shadow: 0 0 20px var(--hover-glow);
            transform: translateY(-3px);
        }
        
        /* Section styles */
        .section-title {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 2rem;
            position: relative;
            display: inline-block;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--accent);
            border-radius: 2px;
        }

        /* Contact Form */
        .contact-form {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .contact-form:hover {
            box-shadow: 0 0 25px var(--hover-glow);
            transform: translateY(-5px);
        }
        
        .form-control {
            background: rgba(255,255,255,0.08);
            border: none;
            color: var(--text-main);
            padding: 0.8rem 1.2rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            background: rgba(255,255,255,0.12);
            box-shadow: 0 0 0 0.25rem var(--hover-glow);
            outline: none;
        }
        
        .form-label {
            color: var(--text-muted);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }
        
        /* Contact Info Cards */
        .info-card {
            background: var(--card-bg);
            padding: 2rem;
            height: 100%;
            transition: all 0.3s ease;
            text-align: center;
            border: 1px solid rgba(124, 58, 237, 0.1);
            padding: 18px 10px;   /* andar ka gap kam kar diya */
    min-height: auto;     /* agar height fix hai to hata do */
    font-size: 0.9rem; 
        }
        


        .info-card:hover {
            background: rgba(124, 58, 237, 0.05);
            box-shadow: 0 0 20px var(--hover-glow);
            transform: translateY(-5px);
        }
        
        .info-icon {
            width: 70px;
            height: 70px;
            background: rgba(124, 58, 237, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 1.8rem;
            color: var(--accent);
            transition: all 0.3s ease;
        }
        
        .info-card:hover .info-icon {
            background: var(--accent);
            color: white;
            transform: scale(1.1);
        }
        .info-card h4 {
    margin-bottom: 5px;   /* heading ke niche gap kam */
    font-size: 1rem;
}
.info-card p {
    margin-bottom: 0; 
    line-height: 1.4;     /* line spacing kam */
}
        
        /* FAQ Section */
        .faq-section {
            background: linear-gradient(to bottom, transparent 0%, var(--card-bg) 100%);
            padding: 5rem 0;
        }
        
        .accordion-item {
            background: var(--card-bg);
            border: none;
            border-radius: 10px !important;
            margin-bottom: 1rem;
            overflow: hidden;
        }
        
        .accordion-button {
            background: rgba(124, 58, 237, 0.1);
            color: var(--text-main);
            font-weight: 600;
            border-radius: 10px !important;
            padding: 1.2rem 1.5rem;
            box-shadow: none !important;
        }
        
        .accordion-button:not(.collapsed) {
            background: rgba(124, 58, 237, 0.2);
            color: var(--accent);
        }
        
        .accordion-button:focus {
            box-shadow: 0 0 0 0.25rem var(--hover-glow);
        }
        
        .accordion-body {
            color: var(--text-muted);
            padding: 1.5rem;
        }
        
        .accordion-button::after {
            filter: invert(1);
        }
        
        /* Footer */
        .footer {
            padding: 3rem 0 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        
        /* Hover effects */
        .hover-glow:hover {
            box-shadow: 0 0 15px var(--hover-glow);
        }
        
        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        .delay-1 {
            animation-delay: 0.1s;
        }
        
        .delay-2 {
            animation-delay: 0.2s;
        }
        
        .delay-3 {
            animation-delay: 0.3s;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .navbar-nav {
                margin-top: 1rem;
            }
            
            .contact-form {
                padding: 1.5rem;
            }
        }
</style>
@endpush


@section("content")

    <!-- Hero Section -->
    <section class="contact-hero">
        <div class="container">
            <div class="hero-content animate">
                <h1>Get in Touch With Us</h1>
                <p>Have questions, feedback, or partnership inquiries? Our team is here to help you with anything related to SOUND</p>
                <a href="#contact-form" class="btn btn-primary btn-lg">Send a Message</a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5">
        <div class="container py-5">
            <div class="row g-5">
                <!-- Contact Form -->
                <div class="col-lg-7">
                    <div class="contact-form animate delay-1" id="contact-form">
                        <h2 class="section-title">Send Us a Message</h2>
                        <form action="{{ route("contact.store") }}" method="post">
                            @csrf
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="name"  class="form-label">Your Name</label>
                                    <input type="text" name="name" class="form-control" id="name" placeholder="Enter your name">
                                </div>
                                <div class="col-md-6">
                                    <label for="email"  class="form-label">Email Address</label>
                                    <input type="email"name="email" class="form-control" id="email" placeholder="Enter your email">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="subject"  class="form-label">Subject</label>
                                <input type="text" name="subject" class="form-control" id="subject" placeholder="What's this about?">
                            </div>
                            <div class="mb-4">
                                <label for="message" class="form-label">Your Message</label>
                                <textarea class="form-control" name="message" id="message" placeholder="Type your message here..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                </div>
                
                <!-- Contact Information -->
                <div class="col-lg-5">
                    <div class="animate delay-2">
                        <h2 class="section-title">Contact Information</h2>
                        <p class="mb-4" style="color: var(--text-muted);">We're always happy to hear from our users. Reach out to us through any of these channels:</p>
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="info-card hover-glow">
                                    <div class="info-icon">
                                        <i class="bi bi-geo-alt"></i>
                                    </div>
                                    <h4 class="text-primary">Our Location </h4>
                                    <p>123 Music Avenue<br>Los Angeles, CA 90001<br>United States</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card hover-glow">
                                    <div class="info-icon">
                                        <i class="bi bi-telephone"></i>
                                    </div>
                                    <h4 class="text-primary">Phone & Email</h4>
                                    <p>+1 (555) 123-4567<br>support@sound.com<br>partners@sound.com</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card hover-glow">
                                    <div class="info-icon">
                                        <i class="bi bi-clock"></i>
                                    </div>
                                    <h4 class="text-primary">Working Hours</h4>
                                    <p>Monday - Friday: 9AM - 6PM<br>Saturday: 10AM - 4PM<br>Sunday: Closed</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card hover-glow">
                                    <div class="info-icon">
                                        <i class="bi bi-chat-dots"></i>
                                    </div>
                                    <h4 class="text-primary">Social Media</h4>
                                    <div class="d-flex justify-content-center mt-3">
                                        <a href="#" class="btn btn-outline-light btn-sm mx-1"><i class="bi bi-facebook"></i></a>
                                        <a href="#" class="btn btn-outline-light btn-sm mx-1"><i class="bi bi-twitter"></i></a>
                                        <a href="#" class="btn btn-outline-light btn-sm mx-1"><i class="bi bi-instagram"></i></a>
                                        <a href="#" class="btn btn-outline-light btn-sm mx-1"><i class="bi bi-spotify"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <div class="text-center mb-5 animate">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="text-muted">Find answers to common questions about SOUND</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <!-- FAQ Item 1 -->
                        <div class="accordion-item animate delay-1">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                    How do I report a problem with the platform?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    If you encounter any technical issues or problems while using SOUND, please contact our support team at support@sound.com with a detailed description of the issue. Include any error messages and steps to reproduce the problem. Our team typically responds within 24 hours.
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 2 -->
                        <div class="accordion-item animate delay-2">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                    How can artists submit their music to SOUND?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We welcome submissions from artists! Please send your music to submissions@sound.com with the subject line "Artist Submission". Include links to your music (preferably via SoundCloud or Dropbox), a short bio, and any relevant social media links. Our curation team reviews all submissions weekly.
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 3 -->
                        <div class="accordion-item animate delay-3">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                    What payment methods do you accept for premium subscriptions?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We accept all major credit cards including Visa, MasterCard, American Express, and Discover. We also support PayPal and Apple Pay for iOS users. All payments are processed securely through our payment gateway partner.
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 4 -->
                        <div class="accordion-item animate delay-1">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                    Can I download music for offline listening?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes! With our premium subscription, you can download tracks and playlists for offline listening. Simply look for the download icon next to songs or playlists. Downloads are available for 30 days before needing to reconnect to refresh the license.
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 5 -->
                        <div class="accordion-item animate delay-2">
                            <h2 class="accordion-header" id="headingFive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive">
                                    How do I delete my account?
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    To delete your account, go to your account settings, then to the "Privacy" tab. At the bottom, you'll find the option to deactivate or delete your account. Please note that account deletion is permanent and all your data will be removed from our systems within 30 days.
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center mt-5 animate delay-3">
                        <p class="text-white">Still have questions? <a href="#contact-form" class="text-accent" style="color: var(--accent);">Contact us directly</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

       <!-- Footer -->
       <footer class="footer">
        <div class="container">
            <div class="text-center">
                <p class="mb-0">© 2023 SOUND. All rights reserved.</p>
            </div>
        </div>
    </footer>
@endsection


@push("script")
<script>
// Add smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
        
        // Animation trigger on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const animatedElements = document.querySelectorAll('.animate');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.visibility = 'visible';
                        entry.target.style.opacity = '1';
                    }
                });
            }, { threshold: 0.1 });
            
            animatedElements.forEach(element => {
                element.style.visibility = 'hidden';
                element.style.opacity = '0';
                element.style.transition = 'opacity 0.6s ease-out';
                observer.observe(element);
            });
        });
    </script>
@endpush