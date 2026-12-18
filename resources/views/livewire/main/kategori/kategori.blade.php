<div>
    @include('livewire.main.kategori.modal')
    @section('style')
        <style>
            body {
                font-family: Arial, Helvetica, sans-serif;
            }

            /* The Modal (background) */
            .modal {
                display: none;
                /* Hidden by default */
                position: fixed;
                /* Stay in place */
                z-index: 1;
                /* Sit on top */
                padding-top: 100px;
                /* Location of the box */
                left: 0;
                top: 0;
                width: 100%;
                /* Full width */
                height: 100%;
                /* Full height */
                overflow: auto;
                /* Enable scroll if needed */
                background-color: rgb(0, 0, 0);
                /* Fallback color */
                background-color: rgba(0, 0, 0, 0.4);
                /* Black w/ opacity */
            }

            /* Modal Content */
            .modal-content {
                background-color: #fefefe;
                margin: auto;
                padding: 20px;
                border: 1px solid #888;
                width: 80%;
            }

            /* The Close Button */
            .close {
                color: #aaaaaa;
                float: right;
                font-size: 28px;
                font-weight: bold;
            }

            .close:hover,
            .close:focus {
                color: #000;
                text-decoration: none;
                cursor: pointer;
            }
        </style>
    @endsection
    <div class="mainContent contentContainer pageWrapper" id="mainContent">

        <h1 class="hide">Data Center Servers</h1>
        <div class="static-hero">
            <div class="static-hero__container left white">
                <div class="static-hero__wrapper static-hero__wrapper--large page-gutter">
                    <div class="static-hero__image-container">
                        <picture>
                            <source srcset="{{ asset('assets/main/images/Untitled-2.png') }}"
                                media="(max-width: 749px)">
                            <source srcset="{{ asset('assets/main/images/Untitled-1.png') }}"
                                media="(min-width: 750px)">
                            <img src="{{ asset('assets/main/images/Untitled-1.png') }}" class="static-hero__image"
                                alt="Server products">
                        </picture>
                    </div>
                    <div class="static-hero__title-container general-padding-content">
                        <div class="text-general-padding">
                            <h1 class="static-hero__title">{{ $nama_kategori }}</h1>
                            <p class="static-hero__text">
                            <h3>{{ $kategori_caption }}</h3>
                            {{ $deskripsi }}
                            </p>
                            <div class="heroButton">
                                <!-- First Button start -->
                                <!-- First Button end -->
                                <!-- Second Button start -->
                                <!-- Second Button end -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-gutter general-padding-content">
            <div class="copy-block-intro">
                <div class="copy-block-intro__container">
                    <h2 class="copy-block-intro__title copy-block-intro__title--no-line">{{ $nama_kategori }} Produk
                    </h2>
                </div>
            </div>
        </div>
        <div class="card-grid vertical-align-content general-padding-content page-gutter" id="">
            <div class="card-grid__container">
                <div class="card-grid__cards-container ">
                    @foreach ($first as $item)
                        <div class="cards cards--equal-width">
                            <div class="cards__image-container " style='--aspect-ratio:16/9;'>
                                <picture class="cards__masthead-picture">
                                    <source srcset="{{ asset('storage/' . $item->foto) }}">
                                    <source srcset="{{ asset('storage/' . $item->foto) }}">
                                    <img src="{{ asset('storage/' . $item->foto) }}" class="cards__image"
                                        alt="{{ $item->foto }}">
                                </picture></a>
                            </div>
                            <div
                                class="cards__text-container text-general-padding text-general-padding--only-mobile  cards__text-container--transparent-with-image">
                                <h3 class="cards__title ">{{ $item->nama_produk }}</h3>
                                <div class="cards__cta-container">
                                    <div class="link-modal reveal" id="" data-reveal><button
                                            class="close-button link-modal__close-button" data-close
                                            aria-label="Close modal" type="button">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @if (empty($second))
        @else
            <div class="card-grid vertical-align-content general-padding-content page-gutter" id="">
                <div class="card-grid__container">
                    <div class="card-grid__cards-container ">
                        @foreach ($second as $item)
                            <div class="cards cards--equal-width">
                                <div class="cards__image-container " style='--aspect-ratio:16/9;'>
                                    <picture class="cards__masthead-picture">
                                        <source srcset="{{ asset('storage/' . $item->foto) }}"
                                            media="(max-width: 749px)">
                                        <source srcset="{{ asset('storage/' . $item->foto) }}"
                                            media="(min-width: 750px)">
                                        <img src="{{ asset('storage/' . $item->foto) }}" class="cards__image"
                                            alt="{{ $item->foto }}">
                                    </picture></a>
                                </div>
                                <div
                                    class="cards__text-container text-general-padding text-general-padding--only-mobile  cards__text-container--transparent-with-image">
                                    <h3 class="cards__title ">{{ $item->nama_produk }}</h3>
                                    <div class="cards__cta-container">
                                        <div class="link-modal reveal" id="" data-reveal><button
                                                class="close-button link-modal__close-button" data-close
                                                aria-label="Close modal" type="button">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
        @if (!empty($third))
            <div class="card-grid vertical-align-content general-padding-content page-gutter" id="">
                <div class="card-grid__container">
                    <div class="card-grid__cards-container ">
                        @foreach ($third as $item)
                            <div class="cards cards--equal-width">
                                <div class="cards__image-container " style='--aspect-ratio:16/9;'>
                                    <picture class="cards__masthead-picture">
                                        <source srcset="{{ asset('storage/' . $item->foto) }}"
                                            media="(max-width: 749px)">
                                        <source srcset="{{ asset('storage/' . $item->foto) }}"
                                            media="(min-width: 750px)">
                                        <img src="{{ asset('storage/' . $item->foto) }}" class="cards__image"
                                            alt="{{ $item->foto }}">
                                    </picture></a>
                                </div>
                                <div
                                    class="cards__text-container text-general-padding text-general-padding--only-mobile  cards__text-container--transparent-with-image">
                                    <h3 class="cards__title ">{{ $item->nama_produk }}</h3>
                                    <div class="cards__cta-container">
                                        <div class="link-modal reveal" id="" data-reveal><button
                                                class="close-button link-modal__close-button" data-close
                                                aria-label="Close modal" type="button">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
        @if (!empty($fourty))
            <div class="card-grid vertical-align-content general-padding-content page-gutter" id="">
                <div class="card-grid__container">
                    <div class="card-grid__cards-container ">
                        @foreach ($fourty as $item)
                            <div class="cards cards--equal-width">
                                <div class="cards__image-container " style='--aspect-ratio:16/9;'>
                                    <picture class="cards__masthead-picture">
                                        <source srcset="{{ asset('storage/' . $item->foto) }}"
                                            media="(max-width: 749px)">
                                        <source srcset="{{ asset('storage/' . $item->foto) }}"
                                            media="(min-width: 750px)">
                                        <img src="{{ asset('storage/' . $item->foto) }}" class="cards__image"
                                            alt="{{ $item->foto }}">
                                    </picture></a>
                                </div>
                                <div
                                    class="cards__text-container text-general-padding text-general-padding--only-mobile  cards__text-container--transparent-with-image">
                                    <h3 class="cards__title ">{{ $item->nama_produk }}</h3>
                                    <div class="cards__cta-container">
                                        <div class="link-modal reveal" id="" data-reveal><button
                                                class="close-button link-modal__close-button" data-close
                                                aria-label="Close modal" type="button">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
        @if (!empty($fivety))
            <div class="card-grid vertical-align-content general-padding-content page-gutter" id="">
                <div class="card-grid__container">
                    <div class="card-grid__cards-container ">
                        @foreach ($fivety as $item)
                            <div class="cards cards--equal-width">
                                <div class="cards__image-container " style='--aspect-ratio:16/9;'>
                                    <picture class="cards__masthead-picture">
                                        <source srcset="{{ asset('storage/' . $item->foto) }}"
                                            media="(max-width: 749px)">
                                        <source srcset="{{ asset('storage/' . $item->foto) }}"
                                            media="(min-width: 750px)">
                                        <img src="{{ asset('storage/' . $item->foto) }}" class="cards__image"
                                            alt="{{ $item->foto }}">
                                    </picture></a>
                                </div>
                                <div
                                    class="cards__text-container text-general-padding text-general-padding--only-mobile  cards__text-container--transparent-with-image">
                                    <h3 class="cards__title ">{{ $item->nama_produk }}</h3>
                                    <div class="cards__cta-container">
                                        <div class="link-modal reveal" id="" data-reveal><button
                                                class="close-button link-modal__close-button" data-close
                                                aria-label="Close modal" type="button">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
        @if (!empty($sixty))
            <div class="card-grid vertical-align-content general-padding-content page-gutter" id="">
                <div class="card-grid__container">
                    <div class="card-grid__cards-container ">
                        @foreach ($sixty as $item)
                            <div class="cards cards--equal-width">
                                <div class="cards__image-container " style='--aspect-ratio:16/9;'>
                                    <picture class="cards__masthead-picture">
                                        <source srcset="{{ asset('storage/' . $item->foto) }}"
                                            media="(max-width: 749px)">
                                        <source srcset="{{ asset('storage/' . $item->foto) }}"
                                            media="(min-width: 750px)">
                                        <img src="{{ asset('storage/' . $item->foto) }}" class="cards__image"
                                            alt="{{ $item->foto }}">
                                    </picture></a>
                                </div>
                                <div
                                    class="cards__text-container text-general-padding text-general-padding--only-mobile  cards__text-container--transparent-with-image">
                                    <h3 class="cards__title ">{{ $item->nama_produk }}</h3>
                                    <div class="cards__cta-container">
                                        <div class="link-modal reveal" id="" data-reveal><button
                                                class="close-button link-modal__close-button" data-close
                                                aria-label="Close modal" type="button">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
        <div class="image-block image-block--centered   page-gutter general-padding-content" id="contact-us">
            <div class="image-block__text-container ">
                <div class="text-general-padding ">
                    <h2 class="image-block__title">Butuh Informasi Lebih?</h2>
                    <div class="copy-block">
                        <p>Isi formulir ini agar perwakilan Cipta Jaya Solusindo dapat menghubungi Anda.</p>
                        <style type="text/css">
                            #contact-us {
                                background: #3e8ddd;
                                color: #ffffff;
                                max-width: none;
                            }

                            #contact-us .dcg__button {
                                color: #ffffff !important;
                                border-color: #ffffff;
                            }

                            #contact-us .dcg__button:hover {
                                background: #ffffff;
                                color: #3e8ddd !important;
                            }
                        </style>

                    </div>
                    <div>
                        <script src="{{ asset('assets/main/js/forms2/js/forms2.min.js') }}"></script>
                        <form id="mktoForm_11611"></form>
                        <script>
                            function loadMarketForm() {
                                MktoForms2.loadForm("//pages.lenovo.com", "183-WCT-620", 11611, function(form) {
                                    MktoForms2.lightbox(form).show();
                                });
                                MktoForms2.whenRendered(function() {
                                    // PPS-41132
                                    var marketoTitle = "Contact Us";
                                    if (marketoTitle === "") {
                                        marketoTitle = "Contact Us"
                                    }
                                    var formTitle = $("<h3 class='marketoModalTitle'></h3>").text(marketoTitle);
                                    var marketoTitle = $(".mktoModalMain").find(".marketoModalTitle")
                                        .length; //PPS-41132
                                    if (marketoTitle === 0) {
                                        $(".mktoModalMain").prepend(formTitle);
                                    }
                                });
                            }
                        </script>
                        <style></style><a href="/contact_us" class="dcg__button">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="social-platforms__container" id="">
            <div class="social-platforms page-gutter general-padding-content">
                <p class="social-platforms__text">CV Cipta Jaya Solusindo social media:</p>
                <div class="social-platforms__icons">
                    @foreach ($social as $item)
                        <a class="social-platforms__icon" href="{{ $item->links }}" target="_blank">
                            <i class="fab fa-{{ $item->icon }}"></i>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="js-video-modal video-modal js-module" data-module="VideoModalComponent">
            <div class="video-modal__content">
                <div class="video-modal__box">
                    <button class="js-video-modal-close-button video-modal__box-close" type="button">
                        <span>&times;</span>
                    </button>
                    <iframe ref="iframe" class="js-video-modal-iframe video-modal__box-iframe" src=""
                        playsinline="1" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>

    </div>
    <div id="compareResultHolder">
        <!-- -->
    </div>
    @section('script')
        <script>
            // Get the modal
            var modal = document.getElementById("myModal");

            // Get the button that opens the modal
            var btn = document.getElementById("myBtn");

            // Get the <span> element that closes the modal
            var span = document.getElementsByClassName("close")[0];

            // When the user clicks the button, open the modal
            btn.onclick = function() {
                modal.style.display = "block";
            }

            // When the user clicks on <span> (x), close the modal
            span.onclick = function() {
                modal.style.display = "none";
            }

            // When the user clicks anywhere outside of the modal, close it
            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = "none";
                }
            }
        </script>
    @endsection
</div>
