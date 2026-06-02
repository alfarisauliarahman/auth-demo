<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;


class AdminController extends Controller
{
    /**
     * Tampilkan daftar semua user (hanya untuk admin).
     */
    public function index(): View
    {
        $users = User::orderBy('created_at', 'desc')->get();

        return view('admin.index', compact('users'));
    }
}
