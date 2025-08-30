@extends('admin.layouts.app')

@section('title', 'Редактировать товар')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Редактировать товар</h1>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Назад
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Название *</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror"
                       id="name" name="name" value="{{ old('name', $product->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Slug будет сгенерирован автоматически</small>
            </div>

            <div class="form-group">
                <label for="category_id">Категория *</label>
                <select class="form-control @error('category_id') is-invalid @enderror"
                        id="category_id" name="category_id" required>
                    <option value="">Выберите категорию</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="price">Цена *</label>
                <div class="input-group">
                    <input type="number" step="0.01" min="0" class="form-control @error('price') is-invalid @enderror"
                           id="price" name="price" value="{{ old('price', $product->price) }}" required>
                    <div class="input-group-append">
                        <span class="input-group-text">₽</span>
                    </div>
                </div>
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Текущее изображение</label>
                @if($product->image && file_exists(public_path($product->image)))
                    <div class="mb-2">
                        <img src="{{ asset($product->image) }}"
                             alt="{{ $product->name }}"
                             style="max-width: 200px; max-height: 200px; object-fit: cover;">
                    </div>
                @else
                    <div class="text-muted">Изображение не загружено</div>
                @endif
                <input type="file" class="form-control-file @error('image') is-invalid @enderror"
                       id="image" name="image" accept="image/*">
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Поддерживаемые форматы: JPEG, PNG, JPG, GIF. Максимальный размер: 2MB</small>
            </div>

            <div class="form-group">
                <label for="description">Описание</label>
                <textarea class="form-control @error('description') is-invalid @enderror"
                          id="description" name="description" rows="4">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Текущий slug</label>
                <input type="text" class="form-control" value="{{ $product->slug }}" readonly>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Обновить
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

