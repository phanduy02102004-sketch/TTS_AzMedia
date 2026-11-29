@extends('azmedia.portal.layout')
@section('page_title', 'Điểm danh thực tập sinh')
@section('portal_content')
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white" aria-labelledby="attendance-week">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 p-5">
        <div>
            <h2 id="attendance-week" class="text-lg font-bold">{{ $days->first()->format('d/m/Y') }} – {{ $days->last()->format('d/m/Y') }}</h2>
            <p class="mt-1 text-sm text-slate-600">{{ $candidates->total() }} thực tập sinh · Giờ Việt Nam</p>
        </div>
        <form class="flex flex-wrap items-end gap-2" method="GET" action="{{ route('azmedia.portal.attendance') }}">
            <a aria-label="Tuần trước" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold hover:bg-slate-50" href="{{ route('azmedia.portal.attendance', ['date' => $days->first()->subWeek()->toDateString()]) }}">
                <i aria-hidden="true" class="fa-solid fa-chevron-left"></i>
            </a>
            <label class="text-sm font-semibold">Chọn ngày trong tuần
                <input class="mt-1 block rounded-lg border border-slate-300 px-3 py-2" type="date" name="date" required value="{{ $date }}">
            </label>
            <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Xem tuần</button>
            <a aria-label="Tuần sau" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold hover:bg-slate-50" href="{{ route('azmedia.portal.attendance', ['date' => $days->first()->addWeek()->toDateString()]) }}">
                <i aria-hidden="true" class="fa-solid fa-chevron-right"></i>
            </a>
        </form>
    </div>
    <div class="overflow-x-auto" tabindex="0" role="region" aria-label="Bảng điểm danh theo tuần">
        <table class="w-full border-collapse text-left text-sm">
            <thead class="bg-slate-100 text-slate-700">
                <tr class="border-b border-slate-200">
                    <th scope="col" class="px-3 py-3">MSSV</th>
                    <th scope="col" class="min-w-[13rem] px-5 py-3">Thực tập sinh</th>
                    @foreach($days as $day)
                        <th scope="col" class="min-w-[7rem] px-2 py-3 text-center">
                            Thứ {{ $loop->iteration + 1 }}
                            <span class="block text-xs font-normal text-slate-600">{{ $day->format('d/m') }}</span>
                        </th>
                    @endforeach
                    <th scope="col" class="whitespace-nowrap bg-slate-200 px-3 py-3 text-center">Muộn</th>
                    <th scope="col" class="whitespace-nowrap bg-slate-200 px-3 py-3 text-center">Vắng</th>
                </tr>
            </thead>
            <tbody>
                @forelse($candidates as $candidate)
                    @php($week = $rows[$candidate->id])
                    <tr class="border-b border-slate-100">
                        <td class="whitespace-nowrap px-3 py-3 tabular-nums text-slate-600">{{ $candidate->student_code ?: '—' }}</td>
                        <th scope="row" class="px-5 py-3">
                            <a class="font-semibold text-brand-700 underline underline-offset-2" href="{{ route('azmedia.portal.attendance.history', $candidate->id) }}">{{ $candidate->name }}</a>
                            <span class="mt-0.5 block text-xs font-normal text-slate-600">{{ $candidate->email }}</span>
                        </th>
                        @foreach($week as $entry)
                            <td class="border-l border-white px-2 py-3 text-center @include('azmedia.portal.attendance_color', ['status' => $entry['status']])">
                                {{ \App\Actions\AttendanceSchedule::LABELS[$entry['status']] }}
                                @if($entry['time'])
                                    <span class="mt-0.5 block text-xs tabular-nums">{{ $entry['time'] }}</span>
                                @endif
                            </td>
                        @endforeach
                        <td class="px-3 py-3 text-center font-semibold tabular-nums text-amber-800">{{ $week->where('status', 'late')->count() }}</td>
                        <td class="px-3 py-3 text-center font-semibold tabular-nums text-rose-800">{{ $week->where('status', 'absent')->count() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="px-5 py-8 text-slate-600">Không có thực tập sinh trong bảng điểm danh tuần này.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($candidates->hasPages())
        <div class="p-5">{{ $candidates->links() }}</div>
    @endif
</section>
@endsection
