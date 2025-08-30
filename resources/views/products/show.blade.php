@extends('layouts.app')

@section('title', $product->name . ' — Магазин')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($product->description ?? ''), 150))

@section('content')
<h1 class="h3 mb-4">Карточка товара</h1>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="bg-primary text-white d-flex align-items-center justify-content-center rounded" style="height: 400px;">
            @if($product->image && file_exists($product->image))
                <img src="/{{ $product->image }}" alt="{{ $product->name }}" class="img-fluid rounded">
            @else
                <span class="text-center">ФОТО ТОВАРА</span>
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <h2 class="h4 mb-2">{{ $product->name }} {{ $product->slug }}</h2>
        <div class="h3 text-primary mb-4">{{ number_format($product->price, 0, ',', ' ') }}₽</div>
        <button class="btn btn-success btn-lg mb-4" data-add-to-cart>В корзину</button>

        @if($product->description)
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Описание</h5>
                <p class="card-text">{!! nl2br(e($product->description)) !!}</p>
            </div>
        </div>
        @endif
    </div>
</div>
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
