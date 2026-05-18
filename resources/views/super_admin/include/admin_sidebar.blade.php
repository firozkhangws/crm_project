    <aside class="sidebar" id="sidebar">
            <div class="sidebar-top">
                <div class="user-selector" id="user-site-dropdown">
                    <button class="site-trigger">
                        <a href="#"> <img src="{{asset('asset/image/logowhite.png')}}" alt="logowhite"></a>
                    </button>
                </div>
                <button class="mobile-close" id="sidebar-close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <nav class="sidebar-nav">
                <div class="section-title">MAIN</div>
                    <a href="{{route('admin.dashboard')}}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg width="14" height="14" viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M7.77778 14V6.22222H14V14H7.77778ZM0 7.77778V0H6.22222V7.77778H0ZM4.66667 6.22222V1.55556H1.55556V6.22222H4.66667ZM0 14V9.33333H6.22222V14H0ZM1.55556 12.4444H4.66667V10.8889H1.55556V12.4444ZM9.33333 12.4444H12.4444V7.77778H9.33333V12.4444ZM7.77778 0H14V4.66667H7.77778V0ZM9.33333 1.55556V3.11111H12.4444V1.55556H9.33333Z" />
                    </svg>
                    <span>DASHBOARD</span>
                </a>
                <a href="{{route('admin.employees')}}" class="nav-link {{ request()->routeIs('admin.employees') ? 'active' : '' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                        stroke="currentColor" fill="currentColor">

                        <!-- Center Person -->
                        <circle cx="12" cy="7" r="3" />
                        <path d="M5 20C5 16.6863 8.13401 14 12 14C15.866 14 19 16.6863 19 20" />

                        <!-- Left Person -->
                        <circle cx="5" cy="9" r="2" />
                        <path d="M2 20C2 17.7909 3.79086 16 6 16" />

                        <!-- Right Person -->
                        <circle cx="19" cy="9" r="2" />
                        <path d="M22 20C22 17.7909 20.2091 16 18 16" />

                    </svg>
                    <span> Employees</span></a>
                    <a href="{{route('admin.all_clients')}}" class="nav-link {{ request()->routeIs('admin.all_clients') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-ticket" viewBox="0 0 16 16">

                        <path d="M3 3l10 10-4 1-1 4-5-5 1-4-1-1z" />
                        <circle cx="18" cy="5" r="1" />
                        <circle cx="21" cy="9" r="1" />
                        <circle cx="15" cy="9" r="1" />

                    </svg>
                    <span>Clients / Parties</span></a>
                    <a href="{{route('admin.all_tickets')}}" class="nav-link {{ request()->routeIs('admin.all_tickets') ? 'active' : '' }}"> <svg xmlns="http://www.w3.org/2000/svg" width="16"
                        height="16" fill="currentColor" class="bi bi-ticket" viewBox="0 0 16 16">
                        <path
                            d="M0 4.5A1.5 1.5 0 0 1 1.5 3h13A1.5 1.5 0 0 1 16 4.5V6a.5.5 0 0 1-.5.5 1.5 1.5 0 0 0 0 3 .5.5 0 0 1 .5.5v1.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 11.5V10a.5.5 0 0 1 .5-.5 1.5 1.5 0 1 0 0-3A.5.5 0 0 1 0 6zM1.5 4a.5.5 0 0 0-.5.5v1.05a2.5 2.5 0 0 1 0 4.9v1.05a.5.5 0 0 0 .5.5h13a.5.5 0 0 0 .5-.5v-1.05a2.5 2.5 0 0 1 0-4.9V4.5a.5.5 0 0 0-.5-.5z"
                            fill="currentColor" class="bi bi-ticket" />
                    </svg><span>Tickets</span></a>
                     <div class="section-title">Sales & Billing</div>
                <a href="{{route('admin.sales_reports')}}" class="nav-link {{ request()->routeIs('admin.sales_reports') ? 'active' : '' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24">
                        <path d="M3 3h2v18H3V3zm16 6h2v12h-2V9zM11 13h2v8h-2v-8zM7 9h2v12H7V9zm8-4h2v16h-2V5z"
                            fill="currentColor" />
                    </svg>
                    <span>Sales Reports</span></a>
                <a href="{{route('admin.invoices_billing')}}" class="nav-link {{ request()->routeIs('admin.invoices_billing') ? 'active' : '' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M21 8l-9-5-9 5v8l9 5 9-5V8zm-9-3.3L18.74 8 12 11.3 5.26 8 12 4.7zM5 9.5l6 3.3v6.2l-6-3.3V9.5zm14 0v6.2l-6 3.3v-6.2l6-3.3z" />
                    </svg>
                    <span>Invoices & Billing</span></a>
                <a href="{{route('admin.tally_reports')}}" class="nav-link {{ request()->routeIs('admin.tally_reports') ? 'active' : '' }}">

                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke-width="1.6"
                        stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">


                        <!-- Document -->
                        <path d="M6 3h9l5 5v13a1 1 0 0 1-1 1H6a1 " />
                        <!-- Fold -->
                        <path d="M14 3v5h5" />

                        <path d="M9 13h6" />
                        <path d="M9 17h4" />
                        <!-- Search Icon -->
                        <circle cx="10" cy="10" r="2.5" />
                        <path d="M12 12l2 2" />

                    </svg>
                    <span>Tally Reports</span></a>
                <div class="section-title">Inventory</div>
                <a href="{{route('admin.inventory_management')}}" class="nav-link {{ request()->routeIs('admin.inventory_management') ? 'active' : '' }}"><svg xmlns="http://www.w3.org/2000/svg" width="16"
                        height="16" fill="currentColor" class="bi bi-kanban" viewBox="0 0 16 16">
                        <path
                            d="M13.5 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-11a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zm-11-1a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z" />
                        <path
                            d="M6.5 3a1 1 0 0 1 1-1h1a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1a1 1 0 0 1-1-1zm-4 0a1 1 0 0 1 1-1h1a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1h-1a1 1 0 0 1-1-1zm8 0a1 1 0 0 1 1-1h1a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1h-1a1 1 0 0 1-1-1z" />
                    </svg>
                    <span>Inventory Management</span></a>
                <div class="section-title">Settings</div>
                <a href="{{route('admin.biometric_gps')}}" class="nav-link {{ request()->routeIs('admin.biometric_gps') ? 'active' : '' }}">

                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://w3.org">
                        <!-- Concentric Arc 1 -->
                        <path d="M12 8C10.8954 8 10 8.89543 10 10" stroke="black" stroke-width="2"
                            stroke-linecap="round" />
                        <!-- Concentric Arc 2 -->
                        <path d="M12 4C8.68629 4 6 6.68629 6 10" stroke="black" stroke-width="2"
                            stroke-linecap="round" />
                        <!-- Concentric Arc 3 -->
                        <path d="M12 0C6.47715 0 2 4.47715 2 10" stroke="black" stroke-width="2"
                            stroke-linecap="round" />
                        <!-- Navigation Arrow -->
                        <path d="M12 2L19 21L12 17L5 21L12 2Z" fill="black" />
                    </svg>

                    <span>Biometric & GPS</span></a>
                <a href="{{route('admin.whatsapp_settings')}}" class="nav-link {{ request()->routeIs('admin.whatsapp_settings') ? 'active' : '' }}"><svg xmlns="http://www.w3.org/2000/svg" width="16"
                        height="16" fill="currentColor" class="bi bi-gear-wide-connected" viewBox="0 0 16 16">
                        <path
                            d="M7.068.727c.243-.97 1.62-.97 1.864 0l.071.286a.96.96 0 0 0 1.622.434l.205-.211c.695-.719 1.888-.03 1.613.931l-.08.284a.96.96 0 0 0 1.187 1.187l.283-.081c.96-.275 1.65.918.931 1.613l-.211.205a.96.96 0 0 0 .434 1.622l.286.071c.97.243.97 1.62 0 1.864l-.286.071a.96.96 0 0 0-.434 1.622l.211.205c.719.695.03 1.888-.931 1.613l-.284-.08a.96.96 0 0 0-1.187 1.187l.081.283c.275.96-.918 1.65-1.613.931l-.205-.211a.96.96 0 0 0-1.622.434l-.071.286c-.243.97-1.62.97-1.864 0l-.071-.286a.96.96 0 0 0-1.622-.434l-.205.211c-.695.719-1.888.03-1.613-.931l.08-.284a.96.96 0 0 0-1.186-1.187l-.284.081c-.96.275-1.65-.918-.931-1.613l.211-.205a.96.96 0 0 0-.434-1.622l-.286-.071c-.97-.243-.97-1.62 0-1.864l.286-.071a.96.96 0 0 0 .434-1.622l-.211-.205c-.719-.695-.03-1.888.931-1.613l.284.08a.96.96 0 0 0 1.187-1.186l-.081-.284c-.275-.96.918-1.65 1.613-.931l.205.211a.96.96 0 0 0 1.622-.434zM12.973 8.5H8.25l-2.834 3.779A4.998 4.998 0 0 0 12.973 8.5m0-1a4.998 4.998 0 0 0-7.557-3.779l2.834 3.78zM5.048 3.967l-.087.065zm-.431.355A4.98 4.98 0 0 0 3.002 8c0 1.455.622 2.765 1.615 3.678L7.375 8zm.344 7.646.087.065z" />
                    </svg> <span> WhatsApp Settings</span></a>
                         <a href="#" class="nav-link"><svg xmlns="http://www.w3.org/2000/svg" width="20"
                        height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                        stroke-linejoin="round" viewBox="0 0 24 24">

                        <!-- User -->
                        <circle cx="8" cy="8" r="3" />
                        <path d="M2 20c0-4 3-6 6-6" />

                        <!-- Arrow -->
                        <path d="M12 12h8" />
                        <path d="M16 8l4 4-4 4" />

                    </svg> <span> Login UI </span></a>
                <a href="#" class="nav-link">
                    <svg width="14" height="14" viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M7.77778 14V6.22222H14V14H7.77778ZM0 7.77778V0H6.22222V7.77778H0ZM4.66667 6.22222V1.55556H1.55556V6.22222H4.66667ZM0 14V9.33333H6.22222V14H0ZM1.55556 12.4444H4.66667V10.8889H1.55556V12.4444ZM9.33333 12.4444H12.4444V7.77778H9.33333V12.4444ZM7.77778 0H14V4.66667H7.77778V0ZM9.33333 1.55556V3.11111H12.4444V1.55556H9.33333Z" />
                    </svg>
                    <span> Company Profile </span></a>

            </nav>
    </aside>