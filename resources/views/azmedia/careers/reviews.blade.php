@extends('azmedia.layouts.app')

@section('title', 'Review thực tập sinh - AZ Media')

@section('content')
<section class="bg-slate-900 text-white">
    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <a href="{{ route('azmedia.home') }}" class="text-sm font-semibold text-orange-300 hover:text-white">Trang chủ / Review thực tập sinh</a>
        <h1 class="mt-5 max-w-3xl text-3xl font-extrabold sm:text-5xl">Những câu chuyện từ hành trình thực tập</h1>
        <p class="mt-5 max-w-2xl text-base leading-7 text-slate-300">Khám phá trải nghiệm và hoạt động của thực tập sinh AZ Media qua những video được chọn chia sẻ.</p>
    </div>
</section>
<section class="mx-auto w-full max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div><h2 class="text-2xl font-extrabold text-slate-900">Video thực tập sinh</h2><p class="mt-2 text-sm text-slate-600">Video cá nhân và những khoảnh khắc làm việc cùng nhóm.</p></div>
        <a href="{{ route('azmedia.home') }}#positions" class="text-sm font-bold text-brand-700 hover:underline">Khám phá vị trí thực tập <span aria-hidden="true">→</span></a>
    </div>
    @forelse($graduations as $graduation)
        <article class="border-t border-slate-200 py-6 sm:flex sm:items-start sm:justify-between sm:gap-8">
            <div class="mb-4 sm:mb-0">
                <h3 class="text-lg font-bold text-slate-900">{{ $graduation->student_name }}</h3>
                @if($graduation->intern_position)<p class="mt-1 text-sm text-slate-600">{{ $graduation->intern_position }}</p>@endif
            </div>
            <div class="flex flex-wrap gap-3">
                @foreach(['personal' => 'Xem video cá nhân', 'group' => 'Xem video nhóm'] as $type => $label)
                    @if($graduation->{$type.'_video_public'} && $graduation->{$type.'_video_consent'} && $graduation->{$type.'_video_submitted'} && $graduation->{$type.'_video_link'})
                        <a href="{{ $graduation->{$type.'_video_link'} }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-bold text-slate-800 hover:border-orange-600 hover:text-orange-700">{{ $label }} <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i></a>
                    @endif
                @endforeach
            </div>
        </article>
    @empty
        <div class="border-t border-slate-200 py-12"><p class="font-semibold text-slate-800">Chưa có video được chia sẻ.</p><p class="mt-2 text-sm text-slate-600">Các câu chuyện thực tập sẽ xuất hiện tại đây khi được chọn công khai.</p></div>
    @endforelse
    <div class="mt-6">{{ $graduations->links() }}</div>
</section>
@endsection
