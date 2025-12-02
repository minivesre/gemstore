<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Misal di AdminController
public function index()
{
    $users = User::where('role', 'user')
                 ->orderBy('created_at', 'desc')
                 ->paginate(10);

    $total = User::where('role', 'user')->count();

    return view('admin.users.index', compact('users', 'total'));
}

}

