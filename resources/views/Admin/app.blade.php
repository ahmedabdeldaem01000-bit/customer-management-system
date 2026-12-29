@include('Admin.layout.head')

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Preloader -->
        @include('Admin.layout.nav')
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            @include('Admin.layout.header')

            <!-- Main content -->
            @yield('content')
            <!-- /.content -->
        </div>
        @include('Admin.layout.footer')
    </div>
    <!-- ./wrapper -->

    @include('Admin.layout.scripts')
</body>

</html>