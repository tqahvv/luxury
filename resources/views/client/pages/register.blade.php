@extends('layouts.client')

@section('title', 'Đăng ký tài khoản')
@section('breadcrumb', 'Đăng ký tài khoản')

@section('content')
    <div class="u-s-p-b-60">
        <div class="section__intro u-s-m-b-60">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section__text-wrap">
                            <h1 class="section__heading u-c-secondary">CREATE AN ACCOUNT</h1>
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
                                <h1 class="gl-h1">THÔNG TIN NGƯỜI DÙNG</h1>
                                <form class="l-f-o__form" action="{{ route('post-register') }}" method="POST"
                                    id="register-form">
                                    @csrf
                                    <div class="u-s-m-b-30">
                                        <label class="gl-label" for="reg-fname">Họ và tên *</label>
                                        <input class="input-text input-text--primary-style" type="text" id="reg-fname"
                                            name="name" placeholder="Họ và tên">
                                    </div>
                                    @error('name')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror

                                    <div class="u-s-m-b-30">
                                        <label class="gl-label" for="reg-email">Email *</label>
                                        <input class="input-text input-text--primary-style" type="email" id="reg-email"
                                            name="email" placeholder="Email">
                                    </div>
                                    @error('email')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror

                                    <div class="u-s-m-b-30">
                                        <label class="gl-label" for="reg-password">Mật khẩu *</label>
                                        <input class="input-text input-text--primary-style" type="text" id="reg-password"
                                            name="password" placeholder="Mật khẩu">
                                    </div>
                                    @error('password')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                    <div class="u-s-m-b-30">
                                        <label class="gl-label" for="reg-password">Nhập lại mật khẩu *</label>
                                        <input class="input-text input-text--primary-style" type="text"
                                            id="reg-confirmPassword" name="confirmPassword" placeholder="Nhập lại mật khẩu">
                                    </div>
                                    @error('confirmPassword')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror

                                    <div class="u-s-m-b-15" style="text-align: center;">
                                        <button class="btn btn--e-transparent-brand-b-2" id="button-submit"
                                            type="submit">Tạo tài khoản
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
