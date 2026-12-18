<div>
    <ul class="nav-main">
        <li class="nav-main-heading" style="margin-top: -20px;">Dashboard</li>
        <li class="nav-main-item">
            <a class="nav-main-link {{ Request::is('admin') ? 'active' : '' }}" href="/admin">
                <i class="nav-main-link-icon fa fa-home"></i>
                <span class="nav-main-link-name">Halaman Utama</span>
            </a>
        </li>
        <li class="nav-main-heading">Menu</li>
        <li class="nav-main-item">
            <a class="nav-main-link {{Request::is('admin/kategori') ? 'active' : ''}}" href="/admin/kategori">
                <i class="nav-main-link-icon fa fa-list"></i>
                <span class="nav-main-link-name">Pelayanan</span>
            </a>
        </li>
        <li class="nav-main-item">
            <a class="nav-main-link {{Request::is('admin/kategori_produk/*') ? 'active' : ''}}" href="/admin/kategori_produk/data">
                <i class="nav-main-link-icon fa fa-box"></i>
                <span class="nav-main-link-name">Produk</span>
            </a>
        </li>
        <li class="nav-main-item">
            <a class="nav-main-link {{Request::is('admin/contact_us') ? 'active' : ''}}" href="/admin/contact_us">
                <i class="nav-main-link-icon fa fa-phone"></i>
                <span class="nav-main-link-name">Contact Support</span>
            </a>
        </li>
        <li class="nav-main-item">
            <a class="nav-main-link {{Request::is('admin/configuration') ? 'active' : ''}}" href="/admin/configuration">
                <i class="nav-main-link-icon fa fa-cog"></i>
                <span class="nav-main-link-name">Configuration</span>
            </a>
        </li>
        <li class="nav-main-item">
            <a class="nav-main-link {{Request::is('admin/sosialmedia') ? 'active' : ''}}" href="/admin/sosialmedia">
                <i class="nav-main-link-icon fa fa-mobile"></i>
                <span class="nav-main-link-name">Sosial Media</span>
            </a>
        </li>
    </ul>
</div>
