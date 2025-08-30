@extends('admin.layouts.app')

@section('title', 'Редактировать категорию')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Редактировать категорию</h1>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Назад
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Название *</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror"
                       id="name" name="name" value="{{ old('name', $category->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Slug будет сгенерирован автоматически</small>
            </div>

            <div class="form-group">
                <label>Текущий slug</label>
                <input type="text" class="form-control" value="{{ $category->slug }}" readonly>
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

