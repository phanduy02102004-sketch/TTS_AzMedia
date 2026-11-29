@extends('azmedia.portal.layout')
@section('page_title', 'Lịch sử điểm danh')
@section('portal_content')
<a class="mb-4 inline-flex items-center gap-2 text-sm font-semibold text-brand-700 underline underline-offset-2" href="{{ route('azmedia.portal.attendance', ['date' => $end->toDateString()]) }}">
    <i aria-hidden="true" class="fa-solid fa-arrow-left"></i> Bảng điểm danh tuần
</a>
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white" aria-labelledby="attendance-intern">
    <div class="border-b border-slate-200 p-5">
        <h2 id="attendance-intern" class="text-lg font-bold">{{ $candidate->name }}</h2>
        <p class="mt-1 text-sm text-slate-600">{{ $candidate->email }}@if($candidate->student_code) · MSSV {{ $candidate->student_code }}@endif</p>
        <p class="mt-2 text-sm text-slate-600">{{ $start->format('d/m/Y') }} – {{ $end->format('d/m/Y') }} · Giờ Việt Nam</p>
    </div>
    <div class="overflow-x-auto" tabindex="0" role="region" aria-label="Lịch sử điểm danh của thực tập sinh">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-100 text-slate-700">
                <tr>
                    <th scope="col" class="whitespace-nowrap px-5 py-3">Ngày</th>
                    <th scope="col" class="whitespace-nowrap px-5 py-3">Trạng thái</th>
                    <th scope="col" class="whitespace-nowrap px-5 py-3">Giờ điểm danh</th>
                    <th scope="col" class="whitespace-nowrap px-5 py-3">Hồ sơ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($history as $entry)
                    <tr class="border-b border-slate-100">
                        <th scope="row" class="whitespace-nowrap px-5 py-3 font-semibold tabular-nums">{{ $entry['date']->format('d/m/Y') }}</th>
                        <td class="whitespace-nowrap px-5 py-3">
                            <span class="rounded-md px-2 py-1 text-xs font-semibold @include('azmedia.portal.attendance_color', ['status' => $entry['status']])">{{ \App\Actions\AttendanceSchedule::LABELS[$entry['status']] }}</span>
                        </td>
                        <td class="px-5 py-3 tabular-nums">{{ $entry['time'] ?? '—' }}</td>
                        <td class="px-5 py-3">
                            @if($entry['record'])
                                <a class="text-brand-700 underline underline-offset-2" href="{{ route('azmedia.portal.candidate.detail', $entry['record']->application_id) }}">{{ $entry['record']->application->application_code }}</a>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-8 text-slate-600">Không có ngày điểm danh trên trang này.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($history->hasPages())
        <div class="p-5">{{ $history->links() }}</div>
    @endif
</section>
@endsection
