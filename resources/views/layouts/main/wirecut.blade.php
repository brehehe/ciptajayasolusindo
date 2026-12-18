<!doctype html>
<html lang="IN" class="no-js core-v1">

<head>
    <title>Cipta Jaya Solusindo</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name='viewport' content='width=device-width,initial-scale=1.0'>
    <meta name='description' content='Cipta Jaya Solusindo Melayani Bubut'>
    <meta name='keywords' content='Bengkel Bubut'>
    <meta name='taxonomytype' content='homepage'>
    <meta name='title' content='Cipta Jaya Solusindo Bengkel Bubut'>
    <meta name='PageTitle' content='Cipta Jaya Solusindo Bengkel Bubut'>
    <meta name='pageName' content='Cipta Jaya Solusindo Bengkel Bubut'>
    <!--css StandAlone Start-->
    <link type="text/css" rel="stylesheet" media="all" href="{{ asset('assets/main') }}/css/core.css" />
    <link type="text/css" rel="stylesheet" media="all" href="{{ asset('assets/main') }}/css/globalMsg.css" />
    <!--css StandAlone End-->
    <!--css Component Start-->
    <link type="text/css" rel="stylesheet" media="all" crossorigin="anonymous"
        href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" />
    <link type="text/css" rel="stylesheet" media="all" href="{{ asset('assets/main') }}/css/dcg-main.css" />
    <!--css Component End-->

    <link type="text/css" rel="stylesheet" media="all"
        href="{{ asset('assets/main') }}/css/shame/header/coreMasthead.css" />


    <link type="text/css" rel="stylesheet" media="all" href="{{ asset('assets/main') }}/css/coreFooter.css" />
    @yield('style')
    @livewireStyles
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!--js Head Start-->
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/vendor/modernizr.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/temp/jquery-3.3.1-w-migrate.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/adobeAnalytics/AdobeAnalyticsEvent.js"></script>
    <script type="text/javascript">
        var modalLabels = window.modalLabels ? modalLabels : {};
        modalLabels.localization = {
            "close": "Close",
            "loading": "Loading..."
        };
    </script>
    <script type="text/javascript">
        var displayUid, custName, customerID = null;

        function getCookie(name) {
            var parts = ("; " + document.cookie).split("; " + name + "=");
            if (2 == parts.length) return parts.pop().split(";").shift()
        }

        function __icsc(e, c, i) {
            var t = new Date;
            t.setTime(t.getTime() + 864e5 * i), document.cookie = e + "=" + c + ";path=/;expires=" + t.toGMTString() +
                "; domain=" + document.domain
        }

        function __icdc(e) {
            __icsc(e, "", -1)
        }! function() {
            var custData = getCookie("cust-info");
            if (null != custData) try {
                var custJSON = JSON.parse(atob(decodeURIComponent(custData)));
                displayUid = custJSON.displayUid, custName = null != custJSON.name && "Anonymous" != custJSON.name ?
                    custJSON.name : null, customerID = custJSON.customerID
            } catch (err) {
                console.log(custData)
            }
            var meta = document.createElement("meta");
            meta.name = "customerID", meta.content = customerID, document.getElementsByTagName("head")[0].appendChild(
                meta)
        }();
        try {
            var __rulematch = !1;
            if (null == document.querySelector("meta[name=taxonomytype]") && (__rulematch = !0), 0 == __rulematch) {
                var _taxonomy = document.querySelector("meta[name=taxonomytype]").content;
                __rulematch |= "cart" === _taxonomy, __rulematch |= "checkout" === _taxonomy, __rulematch |=
                    "configurator" === _taxonomy, __rulematch |= "login" === _taxonomy, __rulematch |= "my-account" ===
                    _taxonomy, __rulematch |= "account" === _taxonomy, __rulematch |= "orderstatus" === _taxonomy,
                    __rulematch |= "quoteworkflow" === _taxonomy, __rulematch |= "interstitial" === _taxonomy
            }
            if (0 == __rulematch && "PUBLIC_CONSUMER" != document.querySelector('meta[name="bu"]').content &&
                "OUTLET" != document.querySelector('meta[name="bu"]').content && (void 0 == getCookie("smb_pt_name") ||
                    null == getCookie("smb_pt_name")) && location.href.indexOf("tele-hybris") <= 0 && (void 0 ==
                    getCookie("cdn-bypass") || null == getCookie("cdn-bypass")) && location.href.indexOf(
                    "my-account") <= 0 && location.href.indexOf("/checkout/multi") <= 0 && location.href.indexOf("/cart") <=
                0)
                if (window.parseJwt = function(token) {
                        var base64 = token.split(".")[1].replace(/-/g, "+").replace(/_/g, "/"),
                            jsonPayload = decodeURIComponent(atob(base64).split("").map(function(c) {
                                return "%" + ("00" + c.charCodeAt(0).toString(16)).slice(-2)
                            }).join(""));
                        try {
                            var json = JSON.parse(jsonPayload);
                            if (console.log(json), console.log((new Date).getTime() - json.shortExpireTime), console
                                .log(document.querySelector("meta[name='storeinfo.storeid']").content), (new Date)
                                .getTime() - json.shortExpireTime > 18e5) return console.log("expired"), !1;
                            if (-1 == json.gated.toUpperCase().indexOf(document.querySelector(
                                    "meta[name='storeinfo.storeid']").content.toUpperCase())) return console.log(
                                "does not contain store:" + json.gated), !1
                        } catch (err) {
                            return console.error(err), !1
                        }
                        return !0
                    }, null != getCookie("len_token")) {
                    var _jwtResponse = parseJwt(getCookie("len_token"));
                    console.warn("JWT Response " + _jwtResponse), 0 == _jwtResponse && (document.cookie =
                        "len_token=;Max-Age=0;path=/", document.referrer && "" != document.referrer && (window
                            .stop && window.stop(), location.reload(!0), document.write(
                                '<style type="text/undefined">'), document.getElementsByTagName("html")[0]
                            .innerHTML = ""))
                } else console.warn("no JWT Cookie")
        } catch (jwte) {
            document.cookie = "len_token= ;Max-Age=0;path=/", console.error(jwte)
        }
    </script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/vendor/slick.min.js"></script>
    <!--js Head End-->

    <!-- page.yottaFlag: false -->
    <script src="{{ asset('assets/main/js') }}/launch-ENbd80d0d08563407f8765e66b51ce822a.min.js"></script>


    <script>
        var utag_data = {
            country_code: "ID",
            language_code: "IN",
            order_currency_code: "IDR",
            site_id: "INDONESIA",
            customer_email: displayUid,
            customer_name: custName
        };
    </script>
    <script src="{{ asset('assets/main') }}/ciptajaya/ecomm-apem/prod/utag.js" type="text/javascript" async="true">
    </script>


    <script>
        (window.BOOMR_mq = window.BOOMR_mq || []).push(["addVar", {
            "rua.upush": "false",
            "rua.cpush": "false",
            "rua.upre": "false",
            "rua.cpre": "false",
            "rua.uprl": "false",
            "rua.cprl": "false",
            "rua.cprf": "false",
            "rua.trans": "",
            "rua.cook": "false",
            "rua.ims": "false",
            "rua.ufprl": "false",
            "rua.cfprl": "false",
            "rua.isuxp": "false",
            "rua.texp": "norulematch"
        }]);
    </script>
    <script>
        ! function(e) {
            var n = "https://s.go-mpulse.net/boomerang/";
            if ("True" == "True") e.BOOMR_config = e.BOOMR_config || {}, e.BOOMR_config.PageParams = e.BOOMR_config
                .PageParams || {}, e.BOOMR_config.PageParams.pci = !0, n = "https://s2.go-mpulse.net/boomerang/";
            if (window.BOOMR_API_key = "EQEGX-LNQ3B-KQXLH-XW299-8VLVD", function() {
                    function e() {
                        if (!o) {
                            var e = document.createElement("script");
                            e.id = "boomr-scr-as", e.src = window.BOOMR.url, e.async = !0, i.parentNode.appendChild(e),
                                o = !0
                        }
                    }

                    function t(e) {
                        o = !0;
                        var n, t, a, r, d = document,
                            O = window;
                        if (window.BOOMR.snippetMethod = e ? "if" : "i", t = function(e, n) {
                                var t = d.createElement("script");
                                t.id = n || "boomr-if-as", t.src = window.BOOMR.url, BOOMR_lstart = (new Date)
                                    .getTime(), e = e || d.body, e.appendChild(t)
                            }, !window.addEventListener && window.attachEvent && navigator.userAgent.match(
                                /MSIE [67]\./)) return window.BOOMR.snippetMethod = "s", void t(i.parentNode,
                            "boomr-async");
                        a = document.createElement("IFRAME"), a.src = "about:blank", a.title = "", a.role =
                            "presentation", a.loading = "eager", r = (a.frameElement || a).style, r.width = 0, r
                            .height = 0, r.border = 0, r.display = "none", i.parentNode.appendChild(a);
                        try {
                            O = a.contentWindow, d = O.document.open()
                        } catch (_) {
                            n = document.domain, a.src = "javascript:var d=document.open();d.domain='" + n +
                                "';void(0);", O = a.contentWindow, d = O.document.open()
                        }
                        if (n) d._boomrl = function() {
                            this.domain = n, t()
                        }, d.write("<bo" + "dy onload='document._boomrl();'>");
                        else if (O._boomrl = function() {
                                t()
                            }, O.addEventListener) O.addEventListener("load", O._boomrl, !1);
                        else if (O.attachEvent) O.attachEvent("onload", O._boomrl);
                        d.close()
                    }

                    function a(e) {
                        window.BOOMR_onload = e && e.timeStamp || (new Date).getTime()
                    }
                    if (!window.BOOMR || !window.BOOMR.version && !window.BOOMR.snippetExecuted) {
                        window.BOOMR = window.BOOMR || {}, window.BOOMR.snippetStart = (new Date).getTime(), window
                            .BOOMR.snippetExecuted = !0, window.BOOMR.snippetVersion = 12, window.BOOMR.url = n +
                            "EQEGX-LNQ3B-KQXLH-XW299-8VLVD";
                        var i = document.currentScript || document.getElementsByTagName("script")[0],
                            o = !1,
                            r = document.createElement("link");
                        if (r.relList && "function" == typeof r.relList.supports && r.relList.supports("preload") &&
                            "as" in r) window.BOOMR.snippetMethod = "p", r.href = window.BOOMR.url, r.rel = "preload", r
                            .as = "script", r.addEventListener("load", e), r.addEventListener("error", function() {
                                t(!0)
                            }), setTimeout(function() {
                                if (!o) t(!0)
                            }, 3e3), BOOMR_lstart = (new Date).getTime(), i.parentNode.appendChild(r);
                        else t(!1);
                        if (window.addEventListener) window.addEventListener("load", a, !1);
                        else if (window.attachEvent) window.attachEvent("onload", a)
                    }
                }(), "".length > 0)
                if (e && "performance" in e && e.performance && "function" == typeof e.performance
                    .setResourceTimingBufferSize) e.performance.setResourceTimingBufferSize();
            ! function() {
                if (BOOMR = e.BOOMR || {}, BOOMR.plugins = BOOMR.plugins || {}, !BOOMR.plugins.AK) {
                    var n = "" == "true" ? 1 : 0,
                        t = "",
                        a = "m56twlixac76uyu5xnuq-f-3554098cd-clientnsv4-s.akamaihd.net",
                        i = "false" == "true" ? 2 : 1,
                        o = {
                            "ak.v": "32",
                            "ak.cp": "685772",
                            "ak.ai": parseInt("456267", 10),
                            "ak.ol": "0",
                            "ak.cr": 34,
                            "ak.ipv": 4,
                            "ak.proto": "http/1.1",
                            "ak.rid": "bd622a4",
                            "ak.r": 17219,
                            "ak.a2": n,
                            "ak.m": "x",
                            "ak.n": "essl",
                            "ak.bpcip": "103.125.59.0",
                            "ak.cport": 59559,
                            "ak.gh": "23.0.162.18",
                            "ak.quicv": "",
                            "ak.tlsv": "tls1.2",
                            "ak.0rtt": "",
                            "ak.csrc": "-",
                            "ak.acc": "bbr",
                            "ak.t": "1654504297",
                            "ak.ak": "hOBiQwZUYzCg5VSAfCLimQ==CriC+GRUiZbj6f9HApBwE5I+N9rWxNg927xSVQhBf5mIvOzdw9z56DjSUo8On7LSawzrDhKU1BQj/DXEo4BQZcy3sT0ZohLEWO1/xN68mybQZNGiEUy4lT8HkBX2G7LQdufOECfdydgan44z13n2CZukscwsBB2j7bzBPJU1JIBL8+kBtNgi/GMjbXfXoQcn3r1B09FsCLU5poEmCP01qFflbB5Wd3EenT4cbR6ZFFQToCqYSCmVZpHimjAi3F/SXMAn2O6DDgJRD49ZZp6kREX+zXKxBbfwsW3fO6fdpyCCG7X/uxtpVaH3WUCg8s/4UNRjwbKXyzhEc+4gh21nOzwjacEL024NQ6aJmXSCH/4d83puGv/VOJH1ZXaiEmMnV2Fx9gUVVOoCNkn9fLOO50eILficL+OEjZtf3Qtrnpk=",
                            "ak.pv": "1764",
                            "ak.dpoabenc": "",
                            "ak.tf": i
                        };
                    if ("" !== t) o["ak.ruds"] = t;
                    var r = {
                        i: !1,
                        av: function(n) {
                            var t = "http.initiator";
                            if (n && (!n[t] || "spa_hard" === n[t])) o["ak.feo"] = void 0 !== e.aFeoApplied ?
                                1 : 0, BOOMR.addVar(o)
                        },
                        rv: function() {
                            var e = ["ak.bpcip", "ak.cport", "ak.cr", "ak.csrc", "ak.gh", "ak.ipv", "ak.m",
                                "ak.n", "ak.ol", "ak.proto", "ak.quicv", "ak.tlsv", "ak.0rtt", "ak.r",
                                "ak.acc", "ak.t", "ak.tf"
                            ];
                            BOOMR.removeVar(e)
                        }
                    };
                    BOOMR.plugins.AK = {
                        akVars: o,
                        akDNSPreFetchDomain: a,
                        init: function() {
                            if (!r.i) {
                                var e = BOOMR.subscribe;
                                e("before_beacon", r.av, null, null), e("onbeacon", r.rv, null, null), r.i = !0
                            }
                            return this
                        },
                        is_complete: function() {
                            return !0
                        }
                    }
                }
            }()
        }(window);
    </script>
    <script>
        bazadebezolkohpepadr = "211655926"
    </script>
    <script type="text/javascript" src="{{ config('app.url') }}/akam/13/c9d9f77" defer></script>
</head>

<body data-resize data-scroll cms:preview="page" data-pageId="/servers" data-name="homePage">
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

                @include('livewire.main.components.app')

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
                                        href="/id/in/contact/" class="icon-contact   -has-sub m-utilityNav__link"
                                        data-id="Contact" aria-haspopup="true"><svg class="icon icon-contact">
                                            <use href="#icon-contact"></use>
                                        </svg><span class="m-utilityNav-text">Contact</span></a>
                                    <div class="m-utilityNav__linkData -sub">
                                        <div class="m-utilityNav__linkDataWrapper">
                                            <ul>
                                                <li class="m-utilityNav__linkItem ">
                                                    <h3>PT. Cipta Jaya Solusindo Indonesia</h3>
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
                                        href="/id/in/contact/" class="icon-contact   -has-sub m-utilityNav__link"
                                        data-id="Contact" aria-haspopup="true"><svg class="icon icon-contact">
                                            <use href="#icon-contact"></use>
                                        </svg><span class="m-utilityNav-text">Contact</span></a>
                                    <div class="m-utilityNav__linkData -sub">
                                        <div class="m-utilityNav__linkDataWrapper">
                                            <ul>
                                                <li class="m-utilityNav__linkItem ">
                                                    <h3>PT. Cipta Jaya Solusindo Indonesia</h3>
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
        msApp.previewCmsHost = "{{ config('app.url') }}";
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

    @yield('content')

    <div id="footer">
        <div class="o-mainFooter o-mfefooter" style="background-color: white;" data-componentid="Footer"
            data-componentpk="drpl_en_ap-cms_1615-drpl_en_ap-cms_2708" data-context="/id/in">
            <div class="o-mainFooter__row row" data-alc="">
                <section class="m-footerSignUp">
                    <div class="m-footerSignUp__heading">
                        <span>STAY CONNECTED</span>
                    </div>
                    <div class="m-footerSignUp__data">
                        <form id="m-footerSignUp__form" action="" aria-label="" data-abide novalidate method="post">
                            <input type="hidden" name="ipromoID" value="" aria-label="ipromoID">
                            <input id="footerSignUpText" pattern="email" required
                                class="m-footerSignUp__text input-group-field" id="footerSignUpText" type="text"
                                name="email" aria-label="Enter your email address"
                                placeholder="Enter your email address">
                            <input class="m-footerSignUp__button" id="footerSignUp" type="submit" aria-label=""
                                value="Sign Up">
                            <label data-form-error-for="footerSignUpText"
                                class="m-footerSignUp__formError form-error">You entered an invalid email</label>
                        </form>
                        <div class="m-footerSignUp__modal reveal small" id="m-footerSignUp__modal" data-reveal>
                            <div class="m-footerSignUp__iframeWrap">
                            </div>
                            <button class="close-button" data-close aria-label="Close modal" type="button">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <div class="pageLoadingAnimation">
                                <div></div>
                                <div></div>
                                <div></div>
                                <div></div>
                            </div>
                        </div>
                    </div>
                </section>
                <section class="m-footerSocial"></section>

                <section class="m-footerCountrySelector" data-store="idweb">
                    <div class="m-footerCountrySelector__data" style="background-color: white;">
                        <div class="m-footerCountrySelector__flag"></div>
                        <select size="1" style="color: black;"
                            onchange="document.location.href=this.options[this.selectedIndex].value;"
                            id="countrySelector" name="countrySelector" aria-label="Country Selector">
                            <option value="/id/in/" data-country="ID" data-country-code="IN-ID" aria-label="Indonesia">
                                Indonesia</option>
                        </select>
                    </div>
                </section>

            </div>
            <div class="o-mainFooter__row">
                <section class="o-mainFooter__footerLinks row">
                    <div class="o-mainFooter__footerLinksColumn medium-4 large-2">
                        <span>TENTANG CIPTA JAYA</span>
                        <div class="o-mainFooter__footerLinksContent">
                            <ul>
                                <li><a class="a-link - " href="/about_us" aria-label="Tentang Cipta Jaya Solusindo"
                                        title="Tentang Cipta Jaya Solusindo" target="">Tentang Cipta Jaya Solusindo</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="o-mainFooter__footerLinksColumn medium-4 large-2">
                        <span>Support</span>
                        <div class="o-mainFooter__footerLinksContent">
                            <ul>
                                <li><a class="a-link - " href="/contact_us"
                                        aria-label="Hubungi Cipta Jaya Solusindo" title="Hubungi Cipta Jaya Solusindo"
                                        target="">Hubungi Cipta Jaya Solusindo</a></li>
                            </ul>
                        </div>
                    </div>
                    @include('livewire.main.components.portfolio')
                </section>
            </div>

            <div class="o-mainFooter__row">
                <section class="m-footerCopyRight row">
                    <div class="m-footerCopyRight__yearAndCompany">
                        © <span class="m-footerCopyRight__year">{{ now()->year }}</span>&nbsp;&nbsp;
                        <span class="m-footerCopyRight__company">Cipta Jaya Solusindo. Hak cipta dilindungi.</span>
                    </div>
                </section>
            </div>
            <div class="o-mainFooter__processorlogo">
            </div>
            <div class="m-dockNav">
            </div>
        </div>

    </div>

    <script type="text/javascript" defer src="{{ asset('assets/main') }}/js/common/hamburger.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/shame/masthead/searchRdTypeAheadV2.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/shame/masthead/loyaltyInMasthead.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/shame/masthead/mastheadModuleV2.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/vendor/svgxuse.min.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/shame/masthead/smbPriceTier.js"></script>
    <script type="text/javascript" async src="{{ asset('assets/main') }}/js/shame/masthead/masthead-common.js"></script>


    <script type="text/javascript" src="{{ asset('assets/main') }}/js/common/footer.js"></script>




    <script type="text/javascript">
        if (typeof msApp == null || typeof msApp === "undefined") {
            var msApp = {};
        }
        msApp.commonWebResourcePath = "{{ asset('assets/main') }}";
        msApp.customerHost = "https://www.lenovo.com";
        msApp.contextPath = "/id/in";
        msApp.storeRootPath = "/id/in";
        msApp.country = "ID";
        msApp.orgLanguage = "IN";
        msApp.language = "IN";
        msApp.previewCmsHost = "http://global-cms.prod.online.lenovo.com";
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
    <!--js BodyEnd Start-->
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/vendor/analyticsmediator.js?v=20180309081517">
    </script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/vendor/handlebars.runtime.min.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/common/globalErrorMsg.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/common/lenovoapp.js"></script>
    <script type="text/javascript" defer src="{{ asset('assets/main') }}/js/temp/utilitydock.js?v=20180301095020">
    </script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/handlebars.min.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/vendor/hbsHelpers.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/vendor/foundation.min.js"></script>
    <script type="text/javascript">
        if (typeof Promise === 'undefined') {
            ! function(e, n) {
                'use strict';
                'object' == typeof module && 'object' == typeof module.exports ? module.exports = n(e) : n(e)
            }('undefined' != typeof window ? window : global, function(e) {
                'use strict';
                var n = Object.defineProperty,
                    t = Object.defineProperties,
                    r = Array.prototype.slice,
                    i = (Array.prototype.forEach, Array.isArray),
                    o = Math.floor,
                    u = Math.abs,
                    c = 'object' == typeof e.ES6 ? e.ES6 : e.ES6 = {},
                    f = Math.max,
                    l = (Math.min, function(e) {
                        return 'function' == typeof e
                    }),
                    a = function(e, n) {
                        if (!l(e)) throw new TypeError(e + ' is not a function');
                        var t = r.call(arguments, 2);
                        setTimeout(function() {
                            e.apply(n, t)
                        })
                    },
                    h = function e(n) {
                        if (!(this instanceof e) || T(this)) throw new TypeError(String(this) +
                            ' is not a promise');
                        if (!l(n)) throw new TypeError('Promise resolver ' + String(n) + ' is not a function');
                        b(this);
                        try {
                            n(function(e) {
                                this._resolve(e)
                            }.bind(this), function(e) {
                                this._reject(e)
                            }.bind(this))
                        } catch (e) {
                            this._reject(e)
                        }
                    };
                h.resolve = function(e) {
                    return T(e) ? e : new h(function(n, t) {
                        v(e) ? a(function() {
                            try {
                                e.then(n, t)
                            } catch (e) {
                                t(e)
                            }
                        }) : n(e)
                    })
                }, h.reject = function(e) {
                    return new h(function(n, t) {
                        t(e)
                    })
                }, h.race = function(e) {
                    if (void 0 === e || null === e) return new h(function(e, n) {
                        a(n, void 0, TypeError(
                            'First argument of Promise.race can not be undefined or null'))
                    });
                    var n, r = !1;
                    return n = ((n = (n = Number(e.length)) != n ? 0 : n) < 0 ? -1 : 1) * o(u(n)), n = f(n, 0),
                        new h(function(i, o) {
                            var u, c = 0;
                            for (u = function(e) {
                                    var n, u;
                                    T(e) ? g(e) ? r || (r = !0, a(function() {
                                        i(e._value)
                                    })) : m(e) ? r || (r = !0, a(function() {
                                        o(e._reason)
                                    })) : w(e) && (n = e._resolve, u = e._reject, t(e, {
                                        _resolve: {
                                            value: function(e) {
                                                n(e), r || (r = !0, i(e))
                                            }.bind(e)
                                        },
                                        _reject: {
                                            value: function(e) {
                                                u(e), r || (r = !0, o(e))
                                            }.bind(e)
                                        }
                                    })) : v(e) ? a(function() {
                                        try {
                                            e.then(function(e) {
                                                r || (r = !0, i(e))
                                            }, function(e) {
                                                r || (r = !0, o(e))
                                            })
                                        } catch (e) {
                                            o(e)
                                        }
                                    }) : r || (r = !0, a(function() {
                                        i(e)
                                    }))
                                }; c < n; ++c) u(e[c])
                        })
                }, h.all = function(e) {
                    if (void 0 === e || null === e) return new h(function(e, n) {
                        a(n, void 0, TypeError(
                            'First argument of Promise.all can not be undefined or null'))
                    });
                    var n, r, i = 0;
                    return n = ((n = (n = Number(e.length)) != n ? 0 : n) < 0 ? -1 : 1) * o(u(n)), n = f(n, 0),
                        r = new Array(n), new h(function(o, u) {
                            var c, f = 0;
                            if (0 === n) o(r);
                            else
                                for (c = function(e, c) {
                                        var f, l;
                                        T(e) ? g(e) ? (r[c] = e._value, ++i === n && a(function() {
                                            o(r)
                                        })) : m(e) ? a(function() {
                                            u(e._reason)
                                        }) : w(e) && (f = e._resolve, l = e._reject, t(e, {
                                            _resolve: {
                                                value: function(e) {
                                                    f(e), r[c] = e, ++i === n && o(r)
                                                }.bind(e)
                                            },
                                            _reject: {
                                                value: function(e) {
                                                    l(e), u(e)
                                                }.bind(e)
                                            }
                                        })) : v(e) ? a(function() {
                                            try {
                                                e.then(function(e) {
                                                    r[c] = e, ++i === n && o(r)
                                                }, function(e) {
                                                    u(e)
                                                })
                                            } catch (e) {
                                                u(e)
                                            }
                                        }) : (r[c] = e, ++i === n && a(function() {
                                            o(r)
                                        }))
                                    }; f < n; ++f) c(e[f], f)
                        })
                }, h.prototype.then = function(e, n) {
                    if (!T(this)) throw new TypeError(this + ' is not a promise');
                    e = l(e) ? e : d, n = l(n) ? n : p;
                    var t, r, i = new h(function(e, n) {});
                    return t = function(n) {
                        var t;
                        try {
                            t = e(n), _(t, i)
                        } catch (e) {
                            i._reject(e)
                        }
                    }, r = function(e) {
                        var t;
                        try {
                            t = n(e), _(t, i)
                        } catch (e) {
                            i._reject(e)
                        }
                    }, w(this) ? (this._onFulfilled.push(t), this._onRejected.push(r)) : g(this) ? a(t,
                        void 0, this._value) : m(this) && a(r, void 0, this._reason), i
                };
                var _ = function(e, n) {
                    var r, i;
                    T(e) ? g(e) ? n._resolve(e._value) : m(e) ? n._reject(e._reason) : w(e) && (r = e._resolve,
                        i = e._reject, t(e, {
                            _resolve: {
                                value: function(e) {
                                    r(e), n._resolve(e)
                                }.bind(e)
                            },
                            _reject: {
                                value: function(e) {
                                    i(e), n._reject(e)
                                }.bind(e)
                            }
                        })) : v(e) ? a(function() {
                        try {
                            e.then(function(e) {
                                this._resolve(e)
                            }.bind(n), function(e) {
                                this._reject(e)
                            }.bind(n))
                        } catch (e) {
                            n._reject(e)
                        }
                    }) : n._resolve(e)
                };
                h.prototype.catch = function(e) {
                    if (!l(this.then)) throw new TypeError('(var).then is not a function');
                    return this.then(void 0, e)
                }, h.prototype.toString = function() {
                    if (!T(this)) throw new TypeError(this + ' is not a promise');
                    switch (this._state) {
                        case 'pending':
                            return 'Promise { <pending> }';
                        case 'fulfilled':
                            return 'Promise { ' + this._value + ' }';
                        case 'rejected':
                            return 'Promise { <rejected> ' + this._reason + ' }'
                    }
                };
                var v = function(e) {
                        return function(e) {
                            return null !== e && ('object' == typeof e || 'function' == typeof e)
                        }(e) && l(e.then)
                    },
                    d = function(e) {
                        return h.resolve(e)
                    },
                    p = function(e) {
                        return h.reject(e)
                    },
                    b = function(e) {
                        t(e, {
                            _isPromise: {
                                value: !0
                            },
                            _onFulfilled: {
                                value: []
                            },
                            _onRejected: {
                                value: []
                            },
                            _resolve: {
                                value: function(e) {
                                    E(this) || (t(this, {
                                        _state: {
                                            value: 'fulfilled'
                                        },
                                        _value: {
                                            value: e
                                        }
                                    }), this._onFulfilled.length > 0 && a(function(e) {
                                        this._onFulfilled.forEach(function(n) {
                                                n(e)
                                            }), this._onFulfilled.length = 0, this
                                            ._onRejected.length = 0
                                    }, this, e))
                                }.bind(e),
                                configurable: !0
                            },
                            _reject: {
                                value: function(e) {
                                    E(this) || (t(this, {
                                        _state: {
                                            value: 'rejected'
                                        },
                                        _reason: {
                                            value: e
                                        }
                                    }), this._onRejected.length > 0 && a(function(e) {
                                        this._onRejected.forEach(function(n) {
                                                n(e)
                                            }), this._onFulfilled.length = 0, this
                                            ._onRejected.length = 0
                                    }, this, e))
                                }.bind(e),
                                configurable: !0
                            },
                            _state: {
                                value: 'pending',
                                configurable: !0
                            },
                            _value: {
                                value: void 0,
                                configurable: !0
                            },
                            _reason: {
                                value: void 0,
                                configurable: !0
                            }
                        })
                    },
                    w = function(e) {
                        return 'pending' === e._state
                    },
                    g = function(e) {
                        return 'fulfilled' === e._state
                    },
                    m = function(e) {
                        return 'rejected' === e._state
                    },
                    E = function(e) {
                        return 'fulfilled' === e._state || 'rejected' === e._state
                    },
                    F = function(e) {
                        return !0 === e._isPromise && i(e._onFulfilled) && i(e._onRejected) && l(e._resolve) && l(e
                            ._reject) && function(e) {
                            return -1 !== ['pending', 'fulfilled', 'rejected'].indexOf(String(e))
                        }(e._state) && e.hasOwnProperty('_value') && e.hasOwnProperty('_reason')
                    },
                    T = function(e) {
                        return e instanceof h && F(e)
                    };
                return t(c, {
                    isPromise: {
                        value: T,
                        writable: !0,
                        configurable: !0
                    }
                }), n(e, 'Promise', {
                    value: h,
                    writable: !0,
                    configurable: !0
                }), c
            });
        }
    </script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/vendor/system.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/modules/systemJS-config.js"></script>
    <script type="text/javascript" defer src="{{ asset('assets/main') }}/js/common.js"></script>
    <script type="text/javascript" defer src="{{ asset('assets/main') }}/js/mslazyload.js?v2"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/common-temp.js?v2"></script>
    <script type="text/javascript" defer
        src="{{ asset('assets/main') }}/js/vendor/jquery.hoverIntent.js?v=20180301095020"></script>
    <script type="text/javascript">
        $.fn.lazyload = function(options) {};
        $.fn.lazyload.trigger = function() {};
    </script>
    <script type="text/javascript" defer src="{{ asset('assets/main') }}/js/common-addon-temp.js"></script>
    <script type="text/javascript">
        $(function() {
            var o = ((typeof LNV_options == 'undefined') ? {} : LNV_options);
            LENOVO.MAIN.start(o);
        });
    </script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/vendor/lodash.min.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/common/universalUtils.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/common/hack4NuxtHeaderFooter.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/common/progressiveModule.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/common/eventBind4Progressive.js"></script>
    <script type="text/javascript" defer src="{{ asset('assets/main') }}/js/common/dcg-app.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/adobeAnalytics/adobeAnalytics-DCG.js"></script>
    <script type="text/javascript">
        if (typeof _satellite !== "undefined") _satellite.pageBottom();
    </script>
    <!--js BodyEnd End-->

    <noscript><img
            src="https://www.lenovo.com/akam/13/pixel_c9d9f77?a=dD0yN2M3MTUwMDUyZmVjNjZlNmEyMjdhM2U0MDA4ZTRiMTg0NTFlNDdhJmpzPW9mZg=="
            style="visibility: hidden; position: absolute; left: -999px; top: -999px;" /></noscript>
    <script type="text/javascript" src="/jzYHrkkJ1HAf/U1SyZBcT5e/ps/3u9S2Gcp/RXBNdDwu/G2/R0BDVeLSk"></script>
    @yield('script')
    @livewireScripts
</body>

</html>
