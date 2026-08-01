<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SmsOtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PhoneLoginController extends Controller
{
    protected SmsOtpService $sms;

    public function __construct(SmsOtpService $sms)
    {
        $this->sms = $sms;
    }

    /**
     * Show the "enter your phone number" form.
     */
    public function create(): View
    {
        return view('auth.login-phone');
    }

    /**
     * Look up the phone number, generate an OTP, and send it.
     */
    public function sendOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'phone' => ['required', 'string'],
        ]);

        $phone = $this->normalizePhone($request->phone);

        $user = User::where('phone', $phone)->first();

        if (!$user) {
            return back()->withErrors(['phone' => 'No account found with this phone number.'])->withInput();
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->update([
            'login_otp'             => $otp,
            'login_otp_expires_at'  => now()->addMinutes(10),
        ]);

        $result = $this->sms->send($phone, $otp);

        if (!$result['sent']) {
            return back()->withErrors(['phone' => $result['error'] ?? 'Failed to send SMS.'])->withInput();
        }

        session(['phone_login_user_id' => $user->id]);

        $info = 'A 6-digit code has been sent to your phone.';
        if ($result['sandbox'] && $result['otp_for_display']) {
            // Sandbox mode: no real SMS was sent, so show the code directly for testing.
            $info .= ' (SANDBOX MODE — no real SMS was sent, test code: ' . $result['otp_for_display'] . ')';
        }

        return redirect()->route('login.phone.verify')->with('info', $info);
    }

    /**
     * Show the "enter the OTP" form.
     */
    public function showVerify(): View
    {
        abort_unless(session()->has('phone_login_user_id'), 403);

        // In sandbox mode, re-show the currently valid code on refresh/back-nav
        // so testers never end up guessing a stale one.
        if (config('services.twilio.sandbox') && !session('info')) {
            $user = User::find(session('phone_login_user_id'));
            if ($user && $user->login_otp && now()->lt($user->login_otp_expires_at)) {
                session()->flash('info', 'SANDBOX MODE — current valid code: ' . $user->login_otp);
            }
        }

        return view('auth.login-phone-otp');
    }

    /**
     * Verify the OTP and log the user in.
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $userId = session('phone_login_user_id');
        $user   = User::findOrFail($userId);

        $enteredOtp = trim($request->otp);

        if (!$user->login_otp || trim($user->login_otp) !== $enteredOtp) {
            return back()->withErrors(['otp' => 'Incorrect code. Please try again.']);
        }

        if (now()->gt($user->login_otp_expires_at)) {
            return back()->withErrors(['otp' => 'This code has expired. Please request a new one.']);
        }

        $user->update([
            'login_otp'            => null,
            'login_otp_expires_at' => null,
        ]);

        session()->forget('phone_login_user_id');

        Auth::login($user, true);
        $request->session()->regenerate();

        if ($user->is_admin) {
            return redirect()->route('admin.dashboard')->with('success', 'Login successful!');
        }

        return redirect()->intended(\App\Providers\RouteServiceProvider::HOME)
            ->with('success', 'Login successful!');
    }

    /**
     * Resend a fresh OTP to the phone number already in session.
     */
    public function resendOtp(): RedirectResponse
    {
        $userId = session('phone_login_user_id');
        abort_unless($userId, 403);

        $user = User::findOrFail($userId);
        $otp  = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->update([
            'login_otp'            => $otp,
            'login_otp_expires_at' => now()->addMinutes(10),
        ]);

        $result = $this->sms->send($user->phone, $otp);

        $info = 'A new code has been sent.';
        if ($result['sandbox'] && $result['otp_for_display']) {
            $info .= ' (SANDBOX MODE — code: ' . $result['otp_for_display'] . ')';
        }

        return back()->with('info', $info);
    }

    protected function normalizePhone(string $phone): string
    {
        $phone = trim($phone);
        // Accept local BD format (01xxxxxxxxx) and convert to E.164 (+8801xxxxxxxxx)
        if (preg_match('/^01[3-9]\d{8}$/', $phone)) {
            return '+88' . $phone;
        }
        return $phone;
    }
}
