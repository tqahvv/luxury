@extends('layouts.admin')

@section('title', 'Thêm mới sản phẩm')
@section('content')
    <div class="container-fluid">
        <div>
            <div class="row">
                <div class="col-sm-12 p-0">
                    <div class="main-header">
                        <h4>Thêm mới sản phẩm</h4>
                        <ol class="breadcrumb breadcrumb-title breadcrumb-arrow">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i
                                        class="icofont icofont-home"></i></a>
                            </li>
                            <li class="breadcrumb-item"><a href="#">Sản phẩm</a>
                            </li>
                            <li class="breadcrumb-item"><a href="form-elements-bootstrap.html">Thêm mới sản phẩm</a>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-header-text">Thêm mới sản phẩm</h5>
                        </div>

                        <div class="card-block">
                            <form method="POST" action="{{ route('admin.products.add') }}" id="product-form"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="product-name" class="form-control-label">Tên sản phẩm</label>
                                    <input type="text" class="form-control" id="product-name" name="name"
                                        placeholder="Nhập tên sản phẩm" required>
                                </div>

                                <div class="form-group">
                                    <label for="category-description" class="form-control-label">Danh mục</label>
                                    <select name="category_id" id="product-category" required class="form-control">
                                        <option value="">Chọn danh mục</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="product-description" class="form-control-label">Mô tả sản phẩm</label>
                                    <input type="text" class="form-control" id="product-description" name="description"
                                        placeholder="Nhập mô tả sản phẩm" required>
                                </div>

                                <div class="form-group">
                                    <label for="product-price" class="form-control-label">Giá tiền</label>
                                    <input type="text" class="form-control" id="product-price" name="price"
                                        placeholder="Nhập giá tiền" required>
                                </div>

                                <div class="form-group">
                                    <label for="product-stock" class="form-control-label">Số lượng</label>
                                    <input type="text" class="form-control" id="product-stock" name="stock"
                                        placeholder="Nhập số lượng" required>
                                </div>

                                <div class="form-group">
                                    <label for="product-images" class="form-control-label">Hình ảnh</label>
                                    <label class="custom-file-upload" for="product-images">Chọn ảnh</label>
                                    <input type="file" id="product-images" name="images[]" accept="image/*"
                                        style="display: none" multiple required>
                                    <div id="image-preview-container"></div>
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
