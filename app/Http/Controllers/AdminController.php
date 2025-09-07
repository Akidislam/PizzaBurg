<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        if ($username === 'admin' && $password === 'admin') {
            session(['is_admin' => true]);
            return redirect('/admin/dashboard');
        }
        return back()->withErrors(['Invalid credentials']);
    }

    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function createItem() {
        return view('admin.create_item');
    }

    public function listItems() {
        // এখানে item list দেখানোর কোড লিখুন
        return view('admin.list_items');
    }

    public function manageAdmins() {
        // এখানে admin management এর কোড লিখুন
        return view('admin.manage_admins');
    }
}