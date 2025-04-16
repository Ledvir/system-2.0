<div class="sidebar sidebar-dark sidebar-fixed border-end" id="sidebar">
    <div class="sidebar-header border-bottom">
        <div class="sidebar-brand">
            <svg class="sidebar-brand-full" width="88" height="32" alt="CoreUI Logo">
                <use xlink:href="{{ asset('assets/brand/coreui.svg#full') }}"></use>
            </svg>
            <svg class="sidebar-brand-narrow" width="32" height="32" alt="CoreUI Logo">
                <use xlink:href="{{ asset('assets/brand/coreui.svg#signet') }}"></use>
            </svg>
        </div>
        <button class="btn-close d-lg-none" type="button" data-coreui-theme="dark" aria-label="Close"
            onclick="coreui.Sidebar.getInstance(document.querySelector(&quot;#sidebar&quot;)).toggle()"></button>
    </div>
    <ul class="sidebar-nav" data-coreui="navigation" data-simplebar>
        <li @click="menu = 0" class="nav-item"><a class="nav-link" href="#">
                <svg class="nav-icon">
                    <use xlink:href="node_modules/@coreui/icons/sprites/free.svg#cil-speedometer"></use>
                </svg> Dashboard</a></li>
        <li class="nav-title">Components</li>
        <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
                <svg class="nav-icon">
                    <use xlink:href="node_modules/@coreui/icons/sprites/free.svg#cil-factory"></use>
                </svg> Warehouse</a>
            <ul class="nav-group-items compact">
                <li @click="menu = 1" class="nav-item"><a class="nav-link" href="#"><span class="nav-icon"><span
                                class="nav-icon-bullet"></span></span> Categories</a></li>
                <li @click="menu = 2" class="nav-item"><a class="nav-link" href="#"><span class="nav-icon"><span
                                class="nav-icon-bullet"></span></span> Items</a></li>
            </ul>
        </li>
        <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
                <svg class="nav-icon">
                    <use xlink:href="node_modules/@coreui/icons/sprites/free.svg#cil-cart"></use>
                </svg> Purchases</a>
            <ul class="nav-group-items compact">
                <li @click="menu = 3" class="nav-item"><a class="nav-link" href="#"><span class="nav-icon"><span
                                class="nav-icon-bullet"></span></span> Purchases</a></li>
                <li @click="menu = 4" class="nav-item"><a class="nav-link" href="#"><span class="nav-icon"><span
                                class="nav-icon-bullet"></span></span> Suppliers</a></li>
            </ul>
        </li>
        <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
                <svg class="nav-icon">
                    <use xlink:href="node_modules/@coreui/icons/sprites/free.svg#cil-cash"></use>
                </svg> Sales</a>
            <ul class="nav-group-items compact">
                <li @click="menu = 5" class="nav-item"><a class="nav-link" href="#"><span class="nav-icon"><span
                                class="nav-icon-bullet"></span></span> Customers</a></li>
                <li @click="menu = 6" class="nav-item"><a class="nav-link" href="#"><span class="nav-icon"><span
                                class="nav-icon-bullet"></span></span> Sales</a></li>
            </ul>
        </li>
        <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
                <svg class="nav-icon">
                    <use xlink:href="node_modules/@coreui/icons/sprites/free.svg#cil-user"></use>
                </svg> Access</a>
            <ul class="nav-group-items compact">
                <li @click="menu = 7" class="nav-item"><a class="nav-link" href="#"><span class="nav-icon"><span
                                class="nav-icon-bullet"></span></span> Roles</a></li>
                <li @click="menu = 8" class="nav-item"><a class="nav-link" href="#"><span class="nav-icon"><span
                                class="nav-icon-bullet"></span></span> Users</a>
                </li>
            </ul>
        </li>
        <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
                <svg class="nav-icon">
                    <use xlink:href="node_modules/@coreui/icons/sprites/free.svg#cil-chart-line"></use>
                </svg> Reports</a>
            <ul class="nav-group-items compact">
                <li @click="menu = 9" class="nav-item"><a class="nav-link" href="#"><span class="nav-icon"><span
                                class="nav-icon-bullet"></span></span> Purchases Report</a></li>
                <li @click="menu = 10" class="nav-item"><a class="nav-link" href="#"><span class="nav-icon"><span
                                class="nav-icon-bullet"></span></span> Sales Report</a></li>
            </ul>
        </li>
        <li class="nav-divider"></li>
        <li class="nav-title">Extras</li>
        <li @click="menu = 11" class="nav-item"><a class="nav-link" href="#">
                <svg class="nav-icon">
                    <use xlink:href="node_modules/@coreui/icons/sprites/free.svg#cil-lightbulb "></use>
                </svg> Help</a></li>
        <li @click="menu = 12" class="nav-item"><a class="nav-link" href="#">
                <svg class="nav-icon">
                    <use xlink:href="node_modules/@coreui/icons/sprites/free.svg#cil-info "></use>
                </svg> About</a></li>
    </ul>
    <div class="sidebar-footer border-top d-none d-md-flex">
        <button class="sidebar-toggler" type="button" data-coreui-toggle="unfoldable"></button>
    </div>
</div>