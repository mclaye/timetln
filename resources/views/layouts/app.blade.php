<!doctype html>
<html lang="en">

    @include('layouts.style')

    <body>

        <div class="wrapper">

            <div class="header-wrapper">

                @include('layouts.header')

                @include('layouts.navbar')

            </div>
             <br><br><br><br><br><br><br>
            @yield('content')

            @include('layouts.footer')
        </div>

        @include('layouts.script')

</body>


