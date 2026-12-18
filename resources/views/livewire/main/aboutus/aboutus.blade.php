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

            .closebtn {
                margin-left: 15px;
                color: white;
                font-weight: bold;
                float: right;
                font-size: 22px;
                line-height: 20px;
                cursor: pointer;
                transition: 0.3s;
            }

            /* When moving the mouse over the close button */
            .closebtn:hover {
                color: black;
            }
        </style>
    @endsection

    <div class="mainContent contentContainer pageWrapper" id="mainContent">

        <h1 class="hide">Tentang Kami</h1>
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
                            <h1 class="static-hero__title">Tentang Kami</h1>
                            <p class="static-hero__text">
                                Tentang Kami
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
                    <h2 class="copy-block-intro__title copy-block-intro__title--no-line">Tentang Kami
                    </h2>
                </div>
            </div>
        </div>
        <div class="modal-content" style="margin-bottom: 20px;">
            <section class="section">
                <div class="container">
                    <div class="row">
                        <div class="bg-white rounded shadow">
                            <div class="py-5 text-center border-bottom">
                                @if (!empty($about->foto))
                                    <img src="{{ asset('storage/' . $about->foto) }}"
                                        style="width: 150px; height: 150px;"
                                        class="mx-auto avatar avatar-medium rounded-circle d-block" alt="">
                                @endif
                                <h5 class="mt-3 mb-0">{{ $about->nama_cv }}</h5>
                            </div>
                        </div>
                        <div class="pt-2 mt-4">
                            <h4>Tentang Kami :</h4>
                            <p class="text-muted ">
                                {{ $about->deskripsi }}
                            </p>
                        </div>
                    </div>
                </div>

            </section>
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
                    <iframe ref="iframe" class="js-video-modal-iframe video-modal__box-iframe" src="" playsinline="1"
                        frameborder="0" allow="autoplay; encrypted-media" allowfullscreen>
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
