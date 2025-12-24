@if(auth()->user()->isAdmin()|| auth()->user()->isManager())
    @include('layouts.navbaradmin')
 @else
    @include('layouts.navbaruser')
 @endif
