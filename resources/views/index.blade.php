@extends('layouts.app')



@include('layouts.navbar')



@section('content')
    <style>
        html,
        body {
            overflow-x: hidden;
            overflow-y: auto;
        }
    </style>

    <div class="container xl:col-10 2xl:col-8 px-4 py-2" style="margin-top:2rem;">
        <div class="row align-items-center lg:g-5 py-5">

            <div class="lg:col-6 text-center lg:text-start">

                <h1 class="fs-6xl fw-bold lh-1 fg-emphasis-inverse mb-3" style="color:goldenrod">Feel, <span style="color:rgb(15, 77, 170)">Create</span> !</h1>
                <p class="lg:col-10 fs-xl" style="color:gray">Join millions, see whats happening around you in gallery showroom</p>

            </div>

            <div class="md:col-10 mx-auto lg:col-5">
                <section class="auth-card" aria-label="Create an account">
                    <div class="auth-panel p-4 md:p-5">

                        <form method="post" action="{{ route('signup') }}" data-page-transition="Creating your Fotobook account…" data-page-transition-caption="Preparing your profile">
                            @csrf


                            @error('full_name')
                                <div style="margin-bottom:.5rem;color:red;">
                                    <i class="bi bi-exclamation-circle"></i>&nbsp
                                    <small>{{ $message }}</small>
                                </div>
                            @enderror
                            <div class="form-floating mb-5">
                                <input class="form-control" id="signup-name" name="full_name" type="text" placeholder=" " autocomplete="name" value="{{ old('full_name') }}" required>
                                <label for="signup-name">Full name</label>
                            </div>


                            @error('username')
                                <div style="margin-bottom:.5rem;color:red;">
                                    <i class="bi bi-exclamation-circle"></i>&nbsp
                                    <small>{{ $message }}</small>
                                </div>
                            @enderror
                            <div class="form-floating mb-5">
                                <input class="form-control" id="signup-username" name="username" type="text" placeholder=" " autocomplete="username" value="{{ old('username') }}" required>
                                <label for="signup-username">Username</label>
                            </div>


                            @error('email')
                                <div style="margin-bottom:.5rem;color:red;">
                                    <i class="bi bi-exclamation-circle"></i>&nbsp
                                    <small>{{ $message }}</small>
                                </div>
                            @enderror
                            <div class="form-floating mb-5">
                                <input class="form-control" id="signup-email" name="email" type="email" placeholder=" " autocomplete="email" value="{{ old('email') }}" required>
                                <label for="signup-email">Email</label>
                            </div>



                            @error('password')
                                <div style="margin-bottom:.5rem;color:red;">
                                    <i class="bi bi-exclamation-circle"></i>&nbsp
                                    <small>{{ $message }}</small>
                                </div>
                            @enderror
                            <div class="form-floating mb-5">
                                <input class="form-control" id="signup-password" name="password" type="password" placeholder=" " autocomplete="new-password" required>
                                <label for="signup-password">Password</label>
                            </div>


                            @error('password_confirmation')
                                <div style="margin-bottom:.5rem;color:red;">
                                    <i class="bi bi-exclamation-circle"></i>&nbsp
                                    <small>{{ $message }}</small>
                                </div>
                            @enderror
                            <div class="form-floating mb-5">
                                <input class="form-control" id="signup-password-confirmation" name="password_confirmation" type="password" placeholder=" " autocomplete="new-password" required>
                                <label for="signup-password-confirmation">Confirm password</label>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" id="show-signup-password" type="checkbox" data-show-password="signup-password,signup-password-confirmation">
                                <label class="form-check-label" for="show-signup-password">Show passwords</label>
                            </div>

                            <button class="click w-100 fw-semibold mt-5" type="submit">Create account</button>
                            <small class="auth-terms my-4 mx-auto d-flex" style="width:65%;color:grey;">By joining, you agree to the terms of use.</small>
                            <p class="text-center mb-0">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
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
