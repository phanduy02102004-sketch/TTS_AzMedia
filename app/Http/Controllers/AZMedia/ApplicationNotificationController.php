<?php

namespace App\Http\Controllers\AZMedia;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplicationNotificationController extends Controller
{
    public function index()
    {
        $accounts = Admin::orderBy('name')->get();
        $user = session('portal_user');
        return view('azmedia.portal.application_notifications', compact('accounts', 'user'));
    }

    public function update(Request $request)
    {
        $data = $request->validate(['accounts' => 'sometimes|array', 'accounts.*' => 'integer|distinct|exists:admins,id']);
        DB::transaction(function () use ($data) {
            Admin::query()->update(['notify_applications' => false]);
            Admin::whereIn('id', $data['accounts'] ?? [])->update(['notify_applications' => true]);
        });
        return redirect()->route('azmedia.portal.application-notifications')->with('success', 'Đã lưu danh sách nhận thông báo ứng tuyển.');
    }
}
