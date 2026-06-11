<nav class="custom-frozen-sidebar d-flex flex-column">
    <div class="m-header p-3 d-flex align-items-center" style="height: 80px;">
        <a href="{{ url('/admin-dashboard') }}" class="d-flex align-items-center" style="width: 100%;">
            <img src="{{ asset('images/blog/logo.png') }}" class="logo-lg" style="height: auto; width: 150px;" />
            <div class="logo-sm text-white fw-bold" style="display: none; font-size: 24px;">F</div>
        </a>
    </div>

    <div class="navbar-content flex-grow-1" style="overflow-y: auto;">
        <ul class="nxl-navbar mt-3 p-0">
            <li class="nxl-item {{ request()->is('admin-dashboard') ? 'active' : '' }}">
                <a class="nxl-link" href="{{ url('/admin-dashboard') }}">
                    <span class="nxl-micon"><i class="feather-grid"></i></span>
                    <span class="nxl-mtext">Dashboard</span>
                </a>
            </li>
            
            <li class="nxl-item nxl-hasmenu {{ request()->is('addreward-type', 'viewreward-type') ? 'nxl-trigger active' : '' }}">
                <a href="javascript:void(0);" class="nxl-link">
                    <span class="nxl-micon"><i class="feather-gift"></i></span>
                    <span class="nxl-mtext">Reward Type</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                </a>
                <ul class="nxl-submenu">
                    <li class="nxl-item {{ request()->is('addreward-type') ? 'active' : '' }}"><a class="nxl-link" href="{{ url('/addreward-type') }}">Add Reward Type</a></li>
                    <li class="nxl-item {{ request()->is('viewreward-type') ? 'active' : '' }}"><a class="nxl-link" href="{{ url('viewreward-type') }}">View Reward Type</a></li>
                </ul>
            </li>

            <li class="nxl-item nxl-hasmenu {{ request()->is('addreward-message', 'viewreward-message') ? 'nxl-trigger active' : '' }}">
                <a href="javascript:void(0);" class="nxl-link">
                    <span class="nxl-micon"><i class="feather-award"></i></span>
                    <span class="nxl-mtext">Reward</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                </a>
                <ul class="nxl-submenu">
                    <li class="nxl-item {{ request()->is('addreward-message') ? 'active' : '' }}"><a class="nxl-link" href="{{ url('/addreward-message') }}">Add Reward</a></li>
                    <li class="nxl-item {{ request()->is('viewreward-message') ? 'active' : '' }}"><a class="nxl-link" href="{{ url('viewreward-message') }}">View Reward</a></li>
                </ul>
            </li>

            <li class="nxl-item nxl-hasmenu {{ request()->is('add-homeblog', 'view-homeblog') ? 'nxl-trigger active' : '' }}">
                <a href="javascript:void(0);" class="nxl-link">
                    <span class="nxl-micon"><i class="feather-edit-3"></i></span>
                    <span class="nxl-mtext">Home Page Blog</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                </a>
                <ul class="nxl-submenu">
                    <li class="nxl-item {{ request()->is('add-homeblog') ? 'active' : '' }}"><a class="nxl-link" href="{{ url('/add-homeblog') }}">Add Blog</a></li>
                    <li class="nxl-item {{ request()->is('view-homeblog') ? 'active' : '' }}"><a class="nxl-link" href="{{ url('/view-homeblog') }}">View Blog</a></li>
                </ul>
            </li>

            <li class="nxl-item nxl-hasmenu {{ request()->is('add-blog', 'view-blog') ? 'nxl-trigger active' : '' }}">
                <a href="javascript:void(0);" class="nxl-link">
                    <span class="nxl-micon"><i class="feather-file-text"></i></span>
                    <span class="nxl-mtext">Blog List</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                </a>
                <ul class="nxl-submenu">
                    <li class="nxl-item {{ request()->is('add-blog') ? 'active' : '' }}"><a class="nxl-link" href="{{ url('/add-blog') }}">Add Blog</a></li>
                    <li class="nxl-item {{ request()->is('view-blog') ? 'active' : '' }}"><a class="nxl-link" href="{{ url('/view-blog') }}">View Blog</a></li>
                </ul>
            </li>

            <li class="nxl-item nxl-hasmenu {{ request()->is('view-contact', 'view-footercontact') ? 'nxl-trigger active' : '' }}">
                <a href="javascript:void(0);" class="nxl-link">
                    <span class="nxl-micon"><i class="feather-phone-call"></i></span>
                    <span class="nxl-mtext">Contact Us</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                </a>
                <ul class="nxl-submenu">
                    <li class="nxl-item {{ request()->is('view-contact') ? 'active' : '' }}"><a class="nxl-link" href="{{ url('/view-contact') }}">Contact Details</a></li>
                    <li class="nxl-item {{ request()->is('view-footercontact') ? 'active' : '' }}"><a class="nxl-link" href="{{ url('/view-footercontact') }}">Footer Contact</a></li>
                </ul>
            </li>

            <li class="nxl-item nxl-hasmenu {{ request()->is('view-members') ? 'nxl-trigger active' : '' }}">
                <a href="javascript:void(0);" class="nxl-link">
                    <span class="nxl-micon"><i class="feather-users"></i></span>
                    <span class="nxl-mtext">Members Details</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                </a>
                <ul class="nxl-submenu">
                    <li class="nxl-item {{ request()->is('view-members') ? 'active' : '' }}"><a class="nxl-link" href="{{ url('/view-members') }}">View Members</a></li>
                </ul>
            </li>

            <li class="nxl-item nxl-hasmenu {{ request()->is('view-franchise') ? 'nxl-trigger active' : '' }}">
                <a href="javascript:void(0);" class="nxl-link">
                    <span class="nxl-micon"><i class="bi bi-shop-window"></i></span>
                    <span class="nxl-mtext">Franchise</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                </a>
                <ul class="nxl-submenu">
                    <li class="nxl-item {{ request()->is('view-franchise') ? 'active' : '' }}"><a class="nxl-link" href="{{ url('/view-franchise') }}">View Franchise</a></li>
                </ul>
            </li>

            <li class="nxl-item nxl-hasmenu {{ request()->is('create-qrcode', 'viewCreatepage') ? 'nxl-trigger active' : '' }}">
                <a href="javascript:void(0);" class="nxl-link">
                    <span class="nxl-micon"><i class="feather-target"></i></span>
                    <span class="nxl-mtext">QR Code</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                </a>
                <ul class="nxl-submenu">
                    <li class="nxl-item {{ request()->is('create-qrcode') ? 'active' : '' }}"><a class="nxl-link" href="{{ url('/create-qrcode') }}">Add QR</a></li>
                    <li class="nxl-item {{ request()->is('viewCreatepage') ? 'active' : '' }}"><a class="nxl-link" href="{{ url('viewCreatepage') }}">View QR</a></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>