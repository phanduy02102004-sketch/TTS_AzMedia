<section class="flex flex-wrap items-start justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-6" aria-labelledby="attendance-title">
    <div class="space-y-1">
        <h2 id="attendance-title" class="text-lg font-bold">Điểm danh hôm nay</h2>
        <p class="text-sm text-slate-600">{{ $attendanceNow->format('d/m/Y') }} · Giờ Việt Nam</p>
        @if($attendanceWindow !== 'inactive')
            <p class="text-sm text-slate-600">Bắt buộc từ thứ Hai đến thứ Bảy. Đúng giờ 06:00–08:10, đi muộn đến 10:00.</p>
        @endif
    </div>
    @if($attendance)
        @php($checkInTime = $attendance->checked_in_at->copy()->timezone(\App\Actions\AttendanceSchedule::TIMEZONE))
        @php($status = \App\Actions\AttendanceSchedule::arrivalStatus($checkInTime))
        <p class="font-semibold {{ $status === 'late' ? 'text-amber-800' : 'text-emerald-700' }}">
            {{ \App\Actions\AttendanceSchedule::LABELS[$status] }} · {{ $checkInTime->format('H:i:s') }}
        </p>
    @elseif(in_array($attendanceWindow, ['on_time', 'late'], true))
        <form id="attendance-form" method="POST" action="{{ route('azmedia.intern.attendance', $application->id) }}"
              data-location-url="{{ route('azmedia.intern.attendance.location', $application->id) }}">
            @csrf
            <input type="hidden" name="latitude">
            <input type="hidden" name="longitude">
            <div class="flex flex-wrap gap-2">
                <button data-verify type="button" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50 disabled:opacity-60">Kiểm tra vị trí</button>
                <button data-check-in type="submit" disabled class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white disabled:opacity-50">Điểm danh</button>
            </div>
            <p data-feedback role="status" class="mt-2 max-w-sm text-sm text-slate-600">Cho phép định vị để xác nhận bạn đang ở Đà Nẵng.</p>
            <noscript><p class="mt-2 text-sm text-rose-800">Hãy bật JavaScript để kiểm tra vị trí.</p></noscript>
        </form>
    @else
        <p class="text-sm font-semibold {{ $attendanceWindow === 'absent' ? 'text-rose-800' : 'text-slate-600' }}">
            {{ [
                'early' => 'Điểm danh mở lúc 06:00.',
                'absent' => 'Vắng · Đã quá hạn điểm danh lúc 10:00.',
                'off' => 'Chủ Nhật là ngày nghỉ điểm danh.',
                'inactive' => 'Điểm danh dành cho hồ sơ thực tập đang được bật quyền.',
            ][$attendanceWindow] }}
        </p>
    @endif
</section>

@if(!$attendance && in_array($attendanceWindow, ['on_time', 'late'], true))
<script>
(() => {
    const form = document.getElementById('attendance-form');
    const verify = form.querySelector('[data-verify]');
    const checkIn = form.querySelector('[data-check-in]');
    const feedback = form.querySelector('[data-feedback]');
    let verifiedUntil = 0;
    let expiry;

    function reset(message) {
        verifiedUntil = 0;
        checkIn.disabled = true;
        clearTimeout(expiry);
        form.elements.latitude.value = '';
        form.elements.longitude.value = '';
        feedback.textContent = message;
    }

    verify.addEventListener('click', async () => {
        if (!window.isSecureContext || !navigator.geolocation) {
            reset('Hãy mở cổng thực tập bằng HTTPS để sử dụng định vị.');
            return;
        }

        reset('Đang xác định vị trí…');
        verify.disabled = true;
        try {
            const { coords } = await new Promise((resolve, reject) => navigator.geolocation.getCurrentPosition(
                resolve, reject, { enableHighAccuracy: true, maximumAge: 0, timeout: 12000 }
            ));
            const location = { latitude: coords.latitude, longitude: coords.longitude };
            const response = await fetch(form.dataset.locationUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': form.elements._token.value,
                },
                body: JSON.stringify(location),
            });
            if (!response.ok) {
                const result = await response.json().catch(() => ({}));
                reset(result.errors?.attendance?.[0] ?? 'Không thể xác nhận vị trí. Hãy tải lại trang và thử lại.');
                return;
            }

            form.elements.latitude.value = location.latitude;
            form.elements.longitude.value = location.longitude;
            verifiedUntil = Date.now() + 60000;
            checkIn.disabled = false;
            feedback.textContent = 'Đã xác nhận vị trí tại Đà Nẵng. Bạn có thể điểm danh.';
            expiry = setTimeout(() => reset('Xác nhận vị trí đã hết hạn. Vui lòng kiểm tra lại.'), 60000);
        } catch (error) {
            reset(error.code === 1
                ? 'Bạn chưa cấp quyền định vị. Hãy bật quyền vị trí rồi thử lại.'
                : 'Không thể xác định vị trí. Hãy kiểm tra kết nối và thử lại.');
        } finally {
            verify.disabled = false;
        }
    });

    form.addEventListener('submit', (event) => {
        if (Date.now() >= verifiedUntil) {
            event.preventDefault();
            reset('Vui lòng kiểm tra lại vị trí trước khi điểm danh.');
            return;
        }
        checkIn.disabled = true;
        verify.disabled = true;
        feedback.textContent = 'Đang ghi nhận điểm danh…';
    });
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            verify.disabled = false;
            reset('Vui lòng kiểm tra lại vị trí trước khi điểm danh.');
        }
    });
})();
</script>
@endif
