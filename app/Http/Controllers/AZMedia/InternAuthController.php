<?php

namespace App\Http\Controllers\AZMedia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Log;
use App\Mail\AZMediaEmail;
use Illuminate\Validation\Rule;
use App\Models\Candidate;
use App\Models\Application;
use App\Models\InternGraduation;

class InternAuthController extends Controller
{
    /**
     * Màn hình Đăng nhập Thực tập sinh
     */
    public function loginPage(Request $request)
    {
        if (Session::has('intern_authenticated_id')) {
            return redirect()->route('azmedia.intern.dashboard');
        }

        $redirectUrl = $request->query('redirect', route('azmedia.intern.dashboard'));
        $suggestedCode = $request->query('code', '');

        return view('azmedia.intern.login', compact('redirectUrl', 'suggestedCode'));
    }

    /**
     * Màn hình Đăng ký / Kích hoạt tài khoản Thực tập sinh
     */
    public function registerPage(Request $request)
    {
        if (Session::has('intern_authenticated_id')) {
            return redirect()->route('azmedia.intern.dashboard');
        }

        $redirectUrl = $request->query('redirect', route('azmedia.intern.dashboard'));
        $suggestedCode = $request->query('code', '');
        $email = $request->query('email', '');
        $suggestedEmail = is_string($email) ? trim($email) : '';
        $prefill = $request->session()->get('intern_application_prefill', []);
        if (($prefill['expires_at'] ?? 0) <= now()->timestamp
            || ($suggestedEmail !== '' && strcasecmp($suggestedEmail, $prefill['email'] ?? '') !== 0)) {
            $prefill = [];
        }
        $suggestedEmail = $prefill['email'] ?? $suggestedEmail;

        return response()->view('azmedia.intern.register', compact('redirectUrl', 'suggestedCode', 'suggestedEmail', 'prefill'))
            ->header('Cache-Control', 'private, no-store');
    }

    /**
     * Xử lý Đăng nhập Thực tập sinh
     */
    public function activateApplication(Request $request, Application $application)
    {
        abort_unless($request->hasValidSignature(), 403);
        $candidate = $application->candidate;
        abort_unless($candidate && !$candidate->password && $candidate->status === 'active', 403);
        $request->session()->put('intern_activation', [
            'candidate_id' => $candidate->id,
            'expires_at' => min((int) $request->query('expires'), now()->addHours(2)->timestamp),
        ]);
        $request->session()->put('intern_application_prefill', [
            'name' => $candidate->name, 'email' => $candidate->email, 'phone' => $candidate->phone,
            'birth_date' => $candidate->birth_date, 'student_code' => $candidate->student_code,
            'expires_at' => now()->addHours(2)->timestamp,
        ]);
        return redirect()->route('azmedia.intern.register', ['email' => $candidate->email]);
    }

    public function resendActivation(Request $request)
    {
        $data = $request->validate(['email' => 'required|email|max:150']);
        $candidate = Candidate::where('email', strtolower(trim($data['email'])))->first();
        if ($candidate && !$candidate->password && $candidate->status === 'active' && ($application = $candidate->applications()->latest()->first())) {
            $url = URL::temporarySignedRoute('azmedia.intern.activate', now()->addDays(7), ['application' => $application->id]);
            try {
                Mail::to($candidate->email, $candidate->name)->send(new AZMediaEmail('Liên kết kích hoạt tài khoản AZ Media', '<p><a href="' . e($url) . '">Tạo mật khẩu và hoàn tất tài khoản</a>. Liên kết có hiệu lực 7 ngày.</p>', $candidate->name));
            } catch (\Throwable $e) {
                Log::error('Không gửi được email kích hoạt', ['candidate_id' => $candidate->id, 'error' => $e->getMessage()]);
                return back()->with('warning', 'Chưa gửi được email. Vui lòng thử lại sau hoặc liên hệ AZ Media.');
            }
        }
        return back()->with('success', 'Nếu email có hồ sơ chưa tạo mật khẩu, chúng tôi đã gửi liên kết kích hoạt. Vui lòng kiểm tra hộp thư.');
    }

    public function processLogin(Request $request)
    {
        $request->validate([
            'login_id' => 'required|string',
            'password' => 'required|string',
        ], [
            'login_id.required' => 'Vui lòng nhập Email, Mã số sinh viên (MSSV) hoặc Mã hồ sơ ứng tuyển (vd: 24C0682 hoặc AZ-2026-0732).',
            'password.required' => 'Vui lòng nhập Mật khẩu.',
        ]);

        $loginId = trim($request->login_id);
        $password = $request->password;

        // 1. Tìm ứng viên qua Application code trước (ví dụ: AZ-2026-0732)
        $application = Application::with(['candidate', 'position', 'testResult'])
            ->where('application_code', $loginId)
            ->first();

        $candidate = null;
        if ($application && $application->candidate) {
            $candidate = $application->candidate;
        } else {
            // 2. Tìm qua Email, Số điện thoại hoặc Mã số sinh viên (student_code) trong bảng candidates
            $candidate = Candidate::where('email', $loginId)
                ->orWhere('phone', $loginId)
                ->orWhere('student_code', $loginId)
                ->first();

            if (!$candidate) {
                // Kiểm tra qua InternGraduation student_code
                $grad = InternGraduation::where('student_code', $loginId)->first();
                if ($grad && $grad->candidate) {
                    $candidate = $grad->candidate;
                }
            }

            if ($candidate) {
                $application = $candidate->applications()->latest()->first();
            }
        }

        if (!$candidate) {
            return back()->withInput($request->only('login_id'))
                ->with('error', "Không tìm thấy hồ sơ thực tập sinh nào khớp với thông tin '{$loginId}'. Nếu bạn là ứng viên mới, vui lòng nộp CV ứng tuyển trước mà không cần đăng nhập.");
        }

        // 3. Kiểm tra xem ứng viên đã thiết lập mật khẩu chưa
        if (empty($candidate->password)) {
            return redirect()->route('azmedia.intern.register', [
                'email' => $candidate->email,
                'code' => $application ? $application->application_code : '',
                'redirect' => $request->input('redirect')
            ])->with('warning', "Hồ sơ của bạn ({$candidate->name}) đã được ghi nhận trên hệ thống nhưng CHƯA TẠO MẬT KHẨU. Vui lòng thiết lập mật khẩu để kích hoạt tài khoản!");
        }

        if ($candidate->status !== 'active' || !Hash::check($password, $candidate->password)) {
            return back()->withInput($request->only('login_id'))
                ->with('error', 'Mật khẩu không chính xác. Vui lòng kiểm tra lại hoặc liên hệ HCNS để hỗ trợ.');
        }

        return $this->startInternSession($request, $candidate, $application);
    }

    /**
     * Xử lý Đăng ký / Kích hoạt tài khoản
     */
    public function processRegister(Request $request)
    {
        $request->merge([
            'name' => trim((string) $request->input('name', '')),
            'email' => strtolower(trim((string) $request->input('email', ''))),
            'phone' => preg_replace('/[\s.-]+/', '', trim((string) $request->input('phone', ''))),
            'student_code' => trim((string) $request->input('student_code', '')),
        ]);

        $existingCandidate = Candidate::where('email', $request->input('email'))->first();

        $request->validate([
            'name' => 'required|string|min:2|max:150',
            'birth_date' => 'required|date|before_or_equal:today',
            'email' => ['required', 'email', 'max:150', Rule::unique('candidates', 'email')->ignore(optional($existingCandidate)->id)],
            'phone' => ['required', 'string', 'regex:/^(?:\\+84|0)(?:3|5|7|8|9)\\d{8}$/', Rule::unique('candidates', 'phone')->ignore(optional($existingCandidate)->id)],
            'password' => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required|string|min:6',
            'student_code' => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z0-9-]+$/'],
        ], [
            'required' => 'Vui lòng nhập :attribute.',
            'name.required' => 'Vui lòng nhập Họ và tên.',
            'name.min' => 'Họ và tên phải có ít nhất 2 ký tự.',
            'birth_date.required' => 'Vui lòng chọn ngày sinh.',
            'birth_date.date' => 'Ngày sinh không đúng định dạng.',
            'birth_date.before_or_equal' => 'Ngày sinh không thể ở tương lai.',
            'email.required' => 'Vui lòng nhập địa chỉ Email.',
            'email.email' => 'Email không đúng định dạng.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'phone.regex' => 'Số điện thoại cần có 10 số và bắt đầu bằng 03, 05, 07, 08 hoặc 09.',
            'student_code.regex' => 'MSSV chỉ được gồm chữ cái, số và dấu gạch ngang.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không trùng khớp.',
            'password_confirmation.required' => 'Vui lòng xác nhận mật khẩu.',
            'password_confirmation.min' => 'Xác nhận mật khẩu phải có ít nhất 6 ký tự.',
        ]);

        $email = trim($request->email);
        $studentCode = trim($request->student_code ?? '');
        $birthDate = $request->input('birth_date');
        $candidate = Candidate::where('email', $email)->first();
        if ($candidate && ($candidate->password || $candidate->status !== 'active')) {
            return redirect()->route('azmedia.intern.login')->with('error', 'Tài khoản đã kích hoạt hoặc đã khóa. Vui lòng đăng nhập hoặc liên hệ quản trị viên.');
        }

        if ($candidate && ((int) $request->session()->get('intern_activation.candidate_id') !== (int) $candidate->id
            || (int) $request->session()->get('intern_activation.expires_at', 0) <= now()->timestamp)) {
            return back()->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => 'Vui lòng mở liên kết kích hoạt trong email xác nhận ứng tuyển để tạo mật khẩu cho hồ sơ này.']);
        }

        if ($candidate) {
            // Cập nhật thông tin & mật khẩu cho ứng viên đã có hồ sơ
            $candidate->name = trim($request->name);
            $candidate->phone = trim($request->phone);
            if ($birthDate) {
                $candidate->birth_date = $birthDate;
            }
            if ($studentCode) {
                $candidate->student_code = $studentCode;
            }
            $candidate->password = Hash::make($request->password);
            $candidate->status = 'active';
            $candidate->save();
        } else {
            // Tạo mới tài khoản Candidate
            $candidateData = [
                'name' => trim($request->name),
                'email' => $email,
                'phone' => trim($request->phone),
                'university' => trim($request->university ?? 'Cao đẳng Đà Nẵng (DNC)'),
                'major' => trim($request->major ?? 'Công nghệ thông tin'),
                'working_shift' => 'flexible',
                'password' => Hash::make($request->password),
                'status' => 'active',
            ];
            if ($birthDate) {
                $candidateData['birth_date'] = $birthDate;
            }
            if ($studentCode) {
                $candidateData['student_code'] = $studentCode;
            }
            $candidate = Candidate::create($candidateData);
        }

        // Lấy application tương ứng
        $application = $candidate->applications()->latest()->first();
        $request->session()->forget(['intern_application_prefill', 'intern_activation']);

        return $this->startInternSession($request, $candidate, $application);
    }

    private function startInternSession(Request $request, Candidate $candidate, $application)
    {
        $request->session()->regenerate();
        $request->session()->put('intern_authenticated_id', $candidate->id);
        $request->session()->put('intern_user', array_merge($candidate->only([
            'id', 'name', 'email', 'phone', 'birth_date', 'student_code', 'university', 'major',
        ]), ['application_id' => optional($application)->id, 'application_code' => optional($application)->application_code]));
        $target = $request->input('redirect');
        if (is_string($target) && ($target === url('/') || strpos($target, url('/') . '/') === 0) && $target !== url()->current()) {
            return redirect($target);
        }
        return redirect()->route('azmedia.intern.dashboard');
    }

    /**
     * Bảng điều khiển Thực tập sinh (Intern Portal Dashboard)
     */
    public function dashboard(Request $request)
    {
        if (!Session::has('intern_user')) {
            return redirect()->route('azmedia.intern.login')->with('warning', 'Vui lòng đăng nhập tài khoản thực tập sinh.');
        }

        $sessionUser = Session::get('intern_user');
        $candidate = Candidate::with(['applications.position', 'applications.testResult', 'applications.assignedMentor', 'graduations'])
            ->find($sessionUser['id']);

        if (!$candidate) {
            Session::forget(['intern_user', 'intern_authenticated_id']);
            return redirect()->route('azmedia.intern.login')->with('error', 'Không tìm thấy dữ liệu ứng viên. Vui lòng đăng nhập lại.');
        }

        $applications = $candidate->applications->load('accessGrant')->sortByDesc('id');
        $selected = $request->query('application', $sessionUser['application_id'] ?? null);
        $application = $applications->firstWhere('id', $selected) ?? $applications->first();
        $request->session()->put('intern_user.application_id', optional($application)->id);
        $testResult = $application && $application->testEligible() ? $application->testResult : null;
        $mentor = optional($application)->assignedMentor;
        $graduation = $application ? $application->graduation : $candidate->graduations->whereNull('application_id')->sortByDesc('id')->first();
        $graduationAvailable = $application
            ? $application->allowsInternFeature(Application::GRADUATION, $graduation === null)
            : $graduation !== null;
        $graduation = $graduationAvailable ? $graduation : null;
        $attendanceNow = \App\Actions\AttendanceSchedule::now();
        $attendanceWindow = $application && $application->attendanceEligible()
            ? \App\Actions\AttendanceSchedule::window($attendanceNow) : 'inactive';
        $attendance = $application
            ? \App\Models\InternAttendance::where('candidate_id', $candidate->id)
                ->where('work_date', $attendanceNow->toDateString())->first() : null;

        return view('azmedia.intern.dashboard', compact(
            'candidate', 'application', 'testResult', 'graduation', 'graduationAvailable', 'mentor',
            'applications', 'attendance', 'attendanceNow', 'attendanceWindow'
        ));
    }

    public function profile()
    {
        $candidate = $this->currentInternCandidate();

        if (!$candidate) {
            return redirect()->route('azmedia.intern.login')->with('error', 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.');
        }

        return view('azmedia.intern.profile', compact('candidate'));
    }

    public function updateProfile(Request $request)
    {
        $candidate = $this->currentInternCandidate();

        if (!$candidate) {
            return redirect()->route('azmedia.intern.login')->with('error', 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.');
        }

        $request->merge([
            'email' => strtolower(trim((string) $request->input('email', ''))),
            'phone' => preg_replace('/[\s.-]+/', '', trim((string) $request->input('phone', ''))),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => ['required', 'email', 'max:150', Rule::unique('candidates', 'email')->ignore($candidate->id)],
            'phone' => ['required', 'string', 'max:20', Rule::unique('candidates', 'phone')->ignore($candidate->id)],
            'university' => 'required|string|max:255',
            'major' => 'required|string|max:255',
            'class_name' => 'nullable|string|max:100',
            'academic_year' => 'nullable|string|max:100',
            'gpa' => 'nullable|numeric|min:0|max:4',
            'github_url' => 'nullable|url|max:255',
            'portfolio_url' => 'nullable|url|max:255',
            'working_shift' => 'required|in:morning,afternoon,fulltime,flexible',
            'address' => 'nullable|string|max:255',
        ], [
            'email.unique' => 'Email này đã được sử dụng cho một hồ sơ khác.',
            'gpa.max' => 'Điểm GPA không được lớn hơn 4.0.',
        ]);

        $candidate->update($validated);

        Session::put('intern_user', array_merge(Session::get('intern_user', []), [
            'name' => $candidate->name,
            'email' => $candidate->email,
            'phone' => $candidate->phone,
            'university' => $candidate->university,
            'major' => $candidate->major,
        ]));

        return redirect()->route('azmedia.intern.profile')->with('success', 'Thông tin cá nhân đã được cập nhật.');
    }

    private function currentInternCandidate()
    {
        $internUser = Session::get('intern_user');

        return $internUser ? Candidate::find($internUser['id']) : null;
    }

    /**
     * Đăng xuất Thực tập sinh
     */
    public function logout(Request $request)
    {
        Session::forget(['intern_user', 'intern_authenticated_id']);
        return redirect()->route('azmedia.intern.login')->with('success', 'Bạn đã đăng xuất tài khoản Thực tập sinh thành công.');
    }
}
