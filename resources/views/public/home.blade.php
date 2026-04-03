@extends('public.layouts.app')

@section('title', $siteSettings->meta_title ?? $siteSettings->site_name ?? 'TSIA')

@section('content')
{{-- ===================== SLIDER (Swiper.js) ===================== --}}
@if($banners->isNotEmpty())
<section class="mt-16">
    <div class="swiper heroSwiper">
        <div class="swiper-wrapper">
            @foreach($banners as $banner)
                <div class="swiper-slide relative">
                    {{-- Desktop Image --}}
                    @if($banner->desktop_image)
                        <img src="{{ asset('storage/' . $banner->desktop_image) }}" alt="{{ $banner->title }}"
                             class="w-full h-[400px] md:h-[500px] lg:h-[550px] object-cover hidden sm:block">
                    @endif
                    {{-- Mobile Image --}}
                    @if($banner->mobile_image)
                        <img src="{{ asset('storage/' . $banner->mobile_image) }}" alt="{{ $banner->title }}"
                             class="w-full h-[350px] object-cover sm:hidden">
                    @elseif($banner->desktop_image)
                        <img src="{{ asset('storage/' . $banner->desktop_image) }}" alt="{{ $banner->title }}"
                             class="w-full h-[350px] object-cover sm:hidden">
                    @endif

                    {{-- Overlay Content --}}
                    @if($banner->title || $banner->subtitle)
                        <div class="absolute inset-0 bg-gradient-to-r from-navy/80 via-navy/50 to-transparent flex items-center">
                            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                                <div class="max-w-xl">
                                    @if($banner->title)
                                        <h2 class="text-2xl md:text-4xl lg:text-5xl font-extrabold text-white leading-tight">{{ $banner->title }}</h2>
                                    @endif
                                    @if($banner->subtitle)
                                        <p class="mt-3 text-base md:text-lg text-gray-200">{{ $banner->subtitle }}</p>
                                    @endif
                                    @if($banner->button_text && $banner->button_link)
                                        <a href="{{ $banner->button_link }}" class="mt-6 inline-flex items-center px-6 py-3 bg-gold text-white font-semibold rounded-lg hover:bg-gold-dark transition shadow-lg shadow-gold/20">
                                            {{ $banner->button_text }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        @if($banners->count() > 1)
            {{-- Navigation --}}
            <div class="swiper-button-prev !text-white !w-10 !h-10 !rounded-full !bg-white/20 backdrop-blur-sm after:!text-sm hover:!bg-white/40 transition"></div>
            <div class="swiper-button-next !text-white !w-10 !h-10 !rounded-full !bg-white/20 backdrop-blur-sm after:!text-sm hover:!bg-white/40 transition"></div>
            {{-- Pagination --}}
            <div class="swiper-pagination !bottom-4"></div>
        @endif
    </div>
</section>

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<style>
    .heroSwiper .swiper-pagination-bullet { background: rgba(255,255,255,0.5); opacity: 1; width: 10px; height: 10px; }
    .heroSwiper .swiper-pagination-bullet-active { background: var(--gold-color, #c8952a); width: 28px; border-radius: 5px; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new Swiper('.heroSwiper', {
            loop: true,
            speed: 600,
            autoplay: { delay: 5000, disableOnInteraction: false },
            effect: 'fade',
            fadeEffect: { crossFade: true },
            pagination: { el: '.swiper-pagination', clickable: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
        });
    });
</script>
@endpush
@endif

{{-- ===================== PRICE TABLE ===================== --}}
@if($priceCategories->isNotEmpty())
<section class="py-16 bg-gray-50 fade-in-up">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Title --}}
        <div class="text-center mb-10">
            <h2 class="text-2xl md:text-3xl font-bold text-navy">ตารางราคาวัสดุอุปกรณ์โซลาร์เซลล์</h2>
            <p class="text-gray-500 mt-2">อัปเดตรายสัปดาห์ · {{ now()->locale('th')->translatedFormat('d M Y') }}</p>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-navy text-white text-xs font-semibold uppercase tracking-wider">
                            <th class="px-5 py-3.5 text-left">หมวดอุปกรณ์</th>
                            <th class="px-4 py-3.5 text-left">รุ่น/รายละเอียด</th>
                            <th class="px-4 py-3.5 text-center">ราคาประมาณ (บาท)</th>
                            <th class="px-4 py-3.5 text-center hidden sm:table-cell">หน่วย</th>
                            <th class="px-4 py-3.5 text-left hidden md:table-cell">หมายเหตุ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($priceCategories as $category)
                            @foreach($category->activeItems as $index => $item)
                                <tr class="border-b border-gray-100 hover:bg-blue-50/30 transition {{ $loop->parent->even ? 'bg-gray-50/50' : '' }}">
                                    {{-- Category name: show only on first row, rowspan --}}
                                    @if($index === 0)
                                        <td class="px-5 py-3.5 font-bold text-navy align-top border-r border-gray-100"
                                            rowspan="{{ $category->activeItems->count() }}">
                                            <div class="flex items-center gap-2">
                                                @if($category->activeItems->first()->image)
                                                    <img src="{{ asset('storage/' . $category->activeItems->first()->image) }}" class="w-8 h-8 object-contain flex-shrink-0 hidden lg:block" alt="">
                                                @endif
                                                <span>{{ $category->name }}</span>
                                            </div>
                                        </td>
                                    @endif

                                    {{-- Description --}}
                                    <td class="px-4 py-3.5 text-gray-700">{{ $item->short_description ?: $item->name }}</td>

                                    {{-- Price --}}
                                    <td class="px-4 py-3.5 text-center font-semibold text-navy tabular-nums whitespace-nowrap">
                                        @if($item->max_price && $item->max_price > $item->min_price)
                                            {{ number_format($item->min_price, 0) }} – {{ number_format($item->max_price, 0) }}
                                        @elseif($item->min_price > 0)
                                            {{ number_format($item->min_price, 0) }}
                                        @else
                                            —
                                        @endif
                                    </td>

                                    {{-- Unit --}}
                                    <td class="px-4 py-3.5 text-center text-gray-500 hidden sm:table-cell">{{ $item->unit ?: '—' }}</td>

                                    {{-- Note --}}
                                    <td class="px-4 py-3.5 text-gray-500 hidden md:table-cell">{{ $item->note ?: '' }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Footnotes --}}
            <div class="px-5 py-4 border-t border-gray-100 bg-gray-50/50 text-xs text-gray-400 space-y-1">
                <p>* ราคาเป็นราคาคาดการณ์โดยประมาณ (กรุณาตรวจสอบราคาการจริงก่อนสั่งซื้อ)</p>
            </div>
        </div>

        <div class="text-center mt-6">
            <a href="{{ route('prices', app()->getLocale()) }}" class="inline-flex items-center gap-2 px-6 py-3 border border-navy/20 text-navy font-semibold rounded-lg hover:bg-navy hover:text-white transition">
                ดูราคาทั้งหมด &rarr;
            </a>
        </div>
    </div>
</section>
@endif

{{-- ===================== NEWS ===================== --}}
@if($latestPosts->isNotEmpty())
<section class="py-16 fade-in-up">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-2xl font-bold text-navy">Industry Insights & Updates</h2>
                <p class="text-gray-500 mt-1">Stay ahead with the latest regulatory changes and technical advancements.</p>
            </div>
            <a href="{{ route('news.index', app()->getLocale()) }}" class="hidden sm:inline-flex items-center text-gold font-semibold hover:underline">View All News &rarr;</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($latestPosts as $post)
                <a href="{{ route('news.show', [app()->getLocale(), $post->slug]) }}" class="group block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="h-48 bg-gray-100 overflow-hidden">
                        @if($post->featured_image)
                            <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-navy/10 to-gold/10 flex items-center justify-center"><svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5"/></svg></div>
                        @endif
                    </div>
                    <div class="p-5">
                        @if($post->category)<span class="inline-block px-2 py-0.5 bg-gold/10 text-gold text-[10px] font-bold uppercase rounded mb-2">{{ $post->category->name }}</span>@endif
                        <h3 class="text-base font-bold text-navy group-hover:text-gold transition line-clamp-2">{{ $post->title }}</h3>
                        @if($post->summary)<p class="text-sm text-gray-500 mt-2 line-clamp-2">{{ $post->summary }}</p>@endif
                        <p class="text-xs text-gray-400 mt-3">{{ $post->published_at?->format('d M Y') }}</p>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-8 text-center sm:hidden">
            <a href="{{ route('news.index', app()->getLocale()) }}" class="text-gold font-semibold">View All News &rarr;</a>
        </div>
    </div>
</section>
@endif

{{-- ===================== PERSONNEL ===================== --}}
@if($featuredPersonnel->isNotEmpty())
<section class="py-16 bg-gray-50 fade-in-up">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-2xl font-bold text-navy">Our Leadership</h2>
            <p class="text-gray-500 mt-1">Meet the team driving Thailand's solar energy standards.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredPersonnel as $person)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-lg transition-shadow">
                    <div class="w-24 h-24 mx-auto rounded-full overflow-hidden bg-gray-100 ring-4 ring-white shadow-md mb-4">
                        @if($person->image)
                            <img src="{{ asset('storage/' . $person->image) }}" alt="{{ $person->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-navy-light to-navy flex items-center justify-center"><span class="text-xl font-bold text-white">{{ $person->initials }}</span></div>
                        @endif
                    </div>
                    <h3 class="font-bold text-navy">{{ $person->name }}</h3>
                    @if($person->display_position)<p class="text-sm text-gold font-medium mt-1">{{ $person->display_position }}</p>@endif
                    @if($person->department)<p class="text-xs text-gray-400 mt-1">{{ $person->department->name }}</p>@endif
                </div>
            @endforeach
        </div>
        <div class="text-center mt-8">
            <a href="{{ route('personnel', app()->getLocale()) }}" class="inline-flex items-center px-6 py-3 border border-navy/20 text-navy font-semibold rounded-lg hover:bg-navy hover:text-white transition">View Full Team</a>
        </div>
    </div>
</section>
@endif

{{-- ===================== CTA ===================== --}}
<section class="py-20 bg-gradient-to-r from-navy via-navy-light to-navy text-center fade-in-up">
    <div class="max-w-3xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-white">Ready to lead the solar revolution?</h2>
        <p class="mt-4 text-lg text-gray-300 max-w-xl mx-auto">Join us today and gain access to industry-leading resources, certifications, and networking.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-4">
            @if($siteSettings->show_member_register ?? true)
                <a href="{{ route('membership.register', app()->getLocale()) }}" class="px-8 py-3.5 bg-gold text-white font-bold rounded-lg hover:bg-gold-dark transition shadow-lg shadow-gold/20">Apply for Membership</a>
            @endif
            <a href="{{ route('about', app()->getLocale()) }}" class="px-8 py-3.5 border border-white/30 text-white font-semibold rounded-lg hover:bg-white/10 transition">Inquire Information</a>
        </div>
    </div>
</section>
@endsection
