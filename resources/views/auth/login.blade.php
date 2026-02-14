<link rel="stylesheet" href="{{ asset('assets/css/layout.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
<link rel="icon" href="favicon.ico" type="image/x-icon">

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">
<div class="loginWrap">
    <div class="row">

        <div class="col-lg-12 col-md-12">
            <div class="loginpage">
                <div class="loginContent">

                    <div class="top">
                        <h6> Login </h6>
                        {{-- <p>New user? <a href="signup.php">Create an acount </a></p> --}}
                    </div>
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="form">
                            <div class="field">
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email') }}" required placeholder="" />
                                <label for="name" class="floating-label">Email address</label>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="field">
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password-field" name="password" required placeholder="">
                                <label class="floating-label">Password</label>
                                <span toggle="#password-field" class="fa fa-eye field-icon toggle-password"></span>

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="btns">
                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Password?') }}
                                    </a>
                                @endif
                                <div class="btn-form">
                                    <button class="btn btn-primary" type="submit">Sign In</button>
                                </div>
                            </div>

                            {{-- <div class="orBorder">
                                    <p>or</p>
                                </div>

                                <div class="socialbtns">
                                    <a href="javascript:;" class="btnSocial"><img src="assets/images/google-icon.svg"
                                            alt=""> Google</a>
                                    <a href="javascript:;" class="btnSocial"><img src="assets/images/fb-icon.svg" alt="">
                                        Facebook</a>
                                </div> --}}

                            <p class="fCon"> Protected by reCAPTCHA and subject to the <a href="javascript:;">Cuboid
                                    Privacy Policy</a> and <a href="javascript:;">Terms of Service.</a></p>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
