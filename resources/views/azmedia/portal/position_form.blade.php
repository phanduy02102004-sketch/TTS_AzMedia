@php
    $dialogId = $editing ? 'edit-position' : 'add-position';
    $control = 'mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm font-normal text-slate-900 focus:border-brand-700 focus:outline-none focus:ring-1 focus:ring-brand-700';
@endphp

<dialog id="{{ $dialogId }}" aria-labelledby="{{ $dialogId }}-title"
        class="position-dialog fixed inset-y-0 left-auto right-0 m-0 h-[100dvh] max-h-none w-full max-w-[42rem] overflow-hidden border-l border-slate-200 bg-white p-0 text-slate-900">
    <form method="POST" @unless($editing) action="{{ route('azmedia.portal.positions.create') }}" @endunless class="flex h-full flex-col">
        @csrf
        <header class="flex items-center justify-between gap-4 border-b border-slate-200 px-5 py-4 sm:px-7">
            <h2 id="{{ $dialogId }}-title" class="text-lg font-extrabold tracking-tight">{{ $editing ? 'Chỉnh sửa vị trí' : 'Thêm vị trí tuyển dụng' }}</h2>
            <button type="button" data-close-position aria-label="Đóng biểu mẫu"
                    class="inline-grid h-10 w-10 shrink-0 place-items-center rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
            </button>
        </header>

        <div class="flex-1 space-y-6 overflow-y-auto overscroll-contain px-5 py-5 sm:px-7">
            <fieldset class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <legend class="mb-3 text-sm font-extrabold text-slate-900">Thông tin vị trí</legend>
                <label class="text-sm font-semibold text-slate-700 sm:col-span-2">
                    Tên vị trí <span class="text-rose-700" aria-hidden="true">*</span>
                    <input data-position-field type="text" name="title" required maxlength="255" autofocus class="{{ $control }}">
                </label>
                <label class="text-sm font-semibold text-slate-700">
                    Phòng ban <span class="text-rose-700" aria-hidden="true">*</span>
                    <input data-position-field type="text" name="department" required value="{{ $editing ? '' : 'Công nghệ Thông tin' }}" class="{{ $control }}">
                </label>
                <label class="text-sm font-semibold text-slate-700">
                    Phân loại bài test và chuyên môn
                    <select data-position-field name="category" required class="{{ $control }}">
                        @include('azmedia.partials.specialty-options')
                        <option value="general">Chung (General)</option>
                    </select>
                </label>
                <label class="text-sm font-semibold text-slate-700 sm:col-span-2">
                    Địa điểm làm việc <span class="text-rose-700" aria-hidden="true">*</span>
                    <input data-position-field type="text" name="location" required value="{{ $editing ? '' : '84 Nguyễn Hữu Dật, Hải Châu, Đà Nẵng' }}" class="{{ $control }}">
                </label>
            </fieldset>

            <fieldset class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <legend class="mb-3 text-sm font-extrabold text-slate-900">Điều kiện tuyển dụng</legend>
                <label class="text-sm font-semibold text-slate-700">
                    Chỉ tiêu <span class="text-rose-700" aria-hidden="true">*</span>
                    <input data-position-field type="number" name="quantity" min="1" max="50" required value="{{ $editing ? '' : 3 }}" class="{{ $control }}">
                </label>
                <label class="text-sm font-semibold text-slate-700">
                    Hình thức làm việc
                    <select data-position-field name="type" class="{{ $control }}">
                        <option value="part_time">Bán thời gian</option>
                        <option value="full_time">Toàn thời gian</option>
                        <option value="flexible">Linh hoạt theo lịch học</option>
                    </select>
                </label>
                <label class="text-sm font-semibold text-slate-700">
                    Hạn nộp hồ sơ
                    <input data-position-field type="date" name="deadline" value="{{ $editing ? '' : now()->addMonths(2)->format('Y-m-d') }}" class="{{ $control }}">
                </label>
                @if($editing)
                    <label class="text-sm font-semibold text-slate-700">
                        Trạng thái
                        <select data-position-field name="status" class="{{ $control }}">
                            <option value="open">Đang mở tuyển</option>
                            <option value="closed">Đã đóng tuyển</option>
                        </select>
                    </label>
                @endif
                <label class="text-sm font-semibold text-slate-700 sm:col-span-2">
                    Trợ cấp <span class="text-rose-700" aria-hidden="true">*</span>
                    <input data-position-field type="text" name="stipend" required value="{{ $editing ? '' : '3.500.000đ - 5.500.000đ / tháng + Thưởng dự án' }}" class="{{ $control }}">
                </label>
                <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 sm:col-span-2">
                    <input data-position-field type="checkbox" name="is_featured" value="1" class="h-4 w-4 accent-brand-700">
                    Đánh dấu tuyển gấp
                </label>
            </fieldset>

            <fieldset class="grid grid-cols-1 gap-4">
                <legend class="mb-3 text-sm font-extrabold text-slate-900">Nội dung tin tuyển dụng</legend>
                @if($editing)
                    <label class="text-sm font-semibold text-slate-700">
                        Kinh nghiệm
                        <input data-position-field type="text" name="experience_required" class="{{ $control }}">
                    </label>
                @endif
                <label class="text-sm font-semibold text-slate-700">
                    Mô tả công việc <span class="text-rose-700" aria-hidden="true">*</span>
                    <textarea data-position-field name="description" rows="3" required class="{{ $control }}"></textarea>
                </label>
                <label class="text-sm font-semibold text-slate-700">
                    Yêu cầu đầu vào
                    <textarea data-position-field name="requirements" rows="2" class="{{ $control }}"></textarea>
                </label>
                <label class="text-sm font-semibold text-slate-700">
                    Quyền lợi thực tập
                    <textarea data-position-field name="benefits" rows="2" class="{{ $control }}"></textarea>
                </label>
            </fieldset>
        </div>

        <footer class="flex shrink-0 flex-wrap items-center justify-end gap-2 border-t border-slate-200 bg-white px-5 py-4 sm:px-7">
            <button type="button" data-close-position class="min-h-10 rounded-lg border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-100">Hủy</button>
            <button type="submit" class="min-h-10 rounded-lg bg-brand-700 px-4 text-sm font-bold text-white hover:bg-brand-800">{{ $editing ? 'Lưu thay đổi' : 'Lưu và đăng tuyển' }}</button>
        </footer>
    </form>
</dialog>
