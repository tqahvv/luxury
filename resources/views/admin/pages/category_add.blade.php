@extends('layouts.admin')

@section('title', 'Thêm mới danh mục')
@section('content')
    <div class="container-fluid">
        <div>
            <div class="row">
                <div class="col-sm-12 p-0">
                    <div class="main-header">
                        <h4>Thêm mới danh mục</h4>
                        <ol class="breadcrumb breadcrumb-title breadcrumb-arrow">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i
                                        class="icofont icofont-home"></i></a>
                            </li>
                            <li class="breadcrumb-item"><a href="#">Danh mục</a>
                            </li>
                            <li class="breadcrumb-item"><a href="form-elements-bootstrap.html">Thêm mới danh mục</a>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-header-text">Thêm mới danh mục</h5>
                        </div>

                        <div class="card-block">
                            <form method="POST" action="{{ route('admin.categories.add') }}" id="category-form">
                                @csrf
                                <div class="form-group">
                                    <label for="category-name" class="form-control-label">Tên danh mục</label>
                                    <input type="text" class="form-control" id="category-name" name="name"
                                        placeholder="Nhập tên danh mục" required>
                                </div>
                                <div class="form-group">
                                    <label for="category-description" class="form-control-label">Mô tả</label>
                                    <input type="text" class="form-control" name="description" id="category-description"
                                        placeholder="Nhập phần mô tả" required>
                                </div>
                                <button class="btn btn-primary btn_reset" type="reset">Reset</button>
                                <button type="submit" class="btn btn-success waves-effect waves-light m-r-30">Thêm</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
