@extends('layout.appLayout')

@section('title', 'Register')
@section('nav')
    <nav id="navmenu" class="navmenu">
        <ul>
            <li><a href="{{ route('welcome') }}">Welcome</a></li>
            <li><a href="{{ route('login') }}">Login</a></li>
            <li><a href="{{ route('register') }}" class="active">Register</a></li>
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
                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        <div class="container section-title" data-aos="fade-up">
                            <h2>Register</h2>
                        </div>
                        <div class="row gy-3 gy-md-4 overflow-hidden">

                            <div class="col-12">
                                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control custom-border no-radius" name="name" id="name" required>
                            </div>

                            <div class="col-12">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control custom-border no-radius" name="email" id="email" required>
                            </div>

                            <div class="col-12">
                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control custom-border no-radius" name="password" id="password" required>
                            </div>

                            <div class="col-12">
                                <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control custom-border no-radius" name="password_confirmation" id="password_confirmation" required>
                            </div>

                            @if ($errors->any())
                                <div class="error-message alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="col-12">
                                <div class="d-grid position-relative text-center">
                                    <!-- زر التسجيل -->
                                    <button class="btn btn-lg btn-beige" type="submit" id="registerBtn">Register</button>

                                    <!-- زر التحميل -->
                                    <div id="loading" class="text-center mt-3" style="display: none;">
                                        <div class="spinner-border spinner-border-sm text-primary me-1"></div>
                                        Creating account...
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-12">
                                <hr class="mt-5 mb-4 border-secondary-subtle">
                                <div class="d-flex gap-2 gap-md-4 flex-column flex-md-row justify-content-md-center">
                                    <a href="{{ route('login') }}" class="text-decoration-none txt-beige">Already have an account?</a>
                                </div>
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
        const registerBtn = document.getElementById("registerBtn");
        const loading = document.getElementById("loading");

        form.addEventListener("submit", function() {
            registerBtn.style.display = "none";
            loading.style.display = "block";
        });
    });
</script>
@endsection