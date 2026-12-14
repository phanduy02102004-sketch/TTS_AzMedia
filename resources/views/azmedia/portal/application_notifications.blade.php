@extends('azmedia.portal.layout')
@section('portal_content')
<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow">
    <h1 class="text-2xl font-bold mb-2">Người nhận thông báo ứng tuyển</h1>
    <p class="text-slate-600 mb-4">Chọn tài khoản nhận email khi có hồ sơ mới. Chỉ tài khoản đang hoạt động được gửi thông báo.</p>
    @if(session('success')) <p class="mb-4 text-green-700">{{ session('success') }}</p> @endif
    @if($errors->any()) <p class="mb-4 text-red-700">Không thể lưu danh sách. Vui lòng thử lại.</p> @endif
    <form method="POST" action="{{ route('azmedia.portal.application-notifications.update') }}">
        @csrf
        @foreach($accounts as $account)
            <label class="flex gap-3 items-center border-b py-3">
                <input type="checkbox" name="accounts[]" value="{{ $account->id }}" {{ in_array($account->id, old('accounts', $accounts->where('notify_applications', true)->pluck('id')->all())) ? 'checked' : '' }}>
                <span>{{ $account->name }} · {{ $account->email }} · {{ $account->role }} · {{ $account->status }}</span>
            </label>
        @endforeach
        <button class="mt-4 px-4 py-2 bg-slate-900 text-white rounded-xl">Lưu danh sách</button>
    </form>
</div>
@endsection
