<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $bookings = $user->bookings()
            ->with(['items.item', 'cancellation'])
            ->latest()
            ->get();

        // Reservasi yang masih bisa diajukan pembatalan: confirmed & belum pernah diajukan.
        $cancellableBookings = $bookings->filter(
            fn ($booking) => $booking->status === 'confirmed' && $booking->cancellation === null
        )->values();

        return view('front.profile.index', compact('user', 'bookings', 'cancellableBookings'));
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'email', 'unique:users,email,'.$user->id],
            'phone'                 => ['required', 'string', 'max:20'],
            'password'              => ['nullable', 'string', 'min:8', 'confirmed', Password::defaults()],
        ]);

        $user->name  = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('profile.index')->with('success', 'Data profil berhasil diperbarui.');
    }
}
