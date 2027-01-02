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

    public function history(User $user)
    {
        return view('admin.wallet-history', [
            'user' => $user,
            'transactions' => \App\Models\WalletTransaction::where('user_id', $user->id)->latest('id')->paginate(15),
        ]);
    }

    public function charge(Request $request, User $user)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:10000000'],
            'token'  => ['required', 'uuid'],
        ]);

        // كل فورم بينفّذ شحن مرة وحدة، حتى لو انبعت مرتين
        if (! \Illuminate\Support\Facades\Cache::add('topup:' . $data['token'], true, now()->addDay())) {
            return back()->withErrors(['amount' => 'تم تنفيذ هذا الشحن من قبل.']);
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($user, $data) {
            $user->increment('wallet', $data['amount']);
            \App\Models\WalletTransaction::record($user->id, 'topup', $data['amount'], null, auth()->id());
        });

        return back()->with('success', 'تم شحن المحفظة.');
    }
}
