@push("style")
<style>
.navbar {
    background-color: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(255,255,255,0.1);
    padding: 0.8rem 0;
}

.navbar-brand {
    font-weight: 800;
    letter-spacing: 1px;
    font-size: 1.8rem;
    color: var(--accent) !important;
}

.navbar-brand span {
    color: var(--text-main);
}

.navbar-nav .nav-link {
    color: var(--text-muted);
    font-weight: 500;
    padding: 0.5rem 1.2rem;
    transition: all 0.3s ease;
}

.navbar-nav .nav-link:hover {
    color: var(--text-main);
    transform: translateY(-2px);
}

.navbar-nav .nav-link.active {
    color: var(--accent);
}

.navbar-nav .nav-link.active {
    color: var(--accent);
}

/* Optional: subtle hover underline for active feel */
.navbar-nav .nav-link::after {
    content: '';
    display: block;
    width: 0%;
    height: 2px;
    background: var(--accent);
    transition: width 0.3s;
}

.navbar-nav .nav-link:hover::after {
    width: 100%;
}
</style>
@endpush

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#"><span>SOUND</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('music') }}">Music</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route("video") }}">Videos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route("about") }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route("contact") }}">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
