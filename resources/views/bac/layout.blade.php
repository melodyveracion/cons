<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BAC - ConsoliData')</title>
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
                        <small>BAC Portal</small>
                    </div>
                </div>

                <button type="button" class="sidebar-close" onclick="document.body.classList.remove('sidebar-open')" aria-label="Close sidebar">
                    X
                </button>
            </div>

            @php
            $procurementOpen = request()->is('bac/consolidation*') || request()->is('bac/biddings*') || request()->is('bac/deliveries*') || request()->is('bac/inventory*');
            $accountOpen = request()->is('bac/profile') || request()->is('change-password');
            @endphp

            <nav class="sidebar-nav" aria-label="BAC navigation">
                <ul class="sidebar-menu">
                    <li class="sidebar-menu-item">
                        <a href="/bac/dashboard" class="{{ request()->is('bac/dashboard') ? 'active' : '' }}">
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
                        <a href="{{ route('bac.pr.index') }}" class="{{ request()->is('bac/purchase-requests*') ? 'active' : '' }}">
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
                        </a>
                    </li>

                    <li class="sidebar-menu-item">
                        <details class="sidebar-group" @if($procurementOpen) open @endif>
                            <summary>
                                <span class="nav-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="m12 3 9 4.5-9 4.5-9-4.5L12 3z"></path>
                                        <path d="m3 12 9 4.5 9-4.5"></path>
                                        <path d="m3 16.5 9 4.5 9-4.5"></path>
                                    </svg>
                                </span>
                                <span class="nav-label">Procurement</span>
                                <span class="group-caret" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg>
                                </span>
                            </summary>
                            <ul class="sidebar-submenu">
                                <li>
                                    <a href="{{ route('bac.consolidation.index') }}" class="{{ request()->is('bac/consolidation*') ? 'active' : '' }}">
                                        <span class="nav-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24">
                                                <path d="m12 3 9 4.5-9 4.5-9-4.5L12 3z"></path>
                                                <path d="m3 12 9 4.5 9-4.5"></path>
                                                <path d="m3 16.5 9 4.5 9-4.5"></path>
                                            </svg>
                                        </span>
                                        <span class="nav-label">Consolidation</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('bac.biddings.index') }}" class="{{ request()->is('bac/biddings*') ? 'active' : '' }}">
                                        <span class="nav-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24">
                                                <path d="m14 7 3-3 3 3-3 3"></path>
                                                <path d="m16 8 4 4"></path>
                                                <path d="M11 10 3 18"></path>
                                                <path d="m13 11 3 3"></path>
                                                <path d="m2 19 3 3"></path>
                                            </svg>
                                        </span>
                                        <span class="nav-label">Biddings</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('bac.deliveries.index') }}" class="{{ request()->is('bac/deliveries*') ? 'active' : '' }}">
                                        <span class="nav-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M3 6h11v11H3z"></path>
                                                <path d="M14 9h4l3 3v5h-7"></path>
                                                <path d="M10 17h4"></path>
                                                <circle cx="7.5" cy="18.5" r="1.5"></circle>
                                                <circle cx="17.5" cy="18.5" r="1.5"></circle>
                                            </svg>
                                        </span>
                                        <span class="nav-label">Deliveries</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('bac.inventory.index') }}" class="{{ request()->is('bac/inventory*') ? 'active' : '' }}">
                                        <span class="nav-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M3 7h18"></path>
                                                <path d="M5 7V5h14v2"></path>
                                                <path d="M6 7v11a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V7"></path>
                                                <path d="M10 12h4"></path>
                                            </svg>
                                        </span>
                                        <span class="nav-label">Inventory</span>
                                    </a>
                                </li>
                            </ul>
                        </details>
                    </li>

                    <li class="sidebar-menu-item">
                        <a href="{{ route('bac.notifications') }}" class="{{ request()->is('bac/notifications') ? 'active' : '' }}">
                            <span class="nav-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5"></path>
                                    <path d="M10 21a2 2 0 0 0 4 0"></path>
                                </svg>
                            </span>
                            <span class="nav-label">Notifications</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item">
                        <details class="sidebar-group" @if($accountOpen) open @endif>
                            <summary>
                                <span class="nav-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <circle cx="12" cy="8" r="4"></circle>
                                        <path d="M6 20a6 6 0 0 1 12 0"></path>
                                    </svg>
                                </span>
                                <span class="nav-label">My Account</span>
                                <span class="group-caret" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg>
                                </span>
                            </summary>
                            <ul class="sidebar-submenu">
                                <li>
                                    <a href="{{ route('bac.profile') }}" class="{{ request()->is('bac/profile') ? 'active' : '' }}">
                                        <span class="nav-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24">
                                                <circle cx="12" cy="8" r="4"></circle>
                                                <path d="M6 20a6 6 0 0 1 12 0"></path>
                                            </svg>
                                        </span>
                                        <span class="nav-label">Profile</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('password.change') }}" class="{{ request()->is('change-password') ? 'active' : '' }}">
                                        <span class="nav-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24">
                                                <rect x="5" y="11" width="14" height="10" rx="2"></rect>
                                                <path d="M8 11V8a4 4 0 1 1 8 0v3"></path>
                                                <circle cx="12" cy="16" r="1"></circle>
                                            </svg>
                                        </span>
                                        <span class="nav-label">Change Password</span>
                                    </a>
                                </li>
                            </ul>
                        </details>
                    </li>
                </ul>
            </nav>

            <span class="nav-muted">
                BAC flow: confirmed requests, consolidation, bidding, delivery, and inventory updates.
            </span>

            <p>
                Logged in as:<br>
                <strong>{{ auth()->user()->name ?? 'BAC User' }}</strong>
            </p>

            <form method="POST" action="/logout" class="logout-form" data-confirm="Are you sure you want to log out?">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </aside>

        <main class="main-content">
            @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
            <div class="alert-danger">{{ session('error') }}</div>
            @endif

            @if(session('info'))
            <div class="alert-info">{{ session('info') }}</div>
            @endif

            @if(isset($errors) && $errors->any())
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