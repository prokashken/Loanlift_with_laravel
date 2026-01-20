<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- SEO Meta Tags -->
    <!-- Meta Tags for NexEra Capital Group -->
    <meta name="title" content="NexEra Capital Group | Business Funding Solutions & Loans">
    <meta name="description" content="Fast & flexible business funding solutions! Get SBA loans, term loans, business cash advance, equipment financing, credit line and more tailored to your needs.">
    <meta name="keywords" content="business funding, SBA loans, term loans, lines of credit, equipment financing, commercial real estate loans, invoice factoring, business cash advance, asset-based loans, credit card processing">
    <meta name="author" content="John Dydyn">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="NexEra Capital Group | Business Funding Solutions & Loans">
    <meta property="og:description" content="Secure funding for your business with SBA loans, equipment financing, invoice factoring & more. Grow with NexEra Capital Group LLC!">
    <meta property="og:url" content="https://nexeracapitalgroup.com">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://nexeracapitalgroup.com/site/images/preview.png">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="NexEra Capital Group | Business Funding Solutions & Loans">
    <meta name="twitter:description" content="Business funding made simple—explore SBA loans, term loans, and credit lines to power your success!">
    <meta name="twitter:image" content="https://nexeracapitalgroup.com/site/images/preview.png">
    

    <!-- Title (Comes After Meta) -->
    <title>NexEra Capital Group | Business Funding & Loan Solutions</title>
    <link rel="shortcut icon" href="{{url('site/images/favicon.png')}}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    {{-- font awsesome --}}
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" /> --}}
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Wix+Madefor+Display:wght@400..800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{url('site/vendors/bootstrap/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{url('site/vendors/slick/slick.css')}}">
    <link rel="stylesheet" href="{{url('site/vendors/animation/animate.min.css')}}">
    <link rel="stylesheet" href="{{url('site/vendors/font-awesome/css/all.min.css')}}">
    <link rel="stylesheet" href="{{url('site/vendors/icon/font/flaticon_loan.css')}}">
    <link rel="stylesheet" href="{{url('site/vendors/nouislider/css/nouislider.min.css')}}">
    <link rel="stylesheet" href="{{url('site/vendors/nouislider/css/nouislider.pips.css')}}">
    <link rel="stylesheet" href="{{url('site/vendors/youtube-popup/youtube-popup.css')}}">
    <link rel="stylesheet" href="{{url('site/css/style.css')}}">
    <link rel="stylesheet" href="{{url('site/css/responsive.css')}}">
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-HF1X9K47VG"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-HF1X9K47VG');
    </script>
</head>
<body class="custom-cursor">
    <div class="custom-cursor-one">
        <div class="custom-cursor-inner"></div>
    </div>
<!--     <div class="preloader">
        <div class="loading-container">
            <div class="loading-text">
                <span>L</span>
                <span>O</span>
                <span>A</span>
                <span>N</span>
                <span>L</span>
                <span>I</span>
                <span>F</span>
                <span>T</span>
            </div>
        </div>
    </div> -->
    <!-- header start -->
    @include('site.layouts.header')
    <!-- header end -->
    @if($dashboard_data != null && $dashboard_data->banner_sec == 1)
        <!-- banner one start -->
        @include('site.components.banner')
        <!-- banner one end -->
    @endif
    @yield('content')
    <!-- footer one start -->
    @include('site.layouts.footer')
    <!-- footer one end -->
    <!-- serach popup start -->
    <div class="search-popup">
        <button class="close-search "></button>
        <form method="post" action="blog.html">
            <div class="form-group">
                <input type="search" name="search" placeholder="Search Here" required="">
                <button type="submit"><i class="flaticon-search"></i></button>
            </div>
        </form>
    </div>
    <!-- serach popup end -->
    @include('site.layouts.mobile_nav')
    <a href="#" data-target="html" class="scroll-to-target scroll-to-top">
        <span class="scroll-to-top-text">back top</span>
        <span class="scroll-to-top-wrapper"><span class="scroll-to-top-inner"></span></span>
    </a>
    <script src="{{url('site/vendors/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{url('site/vendors/jquery/jquery-3.7.1.min.js')}}"></script>
    <script src="{{url('site/vendors/slick/slick.min.js')}}"></script>
    <script src="{{url('site/vendors/wow/wow.js')}}"></script>
    <script src="{{url('site/vendors/nouislider/js/nouislider.min.js')}}"></script>
    <script src="{{url('site/vendors/nouislider/js/wNumb.min.js')}}"></script>
    <script src="{{url('site/vendors/youtube-popup/youtube-popup.jquery.js')}}"></script>
    <script src="{{url('site/js/custom.js')}}"></script>
    @stack('script')
</body>
</html>