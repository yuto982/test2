@extends('layouts/app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/detail.css')}}">
@endsection

@section('content')
<div class="detail-form">
    <nav class="detail-form__nav">
        <a href="/products">商品一覧</a> &gt; 選んだ商品名
    </nav>
    <div class="detail-form__inner">
    <form class="detail-form__update-form" action="/products/{productId}/update" method="post">
        @csrf
        @method('PUT')
        <div class="detail-form__team">
            <div class="detail-form__team-one">
                <label class="detail-form__label" for="image">商品画像</label>
                @if ($product->image)
                <img src="{{ asset('storage/images/' . $product->image) }}" alt="現在の画像" style="width:200px; margin-bottom:10px;">
                @endif
                <input class="detail-form__file" type="file" name="image" id="image" accept=".png">
                <label for="image" class="detail-form__file-btn">ファイルを選択</label>
                <p class="detail-form__error-message">
                @error('image')
                {{ $message }}
                @enderror
                </p>
            </div>
            <div class="detail-form__team-two">
                <label class="detail-form__label" for="name">商品名</label>
                <input class="detail-form__input" type="text" name="name" id="name" placeholder="商品名を入力" value="{{ old('name') }}">
                <p class="detail-form__error-message">
                @error('name')
                {{ $message }}
                @enderror
                </p>
                <label class="detail-form__label" for="price">値段</label>
                <input class="detail-form__input" type="number" name="price" id="price" placeholder="値段を入力" value="{{ old('price') }}">
                <p class="detail-form__error-message">
                @error('price')
                {{ $message }}
                @enderror
                </p>
                <div class="detail-form__group">
                    <label class="detail-form__label">季節</label>
                    <span class="detail-form__multi-select">複数選択可</span>
                </div>
                <label><input class="detail-form__check" type="checkbox" name="seasons[]" value="spring"> 春</label>
                <label><input class="detail-form__check" type="checkbox" name="seasons[]" value="summer"> 夏</label>
                <label><input class="detail-form__check" type="checkbox" name="seasons[]" value="autumn"> 秋</label>
                <label><input class="detail-form__check" type="checkbox" name="seasons[]" value="winter"> 冬</label>
                <p class="detail-form__error-message">
                @error('season')
                {{ $message }}
                @enderror
                </p>
            </div>
        </div>
        <label class="detail-form__label" for="description">商品説明</label>
        <textarea class="detail-form__textarea" name="description" id="description" cols="40" rows="3" placeholder="商品の説明を入力">{{ old('description') }}</textarea>
        <p class="detail-form__error-message">
        @error('description')
        {{ $message }}
        @enderror
        </p>
        <div class="detail-form__button">
                <a href="/products" class="detail-form__back-btn">戻る</a>
            <input class="detail-form__update-btn" type="submit" value="変更を保存">
        </div>
    </form>
    <form action="/products/{$productId}/delete" method="post" class="detail-form__delete-form">
    @csrf
    @method('DELETE')
    <button class="detail-form__delete-btn" type="submit">
        🗑️
    </button>
</form>

    </div>
</div>
@endsection