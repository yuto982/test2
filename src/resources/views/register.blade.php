@extends('layouts/app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/register.css')}}">
@endsection

@section('content')
<div class="register-form">
    <h2 class="register-form__heading">商品登録</h2>
    <div class="register-form__inner">
    <form class="register-form__form" action="/products/register" method="post">
        @csrf
        <div class="register-form__group">
            <label class="register-form__label" for="name">商品名</label>
            <span class="register-form__required">必須</span>
        </div>
        <input class="register-form__input" type="text" name="name" id="name" placeholder="商品名を入力" value="">
        <div class="register-form__group">
            <label class="register-form__label" for="price">値段</label>
            <span class="register-form__required">必須</span>
        </div>
        <input class="register-form__input" type="number" name="price" id="price" placeholder="値段を入力" value="">
        <div class="register-form__group">
            <label class="register-form__label" for="image">商品画像</label>
            <span class="register-form__required">必須</span>
        </div>
        <div class="register-form__group">
            <label class="register-form__label">季節</label>
            <span class="register-form__required">必須</span>
            <span class="register-form__multi-select">複数選択可</span>
        </div>
        <label><input class="register-form__check" type="checkbox" name="seasons[]" value="spring"> 春</label>
        <label><input class="register-form__check" type="checkbox" name="seasons[]" value="summer"> 夏</label>
        <label><input class="register-form__check" type="checkbox" name="seasons[]" value="autumn"> 秋</label>
        <label><input class="register-form__check" type="checkbox" name="seasons[]" value="winter"> 冬</label>
        <div class="register-form__group">
            <label class="register-form__label" for="description">商品説明</label>
            <span class="register-form__required">必須</span>
        </div>
        <textarea class="register-form__textarea" name="description" id="description" cols="40" rows="3" placeholder="商品の説明を入力"></textarea>
        <div class="register-form__button">
                <a href="/products" class="register-form__back-btn">戻る</a>
            <input class="register-form__submit-btn" type="submit" value="登録">
        </div>
    </form>
    </div>
</div>
@endsection