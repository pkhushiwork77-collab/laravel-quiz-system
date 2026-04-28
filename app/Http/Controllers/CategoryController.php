<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CategoryController extends Controller
{
    public function addCategory(Request $request){
        $params = $request->all();
        $admin = Session::get('admin');

        Category::create([
            'name' => $params['category'],
            'creator' => $admin->name
        ]);

        Session::flash('category', 'Category added successfully');

        return redirect('admin-categories');
    }
}
