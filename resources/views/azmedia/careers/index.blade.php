@extends('azmedia.layouts.app')

@section('title', 'Tuyển Dụng Thực Tập Sinh 2026 - AZ Media Đà Nẵng')

@push('styles')
<style>
    .careers-hero {
        background:
            radial-gradient(circle at 82% 10%, rgb(255 186 102 / 28%), transparent 24rem),
            radial-gradient(circle at 8% 100%, rgb(251 146 60 / 16%), transparent 28rem),
            linear-gradient(112deg, #431407 0%, #7c2d12 48%, #ea580c 100%);
        border-bottom: 1px solid rgb(255 237 213 / 35%);
    }
    .careers-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        background-image:
            linear-gradient(rgb(255 237 213 / 8%) 1px, transparent 1px),
            linear-gradient(90deg, rgb(255 237 213 / 8%) 1px, transparent 1px);
        background-size: 52px 52px;
        mask-image: linear-gradient(90deg, transparent 35%, black 100%);
    }
    .careers-hero .text-gradient {
        background-image: linear-gradient(110deg, #fb923c, #f97316);
    }
    .hero-program-card {
        box-shadow: 0 24px 70px rgb(15 23 42 / 32%);
    }
    .hero-program-card::after {
        content: "";
        position: absolute;
        right: -42px;
        bottom: -42px;
        width: 110px;
        height: 110px;
        border-radius: 9999px;
        background: rgb(249 115 22 / 10%);
    }
    .careers-program {
        background-color: #ff8d00;
    }
    .program-phase-card {
        box-shadow: 0 3px 8px rgba(102, 49, 0, 0.12), 0 16px 30px -10px rgba(102, 49, 0, 0.38);
    }
    @media (prefers-reduced-motion: no-preference) {
        .careers-enter {
            animation: careers-enter 480ms cubic-bezier(.2,.7,.2,1) backwards;
        }
        @keyframes careers-enter {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
    }
    @media (min-width: 768px) and (prefers-reduced-motion: no-preference) {
        [data-reveal-group] > .careers-enter:nth-child(3n + 2) { animation-delay: 55ms; }
        [data-reveal-group] > .careers-enter:nth-child(3n) { animation-delay: 110ms; }
    }
</style>
@endpush

@section('content')

<!-- Hero Section -->
<section class="careers-hero relative overflow-hidden text-white py-14 sm:py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-[1.18fr_.82fr] gap-10 xl:gap-16 items-center">
            <div class="text-center lg:text-left">
                <div class="inline-flex items-center gap-2 rounded-full border border-orange-400/30 bg-orange-400/10 px-4 py-2 text-xs font-bold text-orange-300">
                    <span class="h-2 w-2 rounded-full bg-orange-400"></span>
                    Tuyển dụng thực tập sinh 2026 · Đà Nẵng
                </div>

                <h1 class="mt-6 max-w-3xl text-4xl sm:text-5xl xl:text-[58px] font-extrabold tracking-tight leading-[1.12]">
                    Học qua dự án.<br>
                    <span class="text-gradient">Làm chủ kỹ năng thực tế.</span>
                </h1>

                <div class="mt-5 max-w-2xl text-base sm:text-lg leading-8 text-slate-300">
                    <p>
                        <strong class="text-white">AZ Media</strong> là đơn vị đào tạo thực chiến và tư vấn chuyển đổi số,
                        đồng hành cùng doanh nghiệp và thế hệ trẻ trên hành trình phát triển.
                    </p>
                    <p class="mt-2 text-orange-200">
                        “Định hình tư duy – Chinh phục thị trường số”
                    </p>
                </div>

                <div class="mt-7 flex flex-col sm:flex-row items-stretch sm:items-center justify-center lg:justify-start gap-3">
                    <a href="#positions" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-orange-500 px-6 py-3.5 font-bold text-white shadow-lg shadow-orange-950/30 transition hover:-translate-y-0.5 hover:bg-orange-400">
                        <i class="fa-solid fa-briefcase"></i>
                        Khám phá vị trí thực tập
                    </a>
                    <a href="{{ route('azmedia.candidate.track') }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/5 px-6 py-3.5 font-bold text-white transition hover:border-orange-300/50 hover:bg-white/10">
                        <i class="fa-solid fa-magnifying-glass text-orange-300"></i>
                        Tra cứu hồ sơ
                    </a>
                </div>

                <div class="mt-8 grid grid-cols-2 sm:grid-cols-4 divide-x divide-white/10 border-y border-white/10 py-5">
                    <div class="px-3 first:pl-0">
                        <div class="text-xl sm:text-2xl font-extrabold text-white">300+</div>
                        <div class="mt-1 text-xs text-slate-400">Doanh nghiệp tư vấn</div>
                    </div>
                    <div class="px-3">
                        <div class="text-xl sm:text-2xl font-extrabold text-orange-300">1.000+</div>
                        <div class="mt-1 text-xs text-slate-400">Người được đào tạo</div>
                    </div>
                    <div class="px-3">
                        <div class="text-xl sm:text-2xl font-extrabold text-white">100+</div>
                        <div class="mt-1 text-xs text-slate-400">Khóa học chuyên sâu</div>
                    </div>
                    <div class="px-3">
                        <div class="text-xl sm:text-2xl font-extrabold text-emerald-400">95%</div>
                        <div class="mt-1 text-xs text-slate-400">Hoàn tất thực tập</div>
                    </div>
                </div>
            </div>

            <div class="hero-program-card relative overflow-hidden rounded-3xl border border-white/70 bg-white p-5 sm:p-7 text-slate-800">
                <div class="relative z-10">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-orange-600">Chương trình thực tập</p>
                            <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold leading-tight text-slate-900">
                                3 tháng – Dự án thật – Mentor thật
                            </h2>
                        </div>
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-slate-900 text-xl text-orange-400">
                            <i class="fa-solid fa-rocket"></i>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-3 gap-2">
                        <div class="rounded-2xl border border-orange-100 bg-orange-50 px-3 py-4 text-center">
                            <i class="fa-solid fa-book-open text-lg text-orange-600"></i>
                            <p class="mt-2 text-xs font-bold leading-5 text-slate-700">Nền tảng</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3 py-4 text-center">
                            <i class="fa-solid fa-laptop-code text-lg text-slate-700"></i>
                            <p class="mt-2 text-xs font-bold leading-5 text-slate-700">Thực chiến</p>
                        </div>
                        <div class="rounded-2xl border border-blue-100 bg-blue-50 px-3 py-4 text-center">
                            <i class="fa-solid fa-award text-lg text-blue-600"></i>
                            <p class="mt-2 text-xs font-bold leading-5 text-slate-700">Hoàn thành</p>
                        </div>
                    </div>

                    <form action="{{ route('azmedia.candidate.track.post') }}" method="POST" class="mt-6">
                        @csrf
                        <label for="hero-track-keyword" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-700">
                            Đã nộp hồ sơ? Kiểm tra trạng thái
                        </label>
                        <div class="flex flex-col sm:flex-row gap-2">
                            <input id="hero-track-keyword" type="text" name="keyword" required
                                   placeholder="Mã hồ sơ hoặc Email"
                                   class="min-w-0 flex-1 rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                            <button type="submit" class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-bold text-white transition hover:bg-slate-800">
                                <i class="fa-solid fa-magnifying-glass mr-1"></i> Tra cứu
                            </button>
                        </div>
                    </form>

                    <button type="button" onclick="openApplyModal()" class="relative z-10 mt-3 flex w-full items-center justify-center gap-2 rounded-xl bg-orange-500 px-5 py-3.5 text-sm font-bold text-white shadow-md shadow-orange-200 transition hover:bg-orange-600">
                        <i class="fa-solid fa-file-arrow-up"></i>
                        Nộp CV nhanh
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Ý Nghĩa Thương Hiệu AZ MEDIA & 7 Giá Trị Cốt Lõi -->
<section id="about" class="py-20 bg-orange-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 data-reveal class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-4">
                Ý Nghĩa Cái Tên AZMedia Là Gì?
            </h2>
        </div>

        <!-- 3 Trụ Cột: A - Z - M -->
        <div data-reveal-group class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            <!-- A: Action -->
            <div class="bg-gradient-to-br from-orange-50 to-white p-8 rounded-2xl border border-orange-100 shadow-md shadow-orange-100/70 hover:shadow-xl hover:shadow-orange-200/70 hover:-translate-y-1 transition duration-300">
                <div class="w-14 h-14 rounded-2xl gradient-brand text-white flex items-center justify-center text-2xl font-black mb-6 shadow">
                    A
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">A (Action)</h3>
                <p class="text-sm font-semibold text-brand-600 mb-3">"Học lý thuyết để nắm rõ bản chất, hành động để thành công"</p>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Tức là “hành động”, AZmedia muốn học viên “học lý thuyết để nắm rõ bản chất, hành động để thành công”.
                </p>
            </div>

            <!-- Z: Zoom -->
            <div class="bg-gradient-to-br from-slate-50 to-white p-8 rounded-2xl border border-slate-200 shadow-md shadow-slate-200/80 hover:shadow-xl hover:shadow-slate-300/70 hover:-translate-y-1 transition duration-300">
                <div class="w-14 h-14 rounded-2xl bg-slate-900 text-white flex items-center justify-center text-2xl font-black mb-6 shadow">
                    Z
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Z (Zoom)</h3>
                <p class="text-sm font-semibold text-slate-700 mb-3">Tầm nhìn xa trông rộng & Sự phát triển vượt bậc</p>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Được hiểu là phóng to. Phóng to được hiểu là tầm nhìn xa trông rộng, là sự phát triển, sự trưởng thành.
                </p>
            </div>

            <!-- M: Media -->
            <div class="bg-gradient-to-br from-blue-50 to-white p-8 rounded-2xl border border-blue-100 shadow-md shadow-blue-100/80 hover:shadow-xl hover:shadow-blue-200/70 hover:-translate-y-1 transition duration-300">
                <div class="w-14 h-14 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-2xl font-black mb-6 shadow">
                    M
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">M (Media)</h3>
                <p class="text-sm font-semibold text-blue-600 mb-3">Công cụ kết nối & Dữ liệu chuyển đổi số</p>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Media là những kênh truyền tải truyền thông hoặc các công cụ được sử dụng để lưu trữ và cung cấp thông tin hoặc dữ liệu.
                </p>
            </div>
        </div>

        <!-- Cam kết thương hiệu A - Z - M -->
        <div data-reveal-group class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            <section class="p-7 rounded-2xl border-2 border-orange-400 bg-orange-50/30 shadow-md shadow-orange-100/80 hover:shadow-xl hover:shadow-orange-200/70 hover:-translate-y-1 transition duration-300">
                <ul class="space-y-4 text-sm leading-relaxed text-slate-700">
                    <li class="flex gap-2"><i class="fa-solid fa-check mt-1 text-brand-600"></i><span>Không hướng dẫn lý thuyết suông. Thực hành, ứng dụng chính là cách để thấm thấu kiến thức một cách tốt nhất.</span></li>
                    <li class="flex gap-2"><i class="fa-solid fa-check mt-1 text-brand-600"></i><span>Không làm tốn thời gian của bạn, kiến thức cô đọng trong những gì hữu ích nhất.</span></li>
                    <li class="flex gap-2"><i class="fa-solid fa-check mt-1 text-brand-600"></i><span>Huấn luyện chuẩn, hành động ngay. AZmedia là môi trường để thúc đẩy bạn hành động không ngừng, đến khi bạn vươn đến thành công.</span></li>
                </ul>
            </section>

            <section class="p-7 rounded-2xl border-2 border-orange-400 bg-slate-50 shadow-md shadow-slate-200/80 hover:shadow-xl hover:shadow-slate-300/70 hover:-translate-y-1 transition duration-300">
                <ul class="space-y-4 text-sm leading-relaxed text-slate-700">
                    <li class="flex gap-2"><i class="fa-solid fa-check mt-1 text-brand-600"></i><span>Mang đến cho bạn lối tư duy của người thành công, thoát khỏi lối mòn tư duy thông thường.</span></li>
                    <li class="flex gap-2"><i class="fa-solid fa-check mt-1 text-brand-600"></i><span>Tư vấn cho bạn giải pháp, chiến lược để phát triển lâu dài, bền vững.</span></li>
                    <li class="flex gap-2"><i class="fa-solid fa-check mt-1 text-brand-600"></i><span>Giúp bạn rèn luyện những tố chất cần thiết để bạn sẵn sàng vươn mình, trưởng thành.</span></li>
                </ul>
            </section>

            <section class="p-7 rounded-2xl border-2 border-orange-400 bg-blue-50/30 shadow-md shadow-blue-100/80 hover:shadow-xl hover:shadow-blue-200/70 hover:-translate-y-1 transition duration-300">
                <ul class="space-y-4 text-sm leading-relaxed text-slate-700">
                    <li class="flex gap-2"><i class="fa-solid fa-check mt-1 text-brand-600"></i><span>Media là người dẫn lối cho bạn vượt qua những ngã rẽ cuộc đời.</span></li>
                    <li class="flex gap-2"><i class="fa-solid fa-check mt-1 text-brand-600"></i><span>Media là người lắng nghe khi bạn đưa ra quyết định.</span></li>
                    <li class="flex gap-2"><i class="fa-solid fa-check mt-1 text-brand-600"></i><span>Media là người thầy thông thái giúp bạn khai phá bản thân.</span></li>
                    <li class="flex gap-2"><i class="fa-solid fa-check mt-1 text-brand-600"></i><span>Media là người tạo động lực bạn cần khi hành động mạnh mẽ.</span></li>
                    <li class="flex gap-2"><i class="fa-solid fa-check mt-1 text-brand-600"></i><span>Media là người đồng hành cùng bạn tạo ra những thành quả phi thường.</span></li>
                </ul>
            </section>
        </div>

        <!-- 7 Giá Trị Cốt Lõi Grid -->
        <div id="core-values" class="bg-orange-100 rounded-3xl p-8 sm:p-12 border border-slate-100 shadow-xl shadow-slate-200/70">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <h3 class="text-2xl font-extrabold text-slate-900">7 Giá Trị Cốt Lõi AZ Media Cống Hiến</h3>
                <p class="text-xs text-slate-500 mt-2">Kim chỉ nam định hình môi trường làm việc và văn hóa ứng xử chuyên nghiệp</p>
            </div>

            <div data-reveal-group class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- 1. Đạo đức -->
                <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-md shadow-slate-200/70 hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div class="text-brand-600 text-2xl mb-3"><i class="fa-solid fa-shield-heart"></i></div>
                    <h4 class="font-bold text-base text-slate-900 mb-1">1. Đạo đức</h4>
                    <p class="text-xs text-slate-600">Giá trị cốt lõi tối thượng, chân thành, trung thực, minh bạch và cam kết không bao giờ bỏ rơi đối tác.</p>
                </div>

                <!-- 2. Trí tuệ -->
                <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-md shadow-slate-200/70 hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div class="text-brand-600 text-2xl mb-3"><i class="fa-solid fa-brain"></i></div>
                    <h4 class="font-bold text-base text-slate-900 mb-1">2. Trí tuệ</h4>
                    <p class="text-xs text-slate-600">Tri thức là chìa khóa cạnh tranh. Không ngừng cập nhật Marketing, Công nghệ, AI và tư duy sáng tạo dám nghĩ dám làm.</p>
                </div>

                <!-- 3. Môi trường -->
                <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-md shadow-slate-200/70 hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div class="text-brand-600 text-2xl mb-3"><i class="fa-solid fa-seedling"></i></div>
                    <h4 class="font-bold text-base text-slate-900 mb-1">3. Môi trường</h4>
                    <p class="text-xs text-slate-600 font-semibold text-brand-700">"Thầy giỏi - Bạn tốt - Sách hay"</p>
                    <p class="text-xs text-slate-600 mt-1">Xây dựng môi trường chuyên nghiệp, cởi mở, gắn kết và hỗ trợ lẫn nhau trong từng dòng mã và dự án.</p>
                </div>

                <!-- 4. Tận tâm -->
                <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-md shadow-slate-200/70 hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div class="text-brand-600 text-2xl mb-3"><i class="fa-solid fa-heart-pulse"></i></div>
                    <h4 class="font-bold text-base text-slate-900 mb-1">4. Tận tâm</h4>
                    <p class="text-xs text-slate-600 font-semibold text-slate-800">"Có tâm ắt sẽ có tầm"</p>
                    <p class="text-xs text-slate-600 mt-1">Mọi hoạt động huấn luyện, hướng dẫn thực tập sinh đều xuất phát từ đam mê và trách nhiệm cao nhất.</p>
                </div>

                <!-- 5. Cam kết -->
                <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-md shadow-slate-200/70 hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div class="text-brand-600 text-2xl mb-3"><i class="fa-solid fa-handshake-angle"></i></div>
                    <h4 class="font-bold text-base text-slate-900 mb-1">5. Cam kết</h4>
                    <p class="text-xs text-slate-600">Nói đi đôi với làm, giữ trọn chữ tín về tiến độ và chất lượng thực tế thay vì những lời hứa hẹn suông.</p>
                </div>

                <!-- 6. Đổi mới sáng tạo -->
                <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-md shadow-slate-200/70 hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div class="text-brand-600 text-2xl mb-3"><i class="fa-solid fa-lightbulb"></i></div>
                    <h4 class="font-bold text-base text-slate-900 mb-1">6. Đổi mới sáng tạo</h4>
                    <p class="text-xs text-slate-600">Gìn giữ bản sắc truyền thống đồng thời không ngừng tìm kiếm giải pháp công nghệ mới để tối ưu hiệu quả.</p>
                </div>

                <!-- 7. Kết quả -->
                <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-md shadow-slate-200/70 hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div class="text-brand-600 text-2xl mb-3"><i class="fa-solid fa-trophy"></i></div>
                    <h4 class="font-bold text-base text-slate-900 mb-1">7. Kết quả</h4>
                    <p class="text-xs text-slate-600">Thước đo thực tế của mọi sự cống hiến, giúp thực tập sinh bứt phá từ "bình thường" sang "phi thường".</p>
                </div>

                <!-- Thông tin chi nhánh Đà Nẵng -->
                <div class="bg-gradient-to-br from-brand-600 to-orange-700 text-white p-6 rounded-xl shadow-lg shadow-orange-300/70 hover:shadow-xl hover:shadow-orange-400/60 hover:-translate-y-1 transition duration-300">
                    <div class="text-white text-2xl mb-3"><i class="fa-solid fa-location-dot"></i></div>
                    <h4 class="font-bold text-base mb-1">Chi nhánh Đà Nẵng</h4>
                    <p class="text-xs text-orange-100">84 Nguyễn Hữu Dật, P. Hòa Cường, Q. Hải Châu, TP. Đà Nẵng</p>
                    <p class="text-xs text-orange-200 mt-2">Hotline: 0968.825.068</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Lộ Trình Đào Tạo Thực Tập Sinh 3 Tháng (Internship Roadmap) -->
<section id="internship-program" class="careers-program py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100 text-brand-700">
                Lộ Trình Đào Tạo Thực Tập Chuẩn
            </span>
            <h2 data-reveal class="text-3xl sm:text-4xl font-extrabold text-stone-900 mt-3 mb-4">
                3 Tháng Thực Chiến Từ Cơ Bản Đến Làm Chủ Dự Án
            </h2>
            <p class="text-stone-800 text-sm sm:text-base">
                Quy trình đào tạo bài bản được thiết kế bởi Mentor Lê Đình Quang, đảm bảo bạn vững vàng kiến thức và sẵn sàng đi làm ngay sau kỳ thực tập.
            </p>
        </div>

        <div data-reveal-group class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
            <!-- Phase 1 -->
            <div class="program-phase-card bg-white rounded-2xl p-8 border border-slate-200 relative">
                <span class="absolute -top-4 left-8 px-4 py-1 rounded-full text-xs font-black bg-brand-600 text-white shadow">
                    GIAI ĐOẠN 1 • TUẦN 1 - 4
                </span>
                <div class="text-3xl font-black text-brand-600 mt-2 mb-4">Onboarding & Kỹ Năng Nền Tảng</div>
                <ul class="text-xs text-slate-600 space-y-3 mb-6">
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i>
                        <span>Làm quen văn hóa công ty, quy trình Git Workflow, Jira/Kanban.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i>
                        <span>Được Mentor Lê Đình Quang hướng dẫn 1-1 ("Thầy giỏi").</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i>
                        <span>Huấn luyện kiến trúc Clean Code, RESTful API, Database Indexing.</span>
                    </li>
                </ul>
                <div class="p-3 rounded-xl bg-orange-50 text-xs font-semibold text-brand-800 border border-orange-100">
                    🎯 Mục tiêu: Nắm chắc bản chất công nghệ và quy chuẩn coding của dự án.
                </div>
            </div>

            <!-- Phase 2 -->
            <div class="program-phase-card bg-white rounded-2xl p-8 border border-slate-200 relative">
                <span class="absolute -top-4 left-8 px-4 py-1 rounded-full text-xs font-black bg-slate-900 text-white shadow">
                    GIAI ĐOẠN 2 • TUẦN 5 - 8
                </span>
                <div class="text-3xl font-black text-slate-900 mt-2 mb-4">Thực Chiến Dự Án Thực Tế</div>
                <ul class="text-xs text-slate-600 space-y-3 mb-6">
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i>
                        <span>Tham gia trực tiếp module của hệ thống nội bộ Mini-ATS & Khách hàng.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i>
                        <span>Phối hợp đa phòng ban giữa Dev, Tester, UI/UX và Marketing.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i>
                        <span>Kiểm thử tự động, tối ưu hiệu năng tốc độ tải trang dưới 2 giây.</span>
                    </li>
                </ul>
                <div class="p-3 rounded-xl bg-slate-100 text-xs font-semibold text-slate-800 border border-slate-200">
                    🎯 Mục tiêu: Xây dựng sản phẩm hoàn thiện, tích lũy kinh nghiệm làm việc nhóm.
                </div>
            </div>

            <!-- Phase 3 -->
            <div class="program-phase-card bg-white rounded-2xl p-8 border border-slate-200 relative">
                <span class="absolute -top-4 left-8 px-4 py-1 rounded-full text-xs font-black bg-emerald-600 text-white shadow">
                    GIAI ĐOẠN 3 • TUẦN 9 - 12
                </span>
                <div class="text-3xl font-black text-emerald-700 mt-2 mb-4">Đánh Giá & Offer Chính Thức</div>
                <ul class="text-xs text-slate-600 space-y-3 mb-6">
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i>
                        <span>Đánh giá kết quả bằng hệ thống Scorecard tiêu chuẩn (Tech, Logic, Attitude, Comm).</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i>
                        <span>Cấp dấu mộc tròn pháp nhân xác nhận báo cáo thực tập cho trường.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i>
                        <span>Cơ hội ký hợp đồng nhân viên chính thức (Official Member) tại AZ Media.</span>
                    </li>
                </ul>
                <div class="p-3 rounded-xl bg-emerald-50 text-xs font-semibold text-emerald-800 border border-emerald-100">
                    🎯 Mục tiêu: Tốt nghiệp thực tập xuất sắc, khởi đầu sự nghiệp vững chắc.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Danh Sách Vị Trí Tuyển Dụng & Bộ Lọc Đa Năng -->
<section id="positions" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 mb-10 pb-6 border-b border-slate-100">
            <div>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100 text-brand-700">
                    Cơ Hội Nghề Nghiệp 2026
                </span>
                <h2 data-reveal class="text-3xl font-extrabold text-slate-900 mt-2">
                    Các Vị Trí Thực Tập Sinh Đang Mở Tuyển
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Hiện có <strong class="text-brand-600">{{ $positions->count() }}</strong> vị trí đang mở tiếp nhận hồ sơ tại Chi nhánh Đà Nẵng & Trụ sở chính
                </p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="openApplyModal()" class="px-5 py-2.5 rounded-xl font-bold text-white gradient-brand shadow text-xs sm:text-sm flex items-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i> Nộp hồ sơ nhanh
                </button>
            </div>
        </div>

        <!-- Filter Tabs & Dropdowns -->
        <form action="{{ route('azmedia.home') }}#positions" method="GET" class="bg-slate-50 p-4 sm:p-6 rounded-2xl border border-slate-200/80 mb-10">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Chuyên ngành -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Lĩnh vực / Chuyên ngành:</label>
                    <select name="category" onchange="this.form.submit()" class="w-full text-xs sm:text-sm rounded-xl border-slate-200 py-2.5 px-3 bg-white focus:ring-2 focus:ring-brand-500 focus:outline-none">
                        <option value="all" {{ request('category') == 'all' ? 'selected' : '' }}>Tất cả chuyên ngành</option>
                        @include('azmedia.partials.specialty-options', ['includeFields' => true])
                    </select>
                </div>

                <!-- Hình thức -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Hình thức thực tập:</label>
                    <select name="type" onchange="this.form.submit()" class="w-full text-xs sm:text-sm rounded-xl border-slate-200 py-2.5 px-3 bg-white focus:ring-2 focus:ring-brand-500 focus:outline-none">
                        <option value="all" {{ request('type') == 'all' ? 'selected' : '' }}>Tất cả hình thức</option>
                        <option value="part_time" {{ request('type') == 'part_time' ? 'selected' : '' }}>Bán thời gian (Part-time)</option>
                        <option value="full_time" {{ request('type') == 'full_time' ? 'selected' : '' }}>Toàn thời gian (Full-time)</option>
                    </select>
                </div>

                <!-- Địa điểm -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Địa điểm làm việc:</label>
                    <select name="location" onchange="this.form.submit()" class="w-full text-xs sm:text-sm rounded-xl border-slate-200 py-2.5 px-3 bg-white focus:ring-2 focus:ring-brand-500 focus:outline-none">
                        <option value="all" {{ request('location') == 'all' ? 'selected' : '' }}>Tất cả chi nhánh</option>
                        <option value="Đà Nẵng" {{ request('location') == 'Đà Nẵng' ? 'selected' : '' }}>Đà Nẵng (84 Nguyễn Hữu Dật)</option>
                        <option value="Hồ Chí Minh" {{ request('location') == 'Hồ Chí Minh' ? 'selected' : '' }}>TP. Hồ Chí Minh (102A Cống Quỳnh)</option>
                    </select>
                </div>

                <!-- Reset / Filter button -->
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 py-2.5 rounded-xl bg-slate-900 text-white text-xs sm:text-sm font-bold hover:bg-slate-800 transition">
                        <i class="fa-solid fa-filter mr-1"></i> Lọc vị trí
                    </button>
                    @if(request()->hasAny(['category', 'type', 'location']))
                        <a href="{{ route('azmedia.home') }}#positions" class="px-3 py-2.5 rounded-xl bg-slate-200 text-slate-700 hover:bg-slate-300 text-xs font-bold transition" title="Xóa bộ lọc">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>

        @php
            $selectedCategory = request('category', 'all');
            $selectedFieldKey = collect(config('internships.fields'))
                ->filter(fn ($field, $key) => $selectedCategory === $key || array_key_exists($selectedCategory, $field['specialties']))
                ->keys()
                ->first();
            $hasActivePositionFilters = $selectedCategory !== 'all'
                || !in_array(request('type', 'all'), ['', 'all'], true)
                || !in_array(request('location', 'all'), ['', 'all'], true);
            $visibleFieldGroups = $positionsByField->filter(fn ($field, $key) =>
                $field['positions']->isNotEmpty() || !$hasActivePositionFilters || $key === $selectedFieldKey
            );
        @endphp

        <!-- Positions grouped by industry -->
        @if($visibleFieldGroups->isEmpty())
            <div class="py-16 text-center text-slate-500 bg-slate-50 rounded-2xl border border-dashed border-slate-300">
                <i class="fa-solid fa-briefcase text-4xl text-slate-300 mb-3"></i>
                <p class="text-sm font-semibold">Chưa có vị trí nào phù hợp với bộ lọc đã chọn.</p>
                <a href="{{ route('azmedia.home') }}#positions" class="inline-block mt-3 text-xs text-brand-600 font-bold hover:underline">
                    Xóa bộ lọc để xem tất cả vị trí
                </a>
            </div>
        @else
            <div class="space-y-8">
                @foreach($visibleFieldGroups as $fieldGroup)
                    <section aria-label="Ngành {{ $fieldGroup['name'] }}">
                        <header class="mb-4 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Ngành</p>
                                <h3 class="text-lg font-extrabold text-slate-900">{{ $fieldGroup['name'] }}</h3>
                            </div>
                            @if($fieldGroup['specialties'])
                                <div class="flex flex-wrap gap-2" aria-label="Các chuyên ngành">
                                    @foreach($fieldGroup['specialties'] as $category => $specialty)
                                        <span class="rounded-full bg-orange-50 px-3 py-1 text-[11px] font-semibold text-brand-700">{{ $specialty }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </header>

                        @if($fieldGroup['positions']->isEmpty())
                            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center text-sm text-slate-600">
                                Hiện chưa có vị trí tuyển dụng đang mở trong ngành này.
                            </div>
                        @else
                            <div data-reveal-group class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach($fieldGroup['positions'] as $job)
                <div class="bg-white rounded-2xl border border-slate-200 hover:border-brand-300 hover:shadow-xl transition-all duration-300 p-6 flex flex-col justify-between group">
                    <div>
                        <!-- Header Badges -->
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-orange-100 text-brand-700">
                                {{ $job->department }}
                            </span>
                            @if($job->is_featured)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-700 uppercase">
                                    <i class="fa-solid fa-fire text-rose-500"></i> Tuyển gấp
                                </span>
                            @endif
                        </div>

                        <!-- Job Title -->
                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-brand-600 transition mb-3 line-clamp-2">
                            <a href="{{ route('azmedia.job.detail', $job->slug) }}">
                                {{ $job->title }}
                            </a>
                        </h3>

                        <!-- Info pills -->
                        <div class="space-y-2 text-xs text-slate-600 mb-4">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-location-dot text-slate-400 w-4"></i>
                                <span class="truncate">{{ $job->location }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-clock text-slate-400 w-4"></i>
                                <span>{{ $job->type === 'part_time' ? 'Bán thời gian (Part-time)' : 'Toàn thời gian (Full-time)' }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-brand-600 font-semibold">
                                <i class="fa-solid fa-money-bill-wave w-4"></i>
                                <span>Thỏa thuận riêng</span>
                            </div>
                            @if($job->mentor_name)
                                <div class="flex items-center gap-2 text-slate-500">
                                    <i class="fa-solid fa-user-tie text-slate-400 w-4"></i>
                                    <span>Mentor: <strong>{{ $job->mentor_name }}</strong></span>
                                </div>
                            @endif
                        </div>

                        <p class="text-xs text-slate-500 line-clamp-3 mb-6">
                            {{ $job->summary }}
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                        <a href="{{ route('azmedia.job.detail', $job->slug) }}" class="text-xs font-bold text-slate-700 hover:text-brand-600 transition flex items-center gap-1">
                            Xem chi tiết <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        </a>
                        <button type="button" onclick="openApplyModal({{ $job->id }}, '{{ addslashes($job->title) }}')"
                                class="px-4 py-2 rounded-xl text-xs font-bold text-white gradient-brand shadow hover:shadow-md transition">
                            Ứng tuyển ngay
                        </button>
                    </div>
                </div>
                                @endforeach
                            </div>
                        @endif
                    </section>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Section: Cảm nhận Thực tế từ Sinh viên Thực tập sinh -->
<section class="py-20 bg-orange-100 border-t border-orange-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100 text-brand-700">
                Chia Sẻ Từ Các Cựu Thực Tập Sinh
            </span>
            <h2 data-reveal class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-3 mb-4">
                Trải Nghiệm Thực Tế Tại AZ Media Đà Nẵng
            </h2>
            <p class="text-slate-600 text-sm sm:text-base">
                Lắng nghe chia sẻ từ các bạn sinh viên đã trải qua kỳ thực tập và trưởng thành cùng công ty.
            </p>
        </div>

        <div data-reveal-group class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Review 1: Nguyễn Nhật Linh Ân (Từ báo cáo thực tập file bên trái!) -->
            <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm relative">
                <div class="flex items-center gap-1 text-amber-400 mb-4 text-xs">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed italic mb-6">
                    "Kỳ thực tập tại AZ Media chi nhánh Đà Nẵng (84 Nguyễn Hữu Dật) là bước ngoặt lớn trong quá trình học tập của em. Được Mentor Lê Đình Quang hướng dẫn trực tiếp theo triết lý 'Thầy giỏi - Bạn tốt - Sách hay', em đã tự tay xây dựng hệ thống website tuyển dụng thực tập sinh, nắm vững bản chất kiến trúc MVC/Laravel và biến lý thuyết thành hành động đúng như chữ A - Action trong tên công ty!"
                </p>
                <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                    <div class="w-11 h-11 rounded-full bg-brand-600 text-white font-bold flex items-center justify-center text-sm shadow">
                        LA
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900">Nguyễn Nhật Linh Ân</div>
                        <div class="text-[11px] text-slate-500">Lớp 24CNTT1A • Cao đẳng Đà Nẵng (DNC)</div>
                        <div class="text-[10px] text-brand-600 font-semibold">TTS Lập trình Web Backend</div>
                    </div>
                </div>
            </div>

            <!-- Review 2: Trần Văn Hoàng (DUT) -->
            <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm relative">
                <div class="flex items-center gap-1 text-amber-400 mb-4 text-xs">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed italic mb-6">
                    "Quy trình tuyển dụng và làm bài test online của AZ Media rất hiện đại và minh bạch. Em có thể theo dõi tiến độ hồ sơ bất kỳ lúc nào mà không cần đăng ký tài khoản rườm rà. Môi trường tại đây rất năng động, hỗ trợ phụ cấp và cấp dấu mộc chuẩn xác cho trường Bách Khoa."
                </p>
                <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                    <div class="w-11 h-11 rounded-full bg-slate-800 text-white font-bold flex items-center justify-center text-sm shadow">
                        VH
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900">Trần Văn Hoàng</div>
                        <div class="text-[11px] text-slate-500">Kỹ thuật Phần mềm • ĐH Bách Khoa ĐN</div>
                        <div class="text-[10px] text-brand-600 font-semibold">TTS Frontend Developer</div>
                    </div>
                </div>
            </div>

            <!-- Review 3: Ngô Bảo Trâm (FPT) -->
            <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm relative">
                <div class="flex items-center gap-1 text-amber-400 mb-4 text-xs">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed italic mb-6">
                    "Đúng với slogan 'Định hình tư duy – Chinh phục thị trường số', em được trực tiếp tham gia xây dựng các chiến dịch truyền thông đa kênh trên TikTok @ctyazmedia và Threads. Học được cách tư vấn chiến lược cho hơn 300 doanh nghiệp thực tế từ Tổng Giám Đốc Lê Đình Quang."
                </p>
                <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                    <div class="w-11 h-11 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center text-sm shadow">
                        BT
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900">Ngô Bảo Trâm</div>
                        <div class="text-[11px] text-slate-500">Digital Marketing • Đại học FPT Đà Nẵng</div>
                        <div class="text-[10px] text-brand-600 font-semibold">TTS Social Media & Marketing</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Nộp Đơn Nhanh (Quick Apply Modal) -->
<div id="applyModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <!-- Close button -->
        <button type="button" onclick="closeApplyModal()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-700 w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center transition">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>

        <div class="flex items-center gap-3 mb-6">
            <div class="w-12 h-12 rounded-2xl gradient-brand text-white flex items-center justify-center text-xl font-bold shadow">
                <i class="fa-solid fa-file-signature"></i>
            </div>
            <div>
                <h3 class="text-xl font-extrabold text-slate-900">Nộp Đơn Thực Tập Sinh Nhanh</h3>
                <p class="text-xs text-slate-500">Gia nhập đội ngũ tài năng tại AZ Media Đà Nẵng</p>
            </div>
        </div>

        <form id="applyModalForm" action="{{ route('azmedia.apply.submit', [], false) }}" method="POST" enctype="multipart/form-data" class="space-y-4" onsubmit="handleSubmitApply(this)">
            @csrf

            <!-- Chọn vị trí -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Vị trí ứng tuyển <span class="text-rose-500">*</span></label>
                <select name="position_id" id="modal_position_id" onchange="handlePositionChange()" required class="w-full text-xs sm:text-sm rounded-xl border border-slate-300 py-2.5 px-3 bg-white focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    @foreach($positions as $pos)
                        <option value="{{ $pos->id }}">{{ $pos->title }} ({{ $pos->department }})</option>
                    @endforeach
                    <option value="other" class="font-bold text-brand-600">✨ Vị trí khác (Tự điền vị trí mong muốn)...</option>
                </select>
            </div>

            <!-- Ô nhập tự do khi chọn vị trí khác -->
            <div id="custom_position_wrapper" class="hidden space-y-1">
                <label class="block text-xs font-bold text-brand-700 mb-1">
                    <i class="fa-solid fa-pen-nib mr-1"></i> Nhập tên vị trí thực tập bạn muốn ứng tuyển: <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="custom_position_title" id="custom_position_title"
                       placeholder="VD: Thực tập sinh Biên tập Video / Content Creator / Nhân sự..."
                       class="w-full text-xs sm:text-sm rounded-xl border-2 border-brand-500 bg-orange-50/50 py-2.5 px-3 font-semibold focus:ring-2 focus:ring-brand-500 focus:outline-none text-slate-900 shadow-sm">
            </div>

            <!-- Họ tên & Email -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Họ và tên của bạn <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required value="{{ old('name', $candidate->name ?? '') }}" placeholder="VD: Nguyễn Thị Thanh Hằng"
                           class="w-full text-xs sm:text-sm rounded-xl border border-slate-300 py-2.5 px-3 focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Địa chỉ Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" required value="{{ old('email', $candidate->email ?? '') }}" placeholder="VD: hn2500215@gmail.com"
                           class="w-full text-xs sm:text-sm rounded-xl border border-slate-300 py-2.5 px-3 focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>
            </div>

            <!-- Số điện thoại & Ngày sinh -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Số điện thoại <span class="text-rose-500">*</span></label>
                    <input type="tel" name="phone" required value="{{ old('phone', $candidate->phone ?? '') }}" placeholder="VD: 0843619219"
                           class="w-full text-xs sm:text-sm rounded-xl border border-slate-300 py-2.5 px-3 focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ngày tháng năm sinh <span class="text-rose-500">*</span></label>
                    <input type="date" name="birth_date" required value="{{ old('birth_date', $candidate->birth_date ?? '') }}" max="{{ date('Y-m-d') }}"
                           class="w-full text-xs sm:text-sm rounded-xl border border-slate-300 py-2.5 px-3 focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>
            </div>

            <!-- Trường học -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Trường Đại học / Cao đẳng / Trung cấp / Nghề <span class="text-rose-500">*</span></label>
                <div class="relative" data-university-combobox>
                    <input id="university_input" name="university" required autocomplete="off"
                           value="{{ old('university', $candidate->university ?? '') }}"
                           placeholder="Chọn hoặc nhập tên trường"
                           role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="universities_list"
                           class="w-full text-xs sm:text-sm rounded-xl border border-slate-300 py-2.5 px-3 pr-9 focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    <i class="fa-solid fa-chevron-down pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs" aria-hidden="true"></i>
                    <ul id="universities_list" role="listbox"
                        class="hidden absolute z-[60] left-0 right-0 mt-1 max-h-52 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1.5 shadow-xl">
                        @foreach($careerCatalog['institutions'] as $institutionType => $institutions)
                            @foreach($institutions as $institution)
                                <li role="option" data-value="{{ $institution }}"
                                    class="university-option cursor-pointer rounded-lg px-3 py-2 text-xs sm:text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                    {{ $institution }}
                                </li>
                            @endforeach
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Ngành học & Ca làm việc -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ngành học <span class="text-rose-500">*</span></label>
                    <input list="majors_list" type="text" name="major" required value="{{ old('major', $candidate->major ?? '') }}" placeholder="Chọn hoặc nhập ngành học"
                           class="w-full text-xs sm:text-sm rounded-xl border border-slate-300 py-2.5 px-3 focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    <datalist id="majors_list">
                        @foreach($careerCatalog['majors'] as $field => $majors)
                            @foreach($majors as $majorOption)
                                <option value="{{ $majorOption }}">
                            @endforeach
                        @endforeach
                    </datalist>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Sinh viên năm</label>
                    <select name="academic_year" class="w-full text-xs sm:text-sm rounded-xl border border-slate-300 py-2.5 px-3 bg-white focus:ring-2 focus:ring-brand-500 focus:outline-none">
                        <option value="Năm 2" {{ old('academic_year', $candidate->academic_year ?? 'Năm 3') === 'Năm 2' ? 'selected' : '' }}>Năm 2</option>
                        <option value="Năm 3" {{ old('academic_year', $candidate->academic_year ?? 'Năm 3') === 'Năm 3' ? 'selected' : '' }}>Năm 3</option>
                        <option value="Năm 4" {{ old('academic_year', $candidate->academic_year ?? 'Năm 3') === 'Năm 4' ? 'selected' : '' }}>Năm 4</option>
                        <option value="Mới tốt nghiệp" {{ old('academic_year', $candidate->academic_year ?? 'Năm 3') === 'Mới tốt nghiệp' ? 'selected' : '' }}>Mới tốt nghiệp</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Lớp</label>
                    <input type="text" name="class_name" value="{{ old('class_name', $candidate->class_name ?? '') }}"
                           placeholder="VD: 24CNTT1A"
                           class="w-full text-xs sm:text-sm rounded-xl border border-slate-300 py-2.5 px-3 bg-white focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ca thực tập dự kiến <span class="text-rose-500">*</span></label>
                    <select name="working_shift" required class="w-full text-xs sm:text-sm rounded-xl border border-slate-300 py-2.5 px-3 bg-white focus:ring-2 focus:ring-brand-500 focus:outline-none">
                        <option value="morning" {{ old('working_shift', $candidate->working_shift ?? 'fulltime') === 'morning' ? 'selected' : '' }}>Ca Sáng (8h00 - 12h00)</option>
                        <option value="afternoon" {{ old('working_shift', $candidate->working_shift ?? 'fulltime') === 'afternoon' ? 'selected' : '' }}>Ca Chiều (13h30 - 17h30)</option>
                        <option value="fulltime" {{ old('working_shift', $candidate->working_shift ?? 'fulltime') === 'fulltime' ? 'selected' : '' }}>Cả ngày (Full-time)</option>
                        <option value="flexible" {{ old('working_shift', $candidate->working_shift ?? 'fulltime') === 'flexible' ? 'selected' : '' }}>Linh hoạt theo lịch học</option>
                    </select>
                </div>
            </div>

            <!-- Github / Portfolio -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Link GitHub / GitLab (nếu có)</label>
                    <input type="url" name="github_url" value="{{ old('github_url', $candidate->github_url ?? '') }}" placeholder="https://github.com/..."
                           class="w-full text-xs sm:text-sm rounded-xl border border-slate-300 py-2.5 px-3 focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Link Portfolio / Behance (nếu có)</label>
                    <input type="url" name="portfolio_url" value="{{ old('portfolio_url', $candidate->portfolio_url ?? '') }}" placeholder="https://..."
                           class="w-full text-xs sm:text-sm rounded-xl border border-slate-300 py-2.5 px-3 focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>
            </div>

            <!-- Upload File CV PDF (max 5MB) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Tải lên File CV của bạn (Định dạng PDF, tối đa 5MB) <span class="text-rose-500">*</span>
                </label>
                <div class="border-2 border-dashed border-slate-300 hover:border-brand-500 rounded-2xl p-4 text-center cursor-pointer transition bg-slate-50 relative">
                    <input type="file" name="cv_file" id="cv_file" required accept=".pdf,application/pdf"
                           class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                           onchange="updateFileName(this)">
                    <div id="file_upload_label">
                        <i class="fa-solid fa-file-pdf text-3xl text-rose-500 mb-2"></i>
                        <p class="text-xs font-bold text-slate-700">Kéo thả hoặc nhấp để chọn file CV (PDF)</p>
                        <p class="text-[11px] text-slate-400 mt-1">Dung lượng tối đa 5MB</p>
                    </div>
                </div>
            </div>

            <!-- Thư ngỏ (Cover letter) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Lời nhắn / Giới thiệu bản thân</label>
                <textarea name="cover_letter" rows="2" placeholder="Chia sẻ ngắn về mục tiêu thực tập và mong muốn học hỏi tại AZ Media..."
                          class="w-full text-xs sm:text-sm rounded-xl border border-slate-300 p-3 focus:ring-2 focus:ring-brand-500 focus:outline-none"></textarea>
            </div>

            <!-- Submit button -->
            <div class="pt-2">
                <button type="submit" id="btnSubmitModal" class="w-full py-3.5 rounded-xl font-bold text-white gradient-brand shadow-lg hover:shadow-xl transition flex items-center justify-center gap-2 text-sm disabled:opacity-60 disabled:cursor-not-allowed">
                    <i class="fa-solid fa-paper-plane" id="btnSubmitIcon"></i> <span id="btnSubmitText">Gửi hồ sơ ứng tuyển ngay</span>
                </button>
                <p class="text-[11px] text-center text-slate-400 mt-2">
                    * Sau khi nộp đơn, bạn sẽ nhận được mã hồ sơ để tra cứu tiến độ trực tuyến ngay lập tức.
                </p>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function initUniversityComboboxes() {
        document.querySelectorAll('[data-university-combobox]').forEach(wrapper => {
            const input = wrapper.querySelector('input[role="combobox"]');
            const list = wrapper.querySelector('[role="listbox"]');
            if (!input || !list) return;

            const options = Array.from(list.querySelectorAll('[role="option"]'));

            const setOpen = open => {
                list.classList.toggle('hidden', !open);
                input.setAttribute('aria-expanded', open ? 'true' : 'false');
            };

            const filterOptions = () => {
                const query = input.value.trim().toLocaleLowerCase('vi');
                let visibleCount = 0;
                options.forEach(option => {
                    const matches = !query || option.dataset.value.toLocaleLowerCase('vi').includes(query);
                    option.classList.toggle('hidden', !matches);
                    if (matches) visibleCount++;
                });
                setOpen(true);
                if (!visibleCount) setOpen(false);
            };

            input.addEventListener('focus', filterOptions);
            input.addEventListener('input', filterOptions);

            input.addEventListener('keydown', event => {
                if (event.key === 'Escape') {
                    setOpen(false);
                    return;
                }
                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    filterOptions();
                    const firstVisible = options.find(option => !option.classList.contains('hidden'));
                    firstVisible?.focus();
                }
            });

            options.forEach(option => {
                option.setAttribute('tabindex', '-1');
                option.addEventListener('mousedown', event => {
                    event.preventDefault();
                    input.value = option.dataset.value;
                    setOpen(false);
                    input.focus();
                });
            });

            document.addEventListener('click', event => {
                if (!wrapper.contains(event.target)) setOpen(false);
            });
        });
    }

    initUniversityComboboxes();

    if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const observer = new IntersectionObserver(entries => {
            for (const entry of entries) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('careers-enter');
                    observer.unobserve(entry.target);
                }
            }
        }, { threshold: 0.06 });

        document.querySelectorAll('[data-reveal], [data-reveal-group] > *').forEach(element => {
            observer.observe(element);
        });
    }

    function handleSubmitApply(form) {
        const btn = document.getElementById('btnSubmitModal');
        const icon = document.getElementById('btnSubmitIcon');
        const text = document.getElementById('btnSubmitText');
        if (btn) {
            btn.disabled = true;
            btn.classList.add('opacity-75');
            icon.className = 'fa-solid fa-circle-notch fa-spin';
            text.innerText = 'Đang gửi hồ sơ & gửi mã tra cứu qua Gmail...';
        }
        return true;
    }

    function handlePositionChange() {
        const select = document.getElementById('modal_position_id');
        const wrapper = document.getElementById('custom_position_wrapper');
        const input = document.getElementById('custom_position_title');
        if (select && wrapper) {
            if (select.value === 'other') {
                wrapper.classList.remove('hidden');
                if (input) {
                    input.required = true;
                    input.focus();
                }
            } else {
                wrapper.classList.add('hidden');
                if (input) {
                    input.required = false;
                }
            }
        }
    }

    function openApplyModal(positionId = null, title = null) {
        const modal = document.getElementById('applyModal');
        modal.classList.remove('hidden');
        if (positionId) {
            document.getElementById('modal_position_id').value = positionId;
        }
        handlePositionChange();
    }

    function closeApplyModal() {
        document.getElementById('applyModal').classList.add('hidden');
        const wrapper = document.getElementById('custom_position_wrapper');
        if (wrapper) wrapper.classList.add('hidden');
    }

    function updateFileName(input) {
        if (input.files && input.files[0]) {
            const fileName = input.files[0].name;
            const fileSize = (input.files[0].size / (1024 * 1024)).toFixed(2);
            document.getElementById('file_upload_label').innerHTML = `
                <i class="fa-solid fa-circle-check text-3xl text-emerald-500 mb-2"></i>
                <p class="text-xs font-bold text-slate-800">${fileName}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Dung lượng: ${fileSize} MB (Đã sẵn sàng tải lên)</p>
            `;
        }
    }

    // Close modal on click outside
    window.addEventListener('click', function(e) {
        const modal = document.getElementById('applyModal');
        if (e.target === modal) {
            closeApplyModal();
        }
    });
</script>
@endpush
