@extends("user.layouts.master")

<title>About | Sound</title>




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

          /* Hero section for About */
          .about-hero {
            background: linear-gradient(135deg, rgba(30, 15, 60, 0.8) 0%, rgba(17, 17, 17, 1) 100%), 
                        url('https://images.unsplash.com/photo-1507838153414-b4b713384a76?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80');
            background-size: cover;
            background-position: center;
            min-height: 60vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 100px 0;
        }
        
        .about-hero::before {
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
            max-width: 800px;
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
        
        .section-padding {
            padding: 100px 0;
        }
        
        .section-light {
            background-color: rgba(30, 30, 40, 0.6);
        }
        
        /* Cards */
        .card {
            background-color: var(--card-bg);
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            backdrop-filter: blur(8px);
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3), 0 0 15px var(--hover-glow);
        }
        
        .card-img-top {
            height: 250px;
            object-fit: cover;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .card-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .card-text {
            color: var(--text-muted);
            font-size: 1rem;
            line-height: 1.7;
        }
        
        /* Team cards */
        .team-card {
            text-align: center;
            padding: 30px 20px;
        }
        
        .team-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 20px;
            border: 3px solid var(--accent);
        }
        
        .social-links {
            margin-top: 15px;
        }
        
        .social-links a {
            color: var(--text-muted);
            font-size: 1.2rem;
            margin: 0 8px;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            color: var(--accent);
            transform: translateY(-3px);
        }
        
        /* Stats */
        .stats-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 40px;
            margin-top: 50px;
        }
        
        .stat-box {
            text-align: center;
            min-width: 200px;
        }
        
        .stat-number {
            font-size: 3.5rem;
            font-weight: 700;
            color: var(--accent);
            line-height: 1;
            margin-bottom: 10px;
        }
        
        .stat-label {
            font-size: 1.1rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Timeline */
        .timeline {
            position: relative;
            max-width: 900px;
            margin: 0 auto;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--accent);
            left: 50%;
            margin-left: -2px;
        }
        
        .timeline-item {
            margin-bottom: 50px;
            position: relative;
        }
        
        .timeline-content {
            position: relative;
            width: 45%;
            padding: 20px;
            background: var(--card-bg);
            border-radius: 10px;
            backdrop-filter: blur(8px);
        }
        
        .timeline-item:nth-child(odd) .timeline-content {
            left: 0;
        }
        
        .timeline-item:nth-child(even) .timeline-content {
            left: 55%;
        }
        
        .timeline-content::before {
            content: '';
            position: absolute;
            top: 20px;
            right: -15px;
            width: 0;
            height: 0;
            border-top: 15px solid transparent;
            border-bottom: 15px solid transparent;
            border-left: 15px solid var(--card-bg);
        }
        
        .timeline-item:nth-child(even) .timeline-content::before {
            left: -15px;
            border-left: none;
            border-right: 15px solid var(--card-bg);
        }
        
        .timeline-year {
            position: absolute;
            top: 10px;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.5rem;
            box-shadow: 0 0 0 5px rgba(124, 58, 237, 0.2);
        }
        
        .timeline-item:nth-child(odd) .timeline-year {
            right: -40px;
        }
        
        .timeline-item:nth-child(even) .timeline-year {
            left: -40px;
        }
        
        /* CTA */
        .cta-section {
            background: linear-gradient(135deg, rgba(30, 15, 60, 0.8) 0%, rgba(17, 17, 17, 1) 100%);
            padding: 100px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80');
            background-size: cover;
            background-position: center;
            opacity: 0.2;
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
        
        /* Footer */
        .footer {
            padding: 3rem 0 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        
        /* Responsive adjustments */
        @media (max-width: 992px) {
            .timeline::before {
                left: 30px;
            }
            
            .timeline-content {
                width: auto;
                margin-left: 70px;
                margin-right: 20px;
            }
            
            .timeline-item:nth-child(even) .timeline-content {
                left: 0;
            }
            
            .timeline-year {
                left: -40px;
                right: auto;
            }
        }
        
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
            
            .section-padding {
                padding: 60px 0;
            }
            
            .stat-box {
                min-width: 150px;
            }
            
            .stat-number {
                font-size: 2.5rem;
            }
        }
        </style>
@endpush


@section("content")
    <!-- Hero Section -->
    <section class="about-hero">
        <div class="container">
            <div class="hero-content">
                <h1>Our Story, Vision & Passion</h1>
                <p>Discover the people and purpose behind SOUND, the platform revolutionizing music discovery</p>
                <a href="{{ route("contact") }}" class="btn btn-primary btn-lg">Join Our Community</a>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h2 class="section-title">Our Mission</h2>
                    <p class="lead">At SOUND, we believe music is a universal language that connects people across cultures and generations.</p>
                    <p>Our mission is to create the most intuitive platform for discovering and enjoying music and videos from around the world. We're committed to supporting artists while providing fans with an unparalleled experience.</p>
                    <p>Since 2015, we've grown from a small startup to a platform with millions of users, but our core values remain the same: innovation, inclusivity, and passion for music.</p>
                    <div class="mt-4">
                        <a href="{{ route("music") }}" class="btn btn-primary me-2">Explore Music</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1513829596324-4bb2800c5efb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Music Studio" class="img-fluid rounded shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="section-padding section-light">
        <div class="container text-center">
            <h2 class="section-title mb-5">By The Numbers</h2>
            <div class="stats-container">
                <div class="stat-box">
                    <div class="stat-number">10M+</div>
                    <div class="stat-label">Active Listeners</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">500K+</div>
                    <div class="stat-label">Artists</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">100M+</div>
                    <div class="stat-label">Tracks</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">150+</div>
                    <div class="stat-label">Countries</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline Section -->
    <section class="section-padding">
        <div class="container">
            <h2 class="section-title text-center mb-5">Our Journey</h2>
            <div class="timeline">
                <!-- Item 1 -->
                <div class="timeline-item">
                    <div class="timeline-year">2015</div>
                    <div class="timeline-content">
                        <h4>Founding Vision</h4>
                        <p>SOUND was founded by music enthusiasts who saw the need for a better music discovery platform. Our first office was a small garage in San Francisco.</p>
                    </div>
                </div>
                
                <!-- Item 2 -->
                <div class="timeline-item">
                    <div class="timeline-year">2017</div>
                    <div class="timeline-content">
                        <h4>Platform Launch</h4>
                        <p>After two years of development, we launched the first version of SOUND with 10,000 tracks and 100 artists. We gained our first 50,000 users in just 3 months.</p>
                    </div>
                </div>
                
                <!-- Item 3 -->
                <div class="timeline-item">
                    <div class="timeline-year">2019</div>
                    <div class="timeline-content">
                        <h4>Global Expansion</h4>
                        <p>We expanded to 50 countries and introduced video content. SOUND was recognized as "Best New Music Platform" at the Global Music Awards.</p>
                    </div>
                </div>
                
                <!-- Item 4 -->
                <div class="timeline-item">
                    <div class="timeline-year">2021</div>
                    <div class="timeline-content">
                        <h4>Artist Partnership</h4>
                        <p>Launched our Artist Partnership Program, helping independent musicians reach new audiences while earning fair compensation for their work.</p>
                    </div>
                </div>
                
                <!-- Item 5 -->
                <div class="timeline-item">
                    <div class="timeline-year">2023</div>
                    <div class="timeline-content">
                        <h4>Current Innovation</h4>
                        <p>Today, SOUND serves millions of music lovers worldwide. We continue to innovate with AI-powered recommendations and immersive listening experiences.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="section-padding section-light">
        <div class="container">
            <h2 class="section-title text-center mb-5">Meet Our Leadership</h2>
            <div class="row g-4">
                <!-- Team Member 1 -->
                <div class="col-md-4">
                    <div class="card team-card">
                    <img src="{{ asset('famous-artist/a.jpeg') }}" alt="CEO" class="team-img">
                    <h4 class="text-white">Arjit Sing </h4>
                        <p class="text-primary">All time Favt Singer</p>
                        <p class="card-text">Former music producer with a passion for technology and artist empowerment.</p>
                        <div class="social-links">
                            <a href="#"><i class="bi bi-twitter"></i></a>
                            <a href="#"><i class="bi bi-linkedin"></i></a>
                            <a href="#"><i class="bi bi-instagram"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 2 -->
                <div class="col-md-4">
                    <div class="card team-card">
                        <img src="{{ asset('famous-artist/c.jpeg') }}" alt="CTO" class="team-img">
                        <h4 class="text-white">Chahat Fateh Ali Khan</h4>
                        <p class="text-primary">Pakistan ki Shan</p>
                        <p class="card-text">Karoron Dilon ki jan , Chahat Fateh Ali khan, Bado Badi😎</p>
                        <div class="social-links">
                            <a href="#"><i class="bi bi-twitter"></i></a>
                            <a href="#"><i class="bi bi-linkedin"></i></a>
                            <a href="#"><i class="bi bi-github"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 3 -->
                <div class="col-md-4">
                    <div class="card team-card">
                        <img src="{{ asset('famous-artist/b.jpeg') }}" alt="CMO" class="team-img">
                        <h4 class="text-white">Sidhu Mose Wala</h4>
                        <p class="text-primary">Cheif of Punjabi Songs</p>
                        <p class="card-text">Marketing expert who previously led campaigns for major music festivals worldwide.</p>
                        <div class="social-links">
                            <a href="#"><i class="bi bi-twitter"></i></a>
                            <a href="#"><i class="bi bi-linkedin"></i></a>
                            <a href="#"><i class="bi bi-spotify"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="section-padding">
        <div class="container">
            <h2 class="section-title text-center mb-5">Our Core Values</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <div class="display-3 mb-3 text-accent"><i class="bi bi-music-note-beamed"></i></div>
                            <h4>Artist First</h4>
                            <p class="card-text">We prioritize fair compensation and promotion for artists. Our revenue sharing model ensures creators are rewarded for their work.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <div class="display-3 mb-3 text-accent"><i class="bi bi-globe2"></i></div>
                            <h4>Global Community</h4>
                            <p class="card-text">Music transcends borders. We celebrate diversity and make music discovery accessible to everyone, everywhere.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <div class="display-3 mb-3 text-accent"><i class="bi bi-lightning-charge"></i></div>
                            <h4>Continuous Innovation</h4>
                            <p class="card-text">We're constantly improving our platform with cutting-edge technology to enhance your music discovery experience.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <h2 class="mb-4">Join the Music Revolution</h2>
                    <p class="lead mb-5">Whether you're a music lover or an artist, SOUND has something for you. Join our community of millions today.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="#" class="btn btn-primary btn-lg">Sign Up Free</a>
                        <a href="#" class="btn btn-outline-light btn-lg">Artist Sign Up</a>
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
                <p class="text-muted mt-2">Connecting music lovers and creators since 2015</p>
            </div>
        </div>
    </footer>
@endsection


@push("script")
@endpush