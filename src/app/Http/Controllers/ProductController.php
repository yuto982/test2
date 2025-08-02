<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\Season;

class ProductController extends Controller
{
    public function index(){
        $products = Product::all();
        $products = Product::with('season')->paginate(6);
        $seasons = Season::all();
        return view('list', compact('products', 'seasons'));
    }

    public function create(){
        return view('register');
    }

    public function show($productId){
        $product = Product::findOrFail($productId);
        return view('detail', compact('product'));
    }

    public function update(ProductRequest $request){
        $product = $request->all();
            unset($product['_token']);
            Product::find($request->id)->update($product);
            return redirect('/products');
    }

    public function store(ProductRequest $request){
        $image = $request->file('image');
        $path = Storage::disk('public')->putFile('images', $image);
        $filename = basename($path);

        return back()->with('saved_image', $filename);
    }

public function search(Request $request){
        if ($request->has('reset')) {
            return redirect('/products')->withInput();
        }
        $query = Product::query();

        $query = $this->getSearchQuery($request, $query);

        $products = $query->paginate(6);
        $seasons = Season::all();
        return view('products', compact('products', 'seasons'));
    }

private function getSearchQuery($request, $query)
    {
        if(!empty($request->keyword)) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->keyword . '%');
            });
        }
        return $query;
    }

public function destroy($productId){
        Product::find($productId->id)->delete();
        return redirect('/list');
    }
}