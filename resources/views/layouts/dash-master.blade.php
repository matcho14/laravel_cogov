<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Orbiter is a bootstrap minimal & clean admin template">
    <meta name="keywords" content="admin, admin panel, admin template, admin dashboard, responsive, bootstrap 4, ui kits, ecommerce, web app, crm, cms, html, sass support, scss">
    <meta name="author" content="Themesbox">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Orbiter - Bootstrap Minimal & Clean Admin Template</title>
    <!-- Fevicon -->

    <link rel="shortcut icon" href="{{ asset('dashboard/images/favicon.ico') }}">
    <!-- Start css -->
    <!-- Switchery css -->
    <link href="{{ asset('dashboard/plugins/switchery/switchery.min.css') }}" rel="stylesheet">
    <!-- apex css -->
    <link href="{{ asset('dashboard/plugins/apexcharts/apexcharts.css') }}" rel="stylesheet">
    <!-- Slick css -->
    <link href="{{ asset('dashboard/plugins/slick/slick.css') }}" rel="stylesheet">
    <link href="{{ asset('dashboard/plugins/slick/slick-theme.css') }}" rel="stylesheet">
    <link href="{{ asset('dashboard/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('dashboard/css/icons.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('dashboard/css/flag-icon.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('dashboard/css/style.css') }}" rel="stylesheet" type="text/css">
    <!-- End css -->
</head>
<body class="horizontal-layout">

       <!-- Start Infobar Setting Sidebar -->
       <div id="infobar-settings-sidebar" class="infobar-settings-sidebar">
        <div class="infobar-settings-sidebar-head d-flex w-100 justify-content-between">
            <h4>Settings</h4><a href="javascript:void(0)" id="infobar-settings-close" class="infobar-settings-close"><img src="{{ asset('dashboard/assets/images/svg-icon/close.svg') }}" class="img-fluid menu-hamburger-close" alt="close"></a>
        </div>
        <div class="infobar-settings-sidebar-body">
            <div class="custom-mode-setting">
                <div class="row align-items-center pb-3">
                    <div class="col-8"><h6 class="mb-0">Payment Reminders</h6></div>
                    <div class="col-4 text-left"><input type="checkbox" class="js-switch-setting-first" checked /></div>
                </div>
                <div class="row align-items-center pb-3">
                    <div class="col-8"><h6 class="mb-0">Stock Updates</h6></div>
                    <div class="col-4 text-left"><input type="checkbox" class="js-switch-setting-second" checked /></div>
                </div>
                <div class="row align-items-center pb-3">
                    <div class="col-8"><h6 class="mb-0">Open for New Products</h6></div>
                    <div class="col-4 text-left"><input type="checkbox" class="js-switch-setting-third" /></div>
                </div>
                <div class="row align-items-center pb-3">
                    <div class="col-8"><h6 class="mb-0">Enable SMS</h6></div>
                    <div class="col-4 text-left"><input type="checkbox" class="js-switch-setting-fourth" checked /></div>
                </div>
                <div class="row align-items-center pb-3">
                    <div class="col-8"><h6 class="mb-0">Newsletter Subscription</h6></div>
                    <div class="col-4 text-left"><input type="checkbox" class="js-switch-setting-fifth" checked /></div>
                </div>
                <div class="row align-items-center pb-3">
                    <div class="col-8"><h6 class="mb-0">Show Map</h6></div>
                    <div class="col-4 text-left"><input type="checkbox" class="js-switch-setting-sixth" /></div>
                </div>
                <div class="row align-items-center pb-3">
                    <div class="col-8"><h6 class="mb-0">e-Statement</h6></div>
                    <div class="col-4 text-left"><input type="checkbox" class="js-switch-setting-seventh" checked /></div>
                </div>
                <div class="row align-items-center">
                    <div class="col-8"><h6 class="mb-0">Monthly Report</h6></div>
                    <div class="col-4 text-left"><input type="checkbox" class="js-switch-setting-eightth" checked /></div>
                </div>
            </div>
        </div>
    </div>
    <div class="infobar-settings-sidebar-overlay"></div>
    <!-- End Infobar Setting Sidebar -->
    <!-- Start Containerbar -->
    <div class="leftbar">
        <!-- Start Sidebar -->
        <div class="sidebar">
            <!-- Start Logobar -->
            <div class="logobar">
                <a href="index.html" class="logo logo-large"><img src="{{asset('dashboard/images/logo.png')}}" class="img-fluid" alt="logo"></a>
                <a href="index.html" class="logo logo-small"><img src="{{asset('dashboardimages/logo.png')}}" class="img-fluid" alt="logo"></a>
            </div>
            <!-- End Logobar -->
            <!-- Start Navigationbar -->
            <div class="navigationbar">
                <ul class="vertical-menu">
                    <li>
                        <a href="{{route('dashboard.slider.index')}}">

                          <img src="{{ asset('dashboard/images/svg-icon/dashboard.svg') }}" class="img-fluid" alt="dashboard"><span>الصفحة الرئيسية slider</span><i class="feather icon-chevron-right"></i>
                        </a>

                    </li>
                    <li>

                        <a href="{{route('dashboard.quick_links.index')}}">
                          <img src="{{ asset('dashboard/images/svg-icon/dashboard.svg') }}" class="img-fluid" alt="dashboard"><span> الصفحة الرئيسية links</span><i class="feather icon-chevron-right"></i>
                        </a>

                    </li>
                    <li>
                        <a href="{{route('dashboard.LeadershipNews.index')}}">
                          <img src="{{ asset('dashboard/images/svg-icon/dashboard.svg') }}" class="img-fluid" alt="dashboard"><span> الرئيسية leader ship</span><i class="feather icon-chevron-right"></i>
                        </a>

                    </li>
                    <li>
                        <a href="{{route('dashboard.ourservices.index')}}">
                          <img src="{{ asset('dashboard/images/svg-icon/dashboard.svg') }}" class="img-fluid" alt="dashboard"><span>الرئيسية our services</span><i class="feather icon-chevron-right"></i>
                        </a>

                    </li>
                    <li>
                        <a href="{{route('dashboard.resources.index')}}">
                          <img src="{{ asset('dashboard/images/svg-icon/dashboard.svg') }}" class="img-fluid" alt="dashboard"><span>الرئيسية our resources</span><i class="feather icon-chevron-right"></i>
                        </a>

                    </li>
                    <li>
                        <a href="{{route('dashboard.faq.index')}}">
                          <img src="{{ asset('dashboard/images/svg-icon/dashboard.svg') }}" class="img-fluid" alt="dashboard"><span>الرئيسية faqs </span><i class="feather icon-chevron-right"></i>
                        </a>

                    </li>
                    <li>
                        <a href="{{route('dashboard.management.index')}}">
                          <img src="{{ asset('dashboard/images/svg-icon/dashboard.svg') }}" class="img-fluid" alt="dashboard"><span>الرئيسية management </span><i class="feather icon-chevron-right"></i>
                        </a>

                    </li>
                    <li>
                        <a href="{{route('dashboard.training.index')}}">
                          <img src="{{ asset('dashboard/images/svg-icon/dashboard.svg') }}" class="img-fluid" alt="dashboard"><span>الرئيسية training </span><i class="feather icon-chevron-right"></i>
                        </a>

                    </li>

                    <br>
                    <li>
                        <a href="{{route('dashboard.locations_head.index')}}">
                          <img src="{{ asset('dashboard/images/svg-icon/dashboard.svg') }}" class="img-fluid" alt="dashboard"><span> locations head</span><i class="feather icon-chevron-right"></i>
                        </a>

                    </li>
                    <li>
                        <a href="{{route('dashboard.locations_body.index')}}">
                          <img src="{{ asset('dashboard/images/svg-icon/dashboard.svg') }}" class="img-fluid" alt="dashboard"><span> locations body</span><i class="feather icon-chevron-right"></i>
                        </a>

                    </li>

                    <br>
                    <li>
                        <a href="{{route('dashboard.introductionhead.index')}}">
                          <img src="{{ asset('dashboard/images/svg-icon/dashboard.svg') }}" class="img-fluid" alt="dashboard"><span> introduction head</span><i class="feather icon-chevron-right"></i>
                        </a>

                    </li>
                    <li>
                        <a href="{{route('dashboard.introductionbody.index')}}">
                          <img src="{{ asset('dashboard/images/svg-icon/dashboard.svg') }}" class="img-fluid" alt="dashboard"><span> introduction body</span><i class="feather icon-chevron-right"></i>
                        </a>

                    </li>

                    <li>
                        <a href="{{route('dashboard.servicepagehead.index')}}">
                          <img src="{{ asset('dashboard/images/svg-icon/dashboard.svg') }}" class="img-fluid" alt="dashboard"><span>  services  head</span><i class="feather icon-chevron-right"></i>
                        </a>

                    </li>
                    <li>
                        <a href="{{route('dashboard.servicespagebody.index')}}">
                          <img src="{{ asset('dashboard/images/svg-icon/dashboard.svg') }}" class="img-fluid" alt="dashboard"><span>  services  body</span><i class="feather icon-chevron-right"></i>
                        </a>

                    </li>

                    <li>
                        <a href="{{route('dashboard.sourcepagehead.index')}}">
                          <img src="{{ asset('dashboard/images/svg-icon/dashboard.svg') }}" class="img-fluid" alt="dashboard"><span>  sources head</span><i class="feather icon-chevron-right"></i>
                        </a>

                    </li>
                    <li>
                        <a href="{{route('dashboard.sourcepagebody.index')}}">
                          <img src="{{ asset('dashboard/images/svg-icon/dashboard.svg') }}" class="img-fluid" alt="dashboard"><span>  sources body</span><i class="feather icon-chevron-right"></i>
                        </a>

                    </li>






                    <li>
                        <a href="{{route('dashboard.support.index')}}">
                          <img src="{{ asset('dashboard/images/svg-icon/dashboard.svg') }}" class="img-fluid" alt="dashboard"><span> support</span><i class="feather icon-chevron-right"></i>
                        </a>

                    </li>





                </ul>
            </div>
            <!-- End Navigationbar -->
        </div>
        <!-- End Sidebar -->
    </div>
    <div class="topbar-mobile">
        <div class="row align-items-center">
            <div class="col-md-12">
                <div class="mobile-logobar">
                    <a href="index.html" class="mobile-logo"><img src="{{asset('dashboard/images/logo.png')}}" class="img-fluid" alt="logo"></a>
                </div>
                <div class="mobile-togglebar">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item">
                            <div class="topbar-toggle-icon">
                                <a class="topbar-toggle-hamburger" href="javascript:void();">
                                    <img src="{{ asset('dashboard/images/svg-icon/horizontal.svg') }}" class="img-fluid menu-hamburger-horizontal" alt="horizontal">
                                    <img src="{{ asset('dashboard/images/svg-icon/verticle.svg') }}" class="img-fluid menu-hamburger-vertical" alt="verticle">
                                 </a>
                             </div>
                        </li>
                        <li class="list-inline-item">
                            <div class="menubar">
                                <a class="menu-hamburger" href="javascript:void();">
                                    <img src="{{ asset('dashboard/aimages/svg-icon/collapse.svg') }}" class="img-fluid menu-hamburger-collapse" alt="collapse">
                                    <img src="{{ asset('dashboard/images/svg-icon/close.svg') }}" class="img-fluid menu-hamburger-close" alt="close">
                                 </a>
                             </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- Start Topbar -->
    <div class="topbar">
        <!-- Start row -->
        <div class="row align-items-center">
            <!-- Start col -->
            <div class="col-md-12 align-self-center">
                <div class="togglebar">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item">
                            <div class="menubar">
                                <a class="menu-hamburger" href="javascript:void();">
                                   <img src="{{ asset('dashboard/images/svg-icon/collapse.svg') }}" class="img-fluid menu-hamburger-collapse" alt="collapse">
                                   <img src="{{ asset('dashboard/aimages/svg-icon/close.svg') }}" class="img-fluid menu-hamburger-close" alt="close">
                                 </a>
                             </div>
                        </li>
                        <li class="list-inline-item">
                            <div class="searchbar">
                                <form>
                                    <div class="input-group">
                                      <input type="search" class="form-control" placeholder="Search" aria-label="Search" aria-describedby="button-addon2">
                                      <div class="input-group-append">
                                        <button class="btn" type="submit" id="button-addon2"><img src="{{ asset('dashboard/images/svg-icon/search.svg') }}" class="img-fluid" alt="search"></button>
                                      </div>
                                    </div>
                                </form>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="infobar">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item">
                            <div class="settingbar">
                                <a href="javascript:void(0)" id="infobar-settings-open" class="infobar-icon">
                                    <img src="{{ asset('dashboard/images/svg-icon/settings.svg') }}" class="img-fluid" alt="settings">
                                </a>
                            </div>
                        </li>
                        <li class="list-inline-item">

                        </li>
                        <li class="list-inline-item">
                            <div class="languagebar">
                                <div class="dropdown">
                                    <a class="dropdown-toggle" href="#" role="button" id="languagelink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="flag flag-icon-us flag-icon-squared"></i></a>
                                    <div class="dropdown-menu" aria-labelledby="languagelink">
                                        <a class="dropdown-item" href="#"><i class="flag flag-icon-us flag-icon-squared"></i>English</a>
                                        <a class="dropdown-item" href="#"><i class="flag flag-icon-de flag-icon-squared"></i>German</a>

                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="list-inline-item">
                            <div class="profilebar">
                                <div class="dropdown">
                                  <a class="dropdown-toggle" href="#" role="button" id="profilelink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="{{ asset('dashboard/assets/images/users/profile.svg') }}" class="img-fluid" alt="profile"><span class="feather icon-chevron-down live-icon"></span></a>
                                    <div class="dropdown-menu" aria-labelledby="profilelink">
                                        <div class="dropdown-item">
                                            <div class="profilename">
                                              <h5>John Doe</h5>
                                            </div>
                                        </div>
                                        <div class="userbox">
                                            <ul class="list-unstyled mb-0">
                                                <li class="media dropdown-item">
                                                    <a href="#" class="profile-icon"><img src="{{ asset('dashboard/images/svg-icon/user.svg') }}" class="img-fluid" alt="user">My Profile</a>
                                                </li>
                                                <li class="media dropdown-item">
                                                    <a href="#" class="profile-icon"><img src="{{ asset('dashboard/images/svg-icon/email.svg') }}" class="img-fluid" alt="email">Email</a>
                                                </li>
                                                <li class="media dropdown-item">
                                                    <a href="#" class="profile-icon"><img src="{{ asset('dashboard/images/svg-icon/logout.svg') }}" class="img-fluid" alt="logout">Logout</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- End col -->
        </div>
        <!-- End row -->
    </div>
    <!-- End Topbar -->
    <!-- Start Breadcrumbbar -->
    <div class="breadcrumbbar">
        {{-- <div class="row align-items-center">
            <div class="col-md-8 col-lg-8">
                <h4 class="page-title">CRM</h4>
                <div class="breadcrumb-list">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">CRM</li>
                    </ol>
                </div>
            </div>


            <div class="col-md-4 col-lg-4">
                <div class="widgetbar">
                    <button class="btn btn-primary-rgba"><i class="feather icon-plus mr-2"></i>Actions</button>
                </div>
            </div>
        </div> --}}
        @yield('action')
    </div>
    <div id="containerbar">
        <!-- Start Leftbar -->

        <!-- End Leftbar -->
        <!-- Start Rightbar -->
        <div class="rightbar">
            <!-- Start Topbar Mobile -->

            <!-- End Breadcrumbbar -->
            <!-- Start Contentbar -->
            <div class="contentbar">
                <!-- Start row -->
                @yield('content')
            </div>
            <!-- End Contentbar -->
            <!-- Start Footerbar -->
            <div class="footerbar">
                <footer class="footer">
                    <p class="mb-0">© 2020 Orbiter - All Rights Reserved.</p>
                </footer>
            </div>
            <!-- End Footerbar -->
        </div>
        <!-- End Rightbar -->
    </div>

    <!-- Start js -->
<script src="{{ asset('dashboard/js/jquery.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('dashboard/js/popper.min.js') }}"></script>
<script src="{{ asset('dashboard/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('dashboard/js/modernizr.min.js') }}"></script>
<script src="{{ asset('dashboard/js/detect.js') }}"></script>
<script src="{{ asset('dashboard/js/jquery.slimscroll.js') }}"></script>
<script src="{{ asset('dashboard/js/vertical-menu.js') }}"></script>
<!-- Switchery js -->
<script src="{{ asset('dashboard/plugins/switchery/switchery.min.js') }}"></script>
<!-- apexcharts js -->
<script src="{{ asset('dashboard/plugins/apexcharts/apexcharts.min.js') }}"></script>
<!-- Slick js -->
<script src="{{ asset('dashboard/plugins/slick/slick.min.js') }}"></script>
<!-- Custom js -->
<script src="{{ asset('dashboard/js/custom.js') }}"></script>
<!-- End js -->
</body>
</html>
