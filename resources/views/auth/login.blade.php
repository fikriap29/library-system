<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Login</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

    <div class="container vh-100 d-flex align-items-center justify-content-center">

        <div class="row w-100 justify-content-center">
            <div class="col-xl-8 col-lg-10 col-md-12">

            <div class="card shadow-lg border-0 rounded-lg overflow-hidden">
                <div class="row no-gutters">
                
                <!-- Left image panel -->
                <div class="col-md-6 d-none d-md-block bg-login-image" style="background: url('https://images.pexels.com/photos/1370295/pexels-photo-1370295.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=650&w=940') center center/cover no-repeat;">
                </div>

                <!-- Right form panel -->
                <div class="col-md-6 bg-white p-5 d-flex flex-column justify-content-center">
                    <div class="text-center mb-4">
                        <h1 class="h4 text-primary font-weight-bold">Welcome to Library System!</h1>
                        <p class="text-muted small">Please login to your account</p>
                    </div>

                    @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        @foreach ($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    @endif

                    <form method="POST" action="/login">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="email" class="font-weight-semibold">Email address</label>
                            <input type="email" class="form-control form-control-user" id="email" name="email" placeholder="Enter email address" value="{{ old('email') }}" required autofocus>
                        </div>

                        <div class="form-group mb-4 position-relative">
                            <label for="password" class="font-weight-semibold">Password</label>
                            <input type="password" class="form-control form-control-user pr-5" id="password" name="password" placeholder="Password" required>
                            <span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password" style="position: absolute; top: 38px; right: 15px; cursor: pointer;"></span>
                        </div>

                        <button type="submit" class="btn btn-primary btn-user btn-block font-weight-bold py-2">
                            Login
                        </button>
                    </form>
                </div>

                </div>
            </div>

            </div>
        </div>
        
    </div>


    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.querySelector('.toggle-password');
            const passwordInput = document.querySelector('#password');

            togglePassword.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        });
    </script>
</body>

</html>