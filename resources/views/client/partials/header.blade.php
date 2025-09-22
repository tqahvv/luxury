<header class="header--style-1">
    <nav class="primary-nav primary-nav-wrapper--border">
        <div class="container">
            <div class="primary-nav">
                <a class="main-logo" href="#">
                    <img src="{{ asset('assets/client/images/logo/logo-1.png') }}" alt=""></a>
                <form class="main-form">

                    <label for="main-search"></label>

                    <input class="input-text input-text--border-radius input-text--style-1" type="text"
                        id="main-search" placeholder="Search">

                    <button class="btn btn--icon fas fa-search main-search-button" type="submit"></button>
                </form>
                <div class="menu-init" id="navigation">

                    <button class="btn btn--icon toggle-button toggle-button--secondary fas fa-cogs"
                        type="button"></button>
                    <div class="ah-lg-mode">

                        <span class="ah-close">✕ Close</span>
                        <ul class="ah-list ah-list--design1 ah-list--link-color-secondary">
                            <li class="has-dropdown" data-tooltip="tooltip" data-placement="left" title="#">
                                {{-- {{ Auth::user()->name }} --}}

                                <a><i class="far fa-user-circle"></i></a>
                                <span class="js-menu-toggle"></span>
                                <ul style="width:120px">
                                    @auth
                                        <li>
                                            <a href="#"><i class="fas fa-user-circle u-s-m-r-6"></i>
                                                <span>Tài khoản</span></a>
                                        </li>
                                        <li>
                                            <a href="{{ route('logout') }}"><i class="fas fa-lock-open u-s-m-r-6"></i>
                                                <span>Đăng xuất</span></a>
                                        </li>
                                    @else
                                        <li>
                                            <a href="{{ route('register') }}"><i class="fas fa-user-plus u-s-m-r-6"></i>
                                                <span>Đăng ký</span></a>
                                        </li>
                                        <li>
                                            <a href="{{ route('login') }}"><i class="fas fa-lock u-s-m-r-6"></i>
                                                <span>Đăng nhập</span></a>
                                        </li>
                                    @endauth
                                </ul>
                            </li>
                            <li class="has-dropdown" data-tooltip="tooltip" data-placement="left" title="Settings">

                                <a><i class="fas fa-user-cog"></i></a>

                                <span class="js-menu-toggle"></span>
                                <ul style="width:120px">
                                    <li class="has-dropdown has-dropdown--ul-right-100">

                                        <a>Language<i class="fas fa-angle-down u-s-m-l-6"></i></a>
                                        <span class="js-menu-toggle"></span>
                                        <ul style="width:120px">
                                            <li>

                                                <a class="u-c-brand">ENGLISH</a>
                                            </li>
                                            <li>

                                                <a>ARABIC</a>
                                            </li>
                                            <li>

                                                <a>FRANCAIS</a>
                                            </li>
                                            <li>

                                                <a>ESPANOL</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="has-dropdown has-dropdown--ul-right-100">

                                        <a>Currency<i class="fas fa-angle-down u-s-m-l-6"></i></a>
                                        <span class="js-menu-toggle"></span>
                                        <ul style="width:225px">
                                            <li>

                                                <a class="u-c-brand">$ - US DOLLAR</a>
                                            </li>
                                            <li>

                                                <a>£ - BRITISH POUND STERLING</a>
                                            </li>
                                            <li>

                                                <a>€ - EURO</a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                            <li data-tooltip="tooltip" data-placement="left" title="Contact">

                                <a href="tel:+0900901904"><i class="fas fa-phone-volume"></i></a>
                            </li>
                            <li data-tooltip="tooltip" data-placement="left" title="Mail">

                                <a href="mailto:contact@domain.com"><i class="far fa-envelope"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <nav class="secondary-nav-wrapper">
        <div class="container">
            <div class="secondary-nav">

                <div class="menu-init" id="navigation1">
                    <button class="btn btn--icon toggle-mega-text toggle-button" type="button">M</button>
                </div>

                <div class="menu-init" id="navigation2">
                    <button class="btn btn--icon toggle-button toggle-button--secondary fas fa-cog"
                        type="button"></button>
                    <div class="ah-lg-mode">

                        <span class="ah-close">✕ Close</span>
                        <ul class="ah-list ah-list--design2 ah-list--link-color-secondary">
                            <li>
                                <a href="/">Trang chủ</a>
                            </li>
                            <li>
                                <a href="{{ route('product') }}">Cửa hàng</a>
                            </li>
                            <li>

                                <a href="cart.html">Cart</a>
                            </li>

                            <li>

                                <a href="faq.html">FAQ</a>
                            </li>
                            <li>

                                <a href="about.html">About us</a>
                            </li>
                            <li>

                                <a href="contact.html">Contact</a>
                            </li>
                            <li>

                                <a href="404.html">404</a>
                            </li>
                        </ul>
                        </li>
                        </ul>
                    </div>
                </div>

                <div class="menu-init" id="navigation3">
                    <button
                        class="btn btn--icon toggle-button toggle-button--secondary fas fa-shopping-bag toggle-button-shop"
                        type="button"></button>
                    <span class="total-item-round">2</span>
                    <div class="ah-lg-mode">
                        <span class="ah-close">✕ Close</span>
                        <ul class="ah-list ah-list--design1 ah-list--link-color-secondary">
                            <li>
                                <a href="index.html"><i class="fas fa-home u-c-brand"></i></a>
                            </li>
                            <li>
                                <a href="wishlist.html"><i class="far fa-heart"></i></a>
                            </li>
                            <li class="has-dropdown">
                                <a class="mini-cart-shop-link"><i class="fas fa-shopping-bag"></i>
                                    <span class="total-item-round">2</span>
                                </a>
                                <span class="js-menu-toggle"></span>
                                <div class="mini-cart">
                                    <div class="mini-product-container gl-scroll u-s-m-b-15">
                                        <div class="card-mini-product">
                                            <div class="mini-product">
                                                <div class="mini-product__image-wrapper">

                                                    <a class="mini-product__link" href="product-detail.html">

                                                        <img class="u-img-fluid"
                                                            src="{{ asset('assets/client/images/product/electronic/product3.jpg') }}"
                                                            alt=""></a>
                                                </div>
                                                <div class="mini-product__info-wrapper">

                                                    <span class="mini-product__category">

                                                        <a href="shop-side-version-2.html">Electronics</a></span>

                                                    <span class="mini-product__name">

                                                        <a href="product-detail.html">Yellow Wireless
                                                            Headphone</a></span>

                                                    <span class="mini-product__quantity">1 x</span>

                                                    <span class="mini-product__price">$8</span>
                                                </div>
                                            </div>

                                            <a class="mini-product__delete-link far fa-trash-alt"></a>
                                        </div>
                                    </div>

                                    <div class="mini-product-stat">
                                        <div class="mini-total">

                                            <span class="subtotal-text">SUBTOTAL</span>

                                            <span class="subtotal-value">$16</span>
                                        </div>
                                        <div class="mini-action">

                                            <a class="mini-link btn--e-brand-b-2" href="checkout.html">PROCEED TO
                                                CHECKOUT</a>

                                            <a class="mini-link btn--e-transparent-secondary-b-2"
                                                href="cart.html">VIEW CART</a>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
