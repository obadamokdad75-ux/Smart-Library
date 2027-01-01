<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return response()->json(['profile' => $request->user()->profile]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:50'],
            'last_name'  => ['required', 'string', 'max:50'],
            'bio'        => ['nullable', 'string', 'max:500'],
            'birth_date' => ['required', 'date', 'before:today'],
        ]);
        $data['bio'] = $data['bio'] ?? '';

        $profile = $request->user()->profile()->updateOrCreate([], $data);

        return response()->json(['profile' => $profile]);
    }
}
