<header>
			<div class="topbar d-flex align-items-center">
				<nav class="navbar navbar-expand gap-3">
					<div class="topbar-logo-header d-none d-lg-flex">
						<div class="">

						</div>
						<div class="">
                           @if(auth()->user()->isAdmin()|| auth()->user()->isManager())
                                <a href="{{ route('dashboard')}}">
                                <h4 class="logo-text">TimePLN</h4>
                          </a>
                          @else
                                <a href="{{ route('dashboard.user')}}">
                                <h4 class="logo-text">TimePLN</h4>
                          </a>
                          @endif
						</div>
					</div>
					<div class="mobile-toggle-menu d-block d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"><i class='bx bx-menu'></i></div>
					<div class="search-bar d-lg-block d-none" data-bs-toggle="modal" data-bs-target="#SearchModal">

					 </div>
					  <div class="top-menu ms-auto">
						<ul class="navbar-nav align-items-center gap-1">
							<li class="nav-item mobile-search-icon d-flex d-lg-none" data-bs-toggle="modal" data-bs-target="#SearchModal">
								<a class="nav-link" href="avascript:;"><i class='bx bx-search'></i>
								</a>
							</li>
						</ul>
					</div>
					<div class="user-box dropdown px-3">
						<a class="d-flex align-items-center nav-link dropdown-toggle gap-3 dropdown-toggle-nocaret" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
							<img src="{{ asset('template/assets/images/avatars/avatar-2.png') }}" class="user-img" alt="user avatar">
							<div class="user-info">
								<p class="user-name mb-0">@auth {{ auth()->user()->name }} @endauth</p>
							</div>
						</a>
						<ul class="dropdown-menu dropdown-menu-end">
                        @auth
                          @if(auth()->user()->isAdmin()|| auth()->user()->isManager())
							<li><a class="dropdown-item d-flex align-items-center" href="{{ route('profile') }}"><i class="bx bx-user fs-5"></i><span>Profile</span></a>
							</li>
                          @else
                            <li><a class="dropdown-item d-flex align-items-center" href="{{ route('profile') }}"><i class="bx bx-user fs-5"></i><span>Profile</span></a>
							</li>
                          @endif
							<li>
								<div class="dropdown-divider mb-0"></div>
							</li>

                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="dropdown-item d-flex align-items-center">Déconnexion</button>
                        </form>
                        @endauth
						</ul>
					</div>
				</nav>
			</div>
		</header>
