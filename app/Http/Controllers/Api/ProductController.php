<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $data = Product::with(['category', 'images', 'primaryImage'])->orderByDesc('id')->paginate(10);
        return response()->json(['records' => ProductResource::collection($data)->resource]);
    }

    public function categories()
    {
        return response()->json(['records' => Category::all()]);
    }

    public function show(Product $product)
    {
        return response()->json(['record' => new ProductResource($product)]);
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $product = Product::create(Arr::except($data, ['images']));
        DB::transaction(function () use ($data, $product) {
            foreach ($data['images'] as $image) {
                $product->addImage($image['file'], 'products', $image['primary']);
            }
        });

        return response()->json([
            'message' => 'Creation process is done successfully!',
            'record' => $product,
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
         $data = $request->validated();
        $data['user_id'] = Auth::id();
        $product = Product::create(Arr::except($data, ['images']));
        DB::transaction(function () use ($data, $product) {
            foreach ($data['images'] as $image) {
                $product->addImage($image['file'], 'products', $image['primary']);
            }
        });

        return response()->json([
            'message' => 'Creation process is done successfully!',
            'record' => $product,
        ]);

    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['message' => 'Deleting process is done successfully!']);
    }
}
