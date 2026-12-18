<div>
    <div id="comparePopupHolder">
        <!-- -->
    </div>

    <div id="msaMasthead">
        <div class="o-mastheadModule o-mfeMasthead   " data-searchPredefinedKeywords="" data-componentid="Masthead"
            data-componentpk="drpl_en_ap-cms_1615-drpl_en_ap-cms_1686">
            <input type="hidden" id="showLoyaltyInMasthead" value="false">
            <input type="hidden" id="ciptajayasolusindoidCookieSSOToggle" value="">
            <input type="hidden" id="ssoRefererUrl"
                value="[&#x27;account.ciptajayasolusindo.id&#x27;,&#x27;store.ciptajayasolusindo.id&#x27;]">
            <input type="hidden" id="ssoRefererUrlToggle" value="true">
            <input type="hidden" id="ssoLenovoIDHostName" value="passport.ciptajayasolusindo.id">
            <input type="hidden" id="zReorderDisplayToggle" value="">
            <input type="hidden" id="loyaltyToggle" value="">
            <input type="hidden" id="enableLoyalty" value="">
            <input type="hidden" id="enableLoyaltyPoints" value="">
            <input type="hidden" id="displayLastName" value=""><input type="hidden" id="showLoyaltyUserName"
                value="false">
            <input type="hidden" id="showAccessibility" value="false">
            <div class="o-mastheadModule__wrapper" data-alc="" data-store="public_consumer">
                <div class="o-mastheadModule__logo">
                    <div class="o-mastheadModule__logoWrapper">
                        <a href="/" style="background-image: url('assets/main/images/logo2.png')"
                            class="o-mastheadModule__logoLink"> Cipta Jaya Solusindo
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
                                    @foreach ($kat as $item)
                                        <li class="m-superNav">
                                            <a class="m-superNav__link  " data-logoid="" data-name="{{ $item->nama_kategori }}" data-keyword="" href="/produk/{{ $item->slug }}"
                                                aria-haspopup="true">{{ $item->nama_kategori }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="o-mastheadModule__utility clearfix">
                    <span class="o-utility__contact hide"></span>
                    <div class="m-mastheadUtilityLinks">
                        <div class="m-mastheadUtilityLinks__wrapper">
                            <ul class="m-mastheadUtilityLinks__list clearfix">
                                <li class="m-utilityNav show-for-small-only" id="mobile-search">
                                    <a href="#" class="icon-search -has-sub m-utilityNav__link"><svg
                                            class="icon icon-search">
                                            <use href="#icon-search"></use>
                                        </svg><span>Search</span>
                                    </a>
                                </li>
                                <li class="m-utilityNav -noDivider hide-compare" id="compare">
                                    <div class="m-compareBtnContainer">
                                    </div>

                                </li>
                                <li class="m-utilityNav hide contact" id="contact" data-name="Wire Cut"> <a
                                        href="/contact_us" class="icon-contact   -has-sub m-utilityNav__link"
                                        data-id="Contact" aria-haspopup="true"><svg class="icon icon-contact">
                                            <use href="#icon-contact"></use>
                                        </svg><span class="m-utilityNav-text">Contact</span></a>
                                    <div class="m-utilityNav__linkData -sub">
                                        <div class="m-utilityNav__linkDataWrapper">
                                            <ul>
                                                <li class="m-utilityNav__linkItem ">
                                                    <h3>CV. Cipta Jaya Solusindo Indonesia</h3>
                                                    <div>Medayu Utara GG 30 NO 117<br>Surabaya 60295,
                                                        Indonesia<br>Telp.<a href='tel:6281331578506'
                                                            style='color:#009dd9;'>+6281331578506</a>Email:<a
                                                            href="mailto:ciptajayacnc@gmail.com"
                                                            style='color:#009dd9;'>ciptajayacnc@gmail.com</div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </li>
                                <li class="m-utilityNav hide contact" id="contact" data-name="Services"> <a
                                        href="/contact_us" class="icon-contact   -has-sub m-utilityNav__link"
                                        data-id="Contact" aria-haspopup="true"><svg class="icon icon-contact">
                                            <use href="#icon-contact"></use>
                                        </svg><span class="m-utilityNav-text">Contact</span></a>
                                    <div class="m-utilityNav__linkData -sub">
                                        <div class="m-utilityNav__linkDataWrapper">
                                            <ul>
                                                <li class="m-utilityNav__linkItem ">
                                                    <h3>CV. Cipta Jaya Solusindo Indonesia</h3>
                                                    <div>Medayu Utara GG 30 NO 117<br>Surabaya 60295,
                                                        Indonesia<br>Telp.<a href='tel:6281331578506'
                                                            style='color:#009dd9;'>+6281331578506</a>Email:<a
                                                            href="mailto:ciptajayacnc@gmail.com"
                                                            style='color:#009dd9;'>ciptajayacnc@gmail.com</a></div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="o-mastheadModule__search">
                    <div class="m-searchRd" data-showSuggestion="true" data-searchSetting="true" ab-sessionCount="">
                        <div class="m-searchRd__wrapper">
                            <div class="m-searchRd__typeahead">
                                <div class="m-typeahead hide">
                                    <div class="m-typeahead_recommended">
                                        <h2 class="m-typeahead_recommended_title"> Top Suggestions</h2>
                                        <ul class="m-typeahead_recommended_searchresultwrapper">

                                        </ul>
                                        <form class="m-searchRd__form_viewall" role="search" action="/id/in/search"
                                            method="get" name="fusion_form"
                                            onsubmit="triggerSearch('allTab',$('#inputSearchText').val(),'/')">
                                            <input class="viewall_hidden hide" value="" name="text">
                                            <input class="fsid_hidden hide" value="" name="fsid">
                                            <button class="viewall_label">View all</button>
                                            <button class="viewall_icon">></button>
                                        </form>
                                    </div>
                                    <div class="m-typeahead_suggested">
                                        <ul>

                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script type="text/javascript">
            if (typeof msApp == null || typeof msApp === "undefined") {
                var msApp = {};
            }
            msApp.commonWebResourcePath = "{{ asset('assets/main') }}/fea";
            msApp.customerHost = "{{ config('app.url') }}";
            msApp.contextPath = "/id/in";
            msApp.storeRootPath = "/id/in";
            msApp.country = "id";
            msApp.orgLanguage = "in";
            msApp.language = "in";
            msApp.previewCmsHost = "http://global-cms.prod.online.ciptajayasolusindo.id";
            msApp.storename = "";
            msApp.storeCode = "idweb";
            msApp.storeType = "public_consumer";

            var webRootlocation = msApp.storeRootPath;

            var commonResourcePath = '/_ui/desktop/common';

            var ACC = {
                config: {}
            };
            ACC.config.contextPath = msApp.storeRootPath;
            ACC.config.encodedContextPath = msApp.storeRootPath;
            ACC.config.commonResourcePath = "/_ui/desktop/common";
            ACC.config.themeResourcePath = "/_ui/desktop/theme-blue";
            ACC.config.siteResourcePath = "/_ui/desktop/site-uspublicsite";

            ACC.config.language = msApp.language;
            ACC.config.originLanguage = msApp.orgLanguage;

            ACC.config.rootPath = "/_ui/desktop";
            ACC.config.CSRFToken = "1510a5af-311d-4f34-b7c9-ad0b042c8eb3";
            ACC.config.siteName = "uspublicsite";

            ACC.config.isoCode = msApp.country.toUpperCase();

            ACC.pwdStrengthVeryWeak = 'Very weak';
            ACC.pwdStrengthWeak = 'Weak';
            ACC.pwdStrengthMedium = 'Medium';
            ACC.pwdStrengthStrong = 'Strong';
            ACC.pwdStrengthVeryStrong = 'Very strong';
            ACC.pwdStrengthUnsafePwd = 'password.strength.unsafepwd';
            ACC.pwdStrengthTooShortPwd = 'Too short';
            ACC.pwdStrengthMinCharText = 'Minimum length is 8 characters';
            ACC.accessibilityLoading = 'Loading... Please wait...';
            ACC.accessibilityStoresLoaded = 'Stores loaded';
            if (!String.prototype.startsWith) {
                String.prototype.startsWith = function(searchString, position) {
                    position = position || 0;
                    return this.indexOf(searchString, position) === position;
                };
            }
        </script>
    </div>

    <script type="text/javascript">
        if (typeof msApp == null || typeof msApp === "undefined") {
            var msApp = {};
        }
        msApp.commonWebResourcePath = "{{ asset('assets/main') }}/fea";
        msApp.customerHost = "{{ config('app.url') }}";
        msApp.contextPath = "/id/in";
        msApp.storeRootPath = "/id/in";
        msApp.country = "id";
        msApp.orgLanguage = "in";
        msApp.language = "in";
        msApp.previewCmsHost = "http://global-cms.prod.online.ciptajayasolusindo.id";
        msApp.storename = "";
        msApp.storeCode = "idweb";
        msApp.storeType = "public_consumer";

        var webRootlocation = msApp.storeRootPath;

        var commonResourcePath = '/_ui/desktop/common';

        var ACC = {
            config: {}
        };
        ACC.config.contextPath = msApp.storeRootPath;
        ACC.config.encodedContextPath = msApp.storeRootPath;
        ACC.config.commonResourcePath = "/_ui/desktop/common";
        ACC.config.themeResourcePath = "/_ui/desktop/theme-blue";
        ACC.config.siteResourcePath = "/_ui/desktop/site-uspublicsite";

        ACC.config.language = msApp.language;
        ACC.config.originLanguage = msApp.orgLanguage;

        ACC.config.rootPath = "/_ui/desktop";
        ACC.config.CSRFToken = "1510a5af-311d-4f34-b7c9-ad0b042c8eb3";
        ACC.config.siteName = "uspublicsite";

        ACC.config.isoCode = msApp.country.toUpperCase();

        ACC.pwdStrengthVeryWeak = 'Very weak';
        ACC.pwdStrengthWeak = 'Weak';
        ACC.pwdStrengthMedium = 'Medium';
        ACC.pwdStrengthStrong = 'Strong';
        ACC.pwdStrengthVeryStrong = 'Very strong';
        ACC.pwdStrengthUnsafePwd = 'password.strength.unsafepwd';
        ACC.pwdStrengthTooShortPwd = 'Too short';
        ACC.pwdStrengthMinCharText = 'Minimum length is 8 characters';
        ACC.accessibilityLoading = 'Loading... Please wait...';
        ACC.accessibilityStoresLoaded = 'Stores loaded';
        if (!String.prototype.startsWith) {
            String.prototype.startsWith = function(searchString, position) {
                position = position || 0;
                return this.indexOf(searchString, position) === position;
            };
        }
    </script>
    </div>
    <div class="mainContent contentContainer pageWrapper" id="mainContent">
        <h1 class="hide">Situs Resmi Cipta Jaya Solusindo® Indonesia | Bubut CNC, Spare Part 4 Axis, Wire Cut
        </h1>
        <div class="o-bannerFlip" data-componentid="ID-NEW-HP-FTV-Main-Banner"
            data-componentpk="drpl_en_ap-cms_1615-drpl_en_ap-cms_1617">
            <div class="o-bannerFlip__content">
                <div class="o-bannerFlip__bg"><img class="a-image js-lazyload -desktopImage m-banner__bgImage"
                        data-original="https://static.lenovo.com/ww/homepage/banner/2019/FTV_DskTp_1920x655.png"
                        src="//static.lenovo.com/fea/images/1.png" title="Smarter Technology"
                        alt="Smarter Technology" />
                    <!-- /.image --><img class="a-image js-lazyload -mobileImage m-banner__bgImage show-for-small-only"
                        data-original="https://static.lenovo.com/ww/homepage/banner/2019/lenovo-ftv-brand-campaign-static-1138.jpg"
                        src="//static.lenovo.com/fea/images/1.png" title="Smarter Technology"
                        alt="Smarter Technology" />
                    <!-- /.image -->
                    <div class="o-bannerFlip__video hide-for-small-only">
                        <div class="m-youtube m-youtube-wrapper" data-video-id="2G-fyxdfBNU" data-video-start="0"
                            data-video-end="100" data-video-width-add="100" data-video-height-add="100">
                            <div class="m-youtube-overlay"></div>
                            <div class="tv">
                                <div id="player" class="screen"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="small-12 medium-12 large-6 o-bannerFlip__left">
                    <div class="o-bannerFlip__intro">
                        <h2 class="-">
                            <span class="hide-for-small-only">Cipta Jaya Solusindo</span>
                            <span class="show-for-small-only">Cipta Jaya Solusindo</span>
                        </h2>
                    </div>
                </div>
                <div class="small-12 medium-12 large-6 o-bannerFlip__right">
                    <div class="o-bannerFlip__eSpotList">
                        @foreach ($limit as $item)
                            <div class="m-espot"> <a class="m-espot__link" href="/produk/{{ $item->slug }}"><img
                                        class="a-image -espotImage"
                                        src="{{ asset('storage/'. $item->foto) }}" title="{{ $item->nama_kategori }}"
                                        alt="{{ $item->nama_kategori }}" />
                                    <div class="m-espot__title">{{ $item->nama_kategori }}</div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="compareResultHolder">
        <!-- -->
    </div>
</div>
