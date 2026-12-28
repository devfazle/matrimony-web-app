<!-- ==========================================
         START: Sidebar Component
         Highly polished, dark-green sticky navigation
         ========================================== -->
    <div class="sidebar-wrapper" id="sidebar">
        <!-- Brand Logo / Identity -->
        <a href="index.html" class="sidebar-brand">
            <i class="bi bi-asterisk"></i>
            <span>Cat Matrimony</span>
            <span class="sidebar-brand-badge">PRO</span>
        </a>
        
        <!-- Navigation Menu -->
        <div class="flex-grow-1 overflow-y-auto">
            <!-- Group: MENU -->
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">MENU</div>
                <ul class="sidebar-menu-list">
                    
                    <!-- Dashboard -->
                    <li class="sidebar-menu-item">
                        <a href="index.html" class="sidebar-menu-link {{ request()->routeIs('dashboard') ? 'active' : 'collapsed' }}" id="menu-dashboard">
                            <i data-lucide="layout-dashboard"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <!-- Apps Accordion -->
                    <li class="sidebar-menu-item">
                        <a href="#menu-apps" class="sidebar-menu-link {{ request()->routeIs('genders.*', 'marital-statuses.*', 'religions.*', 'castes.*', 'mother-tongues.*', 'subscription-plans.*', 'countries.*', 'districts.*', 'divisions.*') ? 'active' : 'collapsed' }}" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="menu-apps" id="menu-apps-header">
                            <i data-lucide="grid"></i>
                            <span>Master Data</span>
                            <i class="bi bi-chevron-down dropdown-caret"></i>
                        </a>
                        <div class="collapse {{ request()->routeIs('genders.*', 'marital-statuses.*', 'religions.*', 'castes.*', 'mother-tongues.*', 'subscription-plans.*', 'countries.*', 'districts.*', 'divisions.*') ? 'show' : '' }}" id="menu-apps">
                            <ul class="sidebar-submenu">
                                <li><a href="{{ route('genders.index') }}" class="sidebar-submenu-link {{ request()->routeIs('genders.*') ? 'active' : '' }}">Gender</a></li>
                                <li><a href="{{ route('marital-statuses.index') }}" class="sidebar-submenu-link {{ request()->routeIs('marital-statuses.*') ? 'active' : '' }}">Marital Status</a></li>
                                <li><a href="{{ route('religions.index') }}" class="sidebar-submenu-link {{ request()->routeIs('religions.*') ? 'active' : '' }}">Religion</a></li>
                                <li><a href="{{ route('castes.index') }}" class="sidebar-submenu-link {{ request()->routeIs('castes.*') ? 'active' : '' }}">Caste</a></li>
                                <li><a href="{{ route('mother-tongues.index') }}" class="sidebar-submenu-link {{ request()->routeIs('mother-tongues.*') ? 'active' : '' }}">Mother Tongue</a></li>
                                <li><a href="{{ route('subscription-plans.index') }}" class="sidebar-submenu-link {{ request()->routeIs('subscription-plans.*') ? 'active' : '' }}">Subscription Plan</a></li>
                                <li><a href="{{ route('countries.index') }}" class="sidebar-submenu-link {{ request()->routeIs('countries.*') ? 'active' : '' }}">Country</a></li>
                                <li><a href="{{ route('districts.index') }}" class="sidebar-submenu-link {{ request()->routeIs('districts.*') ? 'active' : '' }}">District</a></li>
                                <li><a href="{{ route('divisions.index') }}" class="sidebar-submenu-link {{ request()->routeIs('divisions.*') ? 'active' : '' }}">Division</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Contacts Accordion -->
                    <li class="sidebar-menu-item">
                        <a href="#menu-contacts" class="sidebar-menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="menu-contacts" id="menu-contacts-header">
                            <i data-lucide="users"></i>
                            <span>Profile</span>
                            <i class="bi bi-chevron-down dropdown-caret"></i>
                        </a>
                        <div class="collapse " id="menu-contacts">
                            <ul class="sidebar-submenu">
                                <li><a href="page-user-grid.html" class="sidebar-submenu-link ">User Grid</a></li>
                                <li><a href="page-user-list.html" class="sidebar-submenu-link ">User List</a></li>
                                <li><a href="page-profile.html" class="sidebar-submenu-link ">Profile</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Email Accordion -->
                    <li class="sidebar-menu-item">
                        <a href="#menu-email" class="sidebar-menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="menu-email" id="menu-email-header">
                            <i data-lucide="mail"></i>
                            <span>Email</span>
                            <i class="bi bi-chevron-down dropdown-caret"></i>
                        </a>
                        <div class="collapse " id="menu-email">
                            <ul class="sidebar-submenu">
                                <li><a href="page-email-inbox.html" class="sidebar-submenu-link ">Inbox</a></li>
                                <li><a href="page-email-read.html" class="sidebar-submenu-link ">Read Email</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Invoices Accordion -->
                    <li class="sidebar-menu-item">
                        <a href="#menu-invoices" class="sidebar-menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="menu-invoices" id="menu-invoices-header">
                            <i data-lucide="receipt"></i>
                            <span>Invoices</span>
                            <i class="bi bi-chevron-down dropdown-caret"></i>
                        </a>
                        <div class="collapse " id="menu-invoices">
                            <ul class="sidebar-submenu">
                                <li><a href="page-invoice-list.html" class="sidebar-submenu-link ">Invoice List</a></li>
                                <li><a href="page-invoice-detail.html" class="sidebar-submenu-link ">Invoice Detail</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Authentication Accordion -->
                    <li class="sidebar-menu-item">
                        <a href="#menu-auth" class="sidebar-menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="menu-auth" id="menu-auth-header">
                            <i data-lucide="shield-check"></i>
                            <span>Authentication</span>
                            <i class="bi bi-chevron-down dropdown-caret"></i>
                        </a>
                        <div class="collapse " id="menu-auth">
                            <ul class="sidebar-submenu">
                                <li><a href="auth-login.html" class="sidebar-submenu-link ">Login</a></li>
                                <li><a href="auth-register.html" class="sidebar-submenu-link ">Register</a></li>
                                <li><a href="auth-recover-password.html" class="sidebar-submenu-link ">Recover Password</a></li>
                                <li><a href="auth-lock-screen.html" class="sidebar-submenu-link ">Lock Screen</a></li>
                                <li><a href="auth-logout.html" class="sidebar-submenu-link ">Logout</a></li>
                                <li><a href="auth-confirm-mail.html" class="sidebar-submenu-link ">Confirm Mail</a></li>
                                <li><a href="auth-email-verification.html" class="sidebar-submenu-link ">Email Verification</a></li>
                                <li><a href="auth-two-step-verification.html" class="sidebar-submenu-link ">Two Step Verification</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Pages Accordion -->
                    <li class="sidebar-menu-item">
                        <a href="#menu-pages" class="sidebar-menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="menu-pages" id="menu-pages-header">
                            <i data-lucide="file-text"></i>
                            <span>Pages</span>
                            <i class="bi bi-chevron-down dropdown-caret"></i>
                        </a>
                        <div class="collapse " id="menu-pages">
                            <ul class="sidebar-submenu">
                                <li><a href="page-blank.html" class="sidebar-submenu-link ">Starter Page</a></li>
                                <li><a href="page-maintenance.html" class="sidebar-submenu-link ">Maintenance</a></li>
                                <li><a href="page-coming-soon.html" class="sidebar-submenu-link ">Coming Soon</a></li>
                                <li><a href="page-faqs.html" class="sidebar-submenu-link ">FAQs</a></li>
                                <li><a href="page-pricelist.html" class="sidebar-submenu-link ">Pricing</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Error Accordion -->
                    <li class="sidebar-menu-item">
                        <a href="#menu-error" class="sidebar-menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="menu-error" id="menu-error-header">
                            <i data-lucide="alert-triangle"></i>
                            <span>Error</span>
                            <i class="bi bi-chevron-down dropdown-caret"></i>
                        </a>
                        <div class="collapse " id="menu-error">
                            <ul class="sidebar-submenu">
                                <li><a href="error-404.html" class="sidebar-submenu-link ">Error 404</a></li>
                                <li><a href="error-500.html" class="sidebar-submenu-link ">Error 500</a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Group: Components -->
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Components</div>
                <ul class="sidebar-menu-list">
                    
                    <!-- UI Elements Accordion -->
                    <li class="sidebar-menu-item">
                        <a href="#menu-ui" class="sidebar-menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="menu-ui" id="menu-ui-header">
                            <i data-lucide="layers"></i>
                            <span>UI Elements</span>
                            <i class="bi bi-chevron-down dropdown-caret"></i>
                        </a>
                        <div class="collapse " id="menu-ui">
                            <ul class="sidebar-submenu">
                                <li><a href="ui-alerts.html" class="sidebar-submenu-link ">Alerts</a></li>
                                <li><a href="ui-buttons.html" class="sidebar-submenu-link ">Buttons</a></li>
                                <li><a href="ui-cards.html" class="sidebar-submenu-link ">Cards</a></li>
                                <li><a href="ui-generals.html" class="sidebar-submenu-link ">General UI</a></li>
                                <li><a href="ui-images.html" class="sidebar-submenu-link ">Images</a></li>
                                <li><a href="ui-modals.html" class="sidebar-submenu-link ">Modals</a></li>
                                <li><a href="ui-progress.html" class="sidebar-submenu-link ">Progress</a></li>
                                <li><a href="ui-tabs-accordions.html" class="sidebar-submenu-link ">Tabs &amp; Accordions</a></li>
                                <li><a href="ui-tooltip-popover.html" class="sidebar-submenu-link ">Tooltips &amp; Popovers</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Forms & Input Accordion -->
                    <li class="sidebar-menu-item">
                        <a href="#menu-forms" class="sidebar-menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="menu-forms" id="menu-forms-header">
                            <i data-lucide="edit-3"></i>
                            <span>Forms &amp; Input</span>
                            <i class="bi bi-chevron-down dropdown-caret"></i>
                        </a>
                        <div class="collapse " id="menu-forms">
                            <ul class="sidebar-submenu">
                                <li><a href="form-general.html" class="sidebar-submenu-link ">General Elements</a></li>
                                <li><a href="form-advanced.html" class="sidebar-submenu-link ">Advanced Elements</a></li>
                                <li><a href="form-validation.html" class="sidebar-submenu-link ">Validation</a></li>
                                <li><a href="form-quilljs.html" class="sidebar-submenu-link ">QuillJS Editor</a></li>
                                <li><a href="form-file-uploads.html" class="sidebar-submenu-link ">File Uploads</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Tables Accordion -->
                    <li class="sidebar-menu-item">
                        <a href="#menu-tables" class="sidebar-menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="menu-tables" id="menu-tables-header">
                            <i data-lucide="table"></i>
                            <span>Tables</span>
                            <i class="bi bi-chevron-down dropdown-caret"></i>
                        </a>
                        <div class="collapse " id="menu-tables">
                            <ul class="sidebar-submenu">
                                <li><a href="table-basic.html" class="sidebar-submenu-link ">Basic Tables</a></li>
                                <li><a href="table-datatables.html" class="sidebar-submenu-link ">Datatables</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Icons Accordion -->
                    <li class="sidebar-menu-item">
                        <a href="#menu-icons" class="sidebar-menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="menu-icons" id="menu-icons-header">
                            <i data-lucide="smile"></i>
                            <span>Icons</span>
                            <i class="bi bi-chevron-down dropdown-caret"></i>
                        </a>
                        <div class="collapse " id="menu-icons">
                            <ul class="sidebar-submenu">
                                <li><a href="icon-bootstrap.html" class="sidebar-submenu-link ">Bootstrap</a></li>
                                <li><a href="icon-boxicons.html" class="sidebar-submenu-link ">Boxicons</a></li>
                                <li><a href="icon-lucide.html" class="sidebar-submenu-link ">Lucide</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Charts Accordion -->
                    <li class="sidebar-menu-item">
                        <a href="#menu-charts" class="sidebar-menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="menu-charts" id="menu-charts-header">
                            <i data-lucide="bar-chart-2"></i>
                            <span>Charts</span>
                            <i class="bi bi-chevron-down dropdown-caret"></i>
                        </a>
                        <div class="collapse " id="menu-charts">
                            <ul class="sidebar-submenu">
                                <li><a href="chart-apexcharts.html" class="sidebar-submenu-link ">Apexcharts</a></li>
                                <li><a href="chart-chartjs.html" class="sidebar-submenu-link ">Chartjs</a></li>
                                <li><a href="chart-knob.html" class="sidebar-submenu-link ">Jquery Knob</a></li>
                                <li><a href="chart-sparkline.html" class="sidebar-submenu-link ">Sparkline</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Extended UI Accordion -->
                    <li class="sidebar-menu-item">
                        <a href="#menu-extended" class="sidebar-menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="menu-extended" id="menu-extended-header">
                            <i data-lucide="cpu"></i>
                            <span>Extended UI</span>
                            <i class="bi bi-chevron-down dropdown-caret"></i>
                        </a>
                        <div class="collapse " id="menu-extended">
                            <ul class="sidebar-submenu">
                                <li><a href="ui-extended-lightbox.html" class="sidebar-submenu-link ">Lightbox</a></li>                                <li><a href="ui-extended-sweetalert2.html" class="sidebar-submenu-link ">SweetAlert 2</a></li>
                                <li><a href="ui-extended-rating.html" class="sidebar-submenu-link ">Rating</a></li>
                                <li><a href="ui-extended-notification.html" class="sidebar-submenu-link ">Notification</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Maps Accordion -->
                    <li class="sidebar-menu-item">
                        <a href="#menu-maps" class="sidebar-menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="menu-maps" id="menu-maps-header">
                            <i data-lucide="map-pin"></i>
                            <span>Maps</span>
                            <i class="bi bi-chevron-down dropdown-caret"></i>
                        </a>
                        <div class="collapse " id="menu-maps">
                            <ul class="sidebar-submenu">
                                <li><a href="maps-google.html" class="sidebar-submenu-link ">Google</a></li>
                                <li><a href="maps-vector.html" class="sidebar-submenu-link ">Vector</a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Sidebar Profile Card (Dynamic Footer) -->
        <div class="sidebar-profile">
            <img src="assets/images/avatar.png" alt="Administrator" class="sidebar-profile-img" onerror="this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&amp;w=256&amp;auto=format&amp;fit=crop'">
            <div class="sidebar-profile-info">
                <div class="sidebar-profile-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-profile-email"><a href="cdn-cgi/l/email-protection.html" class="__cf_email__" data-cfemail="f8999c959196b89d95999194d69b9795">[email&#160;protected]</a></div>
            </div>
        </div>
    </div>
    <!-- ==========================================
         END: Sidebar Component
         ========================================== -->