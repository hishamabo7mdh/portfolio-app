@extends('layout.appLayout')


@section('title', 'home')
@section('nav')
    <nav id="navmenu" class="navmenu">
        <ul>
            <li><a href="{{ route('home') }}" class="active">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="resume.html">Resume</a></li>
            <li><a href="services.html">Services</a></li>
            <li><a href="portfolio.html">Portfolio</a></li>
            <li class="dropdown">
                <span>Logout</span>
                <i class="bi bi-chevron-down toggle-dropdown"></i>
                <ul style="border-radius: 50%;    background-color: var(--background-color);">
                    <li style="min-width: 0px;">
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            class="dropdown-item">
                            Log out
                        </a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>
@endsection

@section('content')
    <section id="hero" class="hero section">
        <div class="container text-center" data-aos="zoom-out" data-aos-delay="100">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2>{{ Auth::user()->name }}</h2>
                    <p>I'm a professional illustrator from San Francisco</p>
                    <a href="about.html" class="btn-get-started">Create protofolio</a>
                    <a href="about.html" class="btn-get-started">view</a>
                </div>
            </div>
        </div>

    </section><!-- /Hero Section -->
@endsection
