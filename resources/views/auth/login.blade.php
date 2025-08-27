<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LOG IN</title>

    <!-- Font Icon -->
    <link rel="stylesheet" href="{{ asset ('template-login-register/fonts/material-icon/css/material-design-iconic-font.min.css') }}">

    {{-- link bootstrap --}}
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    
    <!-- Main css -->
    <link rel="stylesheet" href="{{ asset('template-login-register/css/style.css') }}">
</head>

<body>

    <div class="main">
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif   

        <!-- Sing in  Form -->
        <section class="sign-in">
            <div class="container">
                <div class="signin-content">
                    <div class="signin-image">
                        <figure><img src="{{ asset('template-login-register/images/signin-image.jpg') }}" alt="sing up image"></figure>
                    </div>
                       
                        @if (session('just_registered'))
                            <script>
                                alert("Berhasil register, silakan masuk menggunakan akun Anda");
                                window.location.href = "{{ route('login') }}";
                            </script>
                        @endif

                    <div class="signin-form">
                        <h2 class="form-title">LOG IN</h2>
                        <form method="POST" action="{{ route('login') }}" class="register-form" id="login-form">
                            @csrf
                            <div class="form-group">
                                <label for="email"><i class="zmdi zmdi-account material-icons-name"></i></label>
                                <input type="email" name="email" id="email" placeholder="Alamat Email" />
                            </div>
                            <div class="form-group" style="display: flex; align-items: center; position: relative;">
                                <label for="password"><i class="zmdi zmdi-lock"></i></label>
                                <input type="password" name="password" id="password" placeholder="Password" style="flex: 1; padding-right: 30px;" />
                                <i class="zmdi zmdi-eye" id="togglePassword" style="cursor: pointer; position: absolute; right: 10px;"></i>
                            </div>
                            <div class="form-group form-button">
                                <input type="submit" name="signin" id="signin" class="form-submit" value="Log in" />
                            </div>
                            
                        </form>
                        <div class="">
                            <p>Belum punya akun?</p>
                            <a href="/register">Register</a>
                        </div>

                    </div>
                </div>
            </div>
        </section>
                             

    </div>

    <!-- JS -->
    <script src="{{ asset('template-login-register/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('template-login-register/js/main.js') }}"></script>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            let passwordInput = document.getElementById('password');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                this.classList.remove('zmdi-eye');
                this.classList.add('zmdi-eye-off');
            } else {
                passwordInput.type = 'password';
                this.classList.remove('zmdi-eye-off');
                this.classList.add('zmdi-eye');
            }
        });
    </script>
</body>
</html>