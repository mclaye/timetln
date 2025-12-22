<!-- navigation -->
<div class="primary-menu">
    <nav class="navbar navbar-expand-lg align-items-center">
        <div class="offcanvas offcanvas-start"
             tabindex="-1"
             id="offcanvasNavbar"
             aria-labelledby="offcanvasNavbarLabel">

            <!-- Header -->
            <div class="offcanvas-header border-bottom">
                <div class="d-flex align-items-center">
                    <h4 class="logo-text mb-0">TimePLN</h4>
                </div>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="offcanvas-body">
                <ul class="navbar-nav align-items-center flex-grow-1">
                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a class="nav-link dropdown-toggle dropdown-toggle-nocaret"
                           href="{{ route('superadmin.user.index') }}">
                            <div class="parent-icon">
                                <i class='bx bx-home-alt'></i>
                            </div>
                            <div class="menu-title d-flex align-items-center">
                                Dashboard
                            </div>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link dropdown-toggle dropdown-toggle-nocaret"
                           href="{{ route('reservations.create') }}">
                            <div class="parent-icon">
                                <i class='bx bx-home-alt'></i>
                            </div>
                            <div class="menu-title d-flex align-items-center">
                                Faire une reservation
                            </div>
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
</div>
<!-- end navigation -->
