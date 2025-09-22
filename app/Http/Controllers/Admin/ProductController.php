<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'images')->get();
        return view('admin.pages.products', compact('products'));
    }

    public function showProductForm()
    {
        $categories = Category::get();
        return view('admin.pages.product_add', compact('categories'));
    }

    public function addProduct(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'nullable|string',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric',
            'image.*' => 'image'
        ]);

        $slug = Str::slug($request->name) . '-' . time();

        $product = Product::create([
            'name' => $request->name,
            'slug' => $slug,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
                $path = 'uploads/products/' . $imageName;
                $resizeImage = Image::make($image)->resize(600, 600)->encode();
                Storage::disk('public')->put($path, $resizeImage);

                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path
                ]);
            }
        }
        return redirect()->route('admin.products.add')->with('success', 'Thêm sản phẩm thành công');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.pages.product_update', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'category_id' => 'required|exists:categories,id',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'images' => 'nullable|array',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $product = Product::findOrFail($id);

            $product->update([
                'name' => $request->name,
                'category_id' => $request->category_id,
                'description' => $request->description,
                'price' => $request->price,
                'stock' => $request->stock,
            ]);

            if ($request->hasFile('images')) {
                foreach ($product->images as $image) {
                    if (Storage::exists('public/' . $image->image)) {
                        Storage::delete('public/' . $image->image);
                    }

                    $image->delete();
                }


                foreach ($request->file('images') as $imageFile) {
                    $path = $imageFile->store('images/products', 'public');

                    $product->images()->create([
                        'product_id' => $product->id,
                        'image' => $path,
                    ]);
                }
            }

            return redirect()->route('admin.products')->with('success', 'Cập nhật thành công.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Có lỗi xảy ra.');
        }
    }

    public function delete($id)
    {
        try {
            $product = Product::with('images')->findOrFail($id);

            foreach ($product->images as $image) {
                if (Storage::disk('public')->exists($image->image)) {
                    Storage::disk('public')->delete($image->image);
                }
                $image->delete();
            }

            $product->delete();

            return redirect()->route('admin.products')->with('success', 'Sản phẩm đã được xóa thành công.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

            return redirect()->back()->with('error', 'Không tìm thấy sản phẩm này.');
        } catch (\Throwable $th) {

            return redirect()->back()->with('error', 'Đã xảy ra lỗi khi xóa sản phẩm.');
        }
    }
}
