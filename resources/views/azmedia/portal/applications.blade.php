@extends('azmedia.portal.layout')

@section('page_title', 'Danh Sách Hồ Sơ Ứng Tuyển (Applications)')

@section('portal_content')

<div class="space-y-6">
    <!-- Filters & Search Toolbar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <form action="{{ route('azmedia.portal.applications') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <!-- Search Keyword -->
            <div>
                <label for="application-search" class="block text-xs font-bold text-slate-700 mb-1">Tìm kiếm ứng viên:</label>
                <input id="application-search" type="search" name="search" value="{{ request('search') }}" placeholder="Tên, email, SĐT, MSSV, mã hồ sơ…"
                       class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-brand-500 focus:outline-none">
            </div>

            <!-- Filter Status -->
            <div>
                <label for="application-status" class="block text-xs font-bold text-slate-700 mb-1">Trạng thái hồ sơ:</label>
                <select id="application-status" name="status" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 bg-white focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    <option value="all">Tất cả trạng thái</option>
                    <option value="applied" {{ request('status') == 'applied' ? 'selected' : '' }}>Mới nộp (Applied)</option>
                    <option value="screening" {{ request('status') == 'screening' ? 'selected' : '' }}>Duyệt CV (Screening)</option>
                    <option value="test_sent" {{ request('status') == 'test_sent' ? 'selected' : '' }}>Đã gửi bài Test</option>
                    <option value="tested" {{ request('status') == 'tested' ? 'selected' : '' }}>Đã hoàn thành Test</option>
                    <option value="interviewing" {{ request('status') == 'interviewing' ? 'selected' : '' }}>Đang phỏng vấn</option>
                    <option value="offered" {{ request('status') == 'offered' ? 'selected' : '' }}>Nhận thực tập (Offered)</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Từ chối (Rejected)</option>
                </select>
            </div>

            <!-- Filter Position -->
            <div>
                <label for="application-position" class="block text-xs font-bold text-slate-700 mb-1">Vị trí tuyển dụng:</label>
                <select id="application-position" name="position_id" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 bg-white focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    <option value="all">Tất cả vị trí</option>
                    @foreach($positions as $p)
                        <option value="{{ $p->id }}" {{ request('position_id') == $p->id ? 'selected' : '' }}>{{ $p->title }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="application-university" class="block text-xs font-bold text-slate-700 mb-1">Trường học</label>
                <select id="application-university" name="university" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 bg-white focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    <option value="all">Tất cả trường</option>
                    @foreach($universities as $university)
                        <option value="{{ $university }}" {{ request('university') === $university ? 'selected' : '' }}>{{ $university }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Actions -->
            <div class="flex flex-wrap justify-end gap-2 sm:col-span-2 xl:col-span-4">
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition">
                    <i class="fa-solid fa-filter mr-1"></i> Lọc hồ sơ
                </button>
                <a href="{{ route('azmedia.portal.applications') }}" class="px-3 py-2.5 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 text-xs font-bold transition" aria-label="Xóa bộ lọc" title="Xóa bộ lọc">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Applications Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-extrabold text-base text-slate-900">Danh Sách Ứng Viên Tuyển Dụng</h3>
            <span class="text-xs text-slate-500">{{ $applications->total() }} hồ sơ</span>
        </div>

        <div class="overflow-x-auto" tabindex="0" role="region" aria-label="Danh sách hồ sơ ứng tuyển, cuộn ngang để xem thêm cột">
            <table class="w-full min-w-[1626px] table-fixed border-collapse text-left text-xs text-slate-700">
                <colgroup>
                    <col style="width: 52px">
                    <col style="width: 140px">
                    <col style="width: 96px">
                    <col style="width: 110px">
                    <col style="width: 128px">
                    <col style="width: 130px">
                    <col style="width: 85px">
                    <col style="width: 175px">
                    <col style="width: 185px">
                    <col style="width: 125px">
                    <col style="width: 210px">
                    <col style="width: 190px">
                </colgroup>
                <thead class="bg-lime-400 text-slate-950 uppercase text-[11px] font-black">
                    <tr>
                        <th class="border border-slate-500 py-3 px-3 text-center">STT</th>
                        <th class="border border-slate-500 py-3 px-3">Họ và tên</th>
                        <th class="border border-slate-500 py-3 px-3 text-center">Ngày sinh</th>
                        <th class="border border-slate-500 py-3 px-3 text-center">Mã số sinh viên</th>
                        <th class="border border-slate-500 py-3 px-3 text-center">Trạng thái</th>
                        <th class="border border-slate-500 py-3 px-3">Ngành</th>
                        <th class="border border-slate-500 py-3 px-3">Lớp</th>
                        <th class="border border-slate-500 py-3 px-3">Trường</th>
                        <th class="border border-slate-500 py-3 px-3">Email</th>
                        <th class="border border-slate-500 py-3 px-3">Số điện thoại</th>
                        <th class="border border-slate-500 py-3 px-3">Vị trí</th>
                        <th class="border border-slate-500 py-3 px-3 text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="font-medium">
                    @forelse($applications as $index => $app)
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-orange-50 transition">
                            <td class="border border-slate-300 py-3 px-3 text-center">{{ $applications->firstItem() + $index }}</td>
                            <td class="border border-slate-300 py-3 px-3 font-bold text-slate-950">
                                <a href="{{ route('azmedia.portal.candidate.detail', $app->id) }}" class="hover:text-brand-600 transition">
                                    {{ $app->candidate->name }}
                                </a>
                            </td>
                            <td class="border border-slate-300 py-3 px-3 text-center whitespace-nowrap">
                                {{ $app->candidate->birth_date ? \Illuminate\Support\Carbon::parse($app->candidate->birth_date)->format('d/m/Y') : '—' }}
                            </td>
                            <td class="border border-slate-300 py-3 px-3 text-center whitespace-nowrap">
                                {{ $app->candidate->student_code ?: '—' }}
                            </td>
                            @php $badge = $app->status_badge; @endphp
                            <td class="border border-slate-300 py-3 px-3 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 rounded-full border px-2 py-1 text-[10px] font-bold {{ $badge['class'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ $badge['label'] }}
                                </span>
                            </td>
                            <td class="border border-slate-300 py-3 px-3 whitespace-nowrap">
                                {{ $app->candidate->major ?: '—' }}
                            </td>
                            <td class="border border-slate-300 py-3 px-3 whitespace-nowrap">
                                {{ $app->candidate->class_name ?: '—' }}
                            </td>
                            <td class="border border-slate-300 py-3 px-3 whitespace-nowrap">
                                {{ $app->candidate->university ?: '—' }}
                            </td>
                            <td class="border border-slate-300 py-3 px-3">
                                @if($app->candidate->email)
                                    <a href="mailto:{{ $app->candidate->email }}" class="break-words text-blue-700 underline decoration-blue-300 underline-offset-2 hover:text-blue-900">
                                        {{ $app->candidate->email }}
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="border border-slate-300 py-3 px-3 whitespace-nowrap">
                                {{ $app->candidate->phone ?: '—' }}
                            </td>
                            <td class="border border-slate-300 py-3 px-3 whitespace-nowrap">
                                {{ $app->position->title }}
                            </td>
                            <td class="border border-slate-300 py-3 px-3 text-center whitespace-nowrap">
                                <a href="{{ route('azmedia.portal.candidate.cv', $app->id) }}" target="_blank"
                                   class="px-2.5 py-1.5 rounded-lg bg-orange-50 text-brand-700 hover:bg-orange-100 font-bold transition" title="Xem CV PDF">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </a>
                                @if($app->testResult && $app->testResult->completed_at)
                                    <a href="{{ route('azmedia.portal.candidate.test.pdf', $app->id) }}" target="_blank"
                                       class="px-2.5 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-bold transition" title="Xem PDF Bài Test (6 bài)">
                                        <i class="fa-solid fa-file-lines"></i>
                                    </a>
                                @endif
                                <a href="{{ route('azmedia.portal.candidate.detail', $app->id) }}"
                                   class="px-3 py-1.5 rounded-lg bg-slate-900 text-white hover:bg-slate-800 font-bold transition">
                                    Xem chi tiết
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="border border-slate-300 py-12 text-center text-slate-400 italic">
                                Không tìm thấy ứng viên nào phù hợp với điều kiện tìm kiếm.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-6 border-t border-slate-100">
            {{ $applications->links() }}
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    /* Applications workbench: keep the data model intact while making scan paths explicit. */
    main { background: #f8fafc; }
    main > .space-y-6 { max-width: 1600px; margin: 0 auto; }
    main > .space-y-6 > .bg-white:first-child {
        border-radius: 20px;
        border-color: #e2e8f0;
        box-shadow: 0 10px 28px rgba(15, 23, 42, .055);
    }
    main > .space-y-6 > .bg-white:first-child form { gap: 14px; }
    main > .space-y-6 > .bg-white:first-child label {
        margin-bottom: 7px;
        color: #475569;
        font-size: 11px;
        letter-spacing: .015em;
    }
    main > .space-y-6 > .bg-white:first-child input,
    main > .space-y-6 > .bg-white:first-child select {
        min-height: 44px;
        border-radius: 12px;
        border-color: #dbe3ee;
        background: #f8fafc;
        font-size: 13px;
        color: #334155;
    }
    main > .space-y-6 > .bg-white:first-child input:focus,
    main > .space-y-6 > .bg-white:first-child select:focus {
        background: #fff;
        border-color: #fb923c;
        box-shadow: 0 0 0 4px rgba(251, 146, 60, .13);
    }
    main > .space-y-6 > .bg-white:first-child button {
        min-height: 42px;
        border-radius: 12px;
        padding-left: 18px;
        padding-right: 18px;
        box-shadow: 0 6px 14px rgba(15, 23, 42, .12);
    }
    main > .space-y-6 > .bg-white:nth-child(2) {
        overflow: hidden;
        border-radius: 20px;
        border-color: #e2e8f0;
        box-shadow: 0 10px 28px rgba(15, 23, 42, .055);
    }
    main > .space-y-6 > .bg-white:nth-child(2) > div:first-child {
        min-height: 76px;
        padding: 20px 24px;
        border-color: #eef2f7;
    }
    main > .space-y-6 > .bg-white:nth-child(2) h3 {
        font-size: 17px;
        letter-spacing: -.025em;
    }
    main > .space-y-6 > .bg-white:nth-child(2) > div:first-child > span {
        border-radius: 999px;
        padding: 6px 10px;
        background: #fff7ed;
        color: #c2410c;
        font-weight: 700;
    }
    main > .space-y-6 > .bg-white:nth-child(2) table { border-collapse: separate; border-spacing: 0; }
    main > .space-y-6 > .bg-white:nth-child(2) thead { background: #f8fafc; color: #64748b; }
    main > .space-y-6 > .bg-white:nth-child(2) th {
        border: 0;
        border-bottom: 1px solid #e2e8f0;
        padding-top: 14px;
        padding-bottom: 14px;
        font-size: 10px;
        letter-spacing: .055em;
    }
    main > .space-y-6 > .bg-white:nth-child(2) td {
        border: 0;
        border-bottom: 1px solid #edf1f5;
        padding-top: 15px;
        padding-bottom: 15px;
        color: #475569;
        vertical-align: middle;
    }
    main > .space-y-6 > .bg-white:nth-child(2) tbody tr { background: #fff !important; }
    main > .space-y-6 > .bg-white:nth-child(2) tbody tr:hover { background: #fffaf5 !important; }
    main > .space-y-6 > .bg-white:nth-child(2) tbody tr:last-child td { border-bottom: 0; }
    main > .space-y-6 > .bg-white:nth-child(2) td:nth-child(2) { color: #0f172a; }
    main > .space-y-6 > .bg-white:nth-child(2) td a { text-underline-offset: 3px; }
    main > .space-y-6 > .bg-white:nth-child(2) td:last-child a:last-child {
        border-radius: 9px;
        padding: 8px 12px;
        box-shadow: 0 3px 8px rgba(15, 23, 42, .08);
    }
    main > .space-y-6 > .bg-white:nth-child(2) > div:last-child { border-color: #eef2f7; }
    @media (max-width: 767px) {
        main > .space-y-6 > .bg-white:first-child,
        main > .space-y-6 > .bg-white:nth-child(2) { border-radius: 16px; }
        main > .space-y-6 > .bg-white:first-child { padding: 16px; }
    }
    @media (prefers-reduced-motion: reduce) {
        main *, main *::before, main *::after { transition-duration: .01ms !important; }
    }
</style>
@endpush
