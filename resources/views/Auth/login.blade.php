<!DOCTYPE html>
<html dir="ltr">
<head>
    @include('layout.head')
</head>
<body>
    
    <div class="main-wrapper">
        <div class="preloader">
            <div class="lds-ripple">
                <div class="lds-pos"></div>
                <div class="lds-pos"></div>
            </div>
        </div>

        <div class="auth-wrapper d-flex justify-content-center align-items-center bg-dark min-vh-100">
            
            <div class="auth-box bg-dark border-top border-secondary p-3 p-md-4 col-11 col-sm-8 col-md-6 col-lg-4">

                <div id="loginform">
                    <div class="text-center p-t-20 p-b-20">
                        <span class="db"><img src="{{ asset('public/images/UTS Banner New Heights LOGO.png') }}" alt="logo" class="img-fluid" 
                        style="max-height: 80px;" /></span>
                    </div>

                    <form class="form-horizontal m-t-20" action="" method="POST" id="loginUser">
                        @csrf
                        <div class="row p-b-30">
                            <div class="col-12">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-success text-white" id="basic-addon1"><i class="ti-user"></i></span>
                                    </div>
                                    <input type="text" name="email" class="form-control form-control-lg" placeholder="email" required>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-warning text-white" id="basic-addon2"><i class="ti-pencil"></i></span>
                                    </div>
                                    <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required>
                                </div>
                            </div>
                        </div>

                        <div class="row border-top border-secondary">
                            <div class="col-12">
                                <div class="form-group">
                                    <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 mt-4">
                                        <a href="{{ url('/') }}/register" class="btn btn-info w-100 w-sm-auto text-white">
                                            <i class="fa fa-lock me-1"></i> Register
                                        </a>
                                    
                                        <button class="btn btn-success w-100 w-sm-auto" type="submit">
                                            Login
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div id="recoverform">
                    <div class="text-center">
                        <span class="text-white">Enter your e-mail address below and we will send you instructions to recover your password.</span>
                    </div>
                    <div class="row m-t-20">
                        <form class="col-12" action="" method="POST">
                            @csrf
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-danger text-white" id="basic-addon1"><i class="ti-email"></i></span>
                                </div>
                                <input type="email" name="email" class="form-control form-control-lg" placeholder="Email Address" required>
                            </div>
                            <div class="row m-t-20 p-t-20 border-top border-secondary">
                                <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 mt-3">
                                    <a class="btn btn-success w-100 w-sm-auto" href="#" id="to-login">
                                        Back To Login
                                    </a>
                                
                                    <button class="btn btn-info w-100 w-sm-auto" type="submit">
                                        Recover
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <footer>
        @include('layout.footer')
        
    </footer>
</body>
</html>
