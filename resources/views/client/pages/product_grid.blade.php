@extends('layouts.client')

@section('title', 'Danh sách sản phẩm')
@section('breadcrumb', 'Danh sách sản phẩm')

@section('content')
    <div class="u-s-p-y-90">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-12">
                    <div class="shop-w-master">
                        <h1 class="shop-w-master__heading u-s-m-b-30"><i class="fas fa-filter u-s-m-r-8"></i>

                            <span>Lọc sản phẩm</span>
                        </h1>
                        <div class="shop-w-master__sidebar sidebar--bg-snow">
                            <div class="u-s-m-b-30">
                                <div class="shop-w">
                                    <div class="shop-w__intro-wrap">
                                        <h1 class="shop-w__h">DANH MỤC</h1>
                                        <span class="fas fa-minus shop-w__toggle" data-target="#s-category"
                                            data-toggle="collapse"></span>
                                    </div>
                                    <div class="shop-w__wrap collapse show" id="s-category">
                                        <ul class="shop-w__category-list gl-scroll">
                                            @foreach ($categories as $category)
                                                <li>
                                                    <a
                                                        href="{{ route('product.grid', ['category_id' => $category->id]) }}">{{ $category->name }}</a>
                                                    <span
                                                        class="category-list__text u-s-m-l-6">({{ $category->products_count }})</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="u-s-m-b-30">
                                <div class="shop-w">
                                    <div class="shop-w__intro-wrap">
                                        <h1 class="shop-w__h">Giá</h1>
                                        <span class="fas fa-minus shop-w__toggle" data-target="#s-price"
                                            data-toggle="collapse"></span>
                                    </div>
                                    <div class="shop-w__wrap collapse show" id="s-price">
                                        <form class="shop-w__form-p">
                                            <div class="shop-w__form-p-wrap">
                                                <div>
                                                    <label for="price-min"></label>
                                                    <input class="input-text input-text--primary-style" type="text"
                                                        id="price-min" placeholder="Min">
                                                </div>
                                                <div>
                                                    <label for="price-max"></label>
                                                    <input class="input-text input-text--primary-style" type="text"
                                                        id="price-max" placeholder="Max">
                                                </div>
                                                <div>
                                                    <button
                                                        class="btn btn--icon fas fa-angle-right btn--e-transparent-platinum-b-2"
                                                        type="submit">
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9 col-md-12">
                    <div class="shop-p">
                        <div class="shop-p__toolbar u-s-m-b-30">
                            <div class="shop-p__tool-style">
                                <div class="tool-style__group u-s-m-b-8">
                                    <span class="js-shop-grid-target is-active">Grid</span>
                                    <span class="js-shop-list-target">List</span>
                                </div>
                                <form>
                                    <div class="tool-style__form-wrap">
                                        <div class="u-s-m-b-8">
                                            <select class="select-box select-box--transparent-b-2">
                                                <option selected>Sắp xếp kiểu mặc định</option>
                                                <option>Sắp xếp kiểu hàng mới về</option>
                                                <option>Sắp xếp kiểu giá cao</option>
                                                <option>Sắp xếp kiểu giá thấp</option>
                                            </select>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="shop-p__collection">
                            <div class="row is-grid-active">
                                @foreach ($products as $product)
                                    <div class="col-lg-4 col-md-6 col-sm-6">
                                        <div class="product-m">
                                            <div class="product-m__thumb">
                                                <a class="aspect aspect--bg-grey aspect--square u-d-block"
                                                    href="{{ route('product.detail', ['slug' => $product->slug]) }}">
                                                    <img class="aspect__img" src="{{ $product->image_url }}"
                                                        alt="{{ $product->name }}"></a>
                                                <div class="product-m__quick-look">
                                                    <a class="fas fa-search" data-modal="modal" data-modal-id="#quick-look"
                                                        data-tooltip="tooltip" data-placement="top" title="Quick Look"></a>
                                                </div>
                                                <div class="product-m__add-cart">
                                                    <a class="btn--e-brand" data-modal="modal"
                                                        data-modal-id="#add-to-cart">Thêm vào giỏ hàng</a>
                                                </div>
                                            </div>
                                            <div class="product-m__content">
                                                <div class="product-m__category">
                                                    <a href="#">{{ $product->category->name }}</a>
                                                </div>
                                                <div class="product-m__name">
                                                    <a
                                                        href="{{ route('product.detail', ['slug' => $product->slug]) }}">{{ $product->name }}</a>
                                                </div>
                                                <div class="product-m__rating gl-rating-style"><i class="fas fa-star"></i><i
                                                        class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><i
                                                        class="far fa-star"></i><i class="far fa-star"></i>
                                                    <span class="product-m__review">(23)</span>
                                                </div>
                                                <div class="product-m__price">
                                                    {{ number_format($product->price, 0, ',', '.') }} VND</div>
                                                <div class="product-m__hover">
                                                    <div class="product-m__preview-description">
                                                        <span>{{ $product->description }}</span>
                                                    </div>
                                                    <div class="product-m__wishlist">
                                                        <a class="far fa-heart" href="#" data-tooltip="tooltip"
                                                            data-placement="top" title="Thêm vào yêu thích"></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="u-s-p-y-60">
                            {{-- @if ($paginator->hasPages())
                                <ul class="shop-p__pagination">
                                    @if ($paginator->onFirstPage())
                                        <li class="disable">
                                            <span><i class="fa fa-long-arrow-left"></i></span>
                                        </li>
                                    @else
                                        <li>
                                            <a href="{{ $paginator->previousPageUrl() }}" class="pagination-link">
                                                <i class="fa fa-long-arrow-left"></i>
                                            </a>
                                        </li>
                                    @endif

                                    @foreach ($elements as $element)
                                        @if (is_string($element))
                                            <li class="disable"><span>{{ $element }}</span></li>
                                        @endif

                                        @if (is_array($element))
                                            @foreach ($element as $page => $url)
                                                @if ($page == $paginator->currentPage())
                                                    <li class="product_active"><a
                                                            href="javascript:void(0)">{{ $page }}</a></li>
                                                @else
                                                    <li><a href="{{ $url }}"
                                                            class="pagination-link">{{ $page }}</a></li>
                                                @endif
                                            @endforeach
                                        @endif
                                    @endforeach

                                    @if ($paginator->hasMorePages())
                                        <li>
                                            <a href="{{ $paginator->nextPageUrl() }}" class="pagination-link">
                                                <i class="fa fa-long-arrow-right"></i>
                                            </a>
                                        </li>
                                    @else
                                        <li class="disable">
                                            <span>
                                                <i class="fa fa-long-arrow-right"></i>
                                            </span>
                                        </li>
                                    @endif
                                </ul>
                            @endif --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
