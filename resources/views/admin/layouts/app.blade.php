<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <title>{{ config('app.name', 'Loanlift') }}</title>

            {{-- Bootstrap --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- plugins:css -->
        <link rel="stylesheet" href="{{url('admin/vendors/feather/feather.css')}}" />
        <link rel="stylesheet" href="{{url('admin/vendors/ti-icons/css/themify-icons.css')}}" />
        <link rel="stylesheet" href="{{url('admin/vendors/css/vendor.bundle.base.css')}}" />
        <!-- endinject -->
        <!-- Plugin css for this page -->
        <link rel="stylesheet" href="{{url('admin/vendors/datatables.net-bs4/dataTables.bootstrap4.css')}}" />
        {{--
        <link rel="stylesheet" href="{{url('admin/vendors/ti-icons/css/themify-icons.css')}}" />
        --}}
        <link rel="stylesheet" type="text/css" href="{{url('admin/js/select.dataTables.min.css')}}" />
        <!-- End plugin css for this page -->
        <!-- inject:css -->
        <link rel="stylesheet" href="{{url('admin/css/vertical-layout-light/style.css')}}" />
        <!-- endinject -->

        <!-- Plugin css for this page -->
        <link rel="stylesheet" href="{{url('admin/vendors/select2/select2.min.css')}}">
        <link rel="stylesheet" href="{{url('admin/vendors/select2-bootstrap-theme/select2-bootstrap.min.css')}}">
        <!-- End plugin css for this page -->


        <link rel="shortcut icon" href="{{asset('admin/images/favicon.png')}}" />
        <style>
          .form-check .form-check-label input[type="radio"] {
              position: static !important;
              opacity: 1 !important;
              margin-right: 5px;
          }

            .sidebar .nav .nav-item .nav-link.active {
              background-color: #4b49ac; /* or any color */
              color: white;
            }

            /* Sidebar menu styles */
            .sidebar .nav-item {
              position: relative;
            }

            /* Submenu container (hidden by default) */
            .sidebar .nav-item .collapse {
              display: none; /* Hide submenu initially */
            }

            /* Style the submenu links */
            .sidebar .nav-item .collapse .nav-link {
              padding: 8px 20px; /* Padding for each submenu item */
              color: #6c757d; /* Submenu text color */
              font-size: 14px;
              transition: background-color 0.3s ease;
              display: flex; /* Flexbox to align content */
              align-items: center; /* Center items vertically */
              position: relative; /* For positioning the bullet */
            }

            /* Bullet before each submenu link */
            .sidebar .nav.flex-column.sub-men .nav-link::before {
              content: '\2022'; /* Bullet point */
              font-size: 18px;
              color: #007bff;
              margin-right: 12px;
            }

            /* Hover effect on submenu items */
            .sidebar .nav-item .collapse .nav-link:hover {
              background-color: #f8f9fa; /* Light hover effect */
              color: #007bff; /* Blue color for active hover state */
            }

            /* Active state for submenu items */
            .sidebar .nav-item .collapse .nav-link.active {
              background-color: #007bff; /* Blue background when active */
              color: #fff; /* White text for active link */
            }

            /* Show submenu when the parent is clicked (manually toggled by JavaScript) */
            .sidebar .nav-item .collapse.show {
              display: block; /* Show submenu */
              transition: all 0.3s ease; /* Smooth expand effect */
            }

            /* Add a subtle border between submenu items */
            .sidebar .nav-item .collapse .nav-item {
              border-bottom: 1px solid #e9ecef; /* Add border between items */
            }

            /* Arrow indicator for submenu */
            .sidebar .nav-item .menu-arrow {
              position: absolute;
              right: 15px;
              top: 50%;
              transform: translateY(-50%);
              font-size: 12px;
              color: #007bff;
            }

            /* Styling for the active top-level link (e.g. "Home Page") */
            .sidebar .nav-item > .nav-link.active {
              background-color: #007bff;
              color: #fff;
            }

            .sidebar .nav-item > .nav-link {
              padding-left: 25px; /* Indentation for top-level items */
            }

            /* Styles for when the submenu is expanded */
            .sidebar .nav-item > .nav-link .menu-arrow {
              transform: translateY(-50%) rotate(90deg); /* Rotate arrow when submenu is expanded */
            }

        </style>


        @stack('css')
    </head>
    <body>
        <div class="container-scroller">
            <!-- partial:partials/_navbar.html -->
            @include('admin.layouts.header')
            <!-- partial -->
            <div class="container-fluid page-body-wrapper">
                <!-- partial:partials/_settings-panel.html -->
                @include('admin.layouts.sidebar')
                <!-- partial -->
                <div class="main-panel">
                    <div class="content-wrapper">
                        <a class="btn btn-primary" href="{{ url()->previous() }}" style="text-decoration: none;margin-bottom: 1rem;">Back</a>
                        <div class="row">
                            <div class="col-12 grid-margin">
                                <div class="card">
                                    <div class="card-body">
                                        @yield('content')
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- content-wrapper ends -->
                    <!-- partial:partials/_footer.html -->
                    @include('admin.layouts.footer')
                    <!-- partial -->
                </div>
                <!-- main-panel ends -->
            </div>
            <!-- page-body-wrapper ends -->
        </div>
        <!-- container-scroller -->

        <script src="{{url('admin/vendors/js/vendor.bundle.base.js')}}"></script>
        <!-- endinject -->
        <!-- Plugin js for this page -->
        <script src="{{url('admin/vendors/chart.js/Chart.min.js')}}"></script>
        <script src="{{url('admin/vendors/datatables.net/jquery.dataTables.js')}}"></script>
        <script src="{{url('admin/vendors/datatables.net-bs4/dataTables.bootstrap4.js')}}"></script>
        <script src="{{url('admin/js/dataTables.select.min.js')}}"></script>

        <!-- End plugin js for this page -->
        <!-- inject:js -->
        <script src="{{url('admin/js/off-canvas.js')}}"></script>
        <script src="{{url('admin/js/hoverable-collapse.js')}}"></script>
        <script src="{{url('admin/js/template.js')}}"></script>
        <script src="{{url('admin/js/settings.js')}}"></script>
        <script src="{{url('admin/js/todolist.js')}}"></script>
        <!-- endinject -->
        <!-- Custom js for this page-->
        <script src="{{url('admin/js/dashboard.js')}}"></script>
        <script src="{{url('admin/js/Chart.roundedBarCharts.js')}}"></script>
        <!-- End custom js for this page-->

        <!-- Plugin js for this page -->
        <script src="{{url('admin/vendors/typeahead.js/typeahead.bundle.min.js')}}"></script>
        <script src="{{url('admin/vendors/select2/select2.min.js')}}"></script>
        <!-- End plugin js for this page -->

        <!-- Custom js for this page-->
        <script src="{{url('admin/js/file-upload.js')}}"></script>
        <script src="{{url('admin/js/typeahead.js')}}"></script>
        <script src="{{url('admin/js/select2.js')}}"></script>
        <!-- Bootstrap 5 JavaScript -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- for not to active homepagae sublinks -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const toggles = document.querySelectorAll(".toggle-submenu");

    toggles.forEach(function (toggle) {
      toggle.addEventListener("click", function () {
        const targetId = this.getAttribute("data-target");
        const target = document.getElementById(targetId);

        if (target) {
          target.classList.toggle("show");
        }
      });
    });

    // Automatically expand the "Home Page" submenu if on specific routes
    const currentPath = window.location.pathname;

    const homePagePaths = [
      '/headers/create',
      '/banners/create',
      '/services/create',
      '/features/create',
      '/chooses/create',
      '/partners/create',
      '/processes/create',
      '/studies/create',
      '/teams/create',
      '/testimonials/create',
      '/blogs/create',
      '/ctas/create'
    ];

    if (homePagePaths.includes(currentPath)) {
      const homeSubmenu = document.getElementById("ui-basic");
      if (homeSubmenu) {
        homeSubmenu.classList.add("show");
      }
    }
  });
</script>

        @stack('script')
    </body>
</html>
