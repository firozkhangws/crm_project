    <header class="top-header">
                <div class="header-left">
                    <button class="mobile-toggle" id="sidebar-open">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div class="mobile-logo">
                        <div class="headerheloc">
                            <div class="search-boxhsyhe">
                                <input type="text" placeholder="Search Here">
                                <span class="icon"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M12.0208 11.0777L14.8762 13.9323L13.9328 14.8757L11.0782 12.0203C10.016 12.8718 8.69483 13.3349 7.3335 13.333C4.0215 13.333 1.3335 10.645 1.3335 7.33301C1.3335 4.02101 4.0215 1.33301 7.3335 1.33301C10.6455 1.33301 13.3335 4.02101 13.3335 7.33301C13.3354 8.69434 12.8723 10.0155 12.0208 11.0777ZM10.6835 10.583C11.5296 9.71293 12.0021 8.54663 12.0002 7.33301C12.0002 4.75434 9.9115 2.66634 7.3335 2.66634C4.75483 2.66634 2.66683 4.75434 2.66683 7.33301C2.66683 9.91101 4.75483 11.9997 7.3335 11.9997C8.54712 12.0016 9.71342 11.5291 10.5835 10.683L10.6835 10.583Z"
                                            fill="#007AFF" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="header-right">
               <div class="sharchmediya">
                        <div class="search-containerde">
                            <div class="search-box-icon" onclick="toggleSearch()">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12.0208 11.0777L14.8762 13.9323L13.9328 14.8757L11.0782 12.0203C10.016 12.8718 8.69483 13.3349 7.3335 13.333C4.0215 13.333 1.3335 10.645 1.3335 7.33301C1.3335 4.02101 4.0215 1.33301 7.3335 1.33301C10.6455 1.33301 13.3335 4.02101 13.3335 7.33301C13.3354 8.69434 12.8723 10.0155 12.0208 11.0777ZM10.6835 10.583C11.5296 9.71293 12.0021 8.54663 12.0002 7.33301C12.0002 4.75434 9.9115 2.66634 7.3335 2.66634C4.75483 2.66634 2.66683 4.75434 2.66683 7.33301C2.66683 9.91101 4.75483 11.9997 7.3335 11.9997C8.54712 12.0016 9.71342 11.5291 10.5835 10.683L10.6835 10.583Z"
                                        fill="#007AFF"></path>
                                </svg>
                            </div>

                            <div class="search-dropdown" id="searchDropdown">
                                <input type="text" placeholder="Search..." />
                                <button>
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M12.0208 11.0777L14.8762 13.9323L13.9328 14.8757L11.0782 12.0203C10.016 12.8718 8.69483 13.3349 7.3335 13.333C4.0215 13.333 1.3335 10.645 1.3335 7.33301C1.3335 4.02101 4.0215 1.33301 7.3335 1.33301C10.6455 1.33301 13.3335 4.02101 13.3335 7.33301C13.3354 8.69434 12.8723 10.0155 12.0208 11.0777ZM10.6835 10.583C11.5296 9.71293 12.0021 8.54663 12.0002 7.33301C12.0002 4.75434 9.9115 2.66634 7.3335 2.66634C4.75483 2.66634 2.66683 4.75434 2.66683 7.33301C2.66683 9.91101 4.75483 11.9997 7.3335 11.9997C8.54712 12.0016 9.71342 11.5291 10.5835 10.683L10.6835 10.583Z"
                                            fill="#fff"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                    </div>
                    @php
                        $admin = Auth::guard('admin')->user();
                    @endphp
                    <div class="profile-wrapper" id="profile-wrapper">
                        <div class="profile-pill">
                            <img src="{{asset('asset/image/profileimg.jpg')}}" alt="Profile">
                            <div class="super_admin">
                                <span class="profile-name">{{ $admin->name ?? 'Guest User' }}</span>
                                <p> {{ $admin->name ?? 'Guest User' }}</p>
                            </div>
                        </div>
                        <div class="dropdown-panel profile-panel">
                            <div class="profile-info">
                                <strong>{{ $admin->name ?? 'Guest User' }}</strong>
                                <p>{{ $admin->email ?? 'No Email Found' }}</p>
                            </div>
                            <hr class="dsadqwq">
                            <a href="#" class="panel-link"><i class="fa-solid fa-user"></i> Account settings</a>
                            <a href="#" class="panel-link"><i class="fa-solid fa-star"></i> Partner program</a>
                            <hr>
                            <a href="{{route('user.logout')}}" class="panel-link logout"><i class="fa-solid fa-sign-out"></i> Logout</a>
                        </div>
                    </div>
                </div>
    </header>