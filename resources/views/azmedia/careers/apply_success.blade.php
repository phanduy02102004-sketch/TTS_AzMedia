@extends('azmedia.layouts.app')

@section('title', 'Đã nhận hồ sơ ứng tuyển')

@section('content')
<div class="max-w-xl mx-auto px-4 py-16">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-lg p-8 text-center">
        <h1 class="text-2xl font-extrabold text-slate-900">Cảm ơn bạn đã ứng tuyển!</h1>
        <p class="mt-4 text-sm text-slate-600">{{ session('application_message', 'Vui lòng kiểm tra email để xem thông tin đăng nhập. Nếu chưa nhận được email, hãy kiểm tra thư rác hoặc liên hệ bộ phận tuyển dụng.') }}</p>
        <a href="{{ route('azmedia.home') }}" class="inline-block mt-6 font-bold text-brand-600">Về trang tuyển dụng</a>
    </div>
</div>
@endsection
