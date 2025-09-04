@extends("user.layouts.master")

<title>Sound</title>


@push("styles")
<style>
:root {
    --bg-main: #0d0d0d;       
    --card-bg: rgba(255, 255, 255, 0.05); 
    --accent: #7c3aed;       
    --text-main: #f5f5f5;     
    --text-muted: #a1a1aa;    
    --hover-glow: rgba(124, 58, 237, 0.4); 
    --section-bg: #121212;    
}

        
        body {
            background-color: var(--bg-main);
            color: var(--text-main);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
            /* Hero section */
            .hero {
            background: linear-gradient(135deg, rgba(30, 15, 60, 0.7) 0%, rgba(17, 17, 17, 0.9) 100%), 
                        url('https://images.unsplash.com/photo-1470225620780-dba8ba36b745?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80');
            background-size: cover;
            background-position: center;
            min-height: 85vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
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
        
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        
        .hero p {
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

        /* Music section*/

      /* Section */
section {
  background: var(--bg-main);
  color: var(--text-main);
}

/* Music Card */
.music-card {
  background: var(--card-bg);
  border: none;
  border-radius: 14px;
  transition: all 0.3s ease;
  backdrop-filter: blur(8px);
}

.music-card:hover {
  background: rgba(255, 255, 255, 0.08);
  box-shadow: 0 0 15px var(--hover-glow);
  transform: translateY(-2px);
}

.music-card h6 {
  font-size: 15px;
  font-weight: 600;
  color: var(--text-main);
}

.music-card small {
  color: var(--text-muted);
}

.music-card img {
  border-radius: 10px;
  object-fit: cover;
  box-shadow: 0 0 8px rgba(0,0,0,0.4);
}

/* Audio Player */
.custom-audio {
  width: 100%;
  filter: invert(1) hue-rotate(180deg); /* Dark theme friendly */
  accent-color: var(--accent); /* Modern browsers */
  border-radius: 8px;
}

/* Explore Button */
.explore-btn {
  background: var(--accent);
  color: #fff;
  font-weight: 600;
  border-radius: 25px;
  transition: 0.3s;
  box-shadow: 0 0 12px var(--hover-glow);
}

.explore-btn:hover {
  background: transparent;
  border: 2px solid var(--accent);
  color: var(--accent);
  box-shadow: 0 0 18px var(--hover-glow);
}

        
        /* Cards */
        .card {
            background-color: var(--card-bg);
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        .card-img-top {
            height: 180px;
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
            font-size: 0.9rem;
        }

        .hover-glow:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 15px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}

.badge-new {
    font-size: 0.7rem;
    font-weight: bold;
    z-index: 10;
}

.card-img-top, video.card-img-top {
    width: 100%;
    height: 180px;
    object-fit: cover;
}
.card-body {
    background-color: rgba(0, 0, 0, 0.6); /* slightly dark transparent overlay */
    color: #fff; /* text white for better contrast */
    padding: 0.8rem 1rem;
    text-align: left;
}

.card-body h5 {
    font-size: 1.1rem;
    font-weight: 700; /* bold */
    color: #fff; /* ensure title is visible */
}

.card-body p {
    font-size: 0.9rem;
    color: #e0e0e0; /* lighter gray for subtitle */
}
        
        /* Badge */
        .badge-new {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--accent);
            font-weight: 600;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            z-index: 10;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        
        /* Category cards */
        .category-card {
            height: 140px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.1) 0%, rgba(124, 58, 237, 0.05) 100%);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }
        
        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.2) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        .category-card:hover::before {
            opacity: 1;
        }
        
        .category-card h3 {
            font-weight: 700;
            font-size: 1.5rem;
            z-index: 2;
            transition: all 0.3s ease;
        }
        
        .category-card:hover h3 {
            color: var(--accent);
        }
        
        /* About section */
        .about {
            background: linear-gradient(to bottom, transparent 0%, var(--card-bg) 100%);
            padding: 5rem 0;
        }
        
        .about-content {
            max-width: 700px;
            margin: 0 auto;
            text-align: center;
        }
        
        .about-content p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--text-muted);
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
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .navbar-nav {
                margin-top: 1rem;
            }
        }

        .navbar {
    background-color: rgba(0,0,0,0.5) !important;
}

    </style>
@endpush


@section("content")
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Discover Music & Videos by Album, Artist, Genre & More</h1>
                <p>Explore the latest releases and timeless classics in our extensive collection</p>
                <a href="{{ route("music") }}" class="btn btn-primary btn-lg">Explore Now</a>
            </div>
        </div>
    </section>

    <!-- Latest Section -->
    <section class="py-5">
        <div class="container py-5">
            <h2 class="section-title">Latest Releases</h2>
            <div class="row g-4">
                <!-- Latest Music -->
                <section class="py-5">
  <div class="container">
  <h3 class="mb-4"><i class="bi bi-music-note me-2"></i> Latest Music</h3>
<div class="row g-4">
    @foreach($music as $song)
    <div class="col-md-6">
        <div class="music-card d-flex align-items-center p-3 rounded shadow-sm">
            <img src="{{ asset('storage/' . $song->cover_image) }}" class="me-3 rounded" width="60" height="60" alt="Album">
            <div class="flex-grow-1">
                <h6 class="mb-0">{{ $song->title }}</h6>
                <small>{{ $song->description }}</small>
                <audio controls class="mt-2 custom-audio">
                    <source src="{{ asset('storage/' . $song->audio_file) }}" type="audio/mpeg">
                    Your browser does not support the audio element.
                </audio>
            </div>
        </div>
    </div>
    @endforeach
</div>


    <!-- Explore More -->
    <div class="text-center mt-4">
        <a href="{{ route("music") }}" class="btn explore-btn px-4 py-2">Explore More</a>
      
    </div>
  </div>
</section>



                
<section class="py-5">
  <div class="container">
    <h3 class="mb-4"><i class="bi bi-play-btn me-2"></i> Latest Videos</h3>
    <div class="row g-4">
      @foreach($videos as $video)
      <div class="col-md-4">
        <div class="card hover-glow shadow-sm border-0 rounded-3 overflow-hidden">
          <span class="badge-new position-absolute top-2 start-2 bg-danger text-white px-2 py-1 rounded">NEW</span>
          <video src="{{ asset('storage/' . $video->video_file) }}" class="card-img-top" controls></video>
          <div class="card-body">
            <h5 class="card-title">{{ $video->title }}</h5>
            <p class="card-text text-muted">{{ $video->singer }} • {{ $video->category }}</p>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>


            </div>
        </div>
    </section>



    <!-- About Section -->
    <section class="about">
        <div class="container">
            <div class="about-content">
                <h2 class="section-title">About SOUND</h2>
                <p>SOUND is your ultimate destination for discovering and enjoying music and videos from around the world. We curate the best content across all genres, helping you find new favorites and timeless classics.</p>
                <p>Our platform connects music lovers with artists, offering a seamless experience to explore albums, watch videos, and create personalized playlists. Join our growing community today!</p>
            </div>
        </div>
        <div class="text-center mt-4">
        <a href="{{ route("about") }}" class="btn explore-btn px-4 py-2">Read More</a>
      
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
@endpush