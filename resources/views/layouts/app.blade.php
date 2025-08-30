<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Магазин')</title>
    <meta name="description" content="@yield('meta_description', 'Интернет-магазин: категории и товары')">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ request()->getBaseUrl() }}/favicon.ico">
    <link rel="stylesheet" href="{{ request()->getBaseUrl() }}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ request()->getBaseUrl() }}/css/app.css">
</head>
<body>
    @include('partials.header')

    <main class="py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="border-top py-4">
        <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between">
            <div class="text-muted">© {{ date('Y') }} Магазин</div>
            <div>
                <a class="text-nowrap" href="tel:+79991234567" title="Позвонить">+7 (999) 123-45-67</a>
            </div>
        </div>
    </footer>

    <script src="{{ request()->getBaseUrl() }}/js/jquery-3.5.1.slim.min.js"></script>
    <script src="{{ request()->getBaseUrl() }}/js/bootstrap.bundle.min.js"></script>
    <script>
        // Каталог dropdown
        $(document).ready(function() {
            var $dropdown = $('[data-catalog-toggle]');
            var $menu = $('#catalogMenu');

            if ($dropdown.length && $menu.length) {
                // Показать при наведении на кнопку
                $dropdown.on('mouseenter', function() {
                    $menu.addClass('show');
                });

                // Скрыть при уходе мыши с кнопки И меню
                $dropdown.add($menu).on('mouseleave', function() {
                    setTimeout(function() {
                        if (!$dropdown.is(':hover') && !$menu.is(':hover')) {
                            $menu.removeClass('show');
                        }
                    }, 100);
                });

                // Показать при наведении на меню
                $menu.on('mouseenter', function() {
                    $menu.addClass('show');
                });

                // Клик для мобильных устройств
                $dropdown.on('click', function(e) {
                    e.preventDefault();
                    $menu.toggleClass('show');
                });
            }

            // Модалка "Товар добавлен в корзину"
            $(document).on('click', '[data-add-to-cart]', function(e) {
                e.preventDefault();
                $('#addedToCartModal').modal('show');
            });
        });
    </script>

    @yield('modals')
</body>
</html>


