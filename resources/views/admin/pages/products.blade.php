@extends('layouts.admin')

@section('title', 'Sản phẩm')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 p-0">
                <div class="main-header">
                    <h4>Danh sách sản phẩm</h4>
                    <ol class="breadcrumb breadcrumb-title breadcrumb-arrow">
                        <li class="breadcrumb-item">
                            <a href="index.html">
                                <i class="icofont icofont-home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item"><a href="#">Sản phẩm</a>
                        </li>
                        <li class="breadcrumb-item"><a href="basic-table.html">Danh sách sản phẩm</a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-header-text">Danh sách sản phẩm</h5>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-sm-12 table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Ảnh sản phẩm</th>
                                            <th>Tên sản phẩm</th>
                                            <th>Slug</th>
                                            <th>Tên danh mục</th>
                                            <th>Mô tả sản phẩm</th>
                                            <th>Giá tiền</th>
                                            <th>Trạng thái</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($products as $product)
                                            <tr>
                                                <td>1</td>
                                                <td>
                                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                                        style="width: 100px; height: 100px;">
                                                </td>
                                                <td>{{ $product->name }}</td>
                                                <td>{{ $product->slug }}</td>
                                                <td>{{ $product->category->name }}</td>
                                                <td>{{ $product->description }}</td>
                                                <td>{{ number_format($product->price, 0, '.', ',') }}VND</td>
                                                <td>{{ $product->status == 'in_stock' ? 'Còn hàng' : 'Hết hàng' }}</td>
                                                <td> <a class="btn btn-app btn-update-product"
                                                        href="{{ route('admin.products.edit', $product->id) }}">
                                                        <i class="fa fa-edit"></i>Chỉnh sửa
                                                    </a></td>
                                                <td>
                                                    <form action="{{ route('admin.products.delete', $product->id) }}"
                                                        method="POST" style="display:inline-block;"
                                                        onsubmit="return confirm('Bạn có chắc muốn xóa không?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">Xóa</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
