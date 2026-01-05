<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $admins = User::where('is_admin', false)->get();
        $revisors = User::where('is_revisor', false)->get();
        $writers = User::where('is_writer', false)->get();

        return view('admin.dashboard', compact('admins', 'revisors', 'writers'));
    }

    public function setAdmin(User $user)
    {
        $user->update(['is_admin' => true]);
        return redirect()->back();
    }

    public function setRevisor(User $user)
    {
        $user->update(['is_revisor' => true]);
        return redirect()->back();
    }

    public function setWriter(User $user)
    {
        $user->update(['is_writer' => true]);
        return redirect()->back();
    }
}
