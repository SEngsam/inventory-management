<!-- Left Sidebar Start -->
<div class="app-sidebar-menu">
    <div class="h-100" data-simplebar>
        <div id="sidebar-menu">

            <!-- Logo Section -->
            <div class="logo-box">
                <a href="{{ route('dashboard') }}" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{ asset('images/brand/icon.png') }}" alt="{{ config('app.name') }}" height="30">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('images/brand/logo-light.png') }}" alt="{{ config('app.name') }}" height="30">
                    </span>
                </a>
                <a href="{{ route('dashboard') }}" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{ asset('images/brand/icon.png') }}" alt="{{ config('app.name') }}" height="30">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('images/brand/logo.png') }}" alt="{{ config('app.name') }}" height="30">
                    </span>
                </a>
            </div>

            <!-- Main Navigation -->
            <ul id="side-menu">
                <li class="menu-title">{{ __('Menu') }}</li>

                <li>
                    <a href="{{ route('dashboard') }}" class="tp-link">
                        <i data-feather="home"></i>
                        <span> {{ __('Dashboard') }} </span>
                    </a>
                </li>

                <!-- Product Section -->
                <li>
                    <a href="#sidebarProduct" data-bs-toggle="collapse">
                        <i data-feather="box"></i>
                        <span> {{ __('Product') }} </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarProduct">
                        <ul class="nav-second-level">
                            <li><a href="{{ route('products.categories') }}"
                                    class="tp-link">{{ __('Categories') }}</a></li>
                            <li><a href="{{ route('products.list') }}" class="tp-link">{{ __('Products') }}</a></li>
                            <li><a href="{{ route('products.units') }}" class="tp-link">{{ __('Units') }}</a></li>
                            <li><a href="{{ route('products.brands') }}" class="tp-link">{{ __('Brands') }}</a></li>
                        </ul>
                    </div>
                </li>

                <!-- Core Operations -->
                <li class="menu-title">{{ __('Operations') }}</li>

                <li>
                    <a href="{{ route('purchases.index') }}" class="tp-link">
                        <i data-feather="shopping-cart"></i>
                        <span> {{ __('Purchases') }} </span>
                    </a>
                </li>
                <li>
                    <a href="#sidebarSales" data-bs-toggle="collapse">
                        <i data-feather="box"></i>
                        <span> {{ __('Sales') }} </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarSales">
                        <ul class="nav-second-level">
                            <li><a href="{{ route('sales.index') }}" class="tp-link">{{ __('Sales') }}</a></li>

                            <li><a href="{{ route('sale-returns.index') }}" class="tp-link">{{ __('Return Sales') }}</a>
                            </li>

                        </ul>
                    </div>
                </li>

                <li>
                    <a href="{{ route('stock-movements.index') }}" class="tp-link">
                        <i data-feather="database"></i>
                        <span> {{ __('Stock movements') }} </span>
                    </a>
                </li>

                <!-- Management -->
                <li class="menu-title">{{ __('Management') }}</li>

                <li>
                    <a href="{{ route('customers.index') }}" class="tp-link">
                        <i data-feather="users"></i>
                        <span> {{ __('Customers') }} </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('suppliers.index') }}" class="tp-link">
                        <i data-feather="truck"></i>
                        <span> {{ __('Suppliers') }} </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('invoices.index') }}" class="tp-link">
                        <i data-feather="file-text"></i>
                        <span> {{ __('Invoices') }} </span>
                    </a>
                </li>

                <!-- Settings -->
                <li class="menu-title">{{ __('Settings') }}</li>
                <li>
                    <a href="#sidebarSettings" data-bs-toggle="collapse">
                        <i data-feather="box"></i>
                        <span> {{ __('Settings') }} </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarSettings">
                        <ul class="nav-second-level">
                            <li><a href="{{ route('settings.general') }}" class="tp-link">{{ __('General Settings') }}</a></li>
                            <li><a href="{{ route('settings.currencies') }}" class="tp-link">{{ __('Currencies') }}</a></li>
                            <li><a href="{{ route('settings.invoices') }}" class="tp-link">{{ __('Invoice settings') }}</a></li>

                            <!-- New User Management Section -->
                            <li><a href="{{ route('users.index') }}" class="tp-link">{{ __('Users') }}</a></li>
                            <!-- Users Management -->
                            <li><a href="{{ route('users.roles') }}" class="tp-link">{{ __('User Roles') }}</a></li>
                            <!-- User Roles Management -->

                        </ul>
                    </div>
                </li>

            </ul>
        </div>
        <div class="clearfix"></div>
    </div>
</div>
<!-- Left Sidebar End -->
