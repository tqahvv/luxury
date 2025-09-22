<!DOCTYPE html>
<html lang="en">

<head>
    <title>@yield('title')</title>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no">
    <!-- Favicon icon -->
    <link rel="shortcut icon" href="{{ asset('assets/admin/images/favicon.png') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('assets/admin/images/favicon.ico') }}" type="image/x-icon">

    <!-- Google font-->
    <link href="https:/fonts.googleapis.com/css?family=Ubuntu:400,500,700" rel="stylesheet">

    <!-- themify -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/icon/themify-icons/themify-icons.css') }}">

    <!-- iconfont -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/icon/icofont/css/icofont.css') }}">

    <!-- simple line icon -->
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/admin/icon/simple-line-icons/css/simple-line-icons.css') }}">

    <!-- Required Fremwork -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/plugins/bootstrap/css/bootstrap.min.css') }}">

    <!-- Chartlist chart css -->
    <link rel="stylesheet" href="{{ asset('assets/admin/plugins/chartist/dist/chartist.css') }}" type="text/css"
        media="all">

    <!-- Weather css -->
    <link href="{{ asset('assets/admin/css/svg-weather.css') }}" rel="stylesheet">


    <!-- Style.css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/main.css') }}">

    <!-- Responsive.css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/responsive.css') }}">

</head>

<body class="sidebar-mini fixed">
    <div class="loader-bg">
        <div class="loader-bar">
        </div>
    </div>
    <div class="wrapper">
        @include('admin.partials.header')
        @include('admin.partials.sidebar')
        <div class="content-wrapper">

            @yield('content')

        </div>
    </div>

    <!-- Required Jqurey -->
    <script src="{{ asset('assets/admin/plugins/Jquery/dist/jquery.min.js') }} "></script>
    <script src="{{ asset('assets/admin/plugins/jquery-ui/jquery-ui.min.js') }} "></script>
    <script src="{{ asset('assets/admin/plugins/tether/dist/js/tether.min.js') }} "></script>

    <!-- Required Fremwork -->
    <script src="{{ asset('assets/admin/plugins/bootstrap/js/bootstrap.min.js') }} "></script>

    <!-- Scrollbar JS-->
    <script src="{{ asset('assets/admin/plugins/jquery-slimscroll/jquery.slimscroll.js') }} "></script>
    <script src="{{ asset('assets/admin/plugins/jquery.nicescroll/jquery.nicescroll.min.js') }} "></script>

    <!--classic JS-->
    <script src="{{ asset('assets/admin/plugins/classie/classie.js') }} "></script>

    <!-- notification -->
    <script src="{{ asset('assets/admin/plugins/notification/js/bootstrap-growl.min.js') }} "></script>

    <!-- Sparkline charts -->
    <script src="{{ asset('assets/admin/plugins/jquery-sparkline/dist/jquery.sparkline.js') }} "></script>

    <!-- Counter js  -->
    <script src="{{ asset('assets/admin/plugins/waypoints/jquery.waypoints.min.js') }} "></script>
    <script src="{{ asset('assets/admin/plugins/countdown/js/jquery.counterup.js') }} "></script>

    <!-- Echart js -->
    <script src="{{ asset('assets/admin/plugins/charts/echarts/js/echarts-all.js') }} "></script>

    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/highcharts-3d.js"></script>

    <!-- custom js -->
    <script type="text/javascript" src="{{ asset('assets/admin/js/main.min.js') }} "></script>
    <script type="text/javascript" src="{{ asset('assets/admin/pages/dashboard.js') }} "></script>
    <script type="text/javascript" src="{{ asset('assets/admin/pages/elements.js') }} "></script>
    <script src="{{ asset('assets/admin/js/menu.min.js') }} "></script>
    <script src="{{ asset('assets/admin/js/customer.js') }} "></script>

    <script>
        var $window = $(window);
        var nav = $('.fixed-button');
        $window.scroll(function() {
            if ($window.scrollTop() >= 200) {
                nav.addClass('active');
            } else {
                nav.removeClass('active');
            }
        });
    </script>
</body>

</html>
