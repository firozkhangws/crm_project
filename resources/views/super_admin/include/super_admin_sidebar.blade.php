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
                <a href="{{route('dashboard')}}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg width="14" height="14" viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M7.77778 14V6.22222H14V14H7.77778ZM0 7.77778V0H6.22222V7.77778H0ZM4.66667 6.22222V1.55556H1.55556V6.22222H4.66667ZM0 14V9.33333H6.22222V14H0ZM1.55556 12.4444H4.66667V10.8889H1.55556V12.4444ZM9.33333 12.4444H12.4444V7.77778H9.33333V12.4444ZM7.77778 0H14V4.66667H7.77778V0ZM9.33333 1.55556V3.11111H12.4444V1.55556H9.33333Z" />
                    </svg>
                    <span>DASHBOARD</span>
                </a>

                <a href="{{route('companies.index')}}" class="nav-link {{ request()->routeIs('companies.index') ? 'active' : '' }}"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M0.571533 11.429C0.571533 10.7978 1.08321 10.2861 1.71439 10.2861H3.42868C4.05986 10.2861 4.57153 10.7978 4.57153 11.429V14.2861C4.57153 14.9173 4.05986 15.429 3.42868 15.429H1.71439C1.08321 15.429 0.571533 14.9173 0.571533 14.2861V11.429ZM3.42868 11.6576C3.42868 11.5313 3.32634 11.429 3.2001 11.429H1.94296C1.81673 11.429 1.71439 11.5313 1.71439 11.6576V14.0576C1.71439 14.1838 1.81673 14.2861 1.94296 14.2861H3.2001C3.32634 14.2861 3.42868 14.1838 3.42868 14.0576V11.6576Z" />
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M5.71428 1.71421C5.71428 1.08302 6.22594 0.57135 6.85714 0.57135H8.57142C9.20262 0.57135 9.71428 1.08302 9.71428 1.71421V14.2856C9.71428 14.9168 9.20262 15.4285 8.57142 15.4285H6.85714C6.22594 15.4285 5.71428 14.9168 5.71428 14.2856V1.71421ZM8.57142 1.94278C8.57142 1.81654 8.46908 1.71421 8.34285 1.71421H7.08571C6.95948 1.71421 6.85714 1.81654 6.85714 1.94278V14.0571C6.85714 14.1833 6.95948 14.2856 7.08571 14.2856H8.34285C8.46908 14.2856 8.57142 14.1833 8.57142 14.0571V1.94278Z" />
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M10.8572 6.28544C10.8572 5.65425 11.3688 5.14258 12 5.14258H13.7143C14.3455 5.14258 14.8572 5.65425 14.8572 6.28544V14.2854C14.8572 14.9166 14.3455 15.4283 13.7143 15.4283H12C11.3688 15.4283 10.8572 14.9166 10.8572 14.2854V6.28544ZM13.7143 6.51401C13.7143 6.38778 13.612 6.28544 13.4857 6.28544H12.2286C12.1024 6.28544 12 6.38778 12 6.51401V14.0569C12 14.1831 12.1024 14.2854 12.2286 14.2854H13.4857C13.612 14.2854 13.7143 14.1831 13.7143 14.0569V6.51401Z" />
                    </svg>
                    <span> Companies</span></a>
                <a href="{{route('tickets.index')}}" class="nav-link {{ request()->routeIs('tickets.index') ? 'active' : '' }}"><svg xmlns="http://www.w3.org/2000/svg" width="16"
                        height="16" fill="currentColor" class="bi bi-ticket" viewBox="0 0 16 16">
                        <path
                            d="M0 4.5A1.5 1.5 0 0 1 1.5 3h13A1.5 1.5 0 0 1 16 4.5V6a.5.5 0 0 1-.5.5 1.5 1.5 0 0 0 0 3 .5.5 0 0 1 .5.5v1.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 11.5V10a.5.5 0 0 1 .5-.5 1.5 1.5 0 1 0 0-3A.5.5 0 0 1 0 6zM1.5 4a.5.5 0 0 0-.5.5v1.05a2.5 2.5 0 0 1 0 4.9v1.05a.5.5 0 0 0 .5.5h13a.5.5 0 0 0 .5-.5v-1.05a2.5 2.5 0 0 1 0-4.9V4.5a.5.5 0 0 0-.5-.5z" />
                    </svg><span>Tickets</span></a>

                <div class="section-title">Management</div>
                  <a href="{{route('packages.index')}}" class="nav-link {{ request()->routeIs('packages.index') ? 'active' : '' }}"><svg width="20" height="20" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M21 8l-9-5-9 5v8l9 5 9-5V8zm-9-3.3L18.74 8 12 11.3 5.26 8 12 4.7zM5 9.5l6 3.3v6.2l-6-3.3V9.5zm14 0v6.2l-6 3.3v-6.2l6-3.3z" />
                    </svg> <span>Packages & Billing</span></a>
                    <a href="{{route('reports.index')}}" class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}"><svg width="20" height="20" viewBox="0 0 24 24">
                        <path d="M3 3h2v18H3V3zm16 6h2v12h-2V9zM11 13h2v8h-2v-8zM7 9h2v12H7V9zm8-4h2v16h-2V5z"
                            fill="currentColor" />
                    </svg> <span>Reports</span></a>
      
                <a href="{{route('system.management')}}" class="nav-link {{ request()->routeIs('system.management') ? 'active' : '' }}"><svg width="20" height="20 " viewBox="0 0 24 24">
                        <path d="M3 4h18v12H3V4zm2 2v8h14V6H5zm4 12h6v2H9v-2z" fill="currentColor" />
                    </svg> <span>System Management</span></a>

                <div class="section-title">Configuration</div>
                <a href="{{route('knowledge.base')}}" class="nav-link {{ request()->routeIs('knowledge.base') ? 'active' : '' }}"><svg width="20" height="20" viewBox="0 0 24 24">
                        <path
                            d="M4 3h12a2 2 0 0 1 2 2v14a1 1 0 0 1-1.5.87L12 17.5l-4.5 2.37A1 1 0 0 1 6 19V5a2 2 0 0 0-2-2z"
                            fill="currentColor" />
                    </svg> <span>Knowledge Base</span></a>
                <a href="{{route('login.ui.subdomain')}}" class="nav-link {{ request()->routeIs('login.ui.subdomain') ? 'active' : '' }}"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                        fill="currentColor" class="bi bi-box-arrow-in-right" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M6 3.5a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-2a.5.5 0 0 0-1 0v2A1.5 1.5 0 0 0 6.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-8A1.5 1.5 0 0 0 5 3.5v2a.5.5 0 0 0 1 0z" />
                        <path fill-rule="evenodd"
                            d="M11.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H1.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z" />
                    </svg><span> Login UI & Subdomain</span></a>
                <a href="{{route('ai.auto.reply')}}" class="nav-link {{ request()->routeIs('ai.auto.reply') ? 'active' : '' }}"><svg width="25" height="25" viewBox="0 0 24 24">
                        <path d="M12 2l2.5 5L20 9l-5.5 2L12 16l-2.5-5L4 9l5.5-2L12 2z" fill="currentColor" />
                    </svg> <span> AI & Auto Reply </span></a>
                <a href="#" class="nav-link"><svg width="25" height="25" viewBox="0 0 24 24">
                        <path d="M5 20h14v-2H5v2zM12 2l5 5h-3v6h-4V7H7l5-5z" fill="currentColor" />
                    </svg><span> Publishing & Region </span></a>
            </nav>
    </aside>