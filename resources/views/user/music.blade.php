@extends("user.layouts.master")

<title>Music | Sound</title>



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
            min-height: 50vh;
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

        /* Music Card */
        .music-card {
    background-color: rgba(255, 255, 255, 0.05); /* glassy card */
    border-radius: 14px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.music-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(124, 58, 237, 0.4);
}

.cover-container {
    position: relative;
    height: 180px;
    overflow: hidden;
    border-radius: 12px 12px 0 0;
}

.cover-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.3s ease;
}

.cover-container:hover img {
    transform: scale(1.05);
}

.play-btn {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 45px;
    height: 45px;
    background: rgba(124, 58, 237, 0.8);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.cover-container:hover .play-btn {
    opacity: 1;
}

/* Card Body Styling */
.card-body {
    padding: 1rem 1rem 1.5rem 1rem; /* top, sides, bottom spacing */
    display: flex;
    flex-direction: column;
    gap: 0.5rem; /* spacing between elements */
    color: #f5f5f5;
}

.card-body h5 {
    font-size: 1.05rem;
    font-weight: 700;
    margin-bottom: 0;
    line-height: 1.2;
}

.artist {
    font-size: 0.9rem;
    color: #a1a1aa;
}

.genre {
    display: inline-block;
    font-size: 0.75rem;
    color: #7c3aed;
    background: rgba(124, 58, 237, 0.1);
    padding: 0.15rem 0.5rem;
    border-radius: 12px;
    margin-top: 2px;
}

.audio-player {
    width: 100%;
    margin-top: 0.5rem;
    border-radius: 6px;
}

.card-body .d-flex {
    font-size: 0.8rem;
    color: #a1a1aa;
    margin-top: 0.75rem;
}

.card-body .d-flex small {
    display: flex;
    align-items: center;
    gap: 0.25rem;
}


        /* Category Filter */
        .category-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }

        .category-filter .btn {
            background: rgba(255,255,255,0.05);
            color: var(--text-muted);
            border: none;
            border-radius: 20px;
            padding: 0.5rem 1.2rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .category-filter .btn:hover, 
        .category-filter .btn.active {
            background: var(--accent);
            color: white;
            box-shadow: 0 0 10px var(--hover-glow);
        }

        /* Featured Artist */
        .artist-card {
            background: var(--card-bg);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
        }

        .artist-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 15px var(--hover-glow);
        }

        .artist-card img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .artist-card .card-body {
            padding: 1.5rem;
            text-align: center;
        }

        .artist-card h5 {
            margin-bottom: 0.5rem;
        }

        .artist-card .fans {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* Footer */
        .footer {
            padding: 3rem 0 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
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
            
            .music-card .play-btn {
                opacity: 1;
            }
        }
</style>
@endpush


@section("content")

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Discover New Music</h1>
                <p>Explore our extensive collection of tracks and albums from artists worldwide</p>
            </div>
        </div>
    </section>

    <!-- Music Content -->
    <section class="py-5">
        <div class="container py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title">Popular Tracks</h2>

            </div>



            <!-- Music Grid -->
 <!-- Music Grid -->
<div class="row g-4">
    @foreach($tracks as $track)
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="music-card">
            <div class="cover-container position-relative">
                <img src="{{ asset('storage/' . $track->cover_image) }}" alt="{{ $track->title }}">
                <div class="play-btn position-absolute top-50 start-50 translate-middle">
                    <i class="bi bi-play-fill text-white" style="font-size: 1.5rem;"></i>
                </div>
            </div>
            <div class="card-body">
                <h5>{{ $track->title }}</h5>
                <div class="artist">{{ $track->singer }}</div>
                <span class="genre">{{ $track->category }}</span>
                @if($track->audio_file)
                <audio controls class="audio-player mt-2">
                    <source src="{{ asset('storage/' . $track->audio_file) }}" type="audio/mpeg">
                    Your browser does not support the audio element.
                </audio>
                @endif
                <div class="d-flex justify-content-between mt-3">
                    <small><i class="bi bi-clock"></i> 3:45</small>
                    <small><i class="bi bi-heart"></i> 245K</small>
                    <small><i class="bi bi-download"></i> 120K</small>
                </div>
            </div>
        </div>
    </div>
    @endforeach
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
@endpush