@extends('layouts.client')

@section('title', 'Đăng nhập')
@section('breadcrumb', 'Đăng nhập')
@section('content')
    <div class="app-content">
        <div class="u-s-p-b-60">
            <div class="section__intro u-s-m-b-60">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section__text-wrap">
                                <h1 class="section__heading u-c-secondary">ALREADY REGISTERED?</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section__content">
                <div class="container">
                    <div class="row row--center">
                        <div class="col-lg-6 col-md-8 u-s-m-b-30">
                            <div class="l-f-o">
                                <div class="l-f-o__pad-box">
                                    <h1 class="gl-h1">BẠN LÀ NGƯỜI DÙNG MỚI</h1>

                                    <span class="gl-text u-s-m-b-30">Bằng cách tạo tài khoản với cửa hàng của chúng tôi, bạn
                                        sẽ có thể dể thực hiện quy trình thanh toán nhanh hơn, lưu trữ địa chỉ giao hàng,
                                        xem và theo dõi đơn đặt hàng của bạn trong tài khoản của bạn và hơn thế nữa..</span>
                                    <div class="u-s-m-b-15">

                                        <a class="l-f-o__create-link btn--e-transparent-brand-b-2"
                                            href="{{ route('register') }}">TẠO TÀI KHOẢN</a>
                                    </div>
                                    <h1 class="gl-h1">ĐĂNG NHẬP</h1>

                                    <span class="gl-text u-s-m-b-30">Bạn đã có tài khoản với chúng tôi, vui lòng đăng
                                        nhập.</span>
                                    <form class="l-f-o__form" id="login-form" method="POST" action="#">
                                        @csrf
                                        <div class="u-s-m-b-30">

                                            <label class="gl-label" for="login-email">Email *</label>

                                            <input class="input-text input-text--primary-style" type="text"
                                                id="login-email" name="email" placeholder="Email" required>
                                        </div>
                                        @error('email')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="u-s-m-b-30">

                                            <label class="gl-label" for="login-password">Mật khẩu *</label>

                                            <input class="input-text input-text--primary-style" type="text"
                                                id="login-password" name="password" placeholder="Mật khẩu" required>
                                        </div>
                                        @error('password')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="gl-inline">
                                            <div class="u-s-m-b-30">

                                                <button class="btn btn--e-transparent-brand-b-2" type="submit">Đăng
                                                    nhập</button>
                                            </div>
                                            <div class="u-s-m-b-30">

                                                <a class="gl-link" href="lost-password.html">Quên mật khẩu?</a>
                                            </div>
                                        </div>
                                        <div class="u-s-m-b-30">

                                            <div class="check-box">

                                                <input type="checkbox" id="remember-me">
                                                <div class="check-box__state check-box__state--primary">

                                                    <label class="check-box__label" for="remember-me">Nhớ tài khoản</label>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
