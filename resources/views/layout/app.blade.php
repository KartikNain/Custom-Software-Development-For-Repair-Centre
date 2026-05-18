<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    @include('layout.head')
</head>

<body><div id="loader" style="display:none; position: fixed; top:0; left:0; width:100%; height:100%; 
        background: rgba(0,0,0,0.5); z-index:9999; text-align:center; padding-top:20%;">
        <div style="display:inline-block; background:#fff; padding:20px; border-radius:10px;">
            Loading...
        </div>
    </div>
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>
    <div id="main-wrapper">
        <header class="topbar" data-navbarbg="skin5">
            @include('layout.header')
        </header>
        <aside class="left-sidebar" data-sidebarbg="skin5">
            @include('layout.sidebar')
        </aside>
        <div class="page-wrapper">
             <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-12 d-flex no-block align-items-center">
                        <div class="d-flex col-lg-12">
                            <div class="col-lg-6">
                            <h4 class="page-title"></h4>
                            </div>
                            <div class="col-lg-6 text-end">
                           <h5>
                            Welcome 
                            <span class="text-info">
                                {{ trim(optional(Auth::user())->name) !== '' ? optional(Auth::user())->name : 'User' }}
                            </span>
                        </h5>

                            </div>
                        </div>
                        <div class="ml-auto text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <!--<li class="breadcrumb-item"><a href="#">Home</a></li>-->
                                    <!--<li class="breadcrumb-item active" aria-current="page">Library</li>-->
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                @yield('content')
                {{-- Direct load on page reload --}}
                
            </div>
            <footer class="footer text-center">
                @include('layout.footer')
            </footer>
        </div>
</div>
</body>
</html>