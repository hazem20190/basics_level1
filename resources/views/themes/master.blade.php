<!doctype html>
<html lang="en">

@include('themes.partials.head')

<body>

    <!-- Start Header/Navigation -->
    @include('themes.partials.nav')
    <!-- End Header/Navigation -->

    <!-- Start Hero Section -->
    @include('themes.partials.hero')
    <!-- End Hero Section -->

    @yield('content')

    <!-- Start Footer Section -->
    @include('themes.partials.footer')
    <!-- End Footer Section -->

    @include('themes.partials.scripts')
</body>

</html>
