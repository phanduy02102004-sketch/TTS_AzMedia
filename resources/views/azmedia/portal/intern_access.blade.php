@php
    $features = \App\Models\Application::INTERN_FEATURES;
    $statuses = \App\Models\Application::INTERNSHIP_STATUSES;
    $selectedPermissions = $errors->internAccess->any()
        ? (array) old('intern_permissions', [])
        : ($application->intern_permissions ?? $application->defaultInternPermissions());
    $selectedStatus = $errors->internAccess->any()
        ? old('internship_status') : ($application->internship_status ?? 'automatic');
@endphp

<section id="intern-access" aria-labelledby="intern-access-title" class="scroll-mt-6 rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
    <div class="mb-5">
        <h2 id="intern-access-title" class="text-lg font-extrabold text-slate-900">Phân quyền thực tập</h2>
        <p class="mt-1 text-sm text-slate-600">Áp dụng cho hồ sơ {{ $application->application_code }} · {{ $application->intern_permissions === null ? 'Đang dùng quyền mặc định' : 'Đang dùng quyền tùy chỉnh' }}</p>
    </div>

    @if($errors->internAccess->any())
        <p role="alert" class="mb-4 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-800">Kiểm tra trạng thái và chọn lại các mã quyền hợp lệ.</p>
    @endif

    <form method="POST" action="{{ route('azmedia.portal.candidate.intern-access', $application->id) }}" class="space-y-5">
        @csrf
        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label for="internship-status" class="block text-sm font-bold text-slate-900">Trạng thái thực tập</label>
                <select id="internship-status" name="internship_status" class="mt-2 w-full rounded-xl border-slate-300 bg-slate-50 text-sm focus:border-brand-500 focus:ring-brand-500">
                    <option value="automatic" {{ $selectedStatus === 'automatic' ? 'selected' : '' }}>Tự động theo hồ sơ</option>
                    @foreach($statuses as $status => $label)
                        <option value="{{ $status }}" {{ $selectedStatus === $status ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <p class="mt-2 text-xs leading-relaxed text-slate-600">Đã hoàn thành cho phép xem kết quả đã có. Kết thúc khóa cả ba chức năng.</p>
                @if($application->status === 'rejected')
                    <p class="mt-2 text-xs font-semibold text-slate-700">Hồ sơ bị từ chối được khóa ở trạng thái Kết thúc.</p>
                @endif
            </div>

            <fieldset>
                <legend class="text-sm font-bold text-slate-900">Mã chức năng được cấp</legend>
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach($features as $code => $label)
                        <label class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-50">
                            <input type="checkbox" name="intern_permissions[]" value="{{ $code }}" {{ in_array($code, $selectedPermissions) ? 'checked' : '' }} class="rounded border-slate-400 text-brand-600 focus:ring-brand-500">
                            <span class="font-mono text-slate-600">{{ sprintf('%02d', $code) }}</span>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </fieldset>
        </div>

        <div class="flex flex-wrap gap-3 border-t border-slate-100 pt-4">
            <button name="permission_mode" value="custom" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white hover:bg-slate-700 focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2">Lưu quyền đã chọn</button>
            <button name="permission_mode" value="default" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-bold text-slate-800 hover:bg-slate-50 focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2">Dùng quyền mặc định</button>
        </div>
    </form>
</section>
