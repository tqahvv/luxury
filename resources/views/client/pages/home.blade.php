@extends('layouts.client')

@section('title', 'Trang chủ')
@section('slider', 'Home')

@section('content')
    <div class="app-content">

        <div class="u-s-p-b-60">
            <div class="section__intro u-s-m-b-16">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section__text-wrap">
                                <h1 class="section__heading u-c-secondary u-s-m-b-12" style="margin-top: 25px">SẢN PHẨM NỔI
                                    BẬT
                                </h1>
                                <span class="section__span u-c-silver">LỰA CHỌN DANH MỤC</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section__content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="filter-category-container">
                                <div class="filter__category-wrapper">
                                    <button class="btn filter__btn filter__btn--style-1 js-checked" type="button"
                                        data-filter="*">Tất cả</button>
                                </div>
                                @foreach ($categories as $category)
                                    <div class="filter__category-wrapper">
                                        <button class="btn filter__btn filter__btn--style-1" type="button"
                                            data-filter=".{{ $category->slug }}">{{ $category->name }}</button>
                                    </div>
                                @endforeach
                            </div>
                            <div class="filter__grid-wrapper u-s-m-t-30">
                                <div class="row">
                                    @foreach ($products as $product)
                                        <div
                                            class="col-xl-3 col-lg-4 col-md-6 col-sm-6 u-s-m-b-30 filter__item {{ $product->category->slug }}">
                                            <div class="product-o product-o--hover-on product-o--radius">
                                                <div class="product-o__wrap">
                                                    <a class="aspect aspect--bg-grey aspect--square u-d-block"
                                                        href="{{ route('product.detail', ['slug' => $product->slug]) }}">
                                                        <img class="aspect__img" src="{{ $product->image_url }}"
                                                            alt="{{ $product->name }}"></a>
                                                    <div class="product-o__action-wrap">
                                                        <ul class="product-o__action-list">
                                                            <li>
                                                                <a data-modal="modal" data-modal-id="#quick-look"
                                                                    data-tooltip="tooltip" data-placement="top"
                                                                    title="Quick View"><i
                                                                        class="fas fa-search-plus"></i></a>
                                                            </li>
                                                            <li>
                                                                <a data-modal="modal" data-modal-id="#add-to-cart"
                                                                    data-tooltip="tooltip" data-placement="top"
                                                                    title="Add to Cart"><i
                                                                        class="fas fa-plus-circle"></i></a>
                                                            </li>
                                                            <li>
                                                                <a href="signin.html" data-tooltip="tooltip"
                                                                    data-placement="top" title="Add to Wishlist"><i
                                                                        class="fas fa-heart"></i></a>
                                                            </li>
                                                            <li>
                                                                <a href="signin.html" data-tooltip="tooltip"
                                                                    data-placement="top"
                                                                    title="Email me When the price drops"><i
                                                                        class="fas fa-envelope"></i></a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>

                                                <span class="product-o__name">
                                                    <a
                                                        href="{{ route('product.detail', ['slug' => $product->slug]) }}">{{ $product->name }}</a></span>
                                                <div class="product-o__rating gl-rating-style"><i class="fas fa-star"></i><i
                                                        class="fas fa-star"></i><i class="fas fa-star"></i><i
                                                        class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                                    <span class="product-o__review">(23)</span>
                                                </div>
                                                <span
                                                    class="product-o__price">{{ number_format($product->price, 0, ',', '.') }}
                                                    VND</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="load-more">
                                <button class="btn btn--e-brand" type="button">Xem thêm</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="u-s-p-b-60">
            <div class="section__intro u-s-m-b-46">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section__text-wrap">
                                <h1 class="section__heading u-c-secondary u-s-m-b-12">Hàng mới</h1>

                                <span class="section__span u-c-silver">Sản phẩm mới nhất</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section__content">
                <div class="container">
                    <div class="slider-fouc">
                        <div class="owl-carousel product-slider" data-item="4">
                            @foreach ($newProducts as $item)
                                <div class="u-s-m-b-30">
                                    <div class="product-o product-o--hover-on">
                                        <div class="product-o__wrap">
                                            <a class="aspect aspect--bg-grey aspect--square u-d-block"
                                                href="{{ route('product.detail', ['slug' => $item->slug]) }}">
                                                <img class="aspect__img" src="{{ $item->image_url }}" alt=""></a>
                                            <div class="product-o__action-wrap">
                                                <ul class="product-o__action-list">
                                                    <li>

                                                        <a data-modal="modal" data-modal-id="#quick-look"
                                                            data-tooltip="tooltip" data-placement="top"
                                                            title="Quick View"><i class="fas fa-search-plus"></i></a>
                                                    </li>
                                                    <li>
                                                        <a data-modal="modal" data-modal-id="#add-to-cart"
                                                            data-tooltip="tooltip" data-placement="top"
                                                            title="Add to Cart"><i class="fas fa-plus-circle"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="signin.html" data-tooltip="tooltip" data-placement="top"
                                                            title="Add to Wishlist"><i class="fas fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="signin.html" data-tooltip="tooltip" data-placement="top"
                                                            title="Email me When the price drops"><i
                                                                class="fas fa-envelope"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <span class="product-o__category">
                                            <a href="#">{{ $item->category->name }}</a></span>
                                        <span class="product-o__name">
                                            <a
                                                href="{{ route('product.detail', ['slug' => $item->slug]) }}">{{ $item->name }}</a></span>
                                        <div class="product-o__rating gl-rating-style"><i class="far fa-star"></i><i
                                                class="far fa-star"></i><i class="far fa-star"></i><i
                                                class="far fa-star"></i><i class="far fa-star"></i>
                                            <span class="product-o__review">(0)</span>
                                        </div>
                                        <span class="product-o__price">{{ number_format($item->price, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="banner-bg">
            <div class="section__content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="banner-bg__countdown">
                                <div class="countdown countdown--style-banner" data-countdown="2020/05/01"></div>
                            </div>
                            <div class="banner-bg__wrap">
                                <div class="banner-bg__text-1">

                                    <span class="u-c-white">Global</span>

                                    <span class="u-c-secondary">Offers</span>
                                </div>
                                <div class="banner-bg__text-2">

                                    <span class="u-c-secondary">Official Launch</span>

                                    <span class="u-c-white">Don't Miss!</span>
                                </div>

                                <span class="banner-bg__text-block banner-bg__text-3 u-c-secondary">Enjoy Free Shipping
                                    when you buy 2 items and above!</span>

                                <a class="banner-bg__shop-now btn--e-secondary" href="shop-side-version-2.html">Shop
                                    Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--====== End - Section Content ======-->
        </div>

        <div class="u-s-p-b-60" style="margin-top: 35px">
            <div class="section__intro u-s-m-b-46">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section__text-wrap">
                                <h1 class="section__heading u-c-secondary u-s-m-b-12">BÀI VIẾT MỚI NHẤT</h1>

                                <span class="section__span u-c-silver">BẮT ĐẦU NGÀY MỚI CỦA BẠN VỚI TIN TỨC MỚI NHẤT</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section__content">
                <div class="container">
                    <div class="row">
                        @foreach ($posts as $post)
                            <div class="col-lg-4 col-md-6 u-s-m-b-30">
                                <div class="bp-mini bp-mini--img u-h-100">
                                    <div class="bp-mini__thumbnail">
                                        <a class="aspect aspect--bg-grey aspect--1366-768 u-d-block"
                                            href="{{ route('post.detail', ['id' => $post->id]) }}">
                                            <img class="aspect__img" src="{{ $post->image }}" alt="Ảnh bài viết"></a>
                                    </div>
                                    <div class="bp-mini__content">
                                        <div class="bp-mini__stat">
                                            <span class="bp-mini__stat-wrap">
                                                <span class="bp-mini__publish-date">
                                                    <a><span>{{ $post->created_at->format('h:i A d-m-Y') }}</span></a></span>
                                            </span>
                                            <span class="bp-mini__stat">
                                                <span class="bp-mini__comment">
                                                    <a href="blog-detail.html"><i class="far fa-comments u-s-m-r-4"></i>
                                                        <span>8</span></a></span>
                                            </span>
                                        </div>
                                        <span class="bp-mini__h1">
                                            <a href="{{ route('post.detail', ['id' => $post->id]) }}"
                                                data-id="{{ $post->id }}">{{ $post->title }}</a></span>
                                        <p class="bp-mini__p">{{ $post->content }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <!--====== End - Section Content ======-->
        </div>

        <div class="u-s-p-b-60">
            <div class="section__content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 u-s-m-b-30">
                            <div class="service u-h-100">
                                <div class="service__icon"><i class="fas fa-truck"></i></div>
                                <div class="service__info-wrap">

                                    <span class="service__info-text-1">Free Shipping</span>

                                    <span class="service__info-text-2">Free shipping on all US order or order above
                                        $200</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 u-s-m-b-30">
                            <div class="service u-h-100">
                                <div class="service__icon"><i class="fas fa-redo"></i></div>
                                <div class="service__info-wrap">

                                    <span class="service__info-text-1">Shop with Confidence</span>

                                    <span class="service__info-text-2">Our Protection covers your purchase from click to
                                        delivery</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 u-s-m-b-30">
                            <div class="service u-h-100">
                                <div class="service__icon"><i class="fas fa-headphones-alt"></i></div>
                                <div class="service__info-wrap">

                                    <span class="service__info-text-1">24/7 Help Center</span>

                                    <span class="service__info-text-2">Round-the-clock assistance for a smooth shopping
                                        experience</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--====== End - Section Content ======-->
        </div>
    </div>
@endsection
