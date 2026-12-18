<div>
    <div class="o-mastheadModule__logo">
        <div class="o-mastheadModule__logoWrapper">
            <a href="/" style="background-image: url('assets/main/images/logo2.png')" class="o-mastheadModule__logoLink">
                Cipta Jaya Solusindo
            </a>
        </div>
    </div>
    <div class="o-mastheadModule__nav">
        <div class="o-mastheadModule_navWrapper" data-context="/id/in">
            <div class="m-hamburger hide-for-large">
                <div class="m-hamburger__wrapper">
                    <div class="  m-hamburger__menu">
                        <a href="#" class="m-hamburger__menuIcon">
                            <span class="m-hamburger__menuIconLine1"></span>
                            <span class="m-hamburger__menuIconLine2"></span>
                            <span class="m-hamburger__menuIconLine3"></span>
                        </a>
                        <span class="m-hamburger__menuText">Explore</span>
                        <span class="m-hamburger__menuText m-hamburger__menuTextClose">Close</span>
                    </div>
                </div>
            </div>
            <div class="o-mastheadModuleSuper -sub">
                <div class="o-mastheadModuleSuper__wrapper">
                    <ul class="o-mastheadModuleSuper__list clearfix">
                        @php
                            $kat = App\Models\Category::get();
                        @endphp
                        @foreach ($kat as $item)
                            <li class="m-superNav">
                                <a class="m-superNav__link  " data-logoid="" data-name="{{ $item->nama_kategori }}"
                                    data-keyword="" href="/produk/{{ $item->slug }}"
                                    aria-haspopup="true">{{ $item->nama_kategori }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
