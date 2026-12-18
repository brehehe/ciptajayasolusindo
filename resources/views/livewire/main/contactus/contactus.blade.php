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

        <h1 class="hide">Contact Us</h1>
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
                            <h1 class="static-hero__title">Contact Us</h1>
                            <p class="static-hero__text">
                                Contact Us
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
                    <h2 class="copy-block-intro__title copy-block-intro__title--no-line">Contact Us
                    </h2>
                </div>
            </div>
        </div>
        <div class="modal-content" style="margin-bottom: 20px;">

            <div class="contact-container">
                <div class="contact-section" style="display:none;">

                </div>
                <div class="contact-section">
                    <!--<div class="cu-banner">
                        <div class="cu-banner-title">Dear Customer</div>
                        <div class="cu-banner-text">
                            In light of the current situation with COVID 19, following the government protocol of social distancing,
                            the Lenovo Call Center is having to operate with a leaner team.
                            We request you to use one of our eService options as a primary mode to reach us.You can reach us on
                            WhatsApp, Chat, Email.
                            <br> Please do call us when absolutely necessary.
                        </div>
                    </div>-->
                    <div class="contact-subtitle">CV. Cipta Jaya Solusindo Indonesia</div>
                    <div class="contact-information">
                        <span>Medayu Utara GG 30 NO 117</span><br>
                        <span>Surabaya 60295, Indonesia</span><br>
                        <span>Telp. +6281331578506</span><br>
                        <span>Email: <a href="mailto: ciptajayacnc@gmail.com">ciptajayacnc@gmail.com</a></span><br>
                    </div>
                </div>
                <div class="contact-section" style="display:none;">
                </div>
            </div>


            <div>
                @if (session()->has('message'))
                    <div style="padding: 20px;
                    background-color: #2FB986; /* Red */
                    color: white;
                    margin-bottom: 15px;">
                        {{ session('message') }}
                        <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
                    </div>
                @endif
            </div>
            <form wire:submit.prevent='simpan'>
                <div style="margin-bottom: 20px; margin-top: 10px;">
                    <h3>
                        Contact US
                    </h3>
                    <p>Isi formulir ini agar perwakilan Cipta Jaya Solusindo dapat menghubungi Anda.</p>
                </div>
                <div class="form-group">
                    <label for="">Nama Depan</label>
                    <input type="text" placeholder="Nama Depan" required wire:model='first_name' class="form-control">
                </div>
                <div class="form-group">
                    <label for="">Nama Belakang</label>
                    <input type="text" placeholder="Nama Belakang" required wire:model='last_name'
                        class="form-control">
                </div>
                <div class="form-group">
                    <label for="">Email</label>
                    <input type="email" placeholder="Email" required wire:model='email' class="form-control">
                </div>
                <div class="form-group">
                    <label for="">Nomer Hp</label>
                    <input type="number" placeholder="Nomer Hp" required wire:model='no_hp' class="form-control">
                </div>
                <div class="form-group">
                    <label for="">Pesan</label>
                    <textarea class="form-control" wire:model='deskripsi'></textarea>
                </div>
                <div class="form-group">
                    <button type="submit" style="background-color: #3E8DDD;
                border: none;
                color: white;
                padding: 15px 32px;
                text-align: center;
                text-decoration: none;
                display: inline-block;
                font-size: 16px;
                margin: 4px 2px;
                cursor: pointer;" class="btn btn-primary">Send</button>
                </div>
            </form>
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
