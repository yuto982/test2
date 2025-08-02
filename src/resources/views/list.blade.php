@extends('layouts/app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/list.css')}}">
@endsection

@section('content')
<div class="list">
    <nav class="list-nav">
        <ul class="list-nav__ul">
            <li class="list-nav__li-one"><h2 class="list-heading">商品一覧</h2></li>
            <li class="list-nav__li-two"><a href="/products/register" class="register-btn">+商品を追加</a></li>
        </ul>
    </nav>
    <div class="list-main">
        <aside class="sidebar">
            <form  class="search-form" action="/products/search" method="get">
                <input class="search-form__input" type="text" name="keyword" placeholder="商品名で検索">
                <button class="search-form__btn" type="submit">検索</button>
                <p class="sort-title">価格順で表示</p>
                <select class="sort-select" name="sort">
                    <option value="">価格で並び替え</option>
                    <option value="asc">価格が安い順</option>
                    <option value="desc">価格が高い順</option>
                </select>
                @if(request('sort'))
                <div class="tag">
                    並び替え: {{ request('sort') === 'asc' ? '価格が安い順' : '価格が高い順' }}
                    <a href="{{ route('products.index', ['keyword' => request('keyword')]) }}">×</a>
                </div>
                @endif
            </form>
        </aside>
        @if($products->count())
            @foreach($products as $product)
            <a href="/products/{productId}" class="product-card">
                <div class="product-image">
                    <img src="{{ $products->image }}" alt="{{ $products->name }}">
                </div>
                <div class="product-info">
                    <p class="product-name">{{ $products->name }}</p>
                    <p class="product-price">¥{{ number_format($products->price) }}</p>
                </div>
            </a>
            @endforeach
        @else
        <p class="no-products">現在、商品は登録されていません。</p>
        @endif
        {{ $products->links() }}
    </div>
</div>
@endsection