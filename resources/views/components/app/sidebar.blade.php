<style>
    .navbar-vertical .navbar-nav>.nav-item .nav-link.active {
        color: #ffffff;
        font-weight: 600;
        background-color: rgb(30, 41, 59);
        /* slate-800 */
        border-radius: 0.375rem;
        /* rounded-md */
        padding: 0.5rem 1rem;
    }

    .navbar-vertical .navbar-nav>.nav-item .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.1);
        /* subtle hover */
        color: #ffffff;
        border-radius: 0.375rem;
    }

    .navbar-vertical .navbar-nav>.nav-item .nav-link {
        transition: all 0.3s ease;
    }

    /* Ensure all SVG icons are white */
    .navbar-vertical .nav-link svg {
        stroke: #ffffff;
    }

    /* Active state icons should also be white */
    .navbar-vertical .nav-link.active svg {
        stroke: #ffffff;
    }

    /* Submenu icons */
    .navbar-vertical .nav-collapse .nav-link svg {
        stroke: rgba(255, 255, 255, 0.5);
    }

    .navbar-vertical .nav-collapse .nav-link.bg-white svg {
        stroke: #1e293b;
        /* slate-800 for active submenu items */
    }
</style>
<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 bg-slate-900 fixed-start " id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
            aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand d-flex align-items-center m-0" href="javascript:void(0)" target="_blank">
            <span class="font-weight-bold text-lg">{{ 'Hello Admin!' }}</span>
        </a>
    </div>
    <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
        <ul class="navbar-nav">
            {{-- <li class="nav-item">
                <a class="nav-link {{ is_current_route('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li> --}}

            <!-- <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.category') ? 'active' : '' }}"
                    href="{{ route('admin.category') }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path
                                d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z">
                            </path>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Menu Items</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.trips') ? 'active' : '' }}"
                    href="{{ route('admin.trips') }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Tours</span>
                </a>
            </li> -->


            @php
                $isCustomSection = is_current_route('admin.custom');
                $currentSection = request('section');
            @endphp

            <!-- <li class="nav-item">
                <a class="nav-link d-flex align-items-center justify-content-between {{ $isCustomSection ? '' : 'collapsed' }}"
                    data-bs-toggle="collapse" href="#dataMenu" role="button"
                    aria-expanded="{{ $isCustomSection ? 'true' : 'false' }}" aria-controls="dataMenu"
                    style="color: #ffffff; font-weight: 500;">
                    <div class="d-flex align-items-center">
                        <div
                            class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center me-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 3h18v18H3z"></path>
                                <path d="M18 8h1"></path>
                                <path d="M18 12h1"></path>
                                <path d="M18 16h1"></path>
                                <path d="M6 8h1"></path>
                                <path d="M6 12h1"></path>
                                <path d="M6 16h1"></path>
                                <path d="M10 8h1"></path>
                                <path d="M10 12h1"></path>
                                <path d="M10 16h1"></path>
                                <path d="M14 8h1"></path>
                                <path d="M14 12h1"></path>
                                <path d="M14 16h1"></path>
                            </svg>
                        </div>
                        <span class="nav-link-text">Menu</span>
                    </div>
                    <i class="fas fa-chevron-down" style="font-size: 12px; color: #ffffff;"></i>
                </a>

                <div class="collapse {{ $isCustomSection ? 'show' : '' }}" id="dataMenu">
                    <ul class="nav flex-column ms-4">
                        <li class="nav-item">
                            <a class="nav-link py-2 px-3 rounded {{ $currentSection === 'home' ? 'bg-white text-dark fw-bold' : 'text-white-50' }}"
                                href="{{ route('admin.custom', ['section' => 'home']) }}">
                                -
                                Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2 px-3 rounded {{ $currentSection === 'about' ? 'bg-white text-dark fw-bold' : 'text-white-50' }}"
                                href="{{ route('admin.custom', ['section' => 'about']) }}">
                                -
                                About
                            </a>
                        </li>
                        @php
                            $categories = App\Models\Category::select('name', 'slug')->get();
                        @endphp

                        @if (count($categories))
                            @foreach ($categories as $section)
                                <li class="nav-item">
                                    <a class="nav-link py-2 px-3 rounded {{ $currentSection === $section->slug ? 'bg-white text-dark fw-bold' : 'text-white-50' }}"
                                        href="{{ route('admin.custom', ['section' => $section->slug]) }}">
                                        -
                                        {{ $section->name }}
                                    </a>
                                </li>
                            @endforeach
                        @endif
                        {{-- <li class="nav-item">
                            <a class="nav-link py-2 px-3 rounded {{ $currentSection === 'power' ? 'bg-white text-dark fw-bold' : 'text-white-50' }}"
                                href="{{ route('admin.data', ['category' => 'power']) }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                    viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M3 3h18v18H3z"></path>
                                    <path d="M18 8h1"></path>
                                    <path d="M18 12h1"></path>
                                    <path d="M18 16h1"></path>
                                    <path d="M6 8h1"></path>
                                    <path d="M6 12h1"></path>
                                    <path d="M6 16h1"></path>
                                    <path d="M10 8h1"></path>
                                    <path d="M10 12h1"></path>
                                    <path d="M10 16h1"></path>
                                    <path d="M14 8h1"></path>
                                    <path d="M14 12h1"></path>
                                    <path d="M14 16h1"></path>
                                </svg>
                                Power Sector
                            </a>
                        </li> --}}
                    </ul>
                </div>
            </li> -->
            {{-- <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.cms.homepage.who-we-are') ? 'active' : '' }}"
                    href="{{ route('admin.cms.homepage.who-we-are') }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path
                                d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z">
                            </path>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Home Page CMS</span>
                </a>
            </li> --}}

            {{-- <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.custom', ['section' => 'home']) ? 'active' : '' }}"
                    href="{{ route('admin.custom', ['section' => 'home']) }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path
                                d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z">
                            </path>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Home Page Sections</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.custom', ['section' => 'about']) ? 'active' : '' }}"
                    href="{{ route('admin.custom', ['section' => 'about']) }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path
                                d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z">
                            </path>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">About Sections</span>
                </a>
            </li> --}}

            <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.blogs') ? 'active' : '' }}"
                    href="{{ route('admin.blogs') }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            viewBox="0 0 24 24">
                            <path d="M10 13a5 5 0 0 1 0-7l1-1a5 5 0 0 1 7 7l-1 1"></path>
                            <path d="M14 11a5 5 0 0 1 0 7l-1 1a5 5 0 0 1-7-7l1-1"></path>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Blogs</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.pages') ? 'active' : '' }}"
                    href="{{ route('admin.pages') }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            viewBox="0 0 24 24">
                            <path d="M10 13a5 5 0 0 1 0-7l1-1a5 5 0 0 1 7 7l-1 1"></path>
                            <path d="M14 11a5 5 0 0 1 0 7l-1 1a5 5 0 0 1-7-7l1-1"></path>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Static Pages</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.slider') ? 'active' : '' }}"
                    href="{{ route('admin.slider') }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            viewBox="0 0 24 24">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                            <line x1="3" y1="9" x2="21" y2="9"/>
                            <line x1="9" y1="21" x2="9" y2="9"/>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Sliders</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.instructor') ? 'active' : '' }}"
                    href="{{ route('admin.instructor') }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            viewBox="0 0 24 24">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Instructors</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.course') ? 'active' : '' }}"
                    href="{{ route('admin.course') }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            viewBox="0 0 24 24">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Courses</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.selected-student') ? 'active' : '' }}"
                    href="{{ route('admin.selected-student') }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            viewBox="0 0 24 24">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="8.5" cy="7" r="4"></circle>
                            <polyline points="17 11 19 13 23 9"></polyline>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Selected Students</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.student') ? 'active' : '' }}"
                    href="{{ route('admin.student') }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            viewBox="0 0 24 24">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Students Module</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.fee') ? 'active' : '' }}"
                    href="{{ route('admin.fee') }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                         <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            viewBox="0 0 24 24">
                            <rect x="2" y="5" width="20" height="14" rx="2" />
                            <line x1="2" y1="10" x2="22" y2="10" />
                            <line x1="12" y1="15" x2="12" y2="15" />
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Fee Details</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.gallery') ? 'active' : '' }}"
                    href="{{ route('admin.gallery') }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            viewBox="0 0 24 24">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                            <circle cx="8.5" cy="8.5" r="1.5"/>
                            <polyline points="21 15 16 10 5 21"/>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Gallery</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.queries') ? 'active' : '' }}"
                    href="{{ route('admin.queries') }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Queries</span>
                </a>
            </li>



            {{-- <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.trips') ? 'active' : '' }}"
                    href="{{ route('admin.trips') }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Trips</span>
                </a>
            </li> --}}

            {{-- Settings --}}

            <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.links') ? 'active' : '' }}"
                    href="{{ route('admin.links') }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            viewBox="0 0 24 24">
                            <path d="M10 13a5 5 0 0 1 0-7l1-1a5 5 0 0 1 7 7l-1 1"></path>
                            <path d="M14 11a5 5 0 0 1 0 7l-1 1a5 5 0 0 1-7-7l1-1"></path>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Social Links</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ is_current_route('admin.admin-setting') ? 'active' : '' }}"
                    href="{{ route('admin.admin-setting') }}">
                    <div
                        class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path
                                d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z">
                            </path>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Settings</span>
                </a>
            </li>
        </ul>
    </div>
</aside>
