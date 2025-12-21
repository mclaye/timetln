<!doctype html>
<html lang="en">

    @include('layouts.style')
    
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
    <body>

        <div class="wrapper">

            <div class="header-wrapper">

                @include('layouts.header')

                @include('layouts.navbar')
            
            </div>
            <br><br><br><br><br>
            {{ $slot }}

            @include('layouts.footer')
        </div>

        @include('layouts.script')
 @livewireScripts
</body>





 