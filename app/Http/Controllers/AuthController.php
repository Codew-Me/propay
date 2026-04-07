<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\EmailVerificationMail;
use App\Mail\PasswordResetMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Carbon\Carbon;

class AuthController extends Controller
{
    /**
     * Show the registration form
     */
    public function showRegisterForm()
    {
        return view('auth.register', [
            'title' => 'Sign Up - ProPay',
            'description' => 'Create your ProPay account to start accepting payments.',
        ]);
    }

    /**
     * Handle merchant registration
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'owner_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'business_type' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.confirmed' => 'The password confirmation does not match.',
            'email.unique' => 'This email is already registered.',
        ]);

        // Generate email verification token
        $verificationToken = Str::random(64);

        // Create merchant user with approved status (no admin approval needed)
        $user = User::create([
            'role' => 'merchant',
            'business_name' => $validated['business_name'],
            'owner_name' => $validated['owner_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'business_type' => $validated['business_type'],
            'password' => Hash::make($validated['password']),
            'status' => 'approved',
            'email_verification_token' => $verificationToken,
        ]);

        // Send email verification (wrap in try-catch to handle email failures gracefully)
        try {
            Mail::to($user->email)->send(new EmailVerificationMail($user, $verificationToken));
            $emailSent = true;
        } catch (\Exception $e) {
            // Log the error but don't fail registration
            \Log::error('Failed to send verification email: ' . $e->getMessage());
            $emailSent = false;
        }

        // Log the user in
        Auth::login($user);

        if ($emailSent) {
            return redirect()->route('merchant.dashboard')->with('success', 'Registration successful! Please verify your email. You can start using ProPay immediately.');
        } else {
            return redirect()->route('merchant.dashboard')->with([
                'success' => 'Registration successful! However, we could not send the verification email. Please contact support.',
                'warning' => 'Email verification failed. Please check your mail configuration in .env file. See MAIL_CONFIGURATION_GUIDE.md for help.'
            ]);
        }
    }

    /**
     * Verify email
     */
    public function verifyEmail($token)
    {
        $user = User::where('email_verification_token', $token)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Invalid verification link.');
        }

        $user->update([
            'email_verified_at' => now(),
            'email_verification_token' => null,
        ]);

        return redirect()->route('login')->with('success', 'Email verified successfully! You can now login.');
    }

    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        return view('auth.login', [
            'title' => 'Login - ProPay',
            'description' => 'Login to your ProPay account.',
        ]);
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))->with('success', 'Welcome back!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been logged out successfully.');
    }

    /**
     * Show forgot password form
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password', [
            'title' => 'Forgot Password - ProPay',
            'description' => 'Reset your ProPay account password.',
        ]);
    }

    /**
     * Send password reset email
     */
    public function sendPasswordResetEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // Don't reveal if email exists or not for security
            return back()->with('success', 'If that email address exists in our system, we\'ve sent a password reset link.');
        }

        // Generate reset token
        $resetToken = Str::random(64);
        $expiresAt = Carbon::now()->addHours(1); // Token expires in 1 hour

        $user->update([
            'password_reset_token' => $resetToken,
            'password_reset_expires_at' => $expiresAt,
        ]);

        // Send password reset email
        try {
            Mail::to($user->email)->send(new PasswordResetMail($user, $resetToken));
            \Log::info('Password reset email sent successfully to: ' . $user->email);
            
            // If using log driver, show the reset link directly
            if (config('mail.default') === 'log') {
                $resetUrl = route('password.reset', $resetToken);
                \Log::info('Password Reset URL (Log Driver): ' . $resetUrl);
                return back()->with('success', 'Password reset link generated! Since you\'re using log driver, check storage/logs/laravel.log for the reset URL: ' . $resetUrl);
            }
            
            return back()->with('success', 'If that email address exists in our system, we\'ve sent a password reset link.');
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            \Log::error('Failed to send password reset email to ' . $user->email . ': ' . $errorMessage);
            \Log::error('Mail configuration: MAIL_MAILER=' . config('mail.default') . ', MAIL_HOST=' . config('mail.mailers.smtp.host'));
            
            // Provide helpful error message
            $userFriendlyError = 'Failed to send password reset email. ';
            
            if (str_contains($errorMessage, 'BadCredentials') || str_contains($errorMessage, 'Username and Password not accepted')) {
                $userFriendlyError .= 'Gmail authentication failed. Please use an App Password instead of your regular password. See MAIL_CONFIGURATION_GUIDE.md for instructions.';
            } elseif (str_contains($errorMessage, 'Connection') || str_contains($errorMessage, 'timeout')) {
                $userFriendlyError .= 'Cannot connect to mail server. Please check your MAIL_HOST and MAIL_PORT settings in .env file.';
            } else {
                $userFriendlyError .= 'Please check your mail configuration in .env file. See MAIL_CONFIGURATION_GUIDE.md for help.';
            }
            
            // For testing: Show reset link if mail fails
            $resetUrl = route('password.reset', $resetToken);
            \Log::info('Password Reset URL (Mail Failed): ' . $resetUrl);
            
            return back()->with('error', $userFriendlyError)->with('reset_url', $resetUrl);
        }
    }

    /**
     * Show reset password form
     */
    public function showResetPasswordForm($token)
    {
        $user = User::where('password_reset_token', $token)
            ->where('password_reset_expires_at', '>', now())
            ->first();

        if (!$user) {
            return redirect()->route('password.forgot')->with('error', 'Invalid or expired password reset link.');
        }

        return view('auth.reset-password', [
            'title' => 'Reset Password - ProPay',
            'description' => 'Reset your ProPay account password.',
            'token' => $token,
            'email' => $user->email,
        ]);
    }

    /**
     * Reset password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.confirmed' => 'The password confirmation does not match.',
        ]);

        $user = User::where('email', $request->email)
            ->where('password_reset_token', $request->token)
            ->where('password_reset_expires_at', '>', now())
            ->first();

        if (!$user) {
            return redirect()->route('password.forgot')->with('error', 'Invalid or expired password reset link.');
        }

        // Update password and clear reset token
        $user->update([
            'password' => Hash::make($request->password),
            'password_reset_token' => null,
            'password_reset_expires_at' => null,
        ]);

        return redirect()->route('login')->with('success', 'Password reset successfully! You can now login with your new password.');
    }
}
