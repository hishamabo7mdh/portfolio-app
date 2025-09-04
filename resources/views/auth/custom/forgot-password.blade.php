@extends('layout.appLayout')

@section('title', 'Forgot Password')

@section('nav')
    <nav id="navmenu" class="navmenu">
        <ul>
            <li><a href="{{ route('welcome') }}">Welcome</a></li>
            <li><a href="{{ route('login') }}">Login</a></li>
            <li><a href="{{ route('register') }}">Register</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>
@endsection

@section('head')
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
@endsection

@section('content')
<section id="contact" class="contact section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row justify-content-md-center">
            <div class="col-12 col-md-11 col-lg-8 col-xl-7 col-xxl-6">
                <div class="bg-white p-4 p-md-5 rounded shadow-sm">
                    <form action="{{ route('password.email') }}" method="POST">
                        @csrf
                        <div class="container section-title" data-aos="fade-up">
                            <h2>Forgot Password</h2>
                            <p>Enter your email address below, and we'll send you a link to reset your password.</p>
                        </div>

                        <div class="row gy-3 gy-md-4 overflow-hidden">
                            <div class="col-12">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16">
                                            <path
                                                d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z" />
                                        </svg>
                                    </span>
                                    <input type="email" class="form-control custom-border no-radius" name="email" id="email" required>
                                </div>
                            </div>

                            @if(session('status'))
                                <div class="col-12">
                                    <div class="alert alert-success" role="alert">
                                        {{ session('status') }}
                                    </div>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="col-12">
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif

                            <div class="col-12">
                                <div class="d-grid position-relative text-center">
                                    <button class="btn btn-lg btn-beige" type="submit" id="submitBtn">Send Password Reset Link</button>
                                    <div id="loading" class="text-center mt-3" style="display: none;">
                                        <div class="spinner-border spinner-border-sm text-primary me-1"></div>
                                        Sending...
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <a href="{{ route('login') }}" class="text-decoration-none txt-beige">Back to Login</a>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const form = document.querySelector("form");
    const submitBtn = document.getElementById("submitBtn");
    const loading = document.getElementById("loading");

    form.addEventListener("submit", function() {
        submitBtn.style.display = "none";
        loading.style.display = "block";
    });
});
</script>
@endsection