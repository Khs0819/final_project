<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Type;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Http;

class FrontController extends Controller
{
    function index()
    {
        $types = Type::latest()->get();
        $products = Product::latest()->get();
        $blogs = Blog::latest()->take(3)->get();
        return view('front.index', compact('types', 'products', 'blogs'));
    }
    function type(Type $type)
    {
        return view('front.type', compact('type'));
    }

    public function product($id)
    {
        $product = \App\Models\Product::with('type')->findOrFail($id);
        $related = Product::where('type_id', $product->type_id)
            ->where('id', '!=', $product->id)
            ->get();
        return view('front.products.product-details', compact('product', 'related'));
    }

    function blogs()
    {
        $blogs = Blog::latest()->paginate(10);
        return view('front.blogs', compact('blogs'));
    }

    function products()
    {
        $types = Type::all();
        $query = Product::with('type', 'reviews')->latest();
        if (request('type')) {
            $query->where('type_id', request('type'));
        }
        $products = $query->paginate(12);
        return view('front.products-all', compact('products', 'types'));
    }
    function blog(Blog $blog)
    {
        $blogs = Blog::latest()->take(5)->get();
        return view('front.blog', compact('blog', 'blogs'));
    }
    function search(Request $request)
    {
        $q = trim($request->q ?? '');
        $local = App::getLocale();

        $products = Product::with('type', 'reviews')
            ->where(function ($query) use ($q, $local) {
                $query->where("name->$local", 'like', '%' . $q . '%')
                      ->orWhere("description->$local", 'like', '%' . $q . '%');
            })
            ->get();

        return view('front.search', compact('products', 'q'));
    }

    function category($id)
    {
        return view('front.category');
    }
    public function cart()
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return redirect()->route('dashboard');
        }
        return view('front.cart');
    }

    public function favorites()
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return redirect()->route('dashboard');
        }
        return view('front.favorites');
    }
}
