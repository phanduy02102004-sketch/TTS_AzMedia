@extends('azmedia.portal.layout')

@section('page_title', 'Vị trí tuyển dụng thực tập sinh')

@push('styles')
<style>
    .positions-workspace { container-type: inline-size; }
    .positions-list { border-spacing: 0; }
    .positions-list td, .positions-list th { overflow-wrap: anywhere; }
    .positions-field-label { display: none; }
    .positions-actions[popover] { inset: auto; right: 1rem; bottom: 1rem; margin: 0; }
    .position-dialog::backdrop { background: rgb(15 23 42 / .56); }

    @container (max-width: 810px) {
        .positions-list, .positions-list tbody { display: block; }
        .positions-list thead {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip-path: inset(50%);
        }
        .positions-list tbody tr {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .85rem 1rem;
            padding: 1rem;
        }
        .positions-list tbody :is(th, td) { padding: 0; }
        .positions-name, .positions-empty { grid-column: 1 / -1; }
        .positions-field-label { display: block; margin-bottom: .25rem; }
        .positions-list .positions-location { grid-column: 1 / -1; }
    }
</style>
@endpush

@section('portal_content')
<section class="positions-workspace rounded-2xl border border-slate-200 bg-white" aria-labelledby="positions-list-title">
    <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-3 px-4 py-5 sm:px-6">
        <div>
            <h2 id="positions-list-title" class="text-xl font-extrabold tracking-tight text-slate-950">Danh sách vị trí</h2>
            <p class="mt-1 text-sm text-slate-600">{{ $positions->count() }} vị trí{{ $search !== '' ? ' khớp tìm kiếm' : '' }}</p>
        </div>
        <button type="button" data-add-position class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-brand-700 px-4 text-sm font-bold text-white hover:bg-brand-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Thêm vị trí
        </button>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 border-y border-slate-200 bg-slate-50/70 px-4 py-3 sm:px-6">
        <nav class="flex flex-wrap items-center gap-1" aria-label="Lọc trạng thái tuyển dụng">
            @foreach(['' => 'Tất cả', 'open' => 'Đang mở', 'closed' => 'Đã đóng'] as $value => $label)
                <a href="{{ route('azmedia.portal.positions', array_filter(['q' => $search, 'status' => $value], fn ($filter) => $filter !== '')) }}"
                   @if($status === $value) aria-current="page" @endif
                   class="inline-flex min-h-9 items-center gap-1.5 whitespace-nowrap rounded-lg px-2.5 text-sm font-semibold focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-700 {{ $status === $value ? 'bg-brand-100 text-brand-900' : 'text-slate-700 hover:bg-slate-200' }}">
                    {{ $label }}
                    <span class="text-xs tabular-nums">{{ $counts[$value] }}</span>
                </a>
            @endforeach
        </nav>
        <form method="GET" action="{{ route('azmedia.portal.positions') }}" role="search" class="flex w-full items-center gap-2 sm:w-auto">
            @if($status !== '')<input type="hidden" name="status" value="{{ $status }}">@endif
            <div class="relative min-w-0 flex-1">
                <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-500" aria-hidden="true"></i>
                <input type="search" name="q" maxlength="150" aria-label="Tìm vị trí tuyển dụng" value="{{ $search }}" placeholder="Tên vị trí, phòng ban, địa điểm"
                       class="min-h-9 w-full rounded-lg border border-slate-300 bg-white pl-8 pr-3 text-sm text-slate-900 placeholder:text-slate-500 focus:border-brand-700 focus:outline-none focus:ring-1 focus:ring-brand-700 sm:w-64">
            </div>
            <button class="min-h-9 rounded-lg border border-slate-300 bg-white px-3 text-sm font-semibold hover:bg-slate-100">Tìm</button>
        </form>
    </div>

    <table role="table" class="positions-list w-full table-fixed text-left text-sm">
        <thead role="rowgroup" class="text-xs text-slate-600">
            <tr role="row" class="bg-white">
                <th role="columnheader" scope="col" class="w-[31%] border-b border-slate-200 py-3 pl-6 pr-3">Vị trí</th>
                <th role="columnheader" scope="col" class="w-[23%] border-b border-slate-200 px-3 py-3">Nơi làm việc</th>
                <th role="columnheader" scope="col" class="w-[17%] border-b border-slate-200 px-3 py-3">Trợ cấp</th>
                <th role="columnheader" scope="col" class="w-[13%] border-b border-slate-200 px-3 py-3">Hồ sơ / Chỉ tiêu</th>
                <th role="columnheader" scope="col" class="border-b border-slate-200 px-3 py-3">
                    <div class="flex items-center justify-between gap-2 pr-3">
                        <span>Trạng thái</span><span class="sr-only">và thao tác</span>
                    </div>
                </th>
            </tr>
        </thead>
        <tbody role="rowgroup" class="divide-y divide-slate-200">
            @forelse($positions as $position)
                <tr role="row" class="hover:bg-slate-50/70">
                    <th role="rowheader" scope="row" class="positions-name py-4 pl-6 pr-3 align-top">
                        <a href="{{ route('azmedia.job.detail', $position->slug) }}" target="_blank" rel="noopener"
                           class="block text-sm font-bold leading-snug text-slate-950 hover:text-brand-800 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-700">
                            {{ $position->title }}
                        </a>
                        <div class="mt-1.5 flex flex-wrap items-center gap-2">
                            @if($position->category)
                                <span class="text-xs font-semibold uppercase tracking-wide text-slate-600">{{ $position->category }}</span>
                            @endif
                            @if($position->is_featured)
                                <span class="rounded bg-rose-100 px-1.5 py-0.5 text-xs font-semibold text-rose-900">Tuyển gấp</span>
                            @endif
                        </div>
                    </th>
                    <td role="cell" class="positions-location px-3 py-4 align-top">
                        <span class="positions-field-label text-xs font-medium text-slate-600">Nơi làm việc</span>
                        <span class="block font-semibold text-slate-800">{{ $position->department }}</span>
                        <span class="mt-1 block text-xs leading-relaxed text-slate-600">{{ $position->location ?: 'Chưa cập nhật địa điểm' }}</span>
                    </td>
                    <td role="cell" class="px-3 py-4 align-top">
                        <span class="positions-field-label text-xs font-medium text-slate-600">Trợ cấp</span>
                        <span class="text-sm font-medium leading-snug text-slate-700">{{ $position->stipend ?: '—' }}</span>
                    </td>
                    <td role="cell" class="px-3 py-4 align-top">
                        <span class="positions-field-label text-xs font-medium text-slate-600">Hồ sơ / Chỉ tiêu</span>
                        <span class="whitespace-nowrap tabular-nums" aria-label="{{ $position->applications_count }} hồ sơ, chỉ tiêu {{ $position->quantity }}">
                            <strong class="font-extrabold text-slate-950">{{ $position->applications_count }}</strong>
                            <span class="px-0.5 text-slate-500">/</span><span class="text-slate-700">{{ $position->quantity }}</span>
                        </span>
                    </td>
                    <td role="cell" class="py-3 pl-3 pr-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="inline-flex w-max items-center gap-1.5 whitespace-nowrap rounded-md px-2 py-1 text-xs font-semibold {{ $position->status === 'open' ? 'bg-emerald-100 text-emerald-900' : 'bg-slate-100 text-slate-700' }}">
                                <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full {{ $position->status === 'open' ? 'bg-emerald-700' : 'bg-slate-500' }}"></span>
                                {{ $position->status === 'open' ? 'Đang mở' : 'Đã đóng' }}
                            </span>
                            <div class="inline-flex items-center gap-1">
                                <button type="button" data-position='@json($position)' data-update-url="{{ route('azmedia.portal.positions.update', $position->id) }}"
                                        aria-label="Sửa {{ $position->title }}" class="min-h-9 rounded px-2 text-sm font-semibold text-brand-800 hover:bg-brand-50 hover:underline">Sửa</button>
                                <button type="button" popovertarget="position-actions-{{ $position->id }}"
                                        aria-label="Thao tác khác cho {{ $position->title }}" class="inline-grid min-h-9 min-w-9 place-items-center rounded-lg text-slate-700 hover:bg-slate-100">
                                    <i class="fa-solid fa-ellipsis" aria-hidden="true"></i>
                                </button>
                                <div id="position-actions-{{ $position->id }}" popover class="positions-actions w-48 space-y-0.5 rounded-xl border border-slate-200 bg-white p-1.5 text-sm text-slate-800 shadow-lg">
                                    <a href="{{ route('azmedia.job.detail', $position->slug) }}" target="_blank" rel="noopener" class="block rounded-md px-3 py-2 hover:bg-slate-100">
                                        <i class="fa-solid fa-arrow-up-right-from-square mr-1.5 w-4 text-center" aria-hidden="true"></i> Xem tin
                                    </a>
                                    <a href="{{ route('azmedia.portal.positions.toggle', $position->id) }}" class="block rounded-md px-3 py-2 hover:bg-slate-100">
                                        <i class="fa-solid {{ $position->status === 'open' ? 'fa-pause' : 'fa-play' }} mr-1.5 w-4 text-center" aria-hidden="true"></i>
                                        {{ $position->status === 'open' ? 'Đóng tuyển' : 'Mở lại tuyển' }}
                                    </a>
                                    @if(!$position->applications_count)
                                        <form method="POST" action="{{ route('azmedia.portal.positions.delete', $position->id) }}" data-delete-position="{{ $position->title }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="block w-full rounded-md px-3 py-2 text-left font-semibold text-rose-800 hover:bg-rose-50">
                                                <i class="fa-solid fa-trash-can mr-1.5 w-4 text-center" aria-hidden="true"></i> Xóa vị trí
                                            </button>
                                        </form>
                                    @else
                                        <p class="border-t border-slate-100 px-3 py-2 text-xs leading-relaxed text-slate-600">Vị trí đã có hồ sơ. Có thể đóng tuyển để giữ lịch sử.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr role="row">
                    <td role="cell" colspan="5" class="positions-empty px-6 py-12 text-center">
                        <p class="font-bold text-slate-900">{{ $search !== '' || $status !== '' ? 'Không tìm thấy vị trí phù hợp' : 'Chưa có vị trí tuyển dụng' }}</p>
                        @if($search !== '' || $status !== '')
                            <a href="{{ route('azmedia.portal.positions') }}" class="mt-2 inline-block font-semibold text-brand-800 underline underline-offset-2">Xóa bộ lọc</a>
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>

@include('azmedia.portal.position_form', ['editing' => false])
@include('azmedia.portal.position_form', ['editing' => true])
@endsection

@push('scripts')
<script>
    (() => {
        const addDialog = document.getElementById('add-position');
        const editDialog = document.getElementById('edit-position');
        const editForm = editDialog.querySelector('form');

        document.querySelector('[data-add-position]').addEventListener('click', () => addDialog.showModal());
        document.querySelectorAll('[data-close-position]').forEach((button) => {
            button.addEventListener('click', () => button.closest('dialog').close());
        });
        document.querySelectorAll('[data-position]').forEach((button) => {
            button.addEventListener('click', () => {
                const position = JSON.parse(button.dataset.position);
                editForm.action = button.dataset.updateUrl;
                for (const field of editForm.querySelectorAll('[data-position-field]')) {
                    const value = position[field.name] ?? '';
                    if (field.type === 'checkbox') {
                        field.checked = Number(value) === 1;
                    } else {
                        if (field.tagName === 'SELECT') {
                            field.querySelector('[data-extra-option]')?.remove();
                            if (value && ![...field.options].some((option) => option.value === value)) {
                                const option = new Option(value, value);
                                option.dataset.extraOption = '';
                                field.add(option);
                            }
                        }
                        field.value = field.type === 'date' ? String(value).slice(0, 10) : value;
                    }
                }
                editDialog.showModal();
            });
        });

        document.querySelectorAll('[popovertarget]').forEach((button) => {
            const popover = document.getElementById(button.getAttribute('popovertarget'));
            if (!popover) return;
            popover.addEventListener('toggle', (event) => {
                if (event.newState !== 'open') return;
                const rect = button.getBoundingClientRect();
                const gap = 6;
                const edge = 12;
                const above = rect.bottom + gap + popover.offsetHeight > window.innerHeight - edge;
                popover.style.left = Math.max(edge, rect.right - popover.offsetWidth) + 'px';
                popover.style.top = Math.max(edge, above ? rect.top - gap - popover.offsetHeight : rect.bottom + gap) + 'px';
                popover.style.bottom = 'auto';
                popover.style.right = 'auto';
            });
            document.querySelector('main').addEventListener('scroll', () => {
                if (popover.matches(':popover-open')) popover.hidePopover();
            }, { passive: true });
        });
        document.querySelectorAll('[data-delete-position]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (!window.confirm('Xóa vị trí “' + form.dataset.deletePosition + '”?')) event.preventDefault();
            });
        });
    })();
</script>
@endpush
