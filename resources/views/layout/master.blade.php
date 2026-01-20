@include('inc.head')

<body>

    <!-- Start offcanvas -->
    @include('inc.offcanvas')
    <!-- End offcanvas -->

    <!-- Start Switcher -->
    @include('inc.switcher')
    <!-- End Switcher -->

    <div class="page">

        <!-- Start::main-header-container -->
        @include('inc.header')
        <!-- End::main-header-container -->

        <!-- Start sidebar -->
        @include('inc.sidebar')
        <!-- End sidebar -->


        <!-- Start global Respons -->
        @include('inc.global-response')
        <!-- End global Respons -->


        <!-- Start::app-content -->
        @yield('content')
        <!-- End::app-content -->

        <!-- Start Footer -->
        @include('inc.footer')
        <!-- End Footer -->
    </div>
    @include('inc.footerjs')
    @include('inc.myjs')
</body>

</html>
