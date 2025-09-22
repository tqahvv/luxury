@extends('layouts.admin')

@section('title', 'Chỉnh sửa danh mục')
@section('content')
    <div class="container-fluid">
        <div>
            <div class="row">
                <div class="col-sm-12 p-0">
                    <div class="main-header">
                        <h4>Chỉnh sửa danh mục</h4>
                        <ol class="breadcrumb breadcrumb-title breadcrumb-arrow">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i
                                        class="icofont icofont-home"></i></a>
                            </li>
                            <li class="breadcrumb-item"><a href="#">Danh mục</a>
                            </li>
                            <li class="breadcrumb-item"><a href="form-elements-bootstrap.html">Chỉnh sửa danh mục</a>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-header-text">Chỉnh sửa danh mục</h5>
                        </div>

                        <div class="card-block">
                            <form method="POST" action="{{ route('admin.categories.update', $category->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label for="category-name">Tên danh mục</label>
                                    <input type="text" class="form-control" id="category-name" name="name"
                                        value="{{ $category->name }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="category-description">Mô tả</label>
                                    <input type="text" class="form-control" name="description" id="category-description"
                                        value="{{ $category->description }}" required>
                                </div>

                                <button class="btn btn-primary" type="reset">Reset</button>
                                <button type="submit" class="btn btn-success">Cập nhật</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
