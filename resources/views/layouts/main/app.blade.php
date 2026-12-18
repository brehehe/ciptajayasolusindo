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
    @yield('style')
    @livewireStyles
    <!--css StandAlone Start-->
    <link type="text/css" rel="stylesheet" media="all" href="{{ asset('assets/main') }}/css/core.css" />
    <link type="text/css" rel="stylesheet" media="all" href="{{ asset('assets/main') }}/css/globalMsg.css" />
    <!--css StandAlone End-->
    <!--css Component Start-->
    <link type="text/css" rel="stylesheet" media="all"
        href="{{ asset('assets/main') }}/css/organisms/variants/o-bannerFlip.css" />
    <link type="text/css" rel="stylesheet" media="all"
        href="{{ asset('assets/main') }}/css/molecules/m-youtube.css" />
    <!--css Component End-->

    <link type="text/css" rel="stylesheet" media="all"
        href="{{ asset('assets/main') }}/css/shame/header/coreMasthead.css" />
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link type="text/css" rel="stylesheet" media="all" href="{{ asset('assets/main') }}/css/coreFooter.css" />

    <!--js Head Start-->
    <script>
        // akam-sw.js install script version 1.3.6
        "serviceWorker" in navigator && "find" in [] && function() {
            var e = new Promise(function(e) {
                    "complete" === document.readyState || !1 ? e() : (window.addEventListener("load", function() {
                        e()
                    }), setTimeout(function() {
                        "complete" !== document.readyState && e()
                    }, 1e4))
                }),
                n = window.akamServiceWorkerInvoked,
                r = "1.3.6";
            if (n) aka3pmLog("akam-setup already invoked");
            else {
                window.akamServiceWorkerInvoked = !0, window.aka3pmLog = function() {
                    window.akamServiceWorkerDebug && console.log.apply(console, arguments)
                };

                function o(e) {
                    (window.BOOMR_mq = window.BOOMR_mq || []).push(["addVar", {
                        "sm.sw.s": e,
                        "sm.sw.v": r
                    }])
                }
                var i = "/akam-sw.js",
                    a = new Map;
                navigator.serviceWorker.addEventListener("message", function(e) {
                    var n, r, o = e.data;
                    if (o.isAka3pm)
                        if (o.command) {
                            var i = (n = o.command, (r = a.get(n)) && r.length > 0 ? r.shift() : null);
                            i && i(e.data.response)
                        } else if (o.commandToClient) switch (o.commandToClient) {
                        case "enableDebug":
                            window.akamServiceWorkerDebug || (window.akamServiceWorkerDebug = !0, aka3pmLog(
                                "Setup script debug enabled via service worker message"), v());
                            break;
                        case "boomerangMQ":
                            o.payload && (window.BOOMR_mq = window.BOOMR_mq || []).push(o.payload)
                    }
                    aka3pmLog("akam-sw message: " + JSON.stringify(e.data))
                });
                var t = function(e) {
                        return new Promise(function(n) {
                            var r, o;
                            r = e.command, o = n, a.has(r) || a.set(r, []), a.get(r).push(o), navigator
                                .serviceWorker.controller && (e.isAka3pm = !0, navigator.serviceWorker
                                    .controller.postMessage(e))
                        })
                    },
                    c = function(e) {
                        return t({
                            command: "navTiming",
                            navTiming: e
                        })
                    },
                    s = null,
                    m = {},
                    d = function() {
                        var e = i;
                        return s && (e += "?othersw=" + encodeURIComponent(s)),
                            function(e, n) {
                                return new Promise(function(r, i) {
                                    aka3pmLog("Registering service worker with URL: " + e), navigator
                                        .serviceWorker.register(e, n).then(function(e) {
                                            aka3pmLog("ServiceWorker registration successful with scope: ",
                                                e.scope), r(e), o(1)
                                        }).catch(function(e) {
                                            aka3pmLog("ServiceWorker registration failed: ", e), o(0), i(e)
                                        })
                                })
                            }(e, m)
                    },
                    g = navigator.serviceWorker.__proto__.register;
                if (navigator.serviceWorker.__proto__.register = function(n, r) {
                        return n.includes(i) ? g.call(this, n, r) : (aka3pmLog(
                            "Overriding registration of service worker for: " + n), s = new URL(n, window
                            .location.href), m = r, navigator.serviceWorker.controller ? new Promise(function(n,
                            r) {
                            var o = navigator.serviceWorker.controller.scriptURL;
                            if (o.includes(i)) {
                                var a = encodeURIComponent(s);
                                o.includes(a) ? (aka3pmLog(
                                    "Cancelling registration as we already integrate other SW: " + s
                                ), navigator.serviceWorker.getRegistration().then(function(e) {
                                    n(e)
                                })) : e.then(function() {
                                    aka3pmLog("Unregistering existing 3pm service worker"),
                                        navigator.serviceWorker.getRegistration().then(function(e) {
                                            e.unregister().then(function() {
                                                return d()
                                            }).then(function(e) {
                                                n(e)
                                            }).catch(function(e) {
                                                r(e)
                                            })
                                        })
                                })
                            } else aka3pmLog(
                                    "Cancelling registration as we already have akam-sw.js installed"),
                                navigator.serviceWorker.getRegistration().then(function(e) {
                                    n(e)
                                })
                        }) : g.call(this, n, r))
                    }, navigator.serviceWorker.controller) {
                    var u = navigator.serviceWorker.controller.scriptURL;
                    u.includes("/akam-sw.js") || u.includes("/akam-sw-preprod.js") || u.includes("/threepm-sw.js") || (
                        aka3pmLog("Detected existing service worker. Removing and re-adding inside akam-sw.js"), s =
                        new URL(u, window.location.href), e.then(function() {
                            navigator.serviceWorker.getRegistration().then(function(e) {
                                m = {
                                    scope: e.scope
                                }, e.unregister(), d()
                            })
                        }))
                } else e.then(function() {
                    window.akamServiceWorkerPreprod && (i = "/akam-sw-preprod.js"), d()
                });
                if (window.performance) {
                    var w = window.performance.timing,
                        l = w.responseEnd - w.responseStart;
                    c(l)
                }
                e.then(function() {
                    t({
                        command: "pageLoad"
                    })
                });
                var k = !1;

                function v() {
                    window.akamServiceWorkerDebug && !k && (k = !0, aka3pmLog(
                        "Initializing debug functions at window scope"), window.aka3pmInjectSwPolicy = function(
                        e) {
                        return t({
                            command: "updatePolicy",
                            policy: e
                        })
                    }, window.aka3pmDisableInjectedPolicy = function() {
                        return t({
                            command: "disableInjectedPolicy"
                        })
                    }, window.aka3pmDeleteInjectedPolicy = function() {
                        return t({
                            command: "deleteInjectedPolicy"
                        })
                    }, window.aka3pmGetStateAsync = function() {
                        return t({
                            command: "getState"
                        })
                    }, window.aka3pmDumpState = function() {
                        aka3pmGetStateAsync().then(function(e) {
                            aka3pmLog(JSON.stringify(e, null, "\t"))
                        })
                    }, window.aka3pmInjectTiming = function(e) {
                        return c(e)
                    }, window.aka3pmUpdatePolicyFromNetwork = function() {
                        return t({
                            command: "pullPolicyFromNetwork"
                        })
                    })
                }
                v()
            }
        }();
    </script>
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
            meta.name = "customerID", meta.content = customerID, document.getElementsByTagName("head")[0].appendChild(meta)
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
            if (0 == __rulematch && "PUBLIC_CONSUMER" != document.querySelector('meta[name="bu"]').content && "OUTLET" !=
                document.querySelector('meta[name="bu"]').content && (void 0 == getCookie("smb_pt_name") || null ==
                    getCookie("smb_pt_name")) && location.href.indexOf("tele-hybris") <= 0 && (void 0 == getCookie(
                    "cdn-bypass") || null == getCookie("cdn-bypass")) && location.href.indexOf("my-account") <= 0 &&
                location.href.indexOf("/checkout/multi") <= 0 && location.href.indexOf("/cart") <= 0)
                if (window.parseJwt = function(token) {
                        var base64 = token.split(".")[1].replace(/-/g, "+").replace(/_/g, "/"),
                            jsonPayload = decodeURIComponent(atob(base64).split("").map(function(c) {
                                return "%" + ("00" + c.charCodeAt(0).toString(16)).slice(-2)
                            }).join(""));
                        try {
                            var json = JSON.parse(jsonPayload);
                            if (console.log(json), console.log((new Date).getTime() - json.shortExpireTime), console.log(
                                    document.querySelector("meta[name='storeinfo.storeid']").content), (new Date)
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
                        "len_token=;Max-Age=0;path=/", document.referrer && "" != document.referrer && (window.stop &&
                            window.stop(), location.reload(!0), document.write('<style type="text/undefined">'),
                            document.getElementsByTagName("html")[0].innerHTML = ""))
                } else console.warn("no JWT Cookie")
        } catch (jwte) {
            document.cookie = "len_token= ;Max-Age=0;path=/", console.error(jwte)
        }
    </script>
    <!--js Head End-->

    <!-- page.yottaFlag: false -->
    <script src="{{ asset('assets/main') }}/launch-ENbd80d0d08563407f8765e66b51ce822a.min.js"></script>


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
            "rua.trans": "SJ-f17fffae-dbd8-4e27-9539-843772ef09cd",
            "rua.cook": "true",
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
                                t.id = n || "boomr-if-as", t.src = window.BOOMR.url, BOOMR_lstart = (new Date).getTime(),
                                    e = e || d.body, e.appendChild(t)
                            }, !window.addEventListener && window.attachEvent && navigator.userAgent.match(/MSIE [67]\./))
                            return window.BOOMR.snippetMethod = "s", void t(i.parentNode, "boomr-async");
                        a = document.createElement("IFRAME"), a.src = "about:blank", a.title = "", a.role = "presentation",
                            a.loading = "eager", r = (a.frameElement || a).style, r.width = 0, r.height = 0, r.border = 0, r
                            .display = "none", i.parentNode.appendChild(a);
                        try {
                            O = a.contentWindow, d = O.document.open()
                        } catch (_) {
                            n = document.domain, a.src = "javascript:var d=document.open();d.domain='" + n + "';void(0);",
                                O = a.contentWindow, d = O.document.open()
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
                        window.BOOMR = window.BOOMR || {}, window.BOOMR.snippetStart = (new Date).getTime(), window.BOOMR
                            .snippetExecuted = !0, window.BOOMR.snippetVersion = 12, window.BOOMR.url = n +
                            "EQEGX-LNQ3B-KQXLH-XW299-8VLVD";
                        var i = document.currentScript || document.getElementsByTagName("script")[0],
                            o = !1,
                            r = document.createElement("link");
                        if (r.relList && "function" == typeof r.relList.supports && r.relList.supports("preload") && "as" in
                            r) window.BOOMR.snippetMethod = "p", r.href = window.BOOMR.url, r.rel = "preload", r.as =
                            "script", r.addEventListener("load", e), r.addEventListener("error", function() {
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
                    var n = "false" == "true" ? 1 : 0,
                        t = "cookiepresent",
                        a = "m56twlnyduq2cyu5xy6q-f-49d0d82a6-clientnsv4-s.akamaihd.net",
                        i = "false" == "true" ? 2 : 1,
                        o = {
                            "ak.v": "32",
                            "ak.cp": "1199463",
                            "ak.ai": parseInt("456267", 10),
                            "ak.ol": "0",
                            "ak.cr": 377,
                            "ak.ipv": 4,
                            "ak.proto": "h2",
                            "ak.rid": "e935c04",
                            "ak.r": 31212,
                            "ak.a2": n,
                            "ak.m": "x",
                            "ak.n": "essl",
                            "ak.bpcip": "103.125.59.0",
                            "ak.cport": 60148,
                            "ak.gh": "23.43.48.71",
                            "ak.quicv": "",
                            "ak.tlsv": "tls1.3",
                            "ak.0rtt": "",
                            "ak.csrc": "-",
                            "ak.acc": "",
                            "ak.t": "1654505021",
                            "ak.ak": "hOBiQwZUYzCg5VSAfCLimQ==qJYOn1xZax8Y0sw20Kx61vo+PrZwVJcQ0xlYxkZynhyNDMuVtGmKl1CA382ElntRlb7RrJZQj7gHwaezcmrZp0aQnpno2Azxvk3Hy+NUB6WfiA0DcwxaEDCOXnFp/qnmSR8nM1tthAsKHh2ZyKXpi85ierF10Z1imuF3ELSkeixtSn5f2iLH5wG8pUuER8BSrkd6zASvCFyW9OLHsR9NijcTOXIlboUPseU3s77ySCAJYlNFyiweRQSjB0e9URZBXDnB8QzGbCQMyOJUEUVsrVObD64NCHDVlzc9Dw4vb6l+10oFW2SUMYTf7K0oJP6o2w5JckGnVgkIhGEIbs9QwnDwNgyzZJQVf3++eOl/bg5mO/NBIGiIx60EzJXkuZ7JyQZGhTBxvGDwt0py2E68HTt1MzpTxJUcunfunQhKWD0=",
                            "ak.pv": "1764",
                            "ak.dpoabenc": "",
                            "ak.tf": i
                        };
                    if ("" !== t) o["ak.ruds"] = t;
                    var r = {
                        i: !1,
                        av: function(n) {
                            var t = "http.initiator";
                            if (n && (!n[t] || "spa_hard" === n[t])) o["ak.feo"] = void 0 !== e.aFeoApplied ? 1 : 0,
                                BOOMR.addVar(o)
                        },
                        rv: function() {
                            var e = ["ak.bpcip", "ak.cport", "ak.cr", "ak.csrc", "ak.gh", "ak.ipv", "ak.m", "ak.n",
                                "ak.ol", "ak.proto", "ak.quicv", "ak.tlsv", "ak.0rtt", "ak.r", "ak.acc", "ak.t",
                                "ak.tf"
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
</head>

<body data-resize data-scroll cms:preview="page" data-pageId="/ftv" data-name="ftvpage">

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
                        © <span class="m-footerCopyRight__year">2019</span>&nbsp;&nbsp;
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
        msApp.commonWebResourcePath = "{{ asset('assets/main') }}/fea";
        msApp.customerHost = "{{ config('app.url') }}";
        msApp.contextPath = "/id/in";
        msApp.storeRootPath = "/id/in";
        msApp.country = "ID";
        msApp.orgLanguage = "IN";
        msApp.language = "IN";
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
    <!--js BodyEnd Start-->
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/vendor/analyticsmediator.js?v=20180309081517">
    </script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/vendor/handlebars.runtime.min.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/common/globalErrorMsg.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/common/ciptajayasolusindoapp.js"></script>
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
                        if (!(this instanceof e) || T(this)) throw new TypeError(String(this) + ' is not a promise');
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
                    return n = ((n = (n = Number(e.length)) != n ? 0 : n) < 0 ? -1 : 1) * o(u(n)), n = f(n, 0), r =
                        new Array(n), new h(function(o, u) {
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
                    }, w(this) ? (this._onFulfilled.push(t), this._onRejected.push(r)) : g(this) ? a(t, void 0,
                        this._value) : m(this) && a(r, void 0, this._reason), i
                };
                var _ = function(e, n) {
                    var r, i;
                    T(e) ? g(e) ? n._resolve(e._value) : m(e) ? n._reject(e._reason) : w(e) && (r = e._resolve, i =
                        e._reject, t(e, {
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
                                            }), this._onFulfilled.length = 0, this._onRejected
                                            .length = 0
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
                                            }), this._onFulfilled.length = 0, this._onRejected
                                            .length = 0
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
            CiptaJayaSolusindo.MAIN.start(o);
        });
    </script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/vendor/lodash.min.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/common/universalUtils.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/common/hack4NuxtHeaderFooter.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/common/progressiveModule.js"></script>
    <script type="text/javascript" src="{{ asset('assets/main') }}/js/common/eventBind4Progressive.js"></script>
    <script type="text/javascript" defer src="{{ asset('assets/main') }}/js/modules/common/youtubeV2.js"></script>
    <script type="text/javascript" defer src="{{ asset('assets/main') }}/js/modules/bannerFlipV2.js"></script>
    <script type="text/javascript">
        if (typeof _satellite !== "undefined") _satellite.pageBottom();
    </script>
    <!--js BodyEnd End-->

    <script type="text/javascript" src="/jzYHrkkJ1HAf/U1SyZBcT5e/ps/3u9S2Gcp/RXBNdDwu/G2/R0BDVeLSk"></script>
    @yield('script')
    @livewireScripts
</body>

</html>
