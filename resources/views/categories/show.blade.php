@extends('layouts.app')

@section('title', $category->name . ' — Магазин')
@section('meta_description', 'Товары категории ' . $category->name)

@section('content')
<h1 class="h4 mb-4">Сетка товаров</h1>
<h2 class="h5 mb-4 text-muted">{{ $category->name }}</h2>

<div class="row">
    @foreach($products as $product)
    <div class="col-6 col-md-4 mb-4 d-flex">
        <div class="card w-100 h-100">
            <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none text-reset">
                <div class="card-img-top bg-primary text-white d-flex align-items-center justify-content-center" style="height: 220px;">
                    @if($product->image && file_exists($product->image))
                        <img src="/{{ $product->image }}" alt="{{ $product->name }}" class="w-100 h-100" style="object-fit: cover;">
                    @else
                        <span class="text-center">ФОТО ТОВАРА</span>
                    @endif
                </div>
                <div class="card-body">
                    <h5 class="card-title mb-1">{{ $product->name }}</h5>
                    <div class="text-muted small mb-2">{{ $product->slug }}</div>
                    <div class="font-weight-bold">{{ number_format($product->price, 0, ',', ' ') }}₽</div>
                </div>
            </a>
            <div class="card-footer bg-white border-0 pt-0 pb-3 px-3">
                <button class="btn btn-success btn-block" data-add-to-cart>В корзину</button>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($products->hasPages())
<div class="d-flex justify-content-center">
    {{ $products->onEachSide(1)->links() }}
</div>
@endif
@endsection

@section('modals')
<div class="modal fade" id="addedToCartModal" tabindex="-1" role="dialog" aria-labelledby="addedToCartLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addedToCartLabel">Товар добавлен в корзину</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Вы можете продолжить покупки или перейти к оформлению заказа.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Продолжить</button>
                <a href="#" class="btn btn-primary">Оформить</a>
            </div>
        </div>
    </div>
</div>
@endsection

