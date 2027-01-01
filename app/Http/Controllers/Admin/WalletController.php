<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index()
    {
        return view('admin.wallets', [
            'users' => User::where('role', '!=', 'admin')->orderBy('name')->paginate(10),
        ]);
    }

    public function charge(Request $request, User $user)
    {
        $data = $request->validate(['amount' => ['required', 'numeric', 'min:1', 'max:10000000']]);

        $user->increment('wallet', $data['amount']);

        return back()->with('success', 'تم شحن المحفظة.');
    }
}
