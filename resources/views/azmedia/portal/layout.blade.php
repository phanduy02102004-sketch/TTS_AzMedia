<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mini-ATS Hệ Thống Tuyển Dụng AZ Media')</title>

    <!-- Google Fonts & Font Awesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#fff7ed',
                            100: '#ffedd5',
                            200: '#fed7aa',
                            300: '#fdba74',
                            400: '#fb923c',
                            500: '#f97316',
                            600: '#ea580c',
                            700: '#c2410c',
                            800: '#9a3412',
                            900: '#7c2d12',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .gradient-brand { background: linear-gradient(135deg, #ea580c 0%, #f97316 100%); }

        @media (min-width: 1024px) {
            .portal-sidebar {
                position: relative;
                width: 16rem;
                transition: width 220ms cubic-bezier(.2, .8, .2, 1);
            }

            .portal-sidebar-toggle {
                position: absolute;
                top: 5rem;
                right: -1rem;
                z-index: 40;
            }

            .portal-sidebar-mark { display: none; }

            body.portal-sidebar-collapsed .portal-sidebar { width: 5.5rem; }
            body.portal-sidebar-collapsed .portal-sidebar .portal-sidebar-copy,
            body.portal-sidebar-collapsed .portal-sidebar .portal-sidebar-role,
            body.portal-sidebar-collapsed .portal-sidebar .portal-sidebar-logo { display: none; }
            body.portal-sidebar-collapsed .portal-sidebar .portal-sidebar-mark { display: flex; }
            body.portal-sidebar-collapsed .portal-sidebar nav { padding-left: .75rem; padding-right: .75rem; }
            body.portal-sidebar-collapsed .portal-sidebar nav a,
            body.portal-sidebar-collapsed .portal-sidebar .portal-sidebar-action {
                justify-content: center;
                padding-left: .75rem;
                padding-right: .75rem;
            }
            body.portal-sidebar-collapsed .portal-sidebar nav i { width: 1.25rem; }
            body.portal-sidebar-collapsed .portal-sidebar .portal-sidebar-footer { padding-left: .75rem; padding-right: .75rem; }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-800 flex h-screen flex-col overflow-hidden lg:flex-row">

    <!-- Sidebar Navigation -->
    <aside id="portal-sidebar" class="portal-sidebar w-full bg-slate-900 text-slate-300 flex flex-col justify-between flex-shrink-0 z-30 lg:w-64">
        <button id="portal-sidebar-toggle" type="button" aria-controls="portal-sidebar" aria-expanded="true"
                class="portal-sidebar-toggle hidden h-8 w-8 items-center justify-center rounded-full border border-slate-700 bg-slate-900 text-slate-300 shadow-lg transition hover:border-brand-400 hover:bg-brand-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-brand-400 focus:ring-offset-2 focus:ring-offset-slate-100 lg:flex"
                title="Thu gọn thanh điều hướng">
            <i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i>
            <span class="sr-only">Thu gọn thanh điều hướng</span>
        </button>
        <div>
            <!-- Brand Logo -->
            <div class="hidden h-20 items-center px-6 border-b border-slate-800 gap-3 lg:flex">
                <div class="portal-sidebar-logo rounded-lg bg-white p-1.5">
                    <img src="{{ asset('frontend/assets/images/azmedia-logo.png') }}" alt="AZ Media" class="block w-36 h-auto">
                </div>
                <div class="portal-sidebar-mark h-10 w-10 items-center justify-center rounded-xl bg-brand-600 text-sm font-extrabold tracking-tight text-white" aria-label="AZ Media">AZ</div>
            </div>

            <!-- Role Badge -->
            <div class="portal-sidebar-role hidden p-4 mx-4 my-4 rounded-xl bg-slate-800/80 border border-slate-700/60 lg:block">
                <div class="text-[10px] text-slate-400 uppercase tracking-wider font-bold">Đang đăng nhập với vai trò:</div>
                <div class="flex items-center gap-2 mt-1">
                    @php
                        $userRole = $user['role'] ?? 'admin';
                        $roleLabels = [
                            'admin' => ['label' => 'Quản trị viên (Admin)', 'class' => 'bg-purple-500/20 text-purple-300 border-purple-500/30'],
                            'hr' => ['label' => 'Tuyển dụng (HR Lead)', 'class' => 'bg-blue-500/20 text-blue-300 border-blue-500/30'],
                            'mentor' => ['label' => 'Mentor / Tech Lead', 'class' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30'],
                        ];
                    @endphp
                    <span class="px-2 py-0.5 rounded text-[11px] font-bold border {{ $roleLabels[$userRole]['class'] ?? '' }}">
                        {{ $roleLabels[$userRole]['label'] ?? $userRole }}
                    </span>
                </div>
                <div class="text-xs text-white font-bold mt-1.5 truncate">{{ $user['name'] ?? 'Lê Đình Quang' }}</div>
            </div>

            <!-- Menu links -->
            <nav aria-label="Điều hướng quản trị" class="flex gap-1 overflow-x-auto whitespace-nowrap px-3 py-1.5 text-xs font-semibold lg:block lg:space-y-1.5 lg:whitespace-normal lg:px-4 lg:py-0">
                <a href="{{ route('azmedia.portal.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('azmedia.portal.dashboard') ? 'bg-brand-600 text-white shadow' : 'hover:bg-slate-800 text-slate-300' }}">
                    <i class="fa-solid fa-chart-pie w-5 text-center text-sm"></i><span class="portal-sidebar-copy">Dashboard & Thống kê</span>
                </a>

                <a href="{{ route('azmedia.portal.kanban') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('azmedia.portal.kanban') ? 'bg-brand-600 text-white shadow' : 'hover:bg-slate-800 text-slate-300' }}">
                    <i class="fa-solid fa-table-columns w-5 text-center text-sm"></i><span class="portal-sidebar-copy">Pipeline Kanban ATS</span>
                </a>

                <a href="{{ route('azmedia.portal.applications') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('azmedia.portal.applications*') ? 'bg-brand-600 text-white shadow' : 'hover:bg-slate-800 text-slate-300' }}">
                    <i class="fa-solid fa-users-viewfinder w-5 text-center text-sm"></i><span class="portal-sidebar-copy">Danh sách Hồ sơ CV</span>
                </a>

                <a href="{{ route('azmedia.portal.positions') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('azmedia.portal.positions*') ? 'bg-brand-600 text-white shadow' : 'hover:bg-slate-800 text-slate-300' }}">
                    <i class="fa-solid fa-briefcase w-5 text-center text-sm"></i><span class="portal-sidebar-copy">Vị trí Tuyển dụng</span>
                </a>

                <a href="{{ route('azmedia.portal.questions') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('azmedia.portal.questions*') ? 'bg-brand-600 text-white shadow' : 'hover:bg-slate-800 text-slate-300' }}">
                    <i class="fa-solid fa-file-circle-question w-5 text-center text-sm"></i><span class="portal-sidebar-copy">Ngân hàng Đề Test</span>
                </a>

                @if($user['role'] === 'admin')
                    <a href="{{ route('azmedia.portal.application-notifications') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300"><i class="fa-solid fa-envelope w-5 text-center"></i><span class="portal-sidebar-copy">Thông báo ứng tuyển</span></a>
                    <a href="{{ route('azmedia.portal.attendance') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('azmedia.portal.attendance*') ? 'bg-brand-600 text-white shadow' : 'hover:bg-slate-800 text-slate-300' }}">
                        <i class="fa-solid fa-calendar-check w-5 text-center"></i><span class="portal-sidebar-copy">Điểm danh TTS</span>
                    </a>
                @endif
                <a href="{{ route('azmedia.portal.graduations.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('azmedia.portal.graduations*') ? 'bg-brand-600 text-white shadow' : 'hover:bg-slate-800 text-slate-300' }}">
                    <i class="fa-solid fa-user-graduate w-5 text-center text-sm"></i><span class="portal-sidebar-copy">Chuẩn Đầu Ra TTS</span>
                </a>
            </nav>
        </div>

        <!-- Bottom Actions -->
        <div class="portal-sidebar-footer flex flex-wrap gap-1 px-3 py-1 border-t border-slate-800 lg:block lg:space-y-2 lg:p-4">
            <a href="{{ route('azmedia.home') }}" target="_blank"
               class="portal-sidebar-action flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition">
                <i class="fa-solid fa-arrow-up-right-from-square"></i><span class="portal-sidebar-copy">Xem Careers Portal</span>
            </a>
            <a href="{{ route('azmedia.logout') }}"
               class="portal-sidebar-action flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 transition">
                <i class="fa-solid fa-arrow-right-from-bracket"></i><span class="portal-sidebar-copy">Đăng xuất</span>
            </a>
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="flex min-h-0 min-w-0 flex-1 flex-col overflow-hidden lg:h-screen">
        <!-- Top App Bar -->
        <header class="min-h-20 gap-3 bg-white border-b border-slate-200 px-4 py-3 sm:px-8 flex items-center justify-between flex-shrink-0 z-20">
            <!-- Left breadcrumb / page title -->
            <div>
                <h1 class="break-words text-base font-extrabold text-slate-900 tracking-tight sm:text-xl">@yield('page_title', 'Hệ Thống Quản Lý Tuyển Dụng AZ Media')</h1>
                <p class="hidden text-xs text-slate-500 sm:block">Mô hình tuyển dụng thực tập sinh chuẩn Mini-ATS & Workflow</p>
            </div>

            <!-- Right: User Info -->
            <div class="flex items-center gap-3">
                <!-- User Name & Role -->
                <div class="hidden sm:block text-right">
                    <div class="text-sm font-bold text-slate-800">{{ $user['name'] ?? 'Admin' }}</div>
                    <div class="text-[11px] text-slate-400">{{ $user['email'] ?? '' }}</div>
                </div>

                <!-- Avatar User -->
                <div class="w-10 h-10 rounded-xl gradient-brand text-white font-bold flex items-center justify-center text-sm shadow">
                    {{ substr($user['name'] ?? 'A', 0, 1) }}
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-8">
            <!-- Alerts -->
            @if(session('success'))
                <div class="p-4 mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-3 shadow-sm">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-base"></i>
                    <span class="flex-1">{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 mb-6 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-3 shadow-sm">
                    <i class="fa-solid fa-triangle-exclamation text-rose-500 text-base"></i>
                    <span class="flex-1">{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            @if(session('warning'))
                <div role="status" class="mb-6 flex items-center gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm font-semibold text-amber-900">
                    <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                    <span class="flex-1">{{ session('warning') }}</span>
                    <button type="button" aria-label="Đóng thông báo" onclick="this.parentElement.remove()" class="rounded p-1 hover:bg-amber-100">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>
            @endif

            @yield('portal_content')
        </main>
    </div>

    <script>
        (() => {
            const toggle = document.getElementById('portal-sidebar-toggle');
            const sidebar = document.getElementById('portal-sidebar');
            if (!toggle || !sidebar) return;

            const collapsedClass = 'portal-sidebar-collapsed';
            const setCollapsed = (collapsed) => {
                document.body.classList.toggle(collapsedClass, collapsed);
                toggle.setAttribute('aria-expanded', String(!collapsed));
                toggle.title = collapsed ? 'Mở rộng thanh điều hướng' : 'Thu gọn thanh điều hướng';
                toggle.querySelector('i').className = `fa-solid ${collapsed ? 'fa-chevron-right' : 'fa-chevron-left'} text-xs`;
                toggle.querySelector('.sr-only').textContent = toggle.title;
                sidebar.querySelectorAll('a').forEach((link) => {
                    link.title = collapsed ? link.textContent.trim() : '';
                });
            };

            setCollapsed(localStorage.getItem('azmedia-sidebar-collapsed') === 'true');
            toggle.addEventListener('click', () => {
                const collapsed = !document.body.classList.contains(collapsedClass);
                setCollapsed(collapsed);
                localStorage.setItem('azmedia-sidebar-collapsed', String(collapsed));
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
