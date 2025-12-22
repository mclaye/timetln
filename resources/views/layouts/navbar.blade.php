 @if(auth()->user()->isAdmin())
    @include('layouts.navbaradmin')
 @else
    @include('layouts.navbaruser')
 @endif
