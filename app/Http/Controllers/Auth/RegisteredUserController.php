<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'phone'    => ['nullable', 'string', 'regex:/^(01[3-9]\d{8}|\+8801[3-9]\d{8})$/', 'unique:' . User::class . ',phone'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'phone.regex' => 'Please enter a valid phone number (e.g. 01712345678).',
            'phone.unique' => 'An account with this phone number already exists.',
        ]);

        // Generate a 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user = User::create([
            'name'            => $request->name,
            'email'           => $request->email,
            'phone'           => $this->normalizePhone($request->phone),
            'password'        => Hash::make($request->password),
            'otp'             => $otp,
            'otp_expires_at'  => now()->addMinutes(10),
            'is_otp_verified' => false,
        ]);

        // Send OTP email
        try {
            Mail::send('emails.otp', ['otp' => $otp, 'name' => $user->name], function ($m) use ($user) {
                $m->to($user->email, $user->name)
                  ->subject('Shazam Fit – Your Verification Code');
            });
        } catch (\Exception $e) {
            // If mail fails, still proceed (development fallback)
        }

        // Store user id in session for OTP step
        session(['otp_user_id' => $user->id]);

        return redirect()->route('otp.verify')->with('info', 'A 6-digit OTP has been sent to ' . $user->email);
    }

    /**
     * Show OTP verification form.
     */
    public function showOtp(): View
    {
        abort_unless(session()->has('otp_user_id'), 403);
        return view('auth.otp');
    }

    /**
     * Verify OTP.
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $userId = session('otp_user_id');
        $user   = User::findOrFail($userId);

        if ($user->otp !== $request->otp) {
            return back()->withErrors(['otp' => 'Invalid OTP code. Please try again.']);
        }

        if (now()->gt($user->otp_expires_at)) {
            return back()->withErrors(['otp' => 'OTP has expired. Please register again.']);
        }

        $user->update([
            'is_otp_verified' => true,
            'otp'             => null,
            'otp_expires_at'  => null,
            'email_verified_at' => now(),
        ]);

        session()->forget('otp_user_id');

        event(new Registered($user));
        Auth::login($user);

        return redirect(RouteServiceProvider::HOME)->with('success', 'Account verified! Welcome to Shazam Fit!');
    }

    /**
     * Resend OTP.
     */
    public function resendOtp(Request $request): RedirectResponse
    {
        $userId = session('otp_user_id');
        abort_unless($userId, 403);

        $user = User::findOrFail($userId);
        $otp  = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->update([
            'otp'            => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        try {
            Mail::send('emails.otp', ['otp' => $otp, 'name' => $user->name], function ($m) use ($user) {
                $m->to($user->email, $user->name)
                  ->subject('Shazam Fit – Your New Verification Code');
            });
        } catch (\Exception $e) {
            //
        }

        return back()->with('info', 'A new OTP has been sent to ' . $user->email);
    }

    /**
     * Convert a local BD number (01xxxxxxxxx) to E.164 (+8801xxxxxxxxx).
     * Leaves already-E.164 numbers untouched. Returns null if input is null/empty.
     */
    protected function normalizePhone(?string $phone): ?string
    {
        if (!$phone) {
            return null;
        }
        $phone = trim($phone);
        if (preg_match('/^01[3-9]\d{8}$/', $phone)) {
            return '+88' . $phone;
        }
        return $phone;
    }
}
