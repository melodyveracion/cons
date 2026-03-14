<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin - ConsoliData')</title>
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
    @include('auth.partials.no-cache-guard')
</head>

<body>
    <button type="button" class="sidebar-toggle" onclick="document.body.classList.toggle('sidebar-open')">
        Menu
    </button>

    <div class="sidebar-backdrop" onclick="document.body.classList.remove('sidebar-open')"></div>

    <div class="container">
        <aside class="sidebar">
            <div class="brand-row">
                <div class="brand-mark">
                    <div class="brand-copy">
                        <h2>ConsoliData</h2>
                        <small>Admin Portal</small>
                    </div>
                </div>

                <button type="button" class="sidebar-close" onclick="document.body.classList.remove('sidebar-open')" aria-label="Close sidebar">
                    X
                </button>
            </div>

            @php
            $ppmpOpen = request()->is('admin/ppmp*');
            $purchaseRequestOpen = request()->is('admin/validate-request*') || request()->is('admin/consolidated-request*');
            @endphp

            <nav class="sidebar-nav" aria-label="Admin navigation">
                <ul class="sidebar-menu">
                    <li class="sidebar-menu-item">
                        <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                            <span class="nav-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                                    <rect x="14" y="3" width="7" height="4" rx="1.5"></rect>
                                    <rect x="14" y="10" width="7" height="11" rx="1.5"></rect>
                                    <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                                </svg>
                            </span>
                            <span class="nav-label">Dashboard</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item">
                        <details class="sidebar-group" @if($ppmpOpen) open @endif>
                            <summary>
                                <span class="nav-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M14 2H7a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7z"></path>
                                        <path d="M14 2v5h5"></path>
                                        <path d="M9 9h6"></path>
                                        <path d="M9 13h6"></path>
                                        <path d="M9 17h4"></path>
                                    </svg>
                                </span>
                                <span class="nav-label">PPMP</span>
                                <span class="group-caret" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg>
                                </span>
                            </summary>
                            <ul class="sidebar-submenu">
                                <li>
                                    <a href="/admin/ppmp/validate" class="{{ request()->is('admin/ppmp/validate*') ? 'active' : '' }}">
                                        <span class="nav-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24">
                                                <path d="m9 12 2 2 4-4"></path>
                                                <path d="M14 2H7a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7z"></path>
                                                <path d="M14 2v5h5"></path>
                                            </svg>
                                        </span>
                                        <span class="nav-label">Validate PPMP</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="/admin/ppmp/consolidated" class="{{ request()->is('admin/ppmp/consolidated*') ? 'active' : '' }}">
                                        <span class="nav-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24">
                                                <path d="m12 3 9 4.5-9 4.5-9-4.5L12 3z"></path>
                                                <path d="m3 12 9 4.5 9-4.5"></path>
                                                <path d="m3 16.5 9 4.5 9-4.5"></path>
                                            </svg>
                                        </span>
                                        <span class="nav-label">View Consolidated PPMP</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="/admin/ppmp/unit" class="{{ request()->is('admin/ppmp/unit*') ? 'active' : '' }}">
                                        <span class="nav-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M4 21V7l8-4 8 4v14"></path>
                                                <path d="M3 21h18"></path>
                                                <path d="M9 21v-4h6v4"></path>
                                                <path d="M8 10h2"></path>
                                                <path d="M14 10h2"></path>
                                                <path d="M8 14h2"></path>
                                                <path d="M14 14h2"></path>
                                            </svg>
                                        </span>
                                        <span class="nav-label">View Unit PPMP</span>
                                    </a>
                                </li>
                            </ul>
                        </details>
                    </li>

                    <li class="sidebar-menu-item">
                        <details class="sidebar-group" @if($purchaseRequestOpen) open @endif>
                            <summary>
                                <span class="nav-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M9 5h6"></path>
                                        <path d="M9 9h6"></path>
                                        <path d="M9 13h6"></path>
                                        <path d="M9 17h4"></path>
                                        <path d="M9 3a2 2 0 0 0 6 0"></path>
                                        <path d="M7 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-1"></path>
                                    </svg>
                                </span>
                                <span class="nav-label">Purchase Request</span>
                                <span class="group-caret" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg>
                                </span>
                            </summary>
                            <ul class="sidebar-submenu">
                                <li>
                                    <a href="/admin/validate-request" class="{{ request()->is('admin/validate-request*') ? 'active' : '' }}">
                                        <span class="nav-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M9 5h6"></path>
                                                <path d="M9 9h6"></path>
                                                <path d="M9 13h3"></path>
                                                <path d="M9 3a2 2 0 0 0 6 0"></path>
                                                <path d="M7 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-1"></path>
                                                <path d="m15 16 2 2 4-4"></path>
                                            </svg>
                                        </span>
                                        <span class="nav-label">Validate Request</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="/admin/consolidated-request" class="{{ request()->is('admin/consolidated-request*') ? 'active' : '' }}">
                                        <span class="nav-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M9 5h6"></path>
                                                <path d="M9 9h6"></path>
                                                <path d="M9 13h6"></path>
                                                <path d="M9 17h4"></path>
                                                <path d="M9 3a2 2 0 0 0 6 0"></path>
                                                <path d="M7 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-1"></path>
                                            </svg>
                                        </span>
                                        <span class="nav-label">Consolidated Request</span>
                                    </a>
                                </li>
                            </ul>
                        </details>
                    </li>

                    <li class="sidebar-menu-item">
                        <a href="/admin/reports" class="{{ request()->is('admin/reports*') ? 'active' : '' }}">
                            <span class="nav-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M4 20h16"></path>
                                    <path d="M7 16v-5"></path>
                                    <path d="M12 16V8"></path>
                                    <path d="M17 16v-8"></path>
                                </svg>
                            </span>
                            <span class="nav-label">Manage Report</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item">
                        <a href="/admin/users" class="{{ request()->is('admin/users*') ? 'active' : '' }}">
                            <span class="nav-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="10" cy="7" r="4"></circle>
                                    <path d="M20 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                            </span>
                            <span class="nav-label">Manage Users</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item">
                        <a href="/admin/profile" class="{{ request()->is('admin/profile*') ? 'active' : '' }}">
                            <span class="nav-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="12" cy="8" r="4"></circle>
                                    <path d="M6 20a6 6 0 0 1 12 0"></path>
                                </svg>
                            </span>
                            <span class="nav-label">My Account</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <span class="nav-muted">
                Admin workspace: review PPMP and PR submissions, manage users, monitor reports, and keep the procurement workflow moving.
            </span>

            <div class="admin-info">
                Logged in as:
                <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
            </div>

            <form method="POST" action="/logout" class="logout-form" data-confirm="Are you sure you want to log out?">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </aside>

        <main class="main-content">
            @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
            <div class="alert-danger">{{ session('error') }}</div>
            @endif

            @if (session('info'))
            <div class="alert-info">{{ session('info') }}</div>
            @endif

            @if (isset($errors) && $errors->any())
            <div class="alert-danger">{{ $errors->first() }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    @include('partials.system-confirm-modal')

    <script>
        document.querySelectorAll(".sidebar a").forEach(function(link) {
            link.addEventListener("click", function() {
                document.body.classList.remove("sidebar-open");
            });
        });
    </script>
</body>

</html>