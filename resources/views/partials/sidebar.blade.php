            <aside class="admin-sidebar" id="admin-sidebar">
                <div class="sidebar-content">
                    <nav class="sidebar-nav">
                        <ul class="nav flex-column">
                            @if (auth()->user()?->role === 'owner')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}" href="{{ route('owner.dashboard') }}">
                                    <i class="bi bi-speedometer2" aria-hidden="true"></i>
                                    <span>Dashboard tenant</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('owner.dashboard') }}#pengaturan-tenant">
                                    <i class="bi bi-sliders" aria-hidden="true"></i>
                                    <span>Pengaturan tenant</span>
                                </a>
                            </li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('owner.products*') ? 'active' : '' }}" href="{{ route('owner.products') }}"><i class="bi bi-box" aria-hidden="true"></i><span>Produk</span></a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('owner.categories*') ? 'active' : '' }}" href="{{ route('owner.categories') }}"><i class="bi bi-tags" aria-hidden="true"></i><span>Kategori</span></a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('owner.orders*') ? 'active' : '' }}" href="{{ route('owner.orders') }}"><i class="bi bi-receipt" aria-hidden="true"></i><span>Pesanan</span></a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('owner.reports') ? 'active' : '' }}" href="{{ route('owner.reports') }}"><i class="bi bi-graph-up" aria-hidden="true"></i><span>Laporan</span></a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('owner.transactions') ? 'active' : '' }}" href="{{ route('owner.transactions') }}"><i class="bi bi-clock-history" aria-hidden="true"></i><span>Riwayat transaksi</span></a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('owner.cashiers') ? 'active' : '' }}" href="{{ route('owner.cashiers') }}"><i class="bi bi-people" aria-hidden="true"></i><span>Kasir</span></a></li>
                            @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{route('ds')}}">
                                    <i class="bi bi-speedometer2"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            {{-- <li class="nav-item">
                                <a class="nav-link" href="#!" rel="noopener">
                                    <i class="bi bi-rocket-takeoff"></i>
                                    <span>Go Pro</span>
                                    <span class="badge bg-danger rounded-pill ms-auto">Hot</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="./analytics.html">
                                    <i class="bi bi-graph-up"></i>
                                    <span>Analytics</span>
                                </a>
                            </li> --}}
                            <li class="nav-item">
                                <a class="nav-link" href="{{route('user')}}">
                                    <i class="bi bi-people"></i>
                                    <span>Users</span>
                                </a>
                            </li>
                            {{-- <li class="nav-item">
                                <a class="nav-link" href="{{ route('reports.financial') }}">
                                    <i class="bi bi-cash-stack"></i>
                                    <span>Laporan Keuangan</span>
                                </a>
                            </li> --}}
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('tenants.index') }}">
                                    <i class="bi bi-shop"></i>
                                    <span>Tenants</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
                                href="{{ route('admin.orders.index') }}">
                                    <i class="bi bi-bag-check"></i>
                                    <span>Orders</span>
                                </a>
                            </li>
                            {{-- <li class="nav-item">
                                <a class="nav-link" href="./products.html">
                                    <i class="bi bi-box"></i>
                                    <span>Products</span>
                                </a>
                            </li> --}}
                            {{-- <li class="nav-item">
                                <a class="nav-link" href="./orders.html">
                                    <i class="bi bi-bag-check"></i>
                                    <span>Orders</span>
                                </a>
                            </li> --}}
                            {{-- <li class="nav-item">
                                <a class="nav-link" href="./forms.html">
                                    <i class="bi bi-ui-checks"></i>
                                    <span>Forms</span>
                                    <span class="badge bg-success rounded-pill ms-auto">New</span>
                                </a>
                            </li> --}}
                            {{-- <li class="nav-item">
                                <a class="nav-link" href="#" data-bs-toggle="collapse" data-bs-target="#elementsSubmenu" aria-expanded="false">
                                    <i class="bi bi-puzzle"></i>
                                    <span>Elements</span>
                                    <span class="badge bg-primary rounded-pill ms-2 me-2">New</span>
                                    <i class="bi bi-chevron-down ms-auto"></i>
                                </a>
                                <div class="collapse" id="elementsSubmenu">
                                    <ul class="nav nav-submenu">
                                        <li class="nav-item">
                                            <a class="nav-link" href="./elements.html">
                                                <i class="bi bi-grid"></i>
                                                <span>Overview</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="./elements-buttons.html">
                                                <i class="bi bi-square"></i>
                                                <span>Buttons</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="./elements-alerts.html">
                                                <i class="bi bi-exclamation-triangle"></i>
                                                <span>Alerts</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="./elements-badges.html">
                                                <i class="bi bi-award"></i>
                                                <span>Badges</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="./elements-cards.html">
                                                <i class="bi bi-card-text"></i>
                                                <span>Cards</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="./elements-modals.html">
                                                <i class="bi bi-window"></i>
                                                <span>Modals</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="./elements-forms.html">
                                                <i class="bi bi-ui-checks"></i>
                                                <span>Forms</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="./elements-tables.html">
                                                <i class="bi bi-table"></i>
                                                <span>Tables</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li> --}}
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                                href="{{ route('reports.financial') }}">
                                    <i class="bi bi-file-earmark-text"></i>
                                    <span>Reports</span>
                                </a>
                            </li>
                            {{-- <li class="nav-item">
                                <a class="nav-link" href="./messages.html">
                                    <i class="bi bi-chat-dots"></i>
                                    <span>Messages</span>
                                    <span class="badge bg-danger rounded-pill ms-auto">3</span>
                                </a>
                            </li> --}}
                            {{-- <li class="nav-item">
                                <a class="nav-link" href="./calendar.html">
                                    <i class="bi bi-calendar-event"></i>
                                    <span>Calendar</span>
                                </a>
                            </li> --}}
                            {{-- <li class="nav-item">
                                <a class="nav-link" href="./files.html">
                                    <i class="bi bi-folder2-open"></i>
                                    <span>Files</span>
                                </a>
                            </li> --}}
                            {{-- <li class="nav-item">
                                <a class="nav-link" href="#" data-bs-toggle="collapse" data-bs-target="#pagesSubmenu" aria-expanded="false" aria-controls="pagesSubmenu">
                                    <i class="bi bi-file-earmark"></i>
                                    <span>Pages</span>
                                    <i class="bi bi-chevron-down ms-auto"></i>
                                </a>
                                <div class="collapse" id="pagesSubmenu">
                                    <ul class="nav nav-submenu">
                                        <li class="nav-item">
                                            <a class="nav-link" href="./login.html">
                                                <i class="bi bi-box-arrow-in-right"></i>
                                                <span>Sign in</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="./register.html">
                                                <i class="bi bi-person-plus"></i>
                                                <span>Create account</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="./forgot-password.html">
                                                <i class="bi bi-envelope"></i>
                                                <span>Forgot password</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="./reset-password.html">
                                                <i class="bi bi-key"></i>
                                                <span>Reset password</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="./two-factor.html">
                                                <i class="bi bi-shield-lock"></i>
                                                <span>Two-step verification</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="./lock-screen.html">
                                                <i class="bi bi-lock"></i>
                                                <span>Lock screen</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="./404.html">
                                                <i class="bi bi-exclamation-circle"></i>
                                                <span>404 not found</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="./500.html">
                                                <i class="bi bi-exclamation-triangle"></i>
                                                <span>500 server error</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="./maintenance.html">
                                                <i class="bi bi-tools"></i>
                                                <span>Maintenance</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li> --}}
                            {{-- <li class="nav-item mt-3">
                                <small class="text-muted px-3 text-uppercase fw-bold">Admin</small>
                            </li> --}}
                            {{-- <li class="nav-item">
                                <a class="nav-link" href="./settings.html">
                                    <i class="bi bi-gear"></i>
                                    <span>Settings</span>
                                </a>
                            </li> --}}
                            {{-- <li class="nav-item">
                                <a class="nav-link" href="./security.html">
                                    <i class="bi bi-shield-check"></i>
                                    <span>Security</span>
                                </a>
                            </li> --}}
                            {{-- <li class="nav-item">
                                <a class="nav-link" href="./help.html">
                                    <i class="bi bi-question-circle"></i>
                                    <span>Help & Support</span>
                                </a>
                            </li> --}}
                            @endif
                        </ul>
                    </nav>
                </div>
            </aside>
