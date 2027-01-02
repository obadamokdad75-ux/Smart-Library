<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('order_id')->nullable()->constrained('orders');
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->string('type'); // opening, topup, payment, refund
            $table->decimal('amount', 12, 2);
            $table->decimal('balance_after', 12, 2);
            $table->timestamps();
            $table->unique(['order_id', 'type']);
        });

        foreach (DB::table('users')->where('wallet', '>', 0)->get() as $user) {
            DB::table('wallet_transactions')->insert([
                'user_id'       => $user->id,
                'type'          => 'opening',
                'amount'        => $user->wallet,
                'balance_after' => $user->wallet,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
