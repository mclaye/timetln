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
                           href="{{ route('dashboard') }}">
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
                           href="{{ route('resources') }}">
                            <div class="parent-icon"><i class='bx bx-cube'></i>
								</div>
                            <div class="menu-title d-flex align-items-center">
                                Resources
                            </div>
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle dropdown-toggle-nocaret"
                           href="javascript:;"
                           data-bs-toggle="dropdown">
                            <div class="parent-icon">
                                <i class='bx bx-lock'></i>
                            </div>
                            <div class="menu-title d-flex align-items-center">
                                Règles
                            </div>
                            <div class="ms-auto dropy-icon">
                                <i class='bx bx-chevron-down'></i>
                            </div>
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('availability-rules') }}">
                                    <i class='bx bx-radio-circle'></i>
                                    Disponibilité
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('recurrence-rules') }}">
                                    <i class='bx bx-radio-circle'></i>
                                    Récurrence
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle dropdown-toggle-nocaret"
                           href="javascript:;"
                           data-bs-toggle="dropdown">
                            <div class="parent-icon">
                                <i class='bx bx-calendar'></i>
                            </div>
                            <div class="menu-title d-flex align-items-center">
                                Planning
                            </div>
                            <div class="ms-auto dropy-icon">
                                <i class='bx bx-chevron-down'></i>
                            </div>
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('reservations') }}">
                                    <i class='bx bx-radio-circle'></i>
                                    Réservations
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('reservations.create') }}">
                                    <i class='bx bx-radio-circle'></i>
                                    Faire une reservation
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link dropdown-toggle dropdown-toggle-nocaret"
                           href="{{ route('calendar.index') }}">
                            <div class="parent-icon"><i class='bx bx-calendar'></i>
								</div>
                            <div class="menu-title d-flex align-items-center">
                                Calendrier
                            </div>
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
</div>
<!-- end navigation -->
