@extends('layout.appLayout')

@section('title', 'welcome')
@section('nav')
    <nav id="navmenu" class="navmenu">
        <ul>
            <li><a href="{{ route('welcome') }}"class="active">Welcome</a></li>
            <li><a href="{{ route('login') }}">login</a></li>
            <li><a href="{{ route('register') }}">register</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>
@endsection

@section('content')
    <section id="hero" class="hero section">
        <div class="container text-center" data-aos="zoom-out" data-aos-delay="100">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2>Welcome to our website</h2>
                    <p>Log in or create a new account to get started.</p>
                    <a href="{{ route('login') }}" class="btn-get-started">Login</a>
                    <a href="{{ route('register') }}" class="btn-get-started">Register</a>
                </div>
            </div>
        </div>

    </section><!-- /Hero Section -->
@endsection
