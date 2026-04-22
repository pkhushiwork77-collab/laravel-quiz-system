<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    public function login(Request $request){
        $validate = $request->validate([
            'name' => 'required',
            'password' => 'required'
        ]);

        $admin = Admin::where(
            [
                ['name', "=", $request->name],
                ['password', "=", $request->password]
            ]
        )->first();

        if(!$admin){
            $validation = $request->validate([
                'user' => "required"
            ], [
                'user.required' => "Incorrect username or password"
            ]);
        }
        Session::put('admin', $admin);
        return redirect('dashboard');
    }

    public function dashboard(){
        $admin = Session::get('admin');
        if(!$admin){
            return redirect('admin-login');
        }
        return view('admin', ['name' => $admin->name]);
    }

    public function categories() {
        $admin = Session::get('admin');
        if(!$admin){
            return redirect('admin-login');
        }
        return view('categories', ['name' => $admin->name]);
    }

    public function logout() {
        Session::forget('admin');
        return redirect('admin-login');
    }
}
