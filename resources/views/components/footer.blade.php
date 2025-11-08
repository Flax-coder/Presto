<div>
    @auth
    <footer class="footer w-100">
        @else
        <footer class="fixed-bottom footer w-100">
    @endauth

        <div class="container-fluid py-2">
            <div class="row align-items-center mt-2">

                <div class="col-12 col-md-4 d-flex justify-content-around align-items-center mb-2 mb-md-0">                     
                    <img src="{{ asset('images/Logo.png') }}" class="logo-footer me-2" alt="logo-footer">

                    <div class="d-flex flex-column copyright">
                        <span class="cr mb-0 ms-3 fw-bolder">© 2025 Hack-Artisans</span>
                        <span class="cr ms-3 small mb-0">{{ __("ui.allRightReserved") }}</span> 
                    </div>     
                </div>

                <div class="col-12 col-md-4 d-flex justify-content-md-end justify-content-center gap-3">
                    @if (Auth::check() && Auth::user()->is_revisor)
                    <div class="request d-flex justify-content-around w-50">

                    </div>
                    @else
                        <div class="request d-flex position-relative ">
                        {{-- <p class="fw-bolder lavora_con_noi m-2">{{ __('ui.labelBecomeRevisor') }}--></p> --}}
                        <a href="{{ route('become.revisor') }}" class="btn btn-success footer-btn fw-bolder my-auto mx-auto">>> {{ __('ui.becameRevisor') }} <<</a>
                        </div>
                    @endif
                </div>

                <div class="col-12 col-md-4 d-flex justify-content-md-end justify-content-center gap-3 ">
                    <a href="https://www.instagram.com/" aria-label="Instagram">
                        <i class="bi bi-instagram" style="font-size: 24px"></i>
                    </a>
                    <a href="https://www.facebook.com/?locale=it_IT" aria-label="Facebook">
                        <i class="bi bi-facebook ms-1" style="font-size: 24px"></i>
                    </a>
                    <a href="https://x.com/" aria-label="Twitter-X">
                        <i class="bi bi-twitter-x" style="font-size: 24px"></i>
                    </a>
                    <a href="https://www.tiktok.com/" aria-label="Tiktok">
                        <i class="bi bi-tiktok" style="font-size: 24px"></i>
                    </a>
                </div>
            </div>        
        </div> 
    </footer>
</div>