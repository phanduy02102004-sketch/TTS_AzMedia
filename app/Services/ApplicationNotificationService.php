<?php

namespace App\Services;

use App\Mail\AZMediaEmail;
use App\Models\Admin;
use App\Models\Application;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Candidate;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ApplicationNotificationService
{
    public function send(Application $application): bool
    {
        $mailSent = false;
        try {
            $application->loadMissing(['candidate', 'position']);
            // Gửi xác nhận trực tiếp cho ứng viên, độc lập với thông báo nội bộ.
            if ($application->candidate && filter_var($application->candidate->email, FILTER_VALIDATE_EMAIL)) {
                try {
                    $candidate = $application->candidate;
                    $password = null;
                    $passwordHash = null;
                    if ($candidate->status === 'active' && empty($candidate->password)) {
                        $proposedPassword = Str::random(20);
                        $proposedHash = Hash::make($proposedPassword);
                        $updated = Candidate::whereKey($candidate->id)->where('status', 'active')
                            ->whereNull('password')->update(['password' => $proposedHash]);
                        if ($updated) {
                            $password = $proposedPassword;
                            $passwordHash = $proposedHash;
                        }
                    }
                    $confirmation = '<p>Cảm ơn bạn đã tham gia ứng tuyển tại AZ Media.</p>'
                        . '<p>Vị trí: ' . e(optional($application->position)->title)
                        . '<br>Mã hồ sơ: ' . e($application->application_code) . '</p>'
                        . '<p>Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất.</p>';
                    if ($password !== null) {
                        $confirmation .= '<p>Tài khoản: ' . e($candidate->email)
                            . '<br>Mật khẩu: <strong>' . e($password) . '</strong></p>'
                            . '<p>Vui lòng giữ kín mật khẩu và dùng mật khẩu này để đăng nhập.</p>';
                    } else {
                        $confirmation .= '<p>Nếu bạn đã có tài khoản, hãy dùng mật khẩu hiện tại để đăng nhập.</p>';
                    }
                    $confirmation .= '<p><a href="' . e(route('azmedia.intern.login')) . '">Đăng nhập cổng thực tập sinh</a></p>';
                    Mail::to($candidate->email, $candidate->name)->send(
                        new AZMediaEmail('Xác nhận hồ sơ ứng tuyển - ' . $application->application_code, $confirmation, $candidate->name)
                    );
                    $mailSent = true;
                } catch (Throwable $e) {
                    if (!empty($passwordHash)) {
                        Candidate::whereKey($candidate->id)->where('password', $passwordHash)->update(['password' => null]);
                    }
                    Log::error('Không gửi được xác nhận ứng tuyển', ['application_id' => $application->id, 'error' => $e->getMessage()]);
                }
            }
            $body = '<p>Có hồ sơ ứng tuyển mới.</p><p>Ứng viên: ' . e($application->candidate->name)
                . '<br>Vị trí: ' . e($application->position->title)
                . '<br>Mã hồ sơ: ' . e($application->application_code)
                . '</p><p><a href="' . e(route('azmedia.portal.candidate.detail', $application->id)) . '">Xem hồ sơ trong trang quản trị</a></p>';
            $sent = [];
            Admin::where('status', 'active')->where('notify_applications', true)->orderBy('id')->chunkById(100, function ($accounts) use ($application, $body, &$sent) {
                foreach ($accounts as $account) {
                    try {
                        if (!filter_var($account->email, FILTER_VALIDATE_EMAIL)) {
                            throw new \RuntimeException('Địa chỉ email không hợp lệ');
                        }
                        $key = strtolower(trim($account->email));
                        if (isset($sent[$key])) { continue; }
                        Mail::to($account->email, $account->name)->send(new AZMediaEmail('Hồ sơ ứng tuyển mới - ' . $application->application_code, $body, $account->name));
                        $sent[$key] = true;
                    } catch (Throwable $e) {
                        Log::error('Không gửi được thông báo ứng tuyển', ['application_id' => $application->id, 'admin_id' => $account->id, 'error' => $e->getMessage()]);
                    }
                }
            });

        } catch (Throwable $e) {
            Log::error('Không thể xử lý thông báo ứng tuyển', ['application_id' => $application->id, 'error' => $e->getMessage()]);
        }
        return $mailSent;
    }
}
