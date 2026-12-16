@extends('layouts.app')



@include('layouts.navbar')



@section('content')
    @if (session('signup_success'))
        <div class="signup-celebration" data-signup-celebration>
            <div class="celebration-decorations" data-celebration-decorations aria-hidden="true"></div>
            <section class="celebration-message" data-celebration-message role="status" aria-live="polite">
                <button class="celebration-sound" type="button" data-celebration-sound>♫ Play celebration sound</button>
            </section>
        </div>
    @endif

    <div class="container xl:col-10 2xl:col-8 px-4 py-2" style="margin-top:2rem;">
        <div class="row align-items-center lg:g-5 py-5">

            <div class="lg:col-6 text-center lg:text-start">

                <h1 class="fs-6xl fw-bold lh-1 fg-emphasis-inverse mb-3" style="color:goldenrod">Feel, <span style="color:rgb(15, 77, 170)">Create</span> !</h1>
                <p class="lg:col-10 fs-xl" style="color:gray">Join millions, see whats happening around you in gallery showroom</p>

            </div>

            <div class="md:col-10 mx-auto lg:col-5">
                <section class="auth-card" aria-label="Log in to your account">
                    <div class="auth-panel p-4 md:p-5">

                        <form method="post" action="{{ route('login') }}">
                            @csrf

                            @error('email')
                                <div style="margin-bottom:.5rem;color:red;">
                                    <i class="bi bi-exclamation-circle"></i>&nbsp
                                    <small>{{ $message }}</small>
                                </div>
                            @enderror
                            <div class="form-floating mb-5">
                                <input class="form-control" id="login-email" name="email" type="email" placeholder=" " autocomplete="email" value="{{ old('email') }}" required>
                                <label for="login-email">Email</label>
                            </div>




                            @error('password')
                                <div style="margin-bottom:.5rem;color:red;">
                                    <i class="bi bi-exclamation-circle"></i>&nbsp
                                    <small>{{ $message }}</small>
                                </div>
                            @enderror
                            <div class="form-floating mb-5">
                                <input class="form-control" id="login-password" name="password" type="password" placeholder=" " autocomplete="current-password" required>
                                <label for="login-password">Password</label>
                            </div>


                            <div class="form-check mb-5 ms-2">
                                <input class="form-check-input" id="show-login-password" type="checkbox" data-show-password="login-password">&nbsp;
                                <label class="form-check-label" for="show-login-password">Show password</label>
                            </div>


                            <button class="click w-100 fw-semibold" type="submit">Log in</button>
                            <p class="text-center mt-5 mb-0">New to the Fotobook? <a href="{{ route('home') }}">Create an account?</a></p>

                        </form>
                    </div>
                </section>

            </div>

        </div>
    </div>


    <script>
        document.querySelectorAll('[data-show-password]').forEach((checkbox) => {
            checkbox.addEventListener('change', () => {
                checkbox.dataset.showPassword.split(',').forEach((id) => {
                    const passwordInput = document.getElementById(id);
                    if (passwordInput) passwordInput.type = checkbox.checked ? 'text' : 'password';
                });
            });
        });

    </script>
@endsection
