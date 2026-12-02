<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $judul }}</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>

    <!-- membuat container -->
    <div class="container">
        <!-- header -->
        @include('template/header')
        <!-- header -->

        <div class="isi">
            <!-- sidebar -->
            @include('template/sidebar')
            <!-- sidebar -->

            <!-- content -->
            <div class="content">
                @yield('content')
            </div>
            <!-- content -->
        </div>

        <!-- footer -->
        @include('template/footer')
        <!-- footer -->
    </div>

</body>
</html>
