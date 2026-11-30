@extends('azmedia.layouts.app')

@section('title', 'Đăng Ký Tài Khoản Mới – AZ Media Đà Nẵng')

@section('content')
<div class="min-h-[calc(100vh-11rem)] bg-slate-900 bg-cover bg-center py-8 flex items-center justify-center px-4 sm:px-6 lg:px-8" style="background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.58), rgba(15, 23, 42, 0.3) 55%, rgba(124, 45, 18, 0.38)), url('{{ asset('frontend/assets/images/intern-login-background.jpg') }}');">
    <div class="max-w-xl w-full space-y-8">

        <!-- Card Form Đăng Ký -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200 space-y-6">
            <form id="intern-registration-form" action="{{ route('azmedia.intern.register.submit') }}" method="POST" class="space-y-4" novalidate>
                @csrf
                <input type="hidden" name="redirect" value="{{ $redirectUrl }}">

                <h1 class="mb-4 text-center text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    {{ !empty($suggestedCode) || !empty($prefill) ? 'Kích hoạt tài khoản TTS' : 'Đăng ký tài khoản mới' }}
                </h1>
                <p class="text-center text-sm text-slate-600">Đã ứng tuyển? Mở liên kết trong email xác nhận để lấy lại thông tin hồ sơ, tạo mật khẩu và bổ sung những thông tin còn thiếu.</p>
                @if(!empty($prefill))
                    <p class="text-center text-sm text-slate-600">Thông tin từ hồ sơ vừa nộp đã được điền sẵn. Bạn hãy kiểm tra lại và đặt mật khẩu.</p>
                @endif

                <!-- Họ và tên -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Họ và tên của bạn <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required
                           value="{{ old('name', $prefill['name'] ?? '') }}"
                           placeholder="vd: Nguyễn Thị Thanh Hằng"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>

                <!-- Ngày tháng năm sinh -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ngày tháng năm sinh <span class="text-rose-500">*</span></label>
                    <input type="date" name="birth_date" required
                           value="{{ old('birth_date', $prefill['birth_date'] ?? '') }}"
                           max="{{ date('Y-m-d') }}"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none text-slate-700 font-medium">
                </div>

                <!-- Email đã ứng tuyển -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 flex items-center justify-between">
                        <span>Email ứng tuyển <span class="text-rose-500">*</span></span>
                        <span class="text-[10px] text-brand-600 font-semibold">Trùng với email đã nộp CV</span>
                    </label>
                    <input type="email" name="email" required
                           value="{{ old('email', $suggestedEmail) }}"
                           placeholder="vd: Hn2500215@gmail.com"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>

                <!-- Số điện thoại & Mã số sinh viên (MSSV) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Số điện thoại <span class="text-rose-500">*</span></label>
                        <input type="text" name="phone" required
                               value="{{ old('phone', $prefill['phone'] ?? '') }}"
                               placeholder="vd: 0843619219"
                               class="w-full px-4 py-3 rounded-2xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Mã số sinh viên (MSSV)</label>
                        <input type="text" name="student_code"
                               value="{{ old('student_code', $prefill['student_code'] ?? '') }}"
                               placeholder="vd: 24C0682"
                               class="w-full px-4 py-3 rounded-2xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none font-mono">
                    </div>
                </div>

                @if(!empty($suggestedCode))
                    <input type="hidden" name="application_code" value="{{ $suggestedCode }}">
                @endif

                <!-- Mật khẩu & Nhập lại mật khẩu -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Mật khẩu mới <span class="text-rose-500">*</span></label>
                        <input type="password" name="password" required minlength="6"
                               placeholder="Tối thiểu 6 ký tự"
                               class="w-full px-4 py-3 rounded-2xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Xác nhận mật khẩu <span class="text-rose-500">*</span></label>
                        <input type="password" name="password_confirmation" required minlength="6"
                               placeholder="Nhập lại mật khẩu"
                               class="w-full px-4 py-3 rounded-2xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    </div>
                </div>

                <!-- Nút Submit -->
                <button type="submit" class="w-full py-3.5 rounded-2xl gradient-brand text-white font-extrabold text-sm shadow-lg hover:shadow-orange-500/30 transition active:scale-98 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-key"></i> Kích Hoạt Tài Khoản & Bắt Đầu
                </button>
            </form>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-500">Đã kích hoạt tài khẩu trước đó?</span>
                <a href="{{ route('azmedia.intern.login', ['redirect' => $redirectUrl]) }}" class="font-extrabold text-brand-600 hover:text-brand-700">
                    Đăng nhập tại đây <i class="fa-solid fa-arrow-right text-[10px] ml-0.5"></i>
                </a>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const form = document.getElementById('intern-registration-form');
    if (!form) return;

    const serverErrors = @json($errors->messages());
    const fields = ['name', 'birth_date', 'email', 'phone', 'student_code', 'password', 'password_confirmation'];
    const validators = {
        name: value => !value.trim() ? 'Vui lòng nhập họ và tên.' : value.trim().length < 2 ? 'Họ và tên phải có ít nhất 2 ký tự.' : '',
        birth_date: value => !value ? 'Vui lòng chọn ngày sinh.' : value > new Date().toISOString().slice(0, 10) ? 'Ngày sinh không thể ở tương lai.' : '',
        email: value => !value.trim() ? 'Vui lòng nhập địa chỉ email.' : !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim()) ? 'Email không đúng định dạng.' : '',
        phone: value => !value.trim() ? 'Vui lòng nhập số điện thoại.' : !/^(?:\+84|0)(?:3|5|7|8|9)\d{8}$/.test(value.replace(/[\s.-]/g, '')) ? 'Số điện thoại cần có 10 số và bắt đầu bằng 03, 05, 07, 08 hoặc 09.' : '',
        student_code: value => value && !/^[A-Za-z0-9-]+$/.test(value) ? 'MSSV chỉ được gồm chữ cái, số và dấu gạch ngang.' : '',
        password: value => !value ? 'Vui lòng nhập mật khẩu.' : value.length < 6 ? 'Mật khẩu phải có ít nhất 6 ký tự.' : '',
        password_confirmation: value => !value ? 'Vui lòng xác nhận mật khẩu.' : value !== form.elements.password.value ? 'Xác nhận mật khẩu không trùng khớp.' : '',
    };

    function errorElement(input) {
        let error = document.getElementById(`${input.name}-error`);
        if (!error) {
            error = document.createElement('p');
            error.id = `${input.name}-error`;
            error.className = 'mt-1 min-h-4 text-xs font-medium text-rose-600';
            error.setAttribute('role', 'alert');
            input.parentElement.append(error);
            input.setAttribute('aria-describedby', error.id);
        }
        return error;
    }

    function showError(input, message) {
        const error = errorElement(input);
        input.setCustomValidity(message);
        input.setAttribute('aria-invalid', message ? 'true' : 'false');
        input.classList.toggle('border-rose-500', Boolean(message));
        input.classList.toggle('border-slate-300', !message);
        error.textContent = message;
        return !message;
    }

    function validate(name) {
        const input = form.elements[name];
        return showError(input, validators[name](input.value));
    }

    fields.forEach(name => {
        const input = form.elements[name];
        const initialError = serverErrors[name]?.[0] || '';
        if (initialError) showError(input, initialError);
        input.addEventListener('blur', () => validate(name));
        input.addEventListener('input', () => {
            validate(name);
            if (name === 'password') validate('password_confirmation');
        });
    });

    form.addEventListener('submit', event => {
        const valid = fields.map(validate).every(Boolean);
        if (!valid) {
            event.preventDefault();
            form.querySelector('[aria-invalid="true"]').focus();
            return;
        }
        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;
        button.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang kích hoạt tài khoản…';
    });
})();
</script>
@endpush
