 <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <li class="nav-small-cap">
                            <i class="mdi mdi-dots-horizontal"></i>
                            <span class="hide-menu">isi aplikasi </span>
                        </li>
                        <li class="sidebar-item">
                            @if(Auth::user()->role === 'admin')
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('admin.dashboard') }}" aria-expanded="false">
                                    <i class="mdi mdi-gauge"></i>
                                    <span class="hide-menu">Dashboard Admin</span>
                                </a>
                            @else
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('dashboard') }}" aria-expanded="false">
                                    <i class="mdi mdi-gauge"></i>
                                    <span class="hide-menu">Dashboard</span>
                                </a>
                            @endif
                        </li>
                        @if(Auth::user()->role === 'admin')
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                <i class="mdi mdi-tune"></i>
                                <span class="hide-menu">Kelola Data </span>
                            </a>
                            <ul aria-expanded="false" class="collapse first-level">
                                <li class="sidebar-item">
                                    <a href="{{ route('produk.index') }}" class="sidebar-link">
                                        <i class="mdi mdi-package-variant"></i>
                                        <span class="hide-menu"> Produk </span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{ route('user.index') }}" class="sidebar-link">
                                        <i class="mdi mdi-account-multiple"></i>
                                        <span class="hide-menu"> User </span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{ route('penjualan-order.index') }}" class="sidebar-link">
                                        <i class="mdi mdi-truck-delivery"></i>
                                        <span class="hide-menu"> Order Penjualan </span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{ route('detail-penjualan.index') }}" class="sidebar-link">
                                        <i class="mdi mdi-file-chart"></i>
                                        <span class="hide-menu"> Detail Penjualan </span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @else
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                <i class="mdi mdi-shopping"></i>
                                <span class="hide-menu">Belanja </span>
                            </a>
                            <ul aria-expanded="false" class="collapse first-level">
                                <li class="sidebar-item">
                                    <a href="{{ route('produk.index') }}" class="sidebar-link">
                                        <i class="mdi mdi-package-variant"></i>
                                        <span class="hide-menu"> Produk </span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{ route('penjualan-order.index') }}" class="sidebar-link">
                                        <i class="mdi mdi-history"></i>
                                        <span class="hide-menu"> Riwayat Order </span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{ route('penjualan-order.create') }}" class="sidebar-link">
                                        <i class="mdi mdi-plus-circle"></i>
                                        <span class="hide-menu"> Buat Order Baru </span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endif

                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('notifications.index') }}" aria-expanded="false">
                                <i class="mdi mdi-bell"></i>
                                <span class="hide-menu">Notifikasi</span>
                                @if(Auth::user()->unreadNotifications->count() > 0)
                                    <span class="badge badge-danger badge-pill">{{ Auth::user()->unreadNotifications->count() }}</span>
                                @endif
                            </a>
                        </li>

                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
