<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>APBM - Aplikasi Belajar Mengajar</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('/') }}img/favicon.png">

    <link rel="stylesheet" href="{{ asset('/') }}css/bootstrap.css">
    <link rel="stylesheet" href="{{ asset('/') }}css/meanmenu.css">
    <link rel="stylesheet" href="{{ asset('/') }}css/animate.css">
    <link rel="stylesheet" href="{{ asset('/') }}css/owl-carousel.css">
    <link rel="stylesheet" href="{{ asset('/') }}css/swiper-bundle.css">
    <link rel="stylesheet" href="{{ asset('/') }}css/backtotop.css">
    <link rel="stylesheet" href="{{ asset('/') }}css/magnific-popup.css">
    <link rel="stylesheet" href="{{ asset('/') }}css/nice-select.css">
    <link rel="stylesheet" href="{{ asset('/') }}css/font-awesome-pro.css">
    <link rel="stylesheet" href="{{ asset('/') }}css/spacing.css">
    <link rel="stylesheet" href="{{ asset('/') }}css/style.css">

    <style>
        .row-flex { display: flex; gap: 25px; }
        .row-flex .sign__input-wrapper { flex: 1; }
        .full-width { width: 100%; }
        .sign__wrapper { width: 100%; }
    </style>
</head>

<body>
    <main>
        <section class="signup__area p-relative z-index-1 pt-100 pb-145">
            <div class="container">
                <div class="row">
                    <div class="col-xxl-8 offset-xxl-2 col-xl-8 offset-xl-2">
                        <div class="section__title-wrapper text-center mb-55">
                            <h2 class="section__title">Register Siswa</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xxl-8 offset-xxl-2 col-xl-8 offset-xl-2 col-lg-10 offset-lg-1">
                        <div class="sign__wrapper white-bg" style="padding:40px;">
                            <div class="sign__form">
                                @if ($errors->any())
                                    @foreach ($errors->all() as $error)
                                        <div class="alert alert-danger">{{ $error }}</div>
                                    @endforeach
                                @endif
                                @if (Session::has('notif'))
                                    <div class="alert alert-danger">{{ Session::get('notif')['msg'] }}</div>
                                @endif

                                <form action="{{ url('/register/siswa') }}" method="post">
                                    @csrf

                                    <!-- NISN full width -->
                                    <div class="sign__input-wrapper mb-25 full-width">
                                        <h5>NISN</h5>
                                        <div class="sign__input">
                                            <input type="text" placeholder="NISN" name="nisn">
                                            <i class="fal fa-user"></i>
                                        </div>
                                    </div>

                                    <!-- Nama full width -->
                                    <div class="sign__input-wrapper mb-25 full-width">
                                        <h5>Nama</h5>
                                        <div class="sign__input">
                                            <input type="text" placeholder="Nama" name="nama">
                                            <i class="fal fa-user"></i>
                                        </div>
                                    </div>

                                    <!-- Username + Password sejajar -->
                                    <div class="row-flex mb-25">
                                        <div class="sign__input-wrapper">
                                            <h5>Username</h5>
                                            <div class="sign__input">
                                                <input type="text" placeholder="Username" name="username">
                                                <i class="fal fa-user"></i>
                                            </div>
                                        </div>
                                        <div class="sign__input-wrapper">
                                            <h5>Password</h5>
                                            <div class="sign__input">
                                                <input type="password" placeholder="Password" name="password">
                                                <i class="fal fa-lock"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Kelas + Jurusan sejajar -->
                                    <div class="row-flex mb-25">
                                        <div class="sign__input-wrapper">
                                            <h5>Kelas</h5>
                                            <div class="sign__input">
                                                <input type="text" placeholder="Kelas" name="kelas">
                                                <i class="fal fa-layer-group"></i>
                                            </div>
                                        </div>
                                        <div class="sign__input-wrapper">
                                            <h5>Jurusan</h5>
                                            <div class="sign__input">
                                                <input type="text" placeholder="Jurusan" name="jurusan">
                                                <i class="fal fa-layer-group"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <button class="tp-btn w-100"> <span></span> Sign In</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script src="{{ asset('/') }}js/vendor/jquery.js"></script>
    <script src="{{ asset('/') }}js/vendor/waypoints.js"></script>
    <script src="{{ asset('/') }}js/bootstrap-bundle.js"></script>
    <script src="{{ asset('/') }}js/meanmenu.js"></script>
    <script src="{{ asset('/') }}js/swiper-bundle.js"></script>
    <script src="{{ asset('/') }}js/owl-carousel.js"></script>
    <script src="{{ asset('/') }}js/magnific-popup.js"></script>
    <script src="{{ asset('/') }}js/parallax.js"></script>
    <script src="{{ asset('/') }}js/backtotop.js"></script>
    <script src="{{ asset('/') }}js/nice-select.js"></script>
    <script src="{{ asset('/') }}js/counterup.js"></script>
    <script src="{{ asset('/') }}js/wow.js"></script>
    <script src="{{ asset('/') }}js/isotope-pkgd.js"></script>
    <script src="{{ asset('/') }}js/imagesloaded-pkgd.js"></script>
    <script src="{{ asset('/') }}js/ajax-form.js"></script>
    <script src="{{ asset('/') }}js/main.js"></script>
</body>

</html>
