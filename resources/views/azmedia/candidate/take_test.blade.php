@extends('azmedia.layouts.app')

@section('title', 'Bài Đánh Giá Năng Lực Toàn Diện AZHR - ' . $application->candidate->name)

@push('styles')
<style>
    :root {
        --test-ink: #132238;
        --test-muted: #64748b;
        --test-line: #dbe4ee;
        --test-surface: #ffffff;
        --test-canvas: #f4f7fb;
        --test-accent: #e85d04;
        --test-accent-dark: #b94500;
    }

    #candidate-test-shell {
        background: var(--test-canvas);
        color: var(--test-ink);
        min-height: 100vh;
    }

    #candidate-test-shell .max-w-5xl,
    #candidate-test-shell .max-w-4xl {
        width: 100%;
        max-width: 1360px;
        margin-left: auto;
        margin-right: auto;
    }

    #candidate-test-shell > .sticky {
        width: 100%;
    }

    #candidate-test-shell .sticky {
        top: 0;
        background: rgba(19, 34, 56, .97);
        border-bottom: 1px solid rgba(255,255,255,.12);
        box-shadow: 0 10px 24px rgba(15, 23, 42, .12);
        backdrop-filter: blur(12px);
    }

    #candidate-test-shell .sticky > div:first-child {
        padding-top: 14px;
        padding-bottom: 12px;
    }

    #candidate-test-shell .step-tab {
        min-height: 46px;
        border: 1px solid rgba(255,255,255,.12);
        background: rgba(255,255,255,.06);
        color: #cbd5e1;
        text-align: left;
        justify-content: flex-start;
        padding: 8px 14px;
    }

    #candidate-test-shell .step-tab:hover {
        background: rgba(255,255,255,.12);
        color: #fff;
    }

    #candidate-test-shell .step-tab.active {
        background: var(--test-accent);
        border-color: var(--test-accent);
        box-shadow: 0 8px 18px rgba(232, 93, 4, .25);
    }

    #candidate-test-shell .bg-gradient-to-r.from-orange-500 {
        background: var(--test-ink);
        border: 1px solid #263b56;
        border-radius: 20px;
        box-shadow: 0 16px 30px rgba(19, 34, 56, .16);
    }

    #candidate-test-shell .bg-white.rounded-3xl {
        border-radius: 16px;
        border-color: var(--test-line);
        box-shadow: 0 8px 22px rgba(19, 34, 56, .045);
    }

    #candidate-test-shell .bg-white.rounded-3xl.p-6,
    #candidate-test-shell .bg-white.rounded-3xl.p-7 {
        padding: 24px;
    }

    #candidate-test-shell select,
    #candidate-test-shell input:not([type="radio"]):not([type="checkbox"]),
    #candidate-test-shell textarea {
        border-color: #cbd7e5;
        border-radius: 10px;
        background: #fff;
        color: var(--test-ink);
    }

    #candidate-test-shell select:focus,
    #candidate-test-shell input:focus,
    #candidate-test-shell textarea:focus {
        border-color: var(--test-accent);
        box-shadow: 0 0 0 3px rgba(232, 93, 4, .14);
        outline: none;
    }

    #candidate-test-shell .space-y-3 > div,
    #candidate-test-shell .space-y-4 > div {
        border-radius: 12px;
    }

    #candidate-test-shell button,
    #candidate-test-shell a {
        transition: transform .18s ease, box-shadow .18s ease, background-color .18s ease, border-color .18s ease;
    }

    #candidate-test-shell button:hover,
    #candidate-test-shell a:hover {
        transform: translateY(-1px);
    }

    #candidate-test-shell button:focus-visible,
    #candidate-test-shell a:focus-visible,
    #candidate-test-shell select:focus-visible,
    #candidate-test-shell textarea:focus-visible,
    #candidate-test-shell input:focus-visible {
        outline: 3px solid rgba(232, 93, 4, .4);
        outline-offset: 3px;
    }

    #candidate-test-shell #submit_test_btn {
        background: var(--test-accent);
        box-shadow: 0 10px 18px rgba(232, 93, 4, .22);
    }

    #candidate-test-shell #submit_test_btn:hover {
        background: var(--test-accent-dark);
        box-shadow: 0 14px 24px rgba(232, 93, 4, .28);
    }

    @media (max-width: 640px) {
        #candidate-test-shell .sticky {
            position: relative;
        }

        #candidate-test-shell .sticky > div:first-child {
            align-items: flex-start;
        }

        #candidate-test-shell .sticky h1 {
            white-space: normal;
            line-height: 1.35;
        }

        #candidate-test-shell .step-tab {
            min-height: 40px;
            padding: 7px 11px;
        }

        #candidate-test-shell .max-w-4xl {
            padding-top: 20px;
            padding-bottom: 28px;
        }

        #candidate-test-shell .bg-white.rounded-3xl.p-6,
        #candidate-test-shell .bg-white.rounded-3xl.p-7 {
            padding: 18px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #candidate-test-shell *,
        #candidate-test-shell *::before,
        #candidate-test-shell *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
        }
    }

    .step-tab.active {
        background: linear-gradient(135deg, #ea580c 0%, #f97316 100%);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(234, 88, 12, 0.25);
    }
    .wheel-chart-shadow {
        position: relative;
        isolation: isolate;
    }

    .wheel-chart-shadow::before {
        content: "";
        position: absolute;
        z-index: -1;
        inset: 1.36%;
        border-radius: 50%;
        box-shadow: 0 12px 26px rgba(15, 23, 42, .19);
        pointer-events: none;
    }

    .mbti-axis-track {
        position: relative;
        height: 0.625rem;
        border-radius: 9999px;
        background: linear-gradient(to right, #4338ca var(--mbti-left-share, 50%), #0f766e var(--mbti-left-share, 50%));
    }

    .mbti-axis-track::after {
        content: "";
        position: absolute;
        inset-block: -2px;
        left: calc(50% - 1px);
        border-left: 2px solid white;
    }

    .mbti-axis-left, .mbti-axis[data-leading="left"] .mbti-axis-status { color: #3730a3; }
    .mbti-axis-right, .mbti-axis[data-leading="right"] .mbti-axis-status { color: #115e59; }
    .mbti-axis[data-leading="tie"] .mbti-axis-status { color: #475569; }

    .slider-range::-webkit-slider-thumb {
        appearance: none;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #ea580c;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
</style>
@endpush

@section('content')

<div id="candidate-test-shell">

<!-- Header thanh tiến trình & đồng hồ -->
<div class="sticky top-20 z-40 bg-slate-900 text-white shadow-lg border-b border-slate-800">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row justify-between items-center gap-3">
        <div>
            <div class="text-[11px] text-brand-400 font-bold uppercase tracking-wider flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                Quy Trình Đánh Giá Năng Lực Ứng Viên Thực Tập Sinh • AZ Media
            </div>
            <h1 class="text-base sm:text-lg font-extrabold truncate text-white">
                {{ $application->candidate->name }} — {{ $application->position->title }}
            </h1>
        </div>

        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-slate-300 border border-white/10">
                <i class="fa-solid fa-clock-rotate-left text-brand-400"></i> Không giới hạn thời gian làm bài
            </span>
        </div>
    </div>

    <!-- Điều hướng 6 bài đánh giá -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 pb-3 pt-1">
        @php
            $assessmentSteps = [1 => 'NLP', 2 => 'DISC', 3 => 'MBTI', 4 => 'Bánh xe cuộc đời', 5 => 'Hoài bão & động cơ', 6 => 'AZ Media'];
        @endphp
        <nav aria-label="Các bài đánh giá" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2">
            @foreach($assessmentSteps as $step => $label)
                <button type="button" onclick="switchTab({{ $step }})" id="tab_btn_{{ $step }}" aria-controls="section_{{ $step }}"
                        @if($step === 1) aria-current="step" @endif
                        class="step-tab {{ $step === 1 ? 'active' : '' }} flex items-center gap-1.5 rounded-xl bg-slate-800 px-3 py-2 text-xs font-bold text-slate-300 transition">
                    {{ $step }}. {{ $label }}
                </button>
            @endforeach
        </nav>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
    <!-- Banner Nhóm Zalo Hỗ Trợ Làm Bài Test & Nhận Thông Báo -->
    <div class="mb-6 p-4 rounded-2xl bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-blue-600 text-white font-extrabold flex items-center justify-center text-sm shadow flex-shrink-0">
                Zalo
            </div>
            <div>
                <h4 class="font-extrabold text-xs sm:text-sm text-emerald-950 flex items-center gap-1.5">
                    Nhóm Zalo Ứng Tuyển: <span class="text-blue-700">AZ HR - ỨNG TUYỂN</span>
                </h4>
                <p class="text-[11px] text-emerald-800">
                    Tham gia nhóm Zalo để được giải đáp thắc mắc, tham khảo tài liệu hướng dẫn và nhận thông báo phỏng vấn nhanh nhất!
                </p>
            </div>
        </div>
        <a href="https://zalo.me/g/fcypks402" target="_blank"
           class="px-4 py-2.5 rounded-xl text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white shadow transition flex items-center gap-1.5 flex-shrink-0">
            <i class="fa-solid fa-comments"></i> Tham Gia Nhóm Zalo
        </a>
    </div>

    <form id="test_form" novalidate
          action="{{ route('azmedia.candidate.test.submit', $application->application_code) }}"
          data-autosave-url="{{ route('azmedia.candidate.test.autosave', $application->application_code) }}"
          method="POST">
        @csrf
        <input type="hidden" name="time_spent" id="time_spent_input" value="0">
        <p id="autosave_status" class="mb-4 text-xs font-semibold text-slate-500" role="status" aria-live="polite">
            Câu trả lời sẽ tự động lưu khi bạn thay đổi.
        </p>

        <!-- Bài 1 · NLP -->
        <div id="section_1" class="space-y-6">
            <div id="nlp-test" class="pt-2 scroll-mt-24">
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-8 h-8 rounded-xl bg-orange-100 text-brand-600 flex items-center justify-center text-sm font-black">1</span>
                    <div>
                        <h2 class="font-black text-slate-900 text-sm sm:text-base">NLP · Cách tiếp nhận thông tin</h2>
                        <p class="text-xs text-slate-500">Đánh giá 4 phong cách tiếp nhận: Visual (Hình ảnh), Auditory (Nghe), Kinesthetic (Cảm giác), Auditory Digital (Logic).</p>
                    </div>
                </div>

                <div class="p-3 bg-amber-50 rounded-2xl text-xs flex flex-wrap gap-3 border border-amber-200 font-medium text-amber-900 mb-4">
                    <span>Thang điểm đánh giá:</span>
                    <span>⭐ <strong>4</strong> = Miêu tả đúng nhất</span>
                    <span>• <strong>3</strong> = Khá đúng</span>
                    <span>• <strong>2</strong> = Đúng</span>
                    <span>• <strong>1</strong> = Ít đúng nhất</span>
                </div>
            </div>

            @php
                $nlpQuestions = [
                    1 => [
                        'title' => 'Bạn thường đưa ra quyết định quan trọng dựa trên:',
                        'options' => [
                            ['code' => 'K', 'text' => 'Cảm tính và cảm nhận từ bên trong bản thân', 'badge' => 'Cảm tính'],
                            ['code' => 'A', 'text' => 'Những điều mà người khác nói và trao đổi với bạn', 'badge' => 'Nghe lời khuyên'],
                            ['code' => 'V', 'text' => 'Những điều mà (mình nhìn thấy) bạn cho là tốt nhất cho bản thân', 'badge' => 'Nhìn nhận'],
                            ['code' => 'Ad', 'text' => 'Những thông tin, dữ liệu, những dẫn chứng số liệu cụ thể', 'badge' => 'Logic & Dẫn chứng']
                        ]
                    ],
                    2 => [
                        'title' => 'Trong các buổi tranh luận hoặc trao đổi nhóm, bạn dễ bị tác động nhất bởi:',
                        'options' => [
                            ['code' => 'A', 'text' => 'Giọng điệu, ngữ điệu âm thanh của người khác', 'badge' => 'Giọng điệu'],
                            ['code' => 'V', 'text' => 'Liệu bạn có thể nhìn thấy được quan điểm/hình dung của người khác hay không', 'badge' => 'Hình dung'],
                            ['code' => 'Ad', 'text' => 'Tính logic, mạch lạc và chứng cứ trong lời tranh luận của người khác', 'badge' => 'Tính logic'],
                            ['code' => 'K', 'text' => 'Cảm xúc và năng lượng tinh thần của người khác', 'badge' => 'Cảm xúc']
                        ]
                    ],
                    3 => [
                        'title' => 'Điều gì bạn cảm thấy hài lòng nhất về bản thân khi xuất hiện trước mọi người:',
                        'options' => [
                            ['code' => 'V', 'text' => 'Cách bạn ăn mặc, phối đồ và diện mạo bên ngoài gọn gàng', 'badge' => 'Trang phục & Diện mạo'],
                            ['code' => 'K', 'text' => 'Cách bạn chia sẻ cảm xúc chân thành và kết nối với mọi người', 'badge' => 'Sự chân thành'],
                            ['code' => 'Ad', 'text' => 'Cách bạn dùng từ ngữ chính xác, lập luận chặt chẽ', 'badge' => 'Ngôn từ chuẩn xác'],
                            ['code' => 'A', 'text' => 'Giọng nói truyền cảm, âm lượng dễ nghe của bạn', 'badge' => 'Chất giọng']
                        ]
                    ],
                    4 => [
                        'title' => 'Trong cuộc sống hàng ngày, bạn cảm thấy thật dễ dàng khi:',
                        'options' => [
                            ['code' => 'A', 'text' => 'Điều chỉnh âm lượng và giai điệu của âm thanh sao cho hay nhất', 'badge' => 'Âm thanh'],
                            ['code' => 'Ad', 'text' => 'Chọn lựa những thông tin có giá trị nhất, logic nhất trong một chủ đề', 'badge' => 'Chắt lọc thông tin'],
                            ['code' => 'K', 'text' => 'Chọn những đồ đạc, chỗ ngồi bạn cảm thấy thoải mái và dễ chịu nhất', 'badge' => 'Sự thoải mái'],
                            ['code' => 'V', 'text' => 'Chọn những đồ có sự kết hợp màu sắc hài hòa và bắt mắt nhất', 'badge' => 'Màu sắc & Thẩm mỹ']
                        ]
                    ],
                    5 => [
                        'title' => 'Khi tiếp xúc với môi trường mới hoặc sự vật mới:',
                        'options' => [
                            ['code' => 'A', 'text' => 'Bạn rất nhạy cảm với những âm thanh xung quanh (tiếng nói, nhạc nền)', 'badge' => 'Nhạy âm thanh'],
                            ['code' => 'Ad', 'text' => 'Bạn rất nhạy bén với các thông tin, quy trình và kiến thức mới', 'badge' => 'Nhạy thông tin'],
                            ['code' => 'K', 'text' => 'Bạn rất nhạy cảm với cảm giác cơ thể và những đồ bạn đang mặc', 'badge' => 'Nhạy cảm giác'],
                            ['code' => 'V', 'text' => 'Bạn phản ứng rất nhanh với màu sắc, ánh sáng và bề ngoài của sự vật', 'badge' => 'Nhạy thị giác']
                        ]
                    ],
                ];
            @endphp

            @foreach($nlpQuestions as $qNum => $qData)
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-sm">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-8 h-8 rounded-xl bg-orange-100 text-brand-700 font-extrabold text-sm flex items-center justify-center">
                            {{ $qNum }}
                        </span>
                        <h3 class="font-bold text-slate-900 text-sm sm:text-base">
                            {{ $qData['title'] }}
                        </h3>
                    </div>

                    <div class="space-y-3 sm:pl-11">
                        @foreach($qData['options'] as $idx => $opt)
                            <div class="p-3.5 rounded-2xl border border-slate-200 hover:border-orange-300 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition">
                                <div class="grid min-w-0 flex-1 items-start gap-1.5 text-xs font-medium text-slate-800 sm:grid-cols-[7.5rem_minmax(0,1fr)] sm:gap-x-2.5 sm:text-sm">
                                    <span class="justify-self-start rounded bg-slate-200 px-2 py-0.5 text-[10px] font-bold text-slate-700">
                                        {{ $opt['badge'] }}
                                    </span>
                                    <span class="min-w-0 break-words leading-5">
                                        {{ $opt['text'] }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-2 flex-shrink-0 self-end sm:self-auto">
                                    <span class="text-[11px] text-slate-500">Mức độ:</span>
                                    <select name="nlp[{{ $qNum }}][{{ $opt['code'] }}]" data-nlp-question="{{ $qNum }}" data-nlp-code="{{ $opt['code'] }}" class="text-xs font-bold py-1.5 px-3 rounded-xl border border-slate-300 bg-white focus:ring-2 focus:ring-brand-500">
                                        <option value="" disabled selected>-- Chọn điểm (1-4) --</option>
                                        <option value="4">4 - Đúng nhất</option>
                                        <option value="3">3 - Khá đúng</option>
                                        <option value="2">2 - Đúng</option>
                                        <option value="1">1 - Ít đúng nhất</option>
                                    </select>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-sm">
                <h3 class="font-extrabold text-sm text-slate-900 mb-1">Tổng kết điểm đã chọn theo từng câu</h3>
                <p class="text-xs text-slate-500 mb-3">Bảng được cập nhật ngay khi bạn chọn hoặc đổi điểm.</p>
                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full min-w-[640px] text-left text-xs border-collapse">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="py-2.5 px-3 font-bold">Câu hỏi</th>
                                <th class="py-2.5 px-3 text-center font-bold">Visual (Nhìn)</th>
                                <th class="py-2.5 px-3 text-center font-bold">Auditory (Nghe)</th>
                                <th class="py-2.5 px-3 text-center font-bold">Kinesthetic (Cảm xúc)</th>
                                <th class="py-2.5 px-3 text-center font-bold">Auditory Digital (Logic)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach(range(1, 5) as $questionNumber)
                                <tr>
                                    <td class="py-2.5 px-3 font-semibold text-slate-800">Câu {{ $questionNumber }}</td>
                                    @foreach(['V', 'A', 'K', 'Ad'] as $code)
                                        <td id="nlp_detail_{{ $questionNumber }}_{{ $code }}" class="py-2.5 px-3 text-center text-slate-500">—</td>
                                    @endforeach
                                </tr>
                            @endforeach
                            <tr class="bg-slate-50 font-extrabold text-slate-900">
                                <td class="py-2.5 px-3">Tổng cộng</td>
                                <td id="nlp_detail_total_V" class="py-2.5 px-3 text-center">0</td>
                                <td id="nlp_detail_total_A" class="py-2.5 px-3 text-center">0</td>
                                <td id="nlp_detail_total_K" class="py-2.5 px-3 text-center">0</td>
                                <td id="nlp_detail_total_Ad" class="py-2.5 px-3 text-center">0</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3 pt-4">
                <button type="button" onclick="switchTab(2)" class="rounded-xl gradient-brand px-5 py-3 text-sm font-bold text-white shadow">
                    Sang bài 2: DISC <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- Bài 2 · DISC -->
        <div id="section_2" class="space-y-6 hidden">
            <div id="disc-test" class="pt-2 scroll-mt-24">
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-sm font-black">2</span>
                    <div>
                        <h2 class="font-black text-slate-900 text-sm sm:text-base">DISC · Phong cách làm việc nhóm</h2>
                        <p class="text-xs text-slate-500">Xem cách bạn cư xử, giao tiếp và phối hợp với người khác: D (Quyết đoán), I (Hòa đồng), S (Điềm tĩnh), C (Cẩn trọng).</p>
                    </div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-sm space-y-5">
                    <div>
                        <label class="block text-xs sm:text-sm font-bold text-slate-900 mb-2">
                            1. Khi tiếp nhận một nhiệm vụ hoặc dự án kỹ thuật mới, xu hướng làm việc tự nhiên nhất của bạn là: <span class="text-rose-500">*</span>
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <label class="p-3.5 rounded-2xl border border-slate-200 hover:border-blue-400 bg-slate-50/50 flex items-start gap-3 cursor-pointer transition">
                                <input type="radio" name="disc_choice" value="D" class="mt-0.5 text-blue-600 focus:ring-blue-500">
                                <div>
                                    <strong class="text-slate-900 block font-bold mb-0.5">Nhóm D (Quyết đoán):</strong>
                                    <span class="text-slate-600">Hành động quyết liệt, chấp nhận rủi ro, tập trung vào kết quả nhanh nhất và thích sự cạnh tranh.</span>
                                </div>
                            </label>
                            <label class="p-3.5 rounded-2xl border border-slate-200 hover:border-blue-400 bg-slate-50/50 flex items-start gap-3 cursor-pointer transition">
                                <input type="radio" name="disc_choice" value="I" class="mt-0.5 text-blue-600 focus:ring-blue-500">
                                <div>
                                    <strong class="text-slate-900 block font-bold mb-0.5">Nhóm I (Hòa đồng):</strong>
                                    <span class="text-slate-600">Nhiệt tình, hướng ngoại, thích kết nối, truyền cảm hứng và tạo không khí vui vẻ cho cả nhóm.</span>
                                </div>
                            </label>
                            <label class="p-3.5 rounded-2xl border border-slate-200 hover:border-blue-400 bg-slate-50/50 flex items-start gap-3 cursor-pointer transition">
                                <input type="radio" name="disc_choice" value="S" class="mt-0.5 text-blue-600 focus:ring-blue-500">
                                <div>
                                    <strong class="text-slate-900 block font-bold mb-0.5">Nhóm S (Điềm tĩnh):</strong>
                                    <span class="text-slate-600">Kiên định, chân thành, luôn sẵn sàng hỗ trợ đồng đội, duy trì sự ổn định và tránh đối đầu.</span>
                                </div>
                            </label>
                            <label class="p-3.5 rounded-2xl border border-slate-200 hover:border-blue-400 bg-slate-50/50 flex items-start gap-3 cursor-pointer transition">
                                <input type="radio" name="disc_choice" value="C" class="mt-0.5 text-blue-600 focus:ring-blue-500">
                                <div>
                                    <strong class="text-slate-900 block font-bold mb-0.5">Nhóm C (Cẩn trọng):</strong>
                                    <span class="text-slate-600">Chú ý đến chi tiết, yêu cầu sự chính xác cao, chu đáo và luôn muốn hiểu rõ bản chất vấn đề trước khi thực hiện.</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-bold text-slate-900 mb-2">
                            2. Trong quy trình phối hợp làm việc nhóm, điều bạn chú trọng hàng đầu là:
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <label class="p-3 rounded-xl border border-slate-200 hover:border-slate-300 bg-slate-50 flex items-start gap-2.5 cursor-pointer transition">
                                <input type="radio" name="disc[q2]" value="goal" class="mt-0.5 text-blue-600">
                                <span class="text-slate-700">Tốc độ giải quyết vấn đề và năng suất vượt trội.</span>
                            </label>
                            <label class="p-3 rounded-xl border border-slate-200 hover:border-slate-300 bg-slate-50 flex items-start gap-2.5 cursor-pointer transition">
                                <input type="radio" name="disc[q2]" value="spirit" class="mt-0.5 text-blue-600">
                                <span class="text-slate-700">Mối quan hệ cởi mở, sáng tạo và sự gắn bó giữa các thành viên.</span>
                            </label>
                            <label class="p-3 rounded-xl border border-slate-200 hover:border-slate-300 bg-slate-50 flex items-start gap-2.5 cursor-pointer transition">
                                <input type="radio" name="disc[q2]" value="support" class="mt-0.5 text-blue-600">
                                <span class="text-slate-700">Sự đồng lòng, thấu hiểu và chia sẻ khối lượng công việc.</span>
                            </label>
                            <label class="p-3 rounded-xl border border-slate-200 hover:border-slate-300 bg-slate-50 flex items-start gap-2.5 cursor-pointer transition">
                                <input type="radio" name="disc[q2]" value="precision" class="mt-0.5 text-blue-600">
                                <span class="text-slate-700">Chuẩn mực chất lượng, tài liệu rõ ràng, hạn chế tối đa sai sót.</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap justify-between gap-3 pt-4">
                <button type="button" onclick="switchTab(1)" class="rounded-xl bg-slate-100 px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-200">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Quay lại bài 1
                </button>
                <button type="button" onclick="switchTab(3)" class="rounded-xl gradient-brand px-5 py-3 text-sm font-bold text-white shadow">
                    Sang bài 3: MBTI <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- Bài 3 · MBTI -->
        <div id="section_3" class="space-y-6 hidden">
            <section id="mbti-test" class="pt-2 scroll-mt-24" aria-labelledby="mbti-title">
                <div class="mb-5">
                    <h2 id="mbti-title" class="font-black text-slate-900 text-lg sm:text-xl">3. Trắc nghiệm MBTI</h2>
                    <p class="mt-1 text-sm text-slate-600 max-w-3xl">16 câu hỏi, chia đều cho 4 cặp khuynh hướng: E/I, S/N, T/F và J/P. Chọn phương án gần với cách bạn thường hành động nhất; đây là kết quả tham khảo, không phải đánh giá năng lực.</p>
                </div>

                <div class="space-y-4">
                    @foreach($mbtiQuestions as $number => $question)
                        <fieldset class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm">
                            <legend class="sr-only">Câu {{ $number }}: {{ $question['prompt'] }}</legend>
                            <div class="flex items-start gap-3 mb-4">
                                <span class="shrink-0 w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-black">{{ $number }}</span>
                                <div>
                                    <p class="text-[11px] uppercase tracking-wide font-bold text-indigo-700">{{ $question['axis'] }}</p>
                                    <h4 class="mt-1 font-bold text-slate-900 text-sm sm:text-base">{{ $question['prompt'] }}</h4>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @foreach($question['options'] as $code => $option)
                                    <label class="p-4 rounded-xl border border-slate-200 hover:border-indigo-500 focus-within:ring-2 focus-within:ring-indigo-500 bg-slate-50 cursor-pointer transition flex items-start gap-3">
                                        <input type="radio" name="mbti[{{ $number }}]" value="{{ $code }}" class="mt-0.5 text-indigo-600 focus:ring-indigo-500" required>
                                        <span class="text-sm text-slate-700"><strong class="text-slate-950">{{ $code }}</strong> — {{ $option }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach
                </div>

                <div class="flex justify-end pt-5">
                    <button type="button" onclick="submitMbtiResult()" aria-controls="mbti_result" class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-700 px-6 py-3 text-sm font-bold text-white transition hover:bg-indigo-800 sm:w-auto">
                        <i class="fa-solid fa-chart-simple" aria-hidden="true"></i> Xem kết quả MBTI
                    </button>
                </div>

                <section id="mbti_result" class="hidden mt-5 scroll-mt-36 overflow-hidden rounded-3xl border border-indigo-200 bg-white" aria-labelledby="mbti_result_title" tabindex="-1">
                    <div class="flex flex-col items-start gap-5 bg-slate-900 p-5 text-white sm:flex-row sm:items-center sm:p-7">
                        <span id="mbti_result_code" class="inline-flex shrink-0 items-center rounded-2xl bg-indigo-200 px-4 py-3 text-2xl font-black tracking-tight text-indigo-950"></span>
                        <div>
                            <h4 id="mbti_result_title" class="text-xl font-black text-white sm:text-2xl"></h4>
                            <p id="mbti_result_summary" class="mt-2 max-w-3xl text-sm leading-relaxed text-slate-200"></p>
                        </div>
                    </div>

                    <div class="space-y-4 p-5 sm:p-7">
                        <h5 class="text-base font-extrabold text-slate-900">Bốn cặp xu hướng</h5>
                        @php
                            $mbtiAxes = [
                                ['Nguồn năng lượng', 'E', 'Hướng ngoại', 'I', 'Hướng nội'],
                                ['Tiếp nhận thông tin', 'S', 'Thực tế', 'N', 'Trực giác'],
                                ['Ra quyết định', 'T', 'Lý trí', 'F', 'Cảm xúc'],
                                ['Cách tổ chức', 'J', 'Có kế hoạch', 'P', 'Linh hoạt'],
                            ];
                        @endphp
                        <ul id="mbti_result_axes" class="grid grid-cols-1 gap-3 md:grid-cols-2">
                            @foreach($mbtiAxes as [$axis, $left, $leftName, $right, $rightName])
                                <li class="mbti-axis rounded-2xl border border-slate-200 bg-slate-50 p-4" data-mbti-left="{{ $left }}" data-mbti-right="{{ $right }}">
                                    <div class="mb-3 flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1">
                                        <h6 class="text-sm font-extrabold text-slate-900">{{ $axis }}</h6>
                                        <span class="mbti-axis-status text-xs font-semibold" data-mbti-status></span>
                                    </div>
                                    <div class="mbti-axis-track" aria-hidden="true"></div>
                                    <div class="mt-2 grid grid-cols-2 gap-2 text-xs leading-5">
                                        <div class="mbti-axis-left">
                                            <span class="font-bold">{{ $left }} · {{ $leftName }}</span>
                                            <span class="block tabular-nums" data-mbti-score="{{ $left }}"></span>
                                        </div>
                                        <div class="mbti-axis-right text-right">
                                            <span class="font-bold">{{ $right }} · {{ $rightName }}</span>
                                            <span class="block tabular-nums" data-mbti-score="{{ $right }}"></span>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                        <p id="mbti_tie_note" class="hidden text-xs leading-relaxed text-slate-600">Khi một cặp bằng điểm, hệ thống dùng chữ bên phải để tạo mã MBTI. Hai xu hướng trong cặp vẫn được hiển thị là cân bằng.</p>
                    </div>
                </section>
            </section>

            <!-- THAM KHẢO NHÂN SỐ HỌC (CON SỐ ĐƯỜNG ĐỜI) -->
            <div class="pt-6 border-t border-slate-200">
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-8 h-8 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center text-sm font-black"><i class="fa-solid fa-hashtag" aria-hidden="true"></i></span>
                    <div>
                        <h3 class="font-black text-slate-900 text-sm sm:text-base">Nhân số học (Con số đường đời)</h3>
                        <p class="text-xs text-slate-500">Tham khảo con số đường đời theo ngày sinh để thấu hiểu bản mệnh, lòng trắc ẩn và tinh thần trách nhiệm.</p>
                    </div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-sm">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-5 items-center">
                        <div class="sm:col-span-5">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                📅 Ngày sinh của bạn:
                            </label>
                            <input type="date" name="numerology_dob" id="numerology_dob"
                                   value="{{ $application->candidate->birth_date ?? '' }}"
                                   onchange="updateNumerology(this.value)"
                                   class="w-full text-xs sm:text-sm font-bold py-2.5 px-3.5 rounded-xl border border-slate-300 bg-white focus:ring-2 focus:ring-purple-500">
                            <p class="text-[11px] text-slate-400 mt-1 italic">Vui lòng chọn ngày sinh để xem con số đường đời</p>
                        </div>

                        <div class="sm:col-span-7 p-4 rounded-2xl bg-gradient-to-r from-purple-50 to-indigo-50 border border-purple-200">
                            <div class="flex items-center gap-3 mb-1.5">
                                <div class="w-10 h-10 rounded-xl bg-purple-600 text-white font-black text-lg flex items-center justify-center shadow" id="num_badge">
                                    {{ !empty($application->candidate->birth_date) ? '9' : '?' }}
                                </div>
                                <div>
                                    <div class="text-[11px] font-bold text-purple-600 uppercase tracking-wider">Kết quả tra cứu</div>
                                    <h4 class="font-black text-sm text-purple-950" id="num_title">
                                        {{ !empty($application->candidate->birth_date) ? 'Con số đường đời số 9' : 'Chưa chọn ngày sinh' }}
                                    </h4>
                                </div>
                            </div>
                            <p class="text-xs text-purple-900 leading-relaxed" id="num_desc">
                                {{ !empty($application->candidate->birth_date) ? 'Đường đời số 9 thường được gắn liền với lòng trắc ẩn, tính bao dung, trực giác tốt, tinh thần trách nhiệm cao và mong muốn mang lại những giá trị tích cực cho cộng đồng.' : 'Hệ thống sẽ tự động tính toán con số đường đời và phân tích thiên hướng tính cách của bạn ngay khi chọn ngày sinh.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap justify-between gap-3 pt-4">
                <button type="button" onclick="switchTab(2)" class="rounded-xl bg-slate-100 px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-200">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Quay lại bài 2
                </button>
                <button type="button" onclick="switchTab(4)" class="rounded-xl gradient-brand px-5 py-3 text-sm font-bold text-white shadow">
                    Sang bài 4: Bánh xe cuộc đời <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- ==========================================
             PHẦN 4: BÁNH XE CUỘC ĐỜI (WHEEL OF LIFE)
             ========================================== -->
        <div id="section_4" class="space-y-6 hidden">
            <div class="bg-gradient-to-r from-emerald-600 to-teal-700 rounded-3xl p-6 sm:p-8 text-white shadow-lg">
                <div class="inline-block px-3 py-1 bg-white/20 rounded-full text-xs font-extrabold uppercase tracking-wider mb-2">
                    Tư Duy Cân Bằng Bản Thân • Coaching AZ Media
                </div>
                <h2 class="text-xl sm:text-2xl font-black mb-2">BÁNH XE CUỘC ĐỜI</h2>
                <p class="text-xs sm:text-sm text-emerald-100 leading-relaxed">
                    Tự đánh giá mức độ hài lòng của bạn trong <strong>8 lĩnh vực quan trọng</strong> theo thang điểm từ 1 đến 10. Biểu đồ sẽ cập nhật ngay khi bạn thay đổi điểm.
                </p>
            </div>

            @php
                $wheelItems = [
                    'finance'         => ['title' => 'Tài chính', 'short_label' => 'Tài chính', 'val' => 4, 'icon' => 'fa-coins', 'color' => 'text-amber-500'],
                    'personal_growth' => ['title' => 'Phát triển bản thân', 'short_label' => 'Phát triển', 'val' => 8, 'icon' => 'fa-brain', 'color' => 'text-indigo-500'],
                    'health'          => ['title' => 'Sức khỏe', 'short_label' => 'Sức khỏe', 'val' => 7, 'icon' => 'fa-heart-pulse', 'color' => 'text-rose-500'],
                    'family'          => ['title' => 'Gia đình', 'short_label' => 'Gia đình', 'val' => 9, 'icon' => 'fa-house-user', 'color' => 'text-blue-500'],
                    'relationships'   => ['title' => 'Các mối quan hệ', 'short_label' => 'Quan hệ', 'val' => 5, 'icon' => 'fa-users', 'color' => 'text-emerald-500'],
                    'social_life'     => ['title' => 'Đời sống xã hội', 'short_label' => 'Xã hội', 'val' => 6, 'icon' => 'fa-champagne-glasses', 'color' => 'text-purple-500'],
                    'spirituality'    => ['title' => 'Đời sống tinh thần', 'short_label' => 'Tinh thần', 'val' => 7, 'icon' => 'fa-spa', 'color' => 'text-teal-500'],
                    'career'          => ['title' => 'Sự nghiệp', 'short_label' => 'Sự nghiệp', 'val' => 5, 'icon' => 'fa-briefcase', 'color' => 'text-orange-500'],
                ];
                $wheelChartItems = [];
                foreach ($wheelItems as $key => $item) {
                    $wheelChartItems[] = [
                        'key' => $key,
                        'short_label' => $item['short_label'],
                        'score' => $item['val'],
                    ];
                }
            @endphp

            {{-- ===== THẺ 1: BÁNH XE CUỘC ĐỜI HIỆN TẠI ===== --}}
            <div class="bg-white rounded-3xl border-2 border-emerald-200 shadow-md overflow-hidden">
                {{-- Header thẻ --}}
                <div class="bg-gradient-to-r from-emerald-50 to-teal-50 border-b border-emerald-200 px-6 py-4">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-lg shadow-sm">
                            <i class="fa-solid fa-sliders"></i>
                        </span>
                        <div>
                            <h3 class="font-black text-base text-emerald-900 uppercase tracking-wide">
                                <i class="fa-solid fa-clock text-emerald-600 mr-1"></i> Bánh xe cuộc đời hiện tại
                            </h3>
                            <p class="text-xs text-emerald-700">Tự đánh giá mức độ hài lòng của bạn ở thời điểm hiện tại</p>
                        </div>
                    </div>
                </div>

                {{-- Nội dung: Sliders + Chart trong cùng 1 thẻ --}}
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
                        {{-- Cột trái: 8 Sliders --}}
                        <div class="space-y-3">
                            @foreach($wheelItems as $key => $w)
                                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                                    <div class="flex justify-between items-center mb-1 text-xs font-bold text-slate-800">
                                        <span class="flex items-center gap-1.5">
                                            <i class="fa-solid {{ $w['icon'] }} {{ $w['color'] }}"></i> {{ $w['title'] }}
                                        </span>
                                        <span id="val_label_{{ $key }}" class="px-2.5 py-0.5 rounded-lg bg-emerald-100 text-emerald-800 font-extrabold text-xs">
                                            {{ $w['val'] }}/10
                                        </span>
                                    </div>
                                    <input type="range" name="wheel[{{ $key }}]" min="1" max="10" value="{{ $w['val'] }}"
                                           oninput="updateWheelValue('{{ $key }}', this.value)"
                                           class="slider-range w-full h-2 bg-slate-200 rounded-lg cursor-pointer accent-emerald-600">
                                </div>
                            @endforeach
                        </div>

                        {{-- Cột phải: Biểu đồ Bánh xe --}}
                        <div class="lg:sticky lg:top-28 self-start text-center">
                            <h4 class="font-extrabold text-sm text-slate-800 mb-1">
                                Bánh xe cuộc đời hiện tại của bạn
                            </h4>
                            <p class="text-xs text-slate-500 mb-3">Mỗi múi tương ứng với một lĩnh vực</p>
                            <div class="wheel-chart-shadow w-full max-w-[420px] mx-auto aspect-square">
                                @include('azmedia.candidate.partials.wheel_chart', ['chartId' => 'wheelChart'])
                            </div>
                            <p class="text-xs text-slate-600 mt-3">
                                Điểm càng đồng đều, các lĩnh vực trong cuộc sống càng cân bằng.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== ĐƯỜNG PHÂN CÁCH GIỮA 2 KHỐI ===== --}}
            <div class="flex items-center gap-4 my-2">
                <div class="flex-1 h-px bg-gradient-to-r from-transparent via-slate-300 to-transparent"></div>
                <div class="flex items-center gap-2 px-4 py-2 rounded-full bg-slate-100 border border-slate-200">
                    <i class="fa-solid fa-arrow-down text-emerald-600 text-xs"></i>
                    <span class="text-xs font-bold text-slate-600 uppercase tracking-wider">Mong muốn trong tương lai</span>
                    <i class="fa-solid fa-arrow-down text-emerald-600 text-xs"></i>
                </div>
                <div class="flex-1 h-px bg-gradient-to-r from-transparent via-slate-300 to-transparent"></div>
            </div>

            {{-- ===== THẺ 2: BÁNH XE CUỘC ĐỜI MONG MUỐN 10 NĂM TỚI ===== --}}
            <div class="bg-white rounded-3xl border-2 border-blue-200 shadow-md overflow-hidden">
                {{-- Header thẻ --}}
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-blue-200 px-6 py-4">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-lg shadow-sm">
                            <i class="fa-solid fa-bullseye"></i>
                        </span>
                        <div>
                            <h3 class="font-black text-base text-blue-900 uppercase tracking-wide">
                                <i class="fa-solid fa-rocket text-blue-600 mr-1"></i> Bánh xe cuộc đời mong muốn trong 10 năm tới
                            </h3>
                            <p class="text-xs text-blue-700">Mức độ bạn hướng đến ở mỗi lĩnh vực trong tương lai</p>
                        </div>
                    </div>
                </div>

                {{-- Nội dung: Sliders + Chart trong cùng 1 thẻ --}}
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
                        {{-- Cột trái: 8 Sliders --}}
                        <div class="space-y-3">
                            @foreach($wheelItems as $key => $w)
                                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                                    <div class="flex justify-between items-center mb-1 text-xs font-bold text-slate-800">
                                        <span class="flex items-center gap-1.5">
                                            <i class="fa-solid {{ $w['icon'] }} {{ $w['color'] }}"></i> {{ $w['title'] }}
                                        </span>
                                        <span id="desired_val_label_{{ $key }}" class="px-2.5 py-0.5 rounded-lg bg-blue-100 text-blue-800 font-extrabold text-xs">
                                            5/10
                                        </span>
                                    </div>
                                    <input type="range" name="desired_wheel[{{ $key }}]" min="1" max="10" value="5"
                                           oninput="updateDesiredWheelValue('{{ $key }}', this.value)"
                                           class="slider-range w-full h-2 bg-slate-200 rounded-lg cursor-pointer accent-blue-600">
                                </div>
                            @endforeach
                        </div>

                        {{-- Cột phải: Biểu đồ Bánh xe --}}
                        <div class="lg:sticky lg:top-28 self-start text-center">
                            <h4 class="font-extrabold text-sm text-slate-800 mb-1">
                                Bánh xe cuộc đời mong muốn trong 10 năm tới
                            </h4>
                            <p class="text-xs text-slate-500 mb-3">Mức độ bạn hướng đến ở mỗi lĩnh vực</p>
                            @php
                                $desiredWheelChartItems = [];
                                foreach ($wheelItems as $key => $item) {
                                    $desiredWheelChartItems[] = [
                                        'key' => $key,
                                        'short_label' => $item['short_label'],
                                        'score' => 5,
                                    ];
                                }
                            @endphp
                            <div class="wheel-chart-shadow w-full max-w-[420px] mx-auto aspect-square">
                                @include('azmedia.candidate.partials.wheel_chart', ['chartId' => 'desiredWheelChart', 'wheelChartItems' => $desiredWheelChartItems])
                            </div>
                            <p class="text-xs text-slate-600 mt-3">
                                Hãy chọn mức độ mong muốn cân đối với con đường phát triển của bạn.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bài học rút ra từ Bánh xe cuộc đời -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-sm">
                <label class="block font-bold text-sm text-slate-900 mb-2">
                    <i class="fa-solid fa-pen-to-square text-emerald-600" aria-hidden="true"></i>
                    Bài học rút ra qua việc thực hiện "Bánh xe cuộc đời": <span class="text-rose-500">*</span>
                </label>
                <p class="text-xs text-slate-500 mb-3">
                    Bạn nhận thấy bản thân có điểm mạnh ở lĩnh vực nào và cần dành nhiều thời gian hơn để cải thiện khía cạnh nào trong tương lai?
                </p>
                <textarea name="wheel_lesson" rows="4" class="w-full text-xs sm:text-sm rounded-2xl border border-slate-200 p-4 focus:ring-2 focus:ring-emerald-500"
                          placeholder="Nhập bài học tự nhận thức và định hướng cải thiện của bạn..."></textarea>
            </div>

            <div class="flex justify-between pt-4">
                <button type="button" onclick="switchTab(3)" class="px-6 py-3 rounded-xl font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition text-xs sm:text-sm">
                    <i class="fa-solid fa-arrow-left"></i> Quay lại bài 3
                </button>
                <button type="button" onclick="switchTab(5)" class="px-8 py-3.5 rounded-xl font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow hover:shadow-lg transition flex items-center gap-2 text-xs sm:text-sm">
                    Sang bài 5: Hoài bão & động cơ <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- ==========================================
             PHẦN 5: HOÀI BÃO, ĐỘNG CƠ & KHẢO SÁT ỨNG VIÊN (File 1)
             ========================================== -->
        <div id="section_5" class="space-y-6 hidden">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-3xl p-6 sm:p-8 text-white shadow-lg">
                <div class="inline-block px-3 py-1 bg-white/20 rounded-full text-xs font-extrabold uppercase tracking-wider mb-2">
                    Khảo Sát Tuyển Dụng AZ Homes - AZ Media
                </div>
                <h2 class="text-xl sm:text-2xl font-black mb-2">HOÀI BÃO, ĐỘNG CƠ & Ý THỨC CẦU TIẾN</h2>
                <p class="text-xs sm:text-sm text-blue-100 leading-relaxed">
                    Đây là các câu hỏi giúp Ban tuyển dụng và Mentor hiểu rõ hơn về mục tiêu nghề nghiệp, sự tự tin và cách bạn tổ chức công việc trong kỳ thực tập.
                </p>
            </div>

            <!-- Khối 1: Hoài bão & Mục tiêu -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-sm space-y-4">
                <h3 class="font-extrabold text-sm text-blue-900 uppercase tracking-wider flex items-center gap-2 border-b border-slate-100 pb-2">
                    <i class="fa-solid fa-compass text-blue-600"></i> A. Hoài Bão & Mục Tiêu Nghề Nghiệp
                </h3>

                <div>
                    <label class="block font-bold text-xs sm:text-sm text-slate-800 mb-1">
                        1. Mục tiêu trong kỳ thực tập / 5 tháng tới của bạn là gì? <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="goal_short" rows="3" class="w-full text-xs sm:text-sm rounded-xl border border-slate-200 p-3 focus:ring-2 focus:ring-blue-500"
                              placeholder="Nhập mục tiêu cụ thể trong 5 tháng tới của bạn..."></textarea>
                </div>

                <div>
                    <label class="block font-bold text-xs sm:text-sm text-slate-800 mb-1">
                        2. Bạn dự định phát triển nghề nghiệp như thế nào trong 3 - 5 năm tới? <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="goal_long" rows="3" class="w-full text-xs sm:text-sm rounded-xl border border-slate-200 p-3 focus:ring-2 focus:ring-blue-500"
                              placeholder="Nhập định hướng nghề nghiệp 3 - 5 năm tới của bạn..."></textarea>
                </div>

                <div>
                    <label class="block font-bold text-xs sm:text-sm text-slate-800 mb-1">
                        3. Chia sẻ 1 thành công hoặc dự án tâm đắc nhất bạn từng thực hiện? <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="biggest_success" rows="3" class="w-full text-xs sm:text-sm rounded-xl border border-slate-200 p-3 focus:ring-2 focus:ring-blue-500"
                              placeholder="Chia sẻ về thành công hoặc dự án tâm đắc nhất và bài học rút ra..."></textarea>
                </div>
            </div>

            <!-- Khối 2: Động cơ & Kế hoạch làm việc -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-sm space-y-4">
                <h3 class="font-extrabold text-sm text-blue-900 uppercase tracking-wider flex items-center gap-2 border-b border-slate-100 pb-2">
                    <i class="fa-solid fa-briefcase text-blue-600"></i> B. Động Cơ Xin Việc & Tổ Chức Công Việc
                </h3>

                <div>
                    <label class="block font-bold text-xs sm:text-sm text-slate-800 mb-1">
                        4. Vì sao bạn lựa chọn nộp đơn ứng tuyển vào AZ Media Đà Nẵng? <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="why_apply" rows="3" class="w-full text-xs sm:text-sm rounded-xl border border-slate-200 p-3 focus:ring-2 focus:ring-blue-500"
                              placeholder="Lý do bạn mong muốn thực tập tại AZ Media..."></textarea>
                </div>

                <div>
                    <label class="block font-bold text-xs sm:text-sm text-slate-800 mb-1">
                        5. Bạn dự định sẽ tổ chức và thực hiện công việc được giao như thế nào? <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="work_organization" rows="3" class="w-full text-xs sm:text-sm rounded-xl border border-slate-200 p-3 focus:ring-2 focus:ring-blue-500"
                              placeholder="Phương pháp bạn quản lý thời gian, sắp xếp và hoàn thành công việc..."></textarea>
                </div>
            </div>

            <!-- Khối 3: Tự nhận xét & Cầu tiến -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-sm space-y-4">
                <h3 class="font-extrabold text-sm text-blue-900 uppercase tracking-wider flex items-center gap-2 border-b border-slate-100 pb-2">
                    <i class="fa-solid fa-user-check text-blue-600"></i> C. Tự Nhận Thức & Ý Thức Cầu Tiến
                </h3>

                <div>
                    <label class="block font-bold text-xs sm:text-sm text-slate-800 mb-1">
                        6. Hãy kể về 1 khó khăn / thất bại bạn từng trải qua và cách bạn vượt qua? <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="failure_lesson" rows="3" class="w-full text-xs sm:text-sm rounded-xl border border-slate-200 p-3 focus:ring-2 focus:ring-blue-500"
                              placeholder="Kể về khó khăn / thất bại và cách bạn đã vượt qua..."></textarea>
                </div>

                <div>
                    <label class="block font-bold text-xs sm:text-sm text-slate-800 mb-1">
                        7. Cho chúng tôi 1 lý do thuyết phục nhất để Ban tuyển dụng AZ Media chọn bạn? <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="why_choose_you" rows="3" class="w-full text-xs sm:text-sm rounded-xl border border-slate-200 p-3 focus:ring-2 focus:ring-blue-500"
                              placeholder="Lý do thuyết phục nhất để Ban tuyển dụng lựa chọn bạn..."></textarea>
                </div>
            </div>

            <div class="flex justify-between pt-4">
                <button type="button" onclick="switchTab(4)" class="px-6 py-3 rounded-xl font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition text-xs sm:text-sm">
                    <i class="fa-solid fa-arrow-left"></i> Quay lại bài 4
                </button>
                <button type="button" onclick="switchTab(6)" class="px-8 py-3.5 rounded-xl font-bold text-white bg-blue-600 hover:bg-blue-700 shadow hover:shadow-lg transition flex items-center gap-2 text-xs sm:text-sm">
                    Sang bài 6: Tìm hiểu AZ Media <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- ==========================================
             PHẦN 6: TÌM HIỂU VỀ DOANH NGHIỆP AZ MEDIA
             ========================================== -->
        <div id="section_6" class="space-y-6 hidden">
            <div class="bg-gradient-to-r from-orange-600 via-brand-600 to-amber-600 rounded-3xl p-6 sm:p-8 text-white shadow-lg">
                <div class="inline-block px-3 py-1 bg-white/20 rounded-full text-xs font-extrabold uppercase tracking-wider mb-2">
                    Văn Hóa Doanh Nghiệp & Định Hướng Đồng Hành • AZ Media
                </div>
                <h2 class="text-xl sm:text-2xl font-black mb-2">4. TÌM HIỂU VỀ DOANH NGHIỆP AZ MEDIA</h2>
                <p class="text-xs sm:text-sm text-orange-100 leading-relaxed">
                    Khảo sát mức độ hiểu biết của bạn về văn hóa, triết lý hoạt động của AZ Media và kênh thông tin giúp bạn biết đến chương trình tuyển dụng thực tập sinh.
                </p>
            </div>

            <!-- Khối 4.1: Các câu hỏi cơ bản về AZ Media -->
            <div class="space-y-5">
                <div class="flex items-center gap-2 pt-2">
                    <span class="w-8 h-8 rounded-xl bg-orange-100 text-brand-600 flex items-center justify-center text-sm font-black">4.1</span>
                    <div>
                        <h3 class="font-black text-slate-900 text-sm sm:text-base">Kiến thức cơ bản về AZ Media ({{ $allQuestions->count() }} câu)</h3>
                        <p class="text-xs text-slate-500">Khảo sát mức độ quan tâm và hiểu biết về môi trường văn hóa AZ Media</p>
                    </div>
                </div>

                @foreach($allQuestions as $index => $q)
                    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-sm">
                        <div class="flex items-start gap-3 mb-4">
                            <span class="flex-shrink-0 w-8 h-8 rounded-xl bg-orange-100 text-brand-700 font-extrabold text-sm flex items-center justify-center">
                                {{ $index + 1 }}
                            </span>
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-orange-50 text-brand-700 border border-orange-100">
                                    VĂN HÓA DOANH NGHIỆP • {{ $q->points }} ĐIỂM
                                </span>
                                <h3 class="text-sm sm:text-base font-bold text-slate-900 mt-1.5 leading-relaxed">
                                    {{ $q->question }}
                                </h3>
                            </div>
                        </div>

                        <!-- Options (Không chọn sẵn để TTS tự chọn) -->
                        <div class="space-y-2.5 sm:pl-11">
                            @foreach(['A' => $q->option_a, 'B' => $q->option_b, 'C' => $q->option_c, 'D' => $q->option_d] as $optKey => $optVal)
                                <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-brand-500 hover:bg-orange-50/40 cursor-pointer transition">
                                    <input type="radio" name="answers[{{ $q->id }}]" value="{{ $optKey }}" class="mt-1 text-brand-600 focus:ring-brand-500">
                                    <div class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                                        <strong class="text-slate-900 mr-1">{{ $optKey }}.</strong> {{ $optVal }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Khối 4.2: Khảo sát kênh tìm hiểu về AZ Media (Có gợi ý + Tự trả lời) -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-sm space-y-4">
                <div class="flex items-start gap-3 mb-2">
                    <span class="flex-shrink-0 w-8 h-8 rounded-xl bg-orange-100 text-brand-600 font-extrabold text-sm flex items-center justify-center">
                        <i class="fa-solid fa-bullhorn text-xs"></i>
                    </span>
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-orange-100 text-brand-700">
                            KHẢO SÁT KÊNH TIẾP CẬN
                        </span>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900 mt-1.5 leading-relaxed">
                            Bạn đã biết đến và tìm hiểu thông tin về AZ Media qua những kênh nào? <span class="text-rose-500">*</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">Chọn một hoặc nhiều kênh mà bạn đã tiếp cận thông tin tuyển dụng:</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:pl-11 text-xs">
                    <label class="p-3.5 rounded-2xl border border-slate-200 hover:border-brand-400 bg-slate-50/50 flex items-start gap-3 cursor-pointer transition">
                        <input type="checkbox" name="az_channels[]" value="social_media" class="mt-0.5 text-brand-600 rounded focus:ring-brand-500">
                        <div>
                            <strong class="text-slate-800 block mb-0.5">Mạng xã hội AZ Media</strong>
                            <span class="text-slate-500">Facebook Fanpage, TikTok, Threads, Instagram, YouTube...</span>
                        </div>
                    </label>

                    <label class="p-3.5 rounded-2xl border border-slate-200 hover:border-brand-400 bg-slate-50/50 flex items-start gap-3 cursor-pointer transition">
                        <input type="checkbox" name="az_channels[]" value="school" class="mt-0.5 text-brand-600 rounded focus:ring-brand-500">
                        <div>
                            <strong class="text-slate-800 block mb-0.5">Trường học & Thầy cô giáo</strong>
                            <span class="text-slate-500">Khoa CNTT, thầy cô hướng dẫn, nhóm Zalo lớp trường ĐH/CĐ...</span>
                        </div>
                    </label>

                    <label class="p-3.5 rounded-2xl border border-slate-200 hover:border-brand-400 bg-slate-50/50 flex items-start gap-3 cursor-pointer transition">
                        <input type="checkbox" name="az_channels[]" value="friends" class="mt-0.5 text-brand-600 rounded focus:ring-brand-500">
                        <div>
                            <strong class="text-slate-800 block mb-0.5">Bạn bè & Cựu sinh viên</strong>
                            <span class="text-slate-500">Được bạn bè, anh chị khóa trước từng thực tập tại AZ Media chia sẻ.</span>
                        </div>
                    </label>

                    <label class="p-3.5 rounded-2xl border border-slate-200 hover:border-brand-400 bg-slate-50/50 flex items-start gap-3 cursor-pointer transition">
                        <input type="checkbox" name="az_channels[]" value="job_fair" class="mt-0.5 text-brand-600 rounded focus:ring-brand-500">
                        <div>
                            <strong class="text-slate-800 block mb-0.5">Ngày hội việc làm / Workshop</strong>
                            <span class="text-slate-500">Job Fair hoặc hội thảo hướng nghiệp do AZ Media tổ chức tại trường.</span>
                        </div>
                    </label>

                    <label class="p-3.5 rounded-2xl border border-slate-200 hover:border-brand-400 bg-slate-50/50 flex items-start gap-3 cursor-pointer transition">
                        <input type="checkbox" name="az_channels[]" value="recruitment_sites" class="mt-0.5 text-brand-600 rounded focus:ring-brand-500">
                        <div>
                            <strong class="text-slate-800 block mb-0.5">Trang tin tuyển dụng</strong>
                            <span class="text-slate-500">TopCV, VietnamWorks, LinkedIn, Tìm Việc Nhanh...</span>
                        </div>
                    </label>

                    <label class="p-3.5 rounded-2xl border border-slate-200 hover:border-brand-400 bg-slate-50/50 flex items-start gap-3 cursor-pointer transition">
                        <input type="checkbox" name="az_channels[]" value="google_website" class="mt-0.5 text-brand-600 rounded focus:ring-brand-500">
                        <div>
                            <strong class="text-slate-800 block mb-0.5">Tìm kiếm Google & Website</strong>
                            <span class="text-slate-500">Tra cứu trực tiếp trên công cụ tìm kiếm và website chính thức AZHR.</span>
                        </div>
                    </label>
                </div>

                <!-- Phần tự trả lời kênh khác -->
                <div class="sm:pl-11 pt-2">
                    <label class="block text-xs font-bold text-slate-800 mb-1">
                        ✍️ Kênh khác hoặc chia sẻ thêm về cơ duyên bạn biết đến AZ Media:
                    </label>
                    <textarea name="az_channel_other" rows="2" class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:ring-2 focus:ring-brand-500"
                              placeholder="Nếu bạn biết đến từ kênh khác hoặc có câu chuyện cụ thể, hãy chia sẻ tại đây..."></textarea>
                </div>
            </div>

            <!-- Khối 4.3: Phần tự trả lời cảm nhận & ấn tượng về AZ Media -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-sm space-y-3">
                <div class="flex items-start gap-3 mb-2">
                    <span class="flex-shrink-0 w-8 h-8 rounded-xl bg-orange-100 text-brand-600 font-extrabold text-sm flex items-center justify-center">
                        <i class="fa-solid fa-heart text-xs"></i>
                    </span>
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-orange-100 text-brand-700">
                            GÓC NHÌN & CẢM NHẬN
                        </span>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900 mt-1.5 leading-relaxed">
                            Điều gì ở AZ Media khiến bạn ấn tượng nhất và mong muốn được thực tập tại đây? <span class="text-rose-500">*</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Chia sẻ về văn hóa môi trường "Thầy giỏi - Bạn tốt - Sách hay", triết lý hành động A - Action, các dự án thực tế hay cơ hội được Mentor kèm cặp 1-1...
                        </p>
                    </div>
                </div>

                <div class="sm:pl-11">
                    <textarea name="az_impression" rows="4" class="w-full text-xs sm:text-sm rounded-2xl border border-slate-200 p-4 focus:ring-2 focus:ring-brand-500"
                              placeholder="Nhập cảm nhận và lý do AZ Media là điểm đến thực tập lý tưởng của bạn..."></textarea>
                </div>
            </div>

            <!-- Nút Hoàn thành & Nộp bài -->
            <div class="p-6 bg-white rounded-3xl border border-slate-200 shadow-md flex flex-col sm:flex-row items-center justify-between gap-4">
                <button type="button" onclick="switchTab(5)" class="w-full sm:w-auto px-6 py-3 rounded-xl font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition text-xs sm:text-sm">
                    <i class="fa-solid fa-arrow-left"></i> Quay lại bài 5
                </button>
                <button type="button" id="submit_test_btn" onclick="submitAssessmentTest()"
                        class="w-full sm:w-auto px-10 py-3.5 rounded-xl font-bold text-white gradient-brand shadow-lg hover:shadow-xl transition text-sm flex items-center justify-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i> Hoàn Thành & Nộp Toàn Bộ Bài Test
                </button>
            </div>
        </div>
    </form>
</div>
</div>

@endsection

@push('scripts')
<script>
    const savedDraftFields = @json($draftFields, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
    let autosaveTimer = null;
    let autosavePromise = null;
    let draftDirty = false;

    // 1. Chuyển Tab / Step mượt mà
    async function switchTab(step) {
        if ((draftDirty || autosavePromise) && !(await saveDraftNow())) {
            alert('Chưa lưu được câu trả lời. Vui lòng kiểm tra kết nối và thử lại trước khi chuyển phần.');
            return false;
        }

        for (let i = 1; i <= {{ count($assessmentSteps) }}; i++) {
            const sec = document.getElementById(`section_${i}`);
            const btn = document.getElementById(`tab_btn_${i}`);
            if (sec && btn) {
                if (i === step) {
                    sec.classList.remove('hidden');
                    btn.classList.add('active');
                    btn.setAttribute('aria-current', 'step');
                } else {
                    sec.classList.add('hidden');
                    btn.classList.remove('active');
                    btn.removeAttribute('aria-current');
                }
            }
        }
        document.getElementById(`tab_btn_${step}`)?.focus({ preventScroll: true });
        window.scrollTo({ top: 120, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
        return true;
    }

    // 2. Ghi nhận thời gian làm bài (không giới hạn, không đếm ngược)
    let secondsSpent = 0;
    const timeSpentInput = document.getElementById('time_spent_input');
    setInterval(function() {
        secondsSpent++;
        if (timeSpentInput) timeSpentInput.value = secondsSpent;
        if (secondsSpent % 30 === 0) markDraftDirty();
    }, 1000);

    // 3. Cập nhật biểu đồ Bánh xe cuộc đời
    const wheelLabels = ['Tài chính', 'Phát triển', 'Sức khỏe', 'Gia đình', 'Quan hệ', 'Xã hội', 'Tinh thần', 'Sự nghiệp'];
    const wheelCenter = 220;
    const wheelRadius = 154;

    document.addEventListener('DOMContentLoaded', function() {
        restoreDraftFields();

        const testForm = document.getElementById('test_form');
        if (testForm) {
            testForm.addEventListener('input', markDraftDirty);
            testForm.addEventListener('change', markDraftDirty);
            requireTypedAnswers(testForm);
        }

        document.querySelectorAll('select[name^="nlp["]').forEach(function(select) {
            select.addEventListener('change', function() {
                handleNlpChange(select);
            });
        });
        updateNlpRatings();

        document.getElementById('mbti-test').addEventListener('change', function(event) {
            if (event.target.matches('input[type="radio"]')) {
                document.getElementById('mbti_result').classList.add('hidden');
            }
        });
    });

    function requireTypedAnswers(form) {
        const notice = document.createElement('p');
        notice.className = 'mt-2 text-xs font-semibold text-amber-900';
        notice.setAttribute('role', 'status');
        let warnedField = null;

        function preventTextTransfer(event) {
            if (!event.target.matches('textarea') || !event.cancelable) return;
            event.preventDefault();
            warnedField = event.target;
            warnedField.insertAdjacentElement('afterend', notice);
            notice.textContent = 'Vui lòng tự gõ câu trả lời. Ô này không cho phép dán hoặc kéo thả văn bản.';
        }

        form.addEventListener('paste', preventTextTransfer);
        form.addEventListener('drop', preventTextTransfer);
        form.addEventListener('beforeinput', function(event) {
            if (/^insertFrom(?:Paste|Drop)/.test(event.inputType)) preventTextTransfer(event);
        });
        form.addEventListener('input', function(event) {
            if (event.target !== warnedField) return;
            notice.remove();
            warnedField = null;
        });
    }

    function restoreDraftFields() {
        const form = document.getElementById('test_form');
        if (!form || !Array.isArray(savedDraftFields) || savedDraftFields.length === 0) return;

        const valuesByName = {};
        savedDraftFields.forEach(function(field) {
            if (!field || typeof field.name !== 'string') return;
            if (!valuesByName[field.name]) valuesByName[field.name] = [];
            valuesByName[field.name].push(String(field.value == null ? '' : field.value));
        });

        Object.keys(valuesByName).forEach(function(name) {
            const controls = Array.from(form.elements).filter(function(control) {
                return control.name === name;
            });
            if (controls.length === 0) return;

            const values = valuesByName[name];
            const first = controls[0];
            if (first.type === 'radio' || first.type === 'checkbox') {
                controls.forEach(function(control) {
                    control.checked = values.indexOf(control.value) !== -1;
                });
            } else {
                first.value = values[values.length - 1];
            }
        });

        const elapsed = parseInt(timeSpentInput ? timeSpentInput.value : '0', 10);
        if (!Number.isNaN(elapsed)) secondsSpent = elapsed;

        document.querySelectorAll('input[name^="wheel["]').forEach(function(input) {
            updateWheelValue(input.name.match(/\[([^\]]+)\]/)[1], input.value);
        });
        document.querySelectorAll('input[name^="desired_wheel["]').forEach(function(input) {
            updateDesiredWheelValue(input.name.match(/\[([^\]]+)\]/)[1], input.value);
        });

        const birthDate = document.querySelector('[name="numerology_dob"]');
        if (birthDate && birthDate.value) updateNumerology(birthDate.value);
        updateNlpRatings();
    }

    function markDraftDirty() {
        draftDirty = true;
        const status = document.getElementById('autosave_status');
        if (status) {
            status.textContent = 'Có thay đổi chưa lưu...';
            status.className = 'mb-4 text-xs font-semibold text-amber-700';
        }

        clearTimeout(autosaveTimer);
        autosaveTimer = setTimeout(saveDraftNow, 700);
    }

    function saveDraftNow() {
        clearTimeout(autosaveTimer);
        if (autosavePromise) {
            return autosavePromise.then(function(saved) {
                return saved && draftDirty ? saveDraftNow() : saved;
            });
        }
        if (!draftDirty) return Promise.resolve(true);

        const form = document.getElementById('test_form');
        const token = form.querySelector('input[name="_token"]').value;
        const fields = Array.from(new FormData(form).entries())
            .filter(function(entry) {
                return entry[0] !== '_token' && typeof entry[1] === 'string';
            })
            .map(function(entry) {
                return { name: entry[0], value: entry[1] };
            });

        draftDirty = false;
        const status = document.getElementById('autosave_status');
        if (status) {
            status.textContent = 'Đang lưu câu trả lời...';
            status.className = 'mb-4 text-xs font-semibold text-slate-500';
        }

        autosavePromise = fetch(form.dataset.autosaveUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
            },
            body: JSON.stringify({ fields: fields }),
        })
            .then(function(response) {
                return response.json().then(function(data) {
                    if (!response.ok) {
                        throw new Error(data.message || 'Không thể lưu câu trả lời.');
                    }
                    return true;
                });
            })
            .then(function() {
                if (status) {
                    status.textContent = 'Đã lưu bản nháp trên hệ thống.';
                    status.className = 'mb-4 text-xs font-semibold text-emerald-700';
                }
                return true;
            })
            .catch(function(error) {
                draftDirty = true;
                if (status) {
                    status.textContent = error.message || 'Lưu thất bại. Câu trả lời vẫn còn trên trang, vui lòng thử lại.';
                    status.className = 'mb-4 text-xs font-semibold text-rose-700';
                }
                return false;
            })
            .then(function(saved) {
                autosavePromise = null;
                return saved && draftDirty ? saveDraftNow() : saved;
            });

        return autosavePromise;
    }

    window.addEventListener('pagehide', function() {
        if (!draftDirty || autosavePromise) return;

        const form = document.getElementById('test_form');
        const token = form.querySelector('input[name="_token"]').value;
        const fields = Array.from(new FormData(form).entries())
            .filter(function(entry) {
                return entry[0] !== '_token' && typeof entry[1] === 'string';
            })
            .map(function(entry) {
                return { name: entry[0], value: entry[1] };
            });

        navigator.sendBeacon(form.dataset.autosaveUrl, new Blob([
            JSON.stringify({ _token: token, fields: fields }),
        ], { type: 'application/json' }));
    });

    function updateNlpRatings() {
        const selects = Array.from(document.querySelectorAll('select[name^="nlp["]'));
        const questions = new Map();
        const scores = { V: 0, A: 0, K: 0, Ad: 0 };
        const questionScores = {};

        selects.forEach(function(select) {
            const question = select.dataset.nlpQuestion;
            if (!questions.has(question)) questions.set(question, []);
            questions.get(question).push(select);
        });

        questions.forEach(function(questionSelects) {
            const seenValues = new Set();
            questionSelects.forEach(function(select) {
                if (select.value && seenValues.has(select.value)) {
                    select.value = '';
                } else if (select.value) {
                    seenValues.add(select.value);
                }
            });

            const usedValues = new Set(questionSelects
                .filter(function(select) { return select.value; })
                .map(function(select) { return select.value; }));

            questionSelects.forEach(function(select) {
                Array.from(select.options).forEach(function(option) {
                    option.disabled = option.value !== '' && usedValues.has(option.value) && option.value !== select.value;
                });
            });

            questionSelects.forEach(function(select) {
                if (!select.value) return;

                const code = select.dataset.nlpCode;
                const question = select.dataset.nlpQuestion;
                if (!questionScores[question]) questionScores[question] = {};
                scores[code] += Number(select.value);
                questionScores[question][code] = select.value;
            });
        });

        Object.keys(scores).forEach(function(code) {
            const totalCell = document.getElementById(`nlp_detail_total_${code}`);
            if (totalCell) totalCell.textContent = scores[code];
        });

        for (let question = 1; question <= 5; question++) {
            Object.keys(scores).forEach(function(code) {
                const detailCell = document.getElementById(`nlp_detail_${question}_${code}`);
                if (detailCell) {
                    detailCell.textContent = questionScores[question] && questionScores[question][code]
                        ? questionScores[question][code]
                        : '—';
                }
            });
        }
    }

    function handleNlpChange(changedSelect) {
        if (changedSelect.value) {
            const question = changedSelect.dataset.nlpQuestion;
            const duplicate = Array.from(document.querySelectorAll(
                'select[name^="nlp["][data-nlp-question="' + question + '"]'
            )).some(function(select) {
                return select !== changedSelect && select.value === changedSelect.value;
            });

            if (duplicate) {
                changedSelect.value = '';
                changedSelect.setCustomValidity('Mỗi mức điểm chỉ được chọn một lần trong cùng một câu.');
                changedSelect.reportValidity();
                changedSelect.setCustomValidity('');
            }
        }

        updateNlpRatings();
    }

    function validateNlpRatings() {
        const questions = new Map();
        document.querySelectorAll('select[name^="nlp["]').forEach(function(select) {
            const question = select.dataset.nlpQuestion;
            if (!questions.has(question)) questions.set(question, []);
            questions.get(question).push(select.value);
        });

        for (const [question, values] of questions) {
            const selected = values.filter(Boolean);
            if (new Set(selected).size !== selected.length) {
                alert(`Câu ${question}: mỗi mức điểm chỉ được chọn một lần.`);
                switchTab(1);
                return false;
            }
        }

        return true;
    }

    function submitMbtiResult() {
        const scores = { E: 0, I: 0, S: 0, N: 0, T: 0, F: 0, J: 0, P: 0 };
        const missing = [];

        document.querySelectorAll('#mbti-test fieldset').forEach(function(fieldset, index) {
            const selected = fieldset.querySelector('input[type="radio"]:checked');
            if (!selected) {
                missing.push(index + 1);
                return;
            }
            scores[selected.value]++;
        });

        if (missing.length > 0) {
            alert(`Bạn còn chưa trả lời ${missing.length} câu MBTI: ${missing.join(', ')}.\n\nVui lòng hoàn thành trước khi xem kết quả.`);
            const missingFieldset = document.querySelectorAll('#mbti-test fieldset')[missing[0] - 1];
            if (missingFieldset) missingFieldset.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        const code =
            (scores.E > scores.I ? 'E' : 'I') +
            (scores.S > scores.N ? 'S' : 'N') +
            (scores.T > scores.F ? 'T' : 'F') +
            (scores.J > scores.P ? 'J' : 'P');

        const profiles = {
            ISTJ: ['Người thực tế có trách nhiệm', 'Trung thành, kỷ luật và đáng tin cậy. Bạn thường làm việc có hệ thống, giữ lời hứa và hoàn thành công việc với tiêu chuẩn rõ ràng.'],
            ISFJ: ['Người bảo vệ ân cần', 'Chu đáo, kiên nhẫn và có trách nhiệm. Bạn chú ý đến nhu cầu của người khác và thường góp phần tạo dựng sự ổn định, đáng tin cậy.'],
            INFJ: ['Người có tầm nhìn thấu hiểu', 'Tư duy sâu sắc, giàu trực giác và luôn hướng đến ý nghĩa lâu dài. Bạn có thể hiểu cảm nhận của người khác và mong muốn tạo ra tác động tích cực.'],
            INTJ: ['Người chiến lược', 'Độc lập, logic và có khả năng lập kế hoạch dài hạn. Bạn thích nghiên cứu bản chất vấn đề để tìm ra giải pháp hiệu quả.'],
            ISTP: ['Người phân tích thực tế', 'Bình tĩnh, linh hoạt và giỏi xử lý tình huống thực tế. Bạn thích tìm hiểu cơ chế vận hành và hành động trực tiếp khi cần.'],
            ISFP: ['Người nghệ sĩ dịu dàng', 'Nhạy cảm, chân thành và coi trọng sự tự do cá nhân. Bạn thường thể hiện giá trị qua trải nghiệm, thẩm mỹ và hành động cụ thể.'],
            INFP: ['Người lý tưởng hòa nhã', 'Giàu cảm hứng, có nguyên tắc và coi trọng sự phù hợp với giá trị cá nhân. Bạn mong muốn đóng góp theo cách chân thành và ý nghĩa.'],
            INTP: ['Người tư duy khám phá', 'Tò mò, phân tích sâu và thích giải quyết vấn đề bằng lý lẽ. Bạn thường đặt câu hỏi để hiểu hệ thống và phát hiện mô hình.'],
            ESTP: ['Người hành động linh hoạt', 'Năng động, thực tế và phản ứng nhanh trước cơ hội. Bạn thích thử nghiệm, giải quyết vấn đề ngay và thích ứng linh hoạt.'],
            ESFP: ['Người lan tỏa nhiệt huyết', 'Nhiệt tình, cởi mở và trân trọng trải nghiệm. Bạn có khả năng kết nối mọi người và mang lại năng lượng tích cực.'],
            ENFP: ['Người truyền cảm hứng', 'Sáng tạo, ưa kết nối và luôn tìm kiếm khả năng mới. Bạn có thể truyền cảm hứng, mở ra ý tưởng và thúc đẩy đổi mới.'],
            ENTP: ['Người tư duy sáng tạo', 'Thông minh, linh hoạt và yêu thích tranh luận ý tưởng. Bạn giỏi nhìn ra góc nhìn mới và thử thách các giả định.'],
            ESTJ: ['Người tổ chức quyết đoán', 'Thực tế, dứt khoát và tập trung vào hiệu quả. Bạn giỏi thiết lập quy trình, phân công rõ ràng và dẫn dắt việc đến đích.'],
            ESFJ: ['Người chăm sóc tập thể', 'Cởi mở, hòa đồng và coi trọng sự gắn kết. Bạn chú ý đến nhu cầu của người khác và dễ tạo môi trường hợp tác.'],
            ENFJ: ['Người dẫn dắt truyền cảm hứng', 'Nhiệt huyết, thấu hiểu và hướng đến phát triển cộng đồng. Bạn giỏi khích lệ mọi người cùng hướng tới mục tiêu chung.'],
            ENTJ: ['Người lãnh đạo chiến lược', 'Quyết đoán, có định hướng và giỏi tổ chức nguồn lực. Bạn thường nhìn ra mục tiêu lớn và xây dựng kế hoạch để đạt được.']
        };

        const profile = profiles[code];
        document.getElementById('mbti_result_code').textContent = code;
        document.getElementById('mbti_result_title').textContent = profile[0];
        document.getElementById('mbti_result_summary').textContent = profile[1];
        const result = document.getElementById('mbti_result');
        let hasTie = false;
        result.querySelectorAll('[data-mbti-left]').forEach(function(axis) {
            const { mbtiLeft: left, mbtiRight: right } = axis.dataset;
            const leftScore = scores[left];
            const rightScore = scores[right];
            const total = leftScore + rightScore;
            const tied = leftScore === rightScore;
            hasTie = hasTie || tied;
            axis.dataset.leading = tied ? 'tie' : leftScore > rightScore ? 'left' : 'right';
            axis.style.setProperty('--mbti-left-share', `${total ? leftScore / total * 100 : 50}%`);
            axis.querySelector('[data-mbti-status]').textContent = tied ? 'Cân bằng' : `Nghiêng về ${leftScore > rightScore ? left : right}`;
            axis.querySelector(`[data-mbti-score="${left}"]`).textContent = `${leftScore}/${total}`;
            axis.querySelector(`[data-mbti-score="${right}"]`).textContent = `${rightScore}/${total}`;
        });
        document.getElementById('mbti_tie_note').classList.toggle('hidden', !hasTie);
        result.classList.remove('hidden');
        result.focus({ preventScroll: true });
        result.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
    }

    function updateWheelValue(key, val) {
        const label = document.getElementById(`val_label_${key}`);
        if (label) label.textContent = `${val}/10`;

        const svg = document.getElementById('wheelChart');
        if (!svg) return;

        Array.from(document.querySelectorAll('input[name^="wheel["]')).forEach(function(input, index) {
            const centerAngle = -67.5 + index * 45;
            const angle = centerAngle * Math.PI / 180;
            const radius = wheelRadius * Number(input.value) / 10;
            const startAngle = (centerAngle - 22.5) * Math.PI / 180;
            const endAngle = (centerAngle + 22.5) * Math.PI / 180;
            const startX = wheelCenter + Math.cos(startAngle) * radius;
            const startY = wheelCenter + Math.sin(startAngle) * radius;
            const endX = wheelCenter + Math.cos(endAngle) * radius;
            const endY = wheelCenter + Math.sin(endAngle) * radius;
            const sector = document.getElementById(`wheelChart_sector_${index}`);
            if (sector) {
                sector.setAttribute('d', `M ${wheelCenter} ${wheelCenter} L ${startX.toFixed(2)} ${startY.toFixed(2)} A ${radius.toFixed(2)} ${radius.toFixed(2)} 0 0 1 ${endX.toFixed(2)} ${endY.toFixed(2)} Z`);
            }
        });
    }

    function updateDesiredWheelValue(key, val) {
        const label = document.getElementById(`desired_val_label_${key}`);
        if (label) label.textContent = `${val}/10`;

        const svg = document.getElementById('desiredWheelChart');
        if (!svg) return;

        Array.from(document.querySelectorAll('input[name^="desired_wheel["]')).forEach(function(input, index) {
            const centerAngle = -67.5 + index * 45;
            const radius = wheelRadius * Number(input.value) / 10;
            const startAngle = (centerAngle - 22.5) * Math.PI / 180;
            const endAngle = (centerAngle + 22.5) * Math.PI / 180;
            const startX = wheelCenter + Math.cos(startAngle) * radius;
            const startY = wheelCenter + Math.sin(startAngle) * radius;
            const endX = wheelCenter + Math.cos(endAngle) * radius;
            const endY = wheelCenter + Math.sin(endAngle) * radius;
            const sector = document.getElementById(`desiredWheelChart_sector_${index}`);
            if (sector) {
                sector.setAttribute('d', `M ${wheelCenter} ${wheelCenter} L ${startX.toFixed(2)} ${startY.toFixed(2)} A ${radius.toFixed(2)} ${radius.toFixed(2)} 0 0 1 ${endX.toFixed(2)} ${endY.toFixed(2)} Z`);
            }
        });
    }

    function updateNumerology(dateStr) {
        if (!dateStr) return;
        const digits = dateStr.replace(/\D/g, '');
        let sum = 0;
        for (let c of digits) sum += parseInt(c, 10);
        while (sum > 9 && sum !== 11 && sum !== 22 && sum !== 33) {
            let nextSum = 0;
            for (let c of sum.toString()) nextSum += parseInt(c, 10);
            sum = nextSum;
        }

        const descriptions = {
            1: "Đường đời số 1: Tinh thần tiên phong, độc lập, quyết đoán và năng lực dẫn dắt xuất sắc.",
            2: "Đường đời số 2: Khả năng hòa giải, tinh tế, lắng nghe và gắn kết đồng đội tuyệt vời.",
            3: "Đường đời số 3: Tư duy sáng tạo, hoạt ngôn, giàu cảm hứng và lan tỏa năng lượng tích cực.",
            4: "Đường đời số 4: Tính kỷ luật, thực tế, vững chắc, cẩn trọng và có quy chuẩn rõ ràng.",
            5: "Đường đời số 5: Thích nghi nhanh, linh hoạt, tự do tư duy và đam mê khám phá công nghệ mới.",
            6: "Đường đời số 6: Tinh thần phụng sự, yêu thương, quan tâm chăm sóc gia đình và tập thể.",
            7: "Đường đời số 7: Tư duy phân tích sâu sắc, tìm tòi bản chất chân lý và học hỏi không ngừng.",
            8: "Đường đời số 8: Bản lĩnh quản trị, tư duy mục tiêu, tính kỷ luật và điều hành hiệu quả.",
            9: "Đường đời số 9: Gắn liền với lòng trắc ẩn, tính bao dung, trực giác tốt, tinh thần trách nhiệm cao và mong muốn mang lại những giá trị tích cực cho cộng đồng.",
            11: "Đường đời số 11: Trực giác tâm linh nhạy bén, khả năng truyền cảm hứng và khai sáng tiềm năng.",
            22: "Đường đời số 22: Khả năng kiến tạo những công trình, hệ thống lớn mang tầm vóc thực tiễn cao.",
            33: "Đường đời số 33: Tấm lòng vị tha vô điều kiện, chữa lành và nâng đỡ tinh thần tập thể."
        };

        const badge = document.getElementById('num_badge');
        const title = document.getElementById('num_title');
        const desc = document.getElementById('num_desc');
        if (badge) badge.innerText = sum;
        if (title) title.innerText = `Con số đường đời số ${sum}`;
        if (desc) desc.innerText = descriptions[sum] || descriptions[9];
    }

    // 4. Xử lý Nộp Toàn Bộ Bài Test Đánh Giá Toàn Diện (Hỗ trợ validate đa bước mượt mà)
    async function submitAssessmentTest() {
        if (!validateNlpRatings()) return;

        const missingItems = [];
        let firstMissingSection = null;

        const nlpQuestions = new Map();
        document.querySelectorAll('select[name^="nlp["]').forEach(function(select) {
            const question = select.dataset.nlpQuestion;
            if (!nlpQuestions.has(question)) nlpQuestions.set(question, []);
            nlpQuestions.get(question).push(select);
        });
        nlpQuestions.forEach(function(selects, question) {
            const unanswered = selects.filter(select => !select.value).length;
            if (unanswered > 0) {
                missingItems.push(`Bài 1 - NLP, Câu ${question}: còn ${unanswered} mức điểm chưa chọn`);
                firstMissingSection ??= 1;
            }
        });

        if (!document.querySelector('input[name="disc_choice"]:checked')) {
            missingItems.push('Bài 2 - DISC: chưa chọn xu hướng làm việc');
            firstMissingSection ??= 2;
        }
        if (!document.querySelector('input[name="disc[q2]"]:checked')) {
            missingItems.push('Bài 2 - DISC Câu 2: chưa chọn đáp án');
            firstMissingSection ??= 2;
        }
        document.querySelectorAll('#mbti-test fieldset').forEach(function(fieldset, index) {
            if (!fieldset.querySelector('input[type="radio"]:checked')) {
                missingItems.push(`Bài 3 - MBTI, câu ${index + 1}: chưa chọn đáp án`);
                firstMissingSection ??= 3;
            }
        });
        const numerologyDob = document.querySelector('input[name="numerology_dob"]');
        if (numerologyDob && !numerologyDob.value) {
            missingItems.push('Bài 3 - Nhân số học: chưa chọn ngày sinh');
            firstMissingSection ??= 3;
        }

        const wheelLesson = document.querySelector('textarea[name="wheel_lesson"]');
        if (wheelLesson && !wheelLesson.value.trim()) {
            missingItems.push('Bài 4 - Bánh xe cuộc đời: chưa nhập bài học sâu sắc rút ra');
            firstMissingSection ??= 4;
        }

        const p3Fields = [
            ['goal_short', 'Mục tiêu ngắn hạn'],
            ['goal_long', 'Mục tiêu dài hạn'],
            ['biggest_success', 'Thành công lớn nhất'],
            ['why_apply', 'Lý do ứng tuyển'],
            ['work_organization', 'Cách sắp xếp công việc'],
            ['failure_lesson', 'Bài học từ thất bại'],
            ['why_choose_you', 'Lý do công ty nên chọn bạn'],
        ];
        p3Fields.forEach(function([name, label]) {
            const field = document.querySelector(`textarea[name="${name}"]`);
            if (field && !field.value.trim()) {
                missingItems.push(`Bài 5 - ${label}: chưa nhập nội dung`);
                firstMissingSection ??= 5;
            }
        });

        const quizGroups = {};
        document.querySelectorAll('input[type="radio"][name^="answers["]').forEach(function(rb) {
            if (!quizGroups[rb.name]) quizGroups[rb.name] = false;
            if (rb.checked) quizGroups[rb.name] = true;
        });
        let quizNumber = 0;
        for (const key in quizGroups) {
            quizNumber++;
            if (!quizGroups[key]) {
                missingItems.push(`Bài 6 - Câu trắc nghiệm AZ Media số ${quizNumber}: chưa chọn đáp án`);
                firstMissingSection ??= 6;
            }
        }

        const selectedChannels = document.querySelectorAll('input[name="az_channels[]"]:checked');
        if (selectedChannels.length === 0) {
            missingItems.push('Bài 6 - Kênh tìm hiểu AZ Media: chưa chọn ít nhất một kênh');
            firstMissingSection ??= 6;
        }

        const impression = document.querySelector('textarea[name="az_impression"]');
        if (impression && impression.value.trim().length < 10) {
            missingItems.push('Bài 6 - Cảm nhận và mong muốn thực tập: cần nhập ít nhất 10 ký tự');
            firstMissingSection ??= 6;
        }

        if (missingItems.length > 0) {
            alert('Bạn chưa hoàn thành đầy đủ bài đánh giá:\n\n• ' + missingItems.join('\n• ') +
                '\n\nHệ thống đã chuyển bạn đến phần cần hoàn thành đầu tiên.');
            switchTab(firstMissingSection);
            return;
        }

        // Xác nhận nộp bài lần cuối
        const isSure = confirm('Bạn đã sẵn sàng nộp bài Đánh Giá Năng Lực Toàn Diện AZHR?\n\nToàn bộ câu trả lời trong 6 bài sẽ được nộp và tự động chuyển đổi thành file PDF lưu trữ hồ sơ cho Ban Tuyển Dụng AZ Media.');
        if (!isSure) return;

        if (!(await saveDraftNow())) {
            alert('Hệ thống chưa xác nhận lưu được bản nháp. Vui lòng kiểm tra kết nối và thử nộp lại.');
            return;
        }

        // Cập nhật giao diện nút nộp bài sang trạng thái đang tải
        const btn = document.getElementById('submit_test_btn');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Đang nộp bài & xuất file PDF lưu trữ...';
            btn.classList.add('opacity-75', 'cursor-not-allowed');
        }

        // Nộp form chính thức lên máy chủ
        const form = document.getElementById('test_form');
        form.submit();
    }
</script>
@endpush
