@extends('public.layouts.app')

@section('title', 'Equipment Pricing - ' . ($siteSettings->site_name ?? 'TSIA'))

@section('content')
<section class="bg-navy pt-24 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl md:text-4xl font-bold text-white">Equipment Pricing</h1>
        <p class="mt-3 text-gray-400 text-lg max-w-2xl mx-auto">Transparent benchmark pricing for solar energy equipment and components.</p>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @forelse($categories as $category)
            <div class="mb-12 last:mb-0 fade-in-up">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-1 h-8 bg-gold rounded-full"></div>
                    <div>
                        <h2 class="text-xl font-bold text-navy">{{ $category->name }}</h2>
                        @if($category->description)<p class="text-sm text-gray-500 mt-0.5">{{ $category->description }}</p>@endif
                    </div>
                </div>

                {{-- Table layout --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-50">
                                <th class="px-6 py-3 text-left">Product</th>
                                <th class="px-4 py-3 text-right">Min Price (THB)</th>
                                <th class="px-4 py-3 text-right hidden sm:table-cell">Max Price (THB)</th>
                                <th class="px-4 py-3 text-left hidden md:table-cell">Note</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($category->activeItems as $item)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-lg bg-gray-50 flex items-center justify-center overflow-hidden flex-shrink-0">
                                                @if($item->image)
                                                    <img src="{{ asset('storage/' . $item->image) }}" class="w-8 h-8 object-contain" alt="">
                                                @else
                                                    <svg class="w-5 h-5 text-gray-200" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <p class="font-semibold text-navy">{{ $item->name }}</p>
                                                    @if($item->badge_text)<span class="px-1.5 py-0.5 bg-gold/10 text-gold text-[10px] font-bold rounded">{{ $item->badge_text }}</span>@endif
                                                </div>
                                                @if($item->short_description)<p class="text-xs text-gray-400">{{ $item->short_description }}{{ $item->unit ? ' · ' . $item->unit : '' }}</p>@endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-right font-mono font-semibold text-navy tabular-nums">฿{{ number_format($item->min_price, 2) }}</td>
                                    <td class="px-4 py-4 text-right font-mono text-gray-500 tabular-nums hidden sm:table-cell">{{ $item->max_price ? '฿' . number_format($item->max_price, 2) : '—' }}</td>
                                    <td class="px-4 py-4 text-left hidden md:table-cell"><span class="text-xs text-gray-400 italic">{{ $item->note ?? '' }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="text-center py-20">
                <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75"/></svg>
                <h3 class="text-xl font-bold text-navy mb-2">No Pricing Available</h3>
                <p class="text-gray-500">Price information will be updated soon.</p>
            </div>
        @endforelse
    </div>
</section>
@endsection
