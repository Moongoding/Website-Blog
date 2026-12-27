        <aside class="admin-sidebar" id="adminSidebar">
            <nav class="admin-nav" aria-label="Navigasi dashboard">
                <div class="admin-nav-label">Menu Utama</div>

                <a href="{{ route('dashboard') }}" class="admin-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
                </a>
                <a href="{{ route('dashboard.posts.index') }}"
                    class="admin-nav-link {{ request()->routeIs('dashboard.posts.index', 'dashboard.posts.show', 'dashboard.posts.edit') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i><span>Artikel Saya</span>
                </a>
                <a href="{{ route('dashboard.posts.create') }}"
                    class="admin-nav-link {{ request()->routeIs('dashboard.posts.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-square"></i><span>Tulis Artikel</span>
                </a>
                <a href="{{ route('posts.index') }}" class="admin-nav-link">
                    <i class="bi bi-globe2"></i><span>Lihat Blog</span>
                </a>

                @can('admin')
                    <div class="admin-nav-label mt-3">Administrator</div>

                    <a href="{{ route('dashboard.categories.index') }}"
                        class="admin-nav-link {{ request()->routeIs('dashboard.categories.*') ? 'active' : '' }}">
                        <i class="bi bi-tags"></i><span>Kategori</span>
                    </a>
                    <a href="{{ route('dashboard.allposts.index') }}"
                        class="admin-nav-link {{ request()->routeIs('dashboard.allposts.*') ? 'active' : '' }}">
                        <i class="bi bi-collection"></i><span>Semua Artikel</span>
                    </a>
                @endcan
            </nav>

            <div class="admin-sidebar-footer">
                <div class="admin-user-chip">
                    <span class="avatar-circle">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <div class="overflow-hidden">
                        <div class="fw-semibold small text-truncate">{{ auth()->user()->name }}</div>
                        <small>{{ auth()->user()->isAdmin() ? 'Administrator' : 'Author' }}</small>
                    </div>
                </div>
            </div>
        </aside>

        <div class="admin-backdrop" id="adminBackdrop"></div>
