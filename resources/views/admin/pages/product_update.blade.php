@extends('layouts.admin')

@section('title', 'Chỉnh sửa sản phẩm')
@section('content')
    <div class="container-fluid">
        <div>
            <div class="row">
                <div class="col-sm-12 p-0">
                    <div class="main-header">
                        <h4>Chỉnh sửa sản phẩm</h4>
                        <ol class="breadcrumb breadcrumb-title breadcrumb-arrow">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i
                                        class="icofont icofont-home"></i></a>
                            </li>
                            <li class="breadcrumb-item"><a href="#">Sản phẩm</a>
                            </li>
                            <li class="breadcrumb-item"><a href="form-elements-bootstrap.html">Chỉnh sửa sản phẩm</a>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-header-text">Chỉnh sửa sản phẩm</h5>
                        </div>

                        <div class="card-block">
                            <form method="POST" action="{{ route('admin.products.update', $product->id) }}"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label for="product-name" class="form-control-label">Tên sản phẩm</label>
                                    <input type="text" class="form-control" id="product-name" name="name"
                                        placeholder="Nhập tên sản phẩm" required value="{{ $product->name }}">
                                </div>

                                <div class="form-group">
                                    <label for="category-description" class="form-control-label">Danh mục</label>
                                    <select name="category_id" id="product-category" required class="form-control">
                                        <option value="">Chọn danh mục</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="product-description" class="form-control-label">Mô tả sản phẩm</label>
                                    <input type="text" class="form-control" id="product-description" name="description"
                                        placeholder="Nhập mô tả sản phẩm" required value="{{ $product->description }}">
                                </div>

                                <div class="form-group">
                                    <label for="product-price" class="form-control-label">Giá tiền</label>
                                    <input type="text" class="form-control" id="product-price" name="price"
                                        placeholder="Nhập giá tiền" required value="{{ $product->price }}">
                                </div>

                                <div class="form-group">
                                    <label for="product-stock" class="form-control-label">Số lượng</label>
                                    <input type="text" class="form-control" id="product-stock" name="stock"
                                        placeholder="Nhập số lượng" required value="{{ $product->stock }}">
                                </div>

                                <div class="form-group">
                                    <label for="product-images" class="form-control-label">Hình ảnh</label>
                                    <label class="custom-file-upload" for="product-images-{{ $product->id }}">Chọn
                                        ảnh</label>
                                    <input type="file" id="product-images-{{ $product->id }}" class="product-images"
                                        name="images[]" data-id="{{ $product->id }}" accept="image/*"
                                        style="display: none" multiple>
                                    <div id="image-preview-container-{{ $product->id }}"
                                        class="image-preview-container image-preview-listproduct"
                                        data-id="{{ $product->id }}">
                                        @foreach ($product->images as $image)
                                            <img src="{{ asset('storage/' . $image->image) }}" alt="anh"
                                                id="image-preview" style="width: 100px; height: auto; margin-top:10px;">
                                        @endforeach
                                    </div>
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
