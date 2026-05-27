<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\CreateProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Product;
use App\Utilts\ImageManager;
use Illuminate\Support\Facades\DB;
use Throwable;

class ProductController extends AdminController
{
    use ImageManager;
    public function index()
    {
        $products = Product::query()->latest()->paginate(15);
        return view('admins.products.index', compact('products'));
    }

    public function create()
    {
        return view('admins.products.create');
    }


    public function show(Product $product)
    {
        $product = Product::query()->findOrFail($product->id);
        $images = $product->getMedia('images-product');

        return view('admins.products.show', compact('product', 'images'));
    }

    public function edit(Product $product)
    {
        $product = Product::query()->findOrFail($product->id);
        return view('admins.products.edit', compact('product'));
    }

    public function store(CreateProductRequest $request)
    {
        try {
            $data = $request->validated();
            DB::transaction(function () use ($request ,$data ) {
               $product = Product::query()->create($data);
                if ($request->has('images')) {
                    $this->uploadImages($request, 'images', $product, 'images-product', 'products');
                }
            });

            return $this->successRedirect('تم إضافة البيانات بنجاح', 'admin.products.index');
        } catch (Throwable $throwable) {
            report($throwable);

            return $this->errorBack('حدث خطأ أثناء تنفيذ العملية');
        }
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        try {
            $data = $request->validated();
            DB::transaction(function () use ($request, $product , $data) {
                $product->update($data);
                if ($request->has('images')) {
                    $this->updateImages($request, 'images', $product, 'images-product', 'products');
                }
            });

            return $this->successRedirect('تم تحديث البيانات بنجاح', 'admin.products.index');
        } catch (Throwable $throwable) {
            report($throwable);

            return $this->errorBack('حدث خطأ أثناء تنفيذ العملية');
        }
    }

    public function destroy(Product $product)
    {
        try {
            DB::transaction(function () use ($product) {
                $product->delete();
            });

            return $this->successRedirect('تم حذف البيانات بنجاح', 'admin.products.index');
        } catch (Throwable $throwable) {
            report($throwable);

            return $this->errorBack('حدث خطأ أثناء تنفيذ العملية');
        }
    }
}


