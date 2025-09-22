@extends('layouts.admin')

@section('title', 'Quản lý người dùng')
@section('content')
    <div class="container-fluid">
        <!-- Main content starts -->
        <div>
            <div class="row">
                <div class="col-xl-12 p-0">
                    <div class="main-header">
                        <h4></h4>
                        <ol class="breadcrumb breadcrumb-title breadcrumb-arrow">
                            <li class="breadcrumb-item"><a href="index.html"><i class="icofont icofont-home"></i></a>
                            </li>
                            <li class="breadcrumb-item"><a href="#!"></a>
                            </li>
                            <li class="breadcrumb-item"><a href="panels-wells.html"></a>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="panels-wells">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text">Quản lý người dùng</h5>
                    {{-- <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the
                        industry's standard dummy text ever since the 1500s,</p> --}}
                </div>
                <div class="card-block">
                    <div class="row">
                        @foreach ($users as $user)
                            <div class="col-lg-4 col-md-4" style="border: 1px solid #333; margin: 8px 0 8px 0;padding: 0;">
                                <div class="col-sm-12" style="margin: 0;padding: 0;">
                                    <div class="panel panel-default">
                                        <div class="panel-heading bg-default txt-white">
                                            {{ $user->role->name }}
                                        </div>
                                        <div class="right col-sm-4" style="margin: 0;padding: 0;">
                                            <img src="{{ asset('assets/admin/images/avatar-1.png') }}" alt="">
                                        </div>

                                        <div class="left col-sm-7" style="margin: 15px 0 0 15px; padding: 0;">
                                            <h4>{{ $user->name }}</h4>
                                            <p><strong>Email: </strong> {{ $user->email }} </p>
                                            <ul class="list-unstyled">
                                                <li><i class="fa fa-building"></i> Địa chỉ: {{ $user->address }}</li>
                                                <li><i class="fa fa-phone"></i> Điện thoại: {{ $user->phone_number }}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="bottom text-center">
                                    <div class="left col-sm-12" style="margin: 20px 0">
                                        @if ($user->role->name == 'customer')
                                            <button type="button" class="btn btn-primary btn-sm"
                                                style="margin-right: 5px"><i class="fa fa-user"></i>Khách hàng
                                            </button>
                                        @endif
                                        @if ($user->role->name == 'staff')
                                            <button type="button" class="btn btn-primary btn-sm"
                                                style="margin-right: 5px"><i class="fa fa-user"></i>Nhân viên
                                            </button>
                                        @endif
                                        @if ($user->role->name == 'admin')
                                            <button type="button" class="btn btn-primary btn-sm"
                                                style="margin-right: 5px"><i class="fa fa-user"></i>Admin
                                            </button>
                                        @endif

                                        @if ($user->status == 'active')
                                            <button type="button" class="btn btn-primary btn-sm"
                                                style="margin-right: 5px"><i class="fa fa-user"></i>Hoạt động
                                            </button>
                                        @endif
                                        @if ($user->status == 'banned')
                                            <button type="button" class="btn btn-error btn-sm"><i
                                                    class="fa fa-check"></i>Bị chặn
                                            </button>
                                        @endif
                                        @if ($user->status == 'deleted')
                                            <button type="button" class="btn btn-warning btn-sm"><i
                                                    class="fa fa-check"></i>Ngừng hoạt động
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
