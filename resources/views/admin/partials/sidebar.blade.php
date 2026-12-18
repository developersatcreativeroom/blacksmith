@php
    use App\Helper;
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

    <div class="app-brand demo">

        <a href="{{ route('admin.dashboard.index') }}" class="app-brand-link">
            <img class="logo"
                src="{{ asset('assets/frontend/img/logo/blacksmith-logo.png') }}"
                alt="Blacksmith Engineering"
                style="max-width:100%;height:auto;">
        </a>

        <a href="javascript:void(0);"
            class="layout-menu-toggle menu-link text-large ms-auto">

            <i class="bx bx-chevron-left d-block d-xl-none align-middle"></i>

        </a>

    </div>

    <div class="menu-divider mt-0"></div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">

        {{-- Dashboard --}}
        <li class="menu-item {{ Helper::isActive('admin.dashboard.*') }}">

            <a href="{{ route('admin.dashboard.index') }}"
                class="menu-link">

                <i class="menu-icon tf-icons bx bx-home-circle"></i>

                <div class="text-truncate">
                    Dashboard
                </div>

            </a>

        </li>

        {{-- Blogs --}}
        <li class="menu-item {{ Helper::isParentActive(['admin.blogs.*', 'admin.blogs.categories.*']) }}">

            <a href="javascript:void(0);"
                class="menu-link menu-toggle">

                <i class="menu-icon tf-icons bx bx-news"></i>

                <div class="text-truncate">
                    Blogs
                </div>

            </a>

            <ul class="menu-sub">

                <li class="menu-item {{ Helper::isActive('admin.blogs.*') }}">

                    <a href="{{ route('admin.blogs.index') }}"
                        class="menu-link">

                        <i class="menu-icon tf-icons bx bx-edit-alt"></i>

                        <div class="text-truncate">
                            All Blogs
                        </div>

                    </a>

                </li>

                <li class="menu-item {{ Helper::isActive('admin.blogs.categories.*') }}">

                    <a href="{{ route('admin.blogs.categories.index') }}"
                        class="menu-link">

                        <i class="menu-icon tf-icons bx bx-category"></i>

                        <div class="text-truncate">
                            Categories
                        </div>

                    </a>

                </li>

            </ul>

        </li>


        {{-- Events --}}
        <li class="menu-item {{ Helper::isParentActive(['admin.events.*', 'admin.events.categories.*']) }}">

            <a href="javascript:void(0);"
                class="menu-link menu-toggle">

                <i class="menu-icon tf-icons bx bx-news"></i>

                <div class="text-truncate">
                    Events
                </div>

            </a>

            <ul class="menu-sub">

                <li class="menu-item {{ Helper::isActive('admin.events.*') }}">

                    <a href="{{ route('admin.events.index') }}"
                        class="menu-link">

                        <i class="menu-icon tf-icons bx bx-edit-alt"></i>

                        <div class="text-truncate">
                            All Events
                        </div>

                    </a>

                </li>

               

            </ul>

        </li>

        {{-- Products --}}
        <li class="menu-item {{ Helper::isParentActive(['admin.products.*', 'admin.products.categories.*']) }}">

            <a href="javascript:void(0);"
                class="menu-link menu-toggle">

                <i class="menu-icon tf-icons bx bx-package"></i>

                <div class="text-truncate">
                    Products
                </div>

            </a>

            <ul class="menu-sub">

                <li class="menu-item {{ Helper::isActive('admin.products.*') }}">

                    <a href="{{ route('admin.products.index') }}"
                        class="menu-link">

                        <i class="menu-icon tf-icons bx bx-box"></i>

                        <div class="text-truncate">
                            All Products
                        </div>

                    </a>

                </li>

                <li class="menu-item {{ Helper::isActive('admin.products.categories.*') }}">

                    <a href="{{ route('admin.products.categories.index') }}"
                        class="menu-link">

                        <i class="menu-icon tf-icons bx bx-category-alt"></i>

                        <div class="text-truncate">
                            Categories
                        </div>

                    </a>

                </li>

            </ul>

        </li>

        {{-- Users --}}
        <li class="menu-item {{ Helper::isActive('admin.users.*') }}">

            <a href="{{ route('admin.users.index') }}"
                class="menu-link">

                <i class="menu-icon tf-icons bx bx-user"></i>

                <div class="text-truncate">
                    Users
                </div>

            </a>

        </li>

        {{-- Enquiries --}}
        <li class="menu-item {{ Helper::isActive('admin.enquiries.*') }}">

            <a href="{{ route('admin.enquiries.index') }}"
                class="menu-link">

                <i class="menu-icon tf-icons bx bx-envelope"></i>

                <div class="text-truncate">
                    Enquiries
                </div>

            </a>

        </li>

    </ul>

</aside>