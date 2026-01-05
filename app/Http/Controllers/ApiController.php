<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Resources\ProductResource;

class ApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    return [
        'products' => ProductResource::collection(
            Product::with('category')->get()
        )
    ];
}


    /**
     * Store a newly created resource in storage.
     */
 public function store(Request $request)
{

    $validated = \Validator::make($request->all(), [
        'name'            => 'required|string|max:255',
        'description'     => 'nullable|string',
        'production_date' => 'required|date',
        'type'            => 'required|string|max:100',
        'category_id'     => 'required|integer',
        'price'           => 'required|numeric',
        'picture'         => '',
    ]);


    $file = $request->file('picture');

    $fileInfo = [
        'original_name' => $file->getClientOriginalName(),
        'extension'     => $file->getClientOriginalExtension(),
        'mime_type'     => $file->getMimeType(),
        'size'          => $file->getSize(),
        'is_valid'      => $file->isValid(),
    ];

    $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
    echo $fileName;
    $path = $file->move(public_path('images'), $fileName);

    $data = $validated->validated();
    $data['picture'] = $fileName;

    $product = Product::create($data);

    return response()->json([
        'success' => true,
        // 'file'    => $fileInfo
    ], 201);
}

    /**
     * Display the specified resource.
     */
    // public function show(string $id)
    // {


    // $product = Product::find($id);
    // return ['product' => ProductResource::make($product)];


    // }

public function show(string $id)
{
    $product = Product::with('category')->find($id);

    if (!$product) {
        return response()->json(['error' => 'Product not found'], 404);
    }

    return [
        'product' => new ProductResource($product)
    ];
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        $validated = \Validator::make($request->all(), [
            'name'            => 'sometimes|string|max:255',
            'description'     => 'nullable|string',
            'production_date' => 'sometimes|date',
            'type'            => 'sometimes|string|max:100',
            'category_id'     => 'sometimes|integer',
            'price'           => 'sometimes|numeric',
            'picture'         => 'nullable',
        ]);

        $data = $validated->validated();

        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $fileName);
            $data['picture'] = $fileName;
        }

        $product->update($data);

        return response()->json([
            'success' => true,
            'data' => $product
        ], 200);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)


{
$product = Product::find($id);
$product->delete();
return response()->json(null);
}



    }

