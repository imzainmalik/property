<div class="sidebar-wrapper scrollbar scrollbar-inner">
    <div class="sidebar">
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="logo text-dark w-100">
                <p>PropertiesSuite<span class="s1"> Property & Tenancy<br> Management</span></p>
                <span class="s2">Admin</span>
            </a>

            <div class="navBottom">

                <ul class="navbar-nav w-100">

                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="nav-item nav-link">
                            <img src="{{ asset('assets/images/menu-icon1.svg') }}" alt=""> Overview
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.properties.index') }}" class="nav-item nav-link"><img
                                src="{{ asset('assets/images/menu-icon2.svg') }}" alt="">
                            Properties </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.tenants.index') }}" class="menu-item nav-item nav-link"><img
                                src="{{ asset('assets/images/menu-icon3.svg') }}" alt=""> Tenants </a>
                        <!-- <ul class="submenu">
                        <li><a href="#">Team</a></li>
                        <li><a href="#">History</a></li>
                        <li><a href="#">Vision</a></li>
                    </ul> -->
                    </li>

                    <li>
                        <a href="{{ route('admin.agreements.index') }}" class="nav-item nav-link"><img
                                src="{{ asset('assets/images/menu-icon3.svg') }}" alt="">
                            Agreements
                        </a>
                    </li>
                    <li>
                        <a href="{{route('admin.billing.index')}}" class="nav-item nav-link"><img
                                src="{{ asset('assets/images/menu-icon4.svg') }}" alt="">
                            Billing
                        </a>
                    </li>
                    <li>
                        <a href="{{route('admin.maintenance.index')}}" class="nav-item nav-link"><img
                                src="{{ asset('assets/images/menu-icon5.svg') }}" alt="">
                            Maintenance
                        </a>
                    </li>
                    <li>
                        <a href="{{route('admin.vendors.index')}}" class="nav-item nav-link"><img
                                src="{{ asset('assets/images/menu-icon5.svg') }}" alt="">
                            Maintenance Vendors
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.documents.index') }}" class="nav-item nav-link"><img
                                src="{{ asset('assets/images/menu-icon6.svg') }}" alt="">
                            Documents
                        </a>
                    </li>
                    <li>
                        <a href="javascript:;" class="nav-item nav-link"><img
                                src="{{ asset('assets/images/menu-icon7.svg') }}" alt="">
                            Reports
                        </a>
                    </li>

                    <li>
                        <a href="javascript:;" onclick="document.getElementById('logout-form').submit();"
                            class="nav-item nav-link">
                            <img src="{{ asset('assets/images/menu-icon7.svg') }}" alt="">
                            Logout
                        </a>
                    </li>
                    <form method="post" id="logout-form" action="{{ route('logout') }}" style="display:none;">
                        @csrf
                    </form>

                </ul>

            </div>

        </nav>
    </div>
</div>
