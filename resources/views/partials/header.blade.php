<header class="site-header border-bottom">
    <div class="header-top">
        <div class="container d-flex align-items-center justify-content-between py-2">
            <div class="d-flex align-items-center">
                <a href="{{ route('home') }}" class="logo-block text-white d-inline-flex align-items-center justify-content-center mr-3">%ЛОГО%</a>
                <div class="d-none d-md-flex align-items-center text-muted small">
                    <span class="mr-3 d-inline-flex align-items-center">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="mr-1"><path d="M12 21s-7-4.35-7-10a7 7 0 1 1 14 0c0 5.65-7 10-7 10z" stroke="#64748b" stroke-width="1.5" fill="none"/><circle cx="12" cy="11" r="3" stroke="#64748b" stroke-width="1.5"/></svg>
                        Москва, Кремль
                    </span>
                    <a class="text-reset d-inline-flex align-items-center" href="tel:+78005553535">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="mr-1"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.08 4.18 2 2 0 0 1 4.06 2h3a2 2 0 0 1 2 1.72 12.66 12.66 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.66 12.66 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" stroke="#64748b" stroke-width="1.5"/></svg>
                        8‑800‑555‑35‑35
                    </a>
                </div>
            </div>
            <a href="#" class="cart-link d-none d-md-inline-flex" aria-label="Корзина">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 6h15l-1.5 9h-12z" stroke="#0f172a" stroke-width="1.5" fill="none"/><circle cx="9" cy="21" r="1" fill="#0f172a"/><circle cx="18" cy="21" r="1" fill="#0f172a"/></svg>
            </a>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-light bg-white">
        <div class="container">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Главная</a></li>
                    <li class="nav-item dropdown" data-catalog-toggle>
                        <a class="nav-link dropdown-toggle" href="{{ route('catalog') }}" id="catalogDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Каталог</a>
                        <div class="dropdown-menu" aria-labelledby="catalogDropdown" id="catalogMenu">
                            @isset($categories)
                                @foreach($categories as $cat)
                                    <a class="dropdown-item" href="{{ route('category.show', $cat->slug) }}">{{ $cat->name }}</a>
                                @endforeach
                            @endisset
                        </div>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="#">О нас</a></li>
                </ul>
                <div class="navbar-text d-lg-none w-100 mt-2">
                    <a class="text-nowrap" href="tel:+78005553535">8‑800‑555‑35‑35</a>
                </div>
            </div>
        </div>
    </nav>
</header>

