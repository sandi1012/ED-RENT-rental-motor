<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'phone' => [
                'required',
                'string',
                'regex:/^(08|628|\+628)[0-9]{8,12}$/',
                'max:20',
            ],

            'ktp_number' => 'required|digits:16',
            'sim_number' => 'required|digits_between:12,16',
        ]);

        $request->user()->update($validated);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}