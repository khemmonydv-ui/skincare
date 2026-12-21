<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductApiController extends Controller
{
    public function store(Request $request)
    {
        // Validate form data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|url|max:255',
            'is_featured' => 'required|boolean',
        ]);

        // Return validation errors
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please check your product information.',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Save product into PostgreSQL
        $product = Product::create($validator->validated());

        // Return success response
        return response()->json([
            'success' => true,
            'message' => 'New product created successfully!',
            'data' => $product,
        ], 200);
    }
}