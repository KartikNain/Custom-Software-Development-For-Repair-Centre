<!DOCTYPE html>
<html dir="ltr">

<head>
   @include('layout.head')
</head>

<body>
    <div class="main-wrapper">
        <!-- ============================================================== -->
        <!-- Preloader - style you can find in spinners.css -->
        <!-- ============================================================== -->
        <div class="preloader">
            <div class="lds-ripple">
                <div class="lds-pos"></div>
                <div class="lds-pos"></div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- Preloader - style you can find in spinners.css -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Login box.scss -->
        <!-- ============================================================== -->
        <div class="auth-wrapper d-flex justify-content-center align-items-center bg-dark min-vh-100">
            <div class="auth-box bg-dark border-top border-secondary p-3 p-md-4 col-11 col-sm-8 col-md-6 col-lg-4">
                <div>
                    <div class="text-center p-t-20 p-b-20">
                        <span class="db"><img src="public/images/UTS Banner New Heights LOGO.png" alt="logo" class="img-fluid" 
                        style="max-height: 80px;"/></span>
                    </div>
                    <!-- Form -->
                    <form id="register" class="form-horizontal m-t-20" action="">
                        @csrf
                        <div class="row p-b-30">
                            <div class="col-12">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-success text-white" id="basic-addon1"><i class="ti-user"></i></span>
                                    </div>
                                    <input type="text" class="form-control form-control-lg" name="username" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1" required>
                                </div>
                                <!-- email -->
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-danger text-white" id="basic-addon1"><i class="ti-email"></i></span>
                                    </div>
                                    <input type="email" class="form-control form-control-lg" name="email" placeholder="Email Address" aria-label="email" aria-describedby="basic-addon1" required>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-warning text-white" id="basic-addon2"><i class="ti-pencil"></i></span>
                                    </div>
                                    <input type="password" class="form-control form-control-lg" name="password" placeholder="Password" required>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-info text-white" id="basic-addon2"><i class="ti-pencil"></i></span>
                                    </div>
                                    <input type="password" class="form-control form-control-lg" name="ConfirmPassword" placeholder="Confirm Password" required>
                                </div>
                            </div>
                        </div>
                        <div class="row border-top border-secondary">
                            <div class="col-12">
                                <div class="form-group">
                                    <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                                        <button class="btn btn-info w-100 w-sm-50" type="submit">
                                            Sign Up
                                        </button>
                                    
                                        <a href="{{ url('/') }}" class="btn btn-success w-100 w-sm-50 text-white text-center">
                                            Login
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- All Required js -->
    <footer>
        @include('layout.footer')

    </footer>
</body>

</html>