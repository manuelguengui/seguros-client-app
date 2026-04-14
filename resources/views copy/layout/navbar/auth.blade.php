 <ul class="list-inline list-unstyled d-flex justify-content-end align-items-center p-0 m-0 ms-md-5">
       @guest
            <li class="list-inline-item text-end">
            <a class="nav-link  {{ Request::is('login') ? 'active' : '' }}" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right text-light fs-5"></i></a>
        </li>
       @endguest

        @auth
            <li class="list-inline-item text-end">
            <a class="nav-link" href=""><i class="text-danger fs-5 bi bi-box-arrow-right"></i></a>
        </li>

        <li class="list-inline-item">
            <button class="btn btn-primary shadow-none p-1 fs-4 bi bi-grid-3x3-gap-fill" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasScrolling" aria-controls="offcanvasScrolling"></button>
        </li>
        @endauth
    </ul>