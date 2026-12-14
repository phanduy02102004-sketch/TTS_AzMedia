<?php

namespace App\Http\Controllers\AZMedia;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class GoogleAuthController extends Controller
{
    private function loginRoute($type)
    {
        return $type === 'intern' ? 'azmedia.intern.login' : ($type === 'portal' ? 'azmedia.login' : 'admin.login.form');
    }

    public function redirect(Request $request, $type)
    {
        abort_unless(in_array($type, ['intern', 'portal', 'admin'], true), 404);
        if (!config('services.google.client_id') || !config('services.google.client_secret') || !config('services.google.redirect')) {
            return redirect()->route($this->loginRoute($type))->with('error', 'Đăng nhập Google chưa được cấu hình. Vui lòng liên hệ quản trị viên.');
        }
        $state = Str::random(64);
        $request->session()->put('google_oauth', ['state' => $state, 'type' => $type, 'redirect' => $request->query('redirect')]);
        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => config('services.google.redirect'),
            'response_type' => 'code', 'scope' => 'openid email profile', 'state' => $state,
        ]));
    }

    public function callback(Request $request)
    {
        $flow = $request->session()->pull('google_oauth');
        $type = is_array($flow) ? ($flow['type'] ?? null) : null;
        if (!is_array($flow) || !is_string($flow['state'] ?? null) ||
            !in_array($type, ['intern', 'portal', 'admin'], true) ||
            !is_string($request->query('state')) || !hash_equals($flow['state'], $request->query('state'))) {
            return redirect()->route($this->loginRoute(in_array($type, ['intern', 'portal', 'admin'], true) ? $type : 'intern'))
                ->with('error', 'Phiên đăng nhập Google không hợp lệ. Vui lòng thử lại.');
        }
        $failure = function () use ($type) { return redirect()->route($this->loginRoute($type))->with('error', 'Không thể đăng nhập Google. Hãy dùng tài khoản Google trùng email tài khoản đang hoạt động hoặc liên hệ quản trị viên.'); };
        $code = $request->query('code');
        if (!is_string($code) || $code === '') { return $failure(); }
        try {
            $token = Http::asForm()->timeout(10)->post('https://oauth2.googleapis.com/token', [
                'code' => $code, 'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'), 'redirect_uri' => config('services.google.redirect'),
                'grant_type' => 'authorization_code',
            ])->throw()->json('access_token');
            if (!is_string($token) || $token === '') { return $failure(); }
            $profile = Http::withToken($token)->timeout(10)->get('https://openidconnect.googleapis.com/v1/userinfo')->throw()->json();
        } catch (Throwable $e) {
            Log::warning('Google OAuth callback failed', ['type' => $type, 'exception' => get_class($e)]);
            return $failure();
        }
        if (!is_array($profile)) { return $failure(); }
        if (!is_string($profile['email'] ?? null)) { return $failure(); }
        $email = strtolower(trim($profile['email']));
        if (($profile['email_verified'] ?? false) !== true || !filter_var($email, FILTER_VALIDATE_EMAIL)) { return $failure(); }
        if ($type === 'intern') {
            $accounts = Candidate::where('email', $email)->where('status', 'active')->limit(2)->get();
            if ($accounts->count() !== 1) { return $failure(); }
            $candidate = $accounts->first();
            $application = $candidate->applications()->latest()->first();
            $request->session()->regenerate();
            $request->session()->put('intern_authenticated_id', $candidate->id);
            $request->session()->put('intern_user', array_merge($candidate->only(['id', 'name', 'email', 'phone', 'birth_date', 'student_code', 'university', 'major']), ['application_id' => optional($application)->id, 'application_code' => optional($application)->application_code]));
            $target = $flow['redirect'] ?? null;
            return is_string($target) && strpos($target, url('/') . '/') === 0 ? redirect($target) : redirect()->route('azmedia.intern.dashboard');
        }
        $accounts = Admin::where('email', $email)->where('status', 'active')->limit(2)->get();
        if ($accounts->count() !== 1 || $accounts->first()->two_factor_secret) { return $failure(); }
        $account = $accounts->first();
        $request->session()->regenerate();
        if ($type === 'admin') {
            Auth::guard('admin')->login($account);
            return redirect()->route('admin.dashboard');
        }
        $request->session()->put('portal_authenticated_id', $account->id);
        $request->session()->put('portal_user', ['id' => $account->id, 'name' => $account->name, 'email' => $account->email, 'role' => $account->role ?? 'staff']);
        return redirect()->route('azmedia.portal.dashboard');
    }
}
