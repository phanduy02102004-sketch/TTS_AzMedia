<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;

class PortalAuth
{
    public function handle($request, Closure $next, $role = null)
    {
        $account = Admin::find($request->session()->get('portal_authenticated_id'));
        if (!$account || ($account->status ?? 'active') !== 'active') {
            $request->session()->forget(['portal_user', 'portal_authenticated_id']);
            return redirect()->route('azmedia.login');
        }

        $user = $account->only(['id', 'email', 'name', 'role']);
        $user['role'] = $account->role ?? 'staff';
        $request->session()->put('portal_user', $user);
        abort_if($role && $user['role'] !== $role, 403);

        return $next($request);
    }
}
