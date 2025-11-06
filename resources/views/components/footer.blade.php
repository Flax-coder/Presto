<div>
    <footer class="d-flex flex-wrap align-items-center fixed-bottom footer w-100"> 
        <div class="col-md-4 d-flex align-items-center w-20"> 
            <div class="image-container position-absolute">
                <img src="{{ asset('images/Logo.png') }}" class="logo-footer" alt="logo-footer">
            </div>
            <div class="d-flex flex-column copyright">
                <span class="cr mb-3 mb-md-0 ms-5 fw-bolder">© 2025 Hack-Artisans</span>
                <span class="cr ms-5 small">{{ __("ui.allRightReserved") }}</span> 
            </div>     
        </div>

        @if (Auth::check() && Auth::user()->is_revisor)
            <div class="request d-flex justify-content-around w-50">

            </div>
        @else
            <div class="request d-flex justify-content-center align-items-center w-50">
            {{-- <p class="fw-bolder lavora_con_noi m-2">{{ __('ui.labelBecomeRevisor') }}--></p> --}}
            <a href="{{ route('become.revisor') }}" class="btn btn-success footer-btn fw-bolder">>> {{ __('ui.becameRevisor') }} <<</a>
            </div>
        @endif
         
        <ul class="nav ms-5 list-unstyled d-flex social-logo justify-content-end w-auto position-relative end-0"> 
            <li class="ms-3">
                <a href="https://www.instagram.com/" aria-label="Instagram">
                    <i class="bi bi-instagram" style="font-size: 24px"></i>
                </a>
            </li> 
            <li class="ms-3">
                <a href="https://www.facebook.com/?locale=it_IT" aria-label="Facebook">
                    <i class="bi bi-facebook ms-1" style="font-size: 24px"></i>
                </a>
            </li> 
        </ul> 
    </footer>
</div>