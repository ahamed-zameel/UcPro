<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use DB;
use Illuminate\Support\Facades\Hash;
use Validator;

class ProductController extends Controller
{
    public function jabindex()
    {
        return view('welcome');
    }

    public function home()
{
    $products = Product::paginate(5);
    return view('index', compact('products'));
}


public function productadd(Request $request)
{
    if ($request->isMethod('post')) {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Product::create($validatedData);

        return redirect()->route('product.add')->with('success', 'Product added successfully!');
    }

    return view('product-add');
}

public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('product-edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        $product = Product::findOrFail($id);
        $product->update($validatedData);

        return redirect()->route('index')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('index')->with('success', 'Product deleted successfully!');
    }




    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Registration successful. Please login.');
    }

    public function showLogin()
    {
        return view('login');
    }

    
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            
            $request->session()->put('user_id', $user->id); 
            $request->session()->put('user_name', $user->name);
            return redirect()->route('index');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect()->route('login');
    }
    
public function trash()
{
    $deletedProducts = Product::onlyTrashed()->paginate(5);
    return view('product-trash', compact('deletedProducts'));
}

public function restore($id)
{
    $product = Product::onlyTrashed()->findOrFail($id);
    $product->restore();
    return redirect()->route('product.trash')->with('success', 'Product restored successfully!');
}


public function forceDelete($id)
{
    $product = Product::onlyTrashed()->findOrFail($id);
    $product->forceDelete();
    return redirect()->route('product.trash')->with('success', 'Product permanently deleted!');
}
}
