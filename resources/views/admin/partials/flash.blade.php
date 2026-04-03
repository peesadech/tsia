{{-- Flash Messages with Alpine.js auto-dismiss --}}

@foreach(['success', 'error'] as $type)
    @if(session($type))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 4500)"
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            @class([
                'mb-5 rounded-xl px-4 py-3.5 flex items-center gap-3 shadow-sm shadow-black/5',
                'bg-emerald-50 border border-emerald-200/60 text-emerald-800' => $type === 'success',
                'bg-red-50 border border-red-200/60 text-red-800'             => $type === 'error',
            ])
            role="alert"
        >
            {{-- Icon --}}
            @if($type === 'success')
                <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
            @else
                <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
            @endif

            {{-- Message --}}
            <p class="text-sm font-medium flex-1">{{ session($type) }}</p>

            {{-- Close button --}}
            <button
                @click="show = false"
                @class([
                    'p-1 rounded-lg transition-colors flex-shrink-0',
                    'hover:bg-emerald-100 text-emerald-400 hover:text-emerald-600' => $type === 'success',
                    'hover:bg-red-100 text-red-400 hover:text-red-600'             => $type === 'error',
                ])
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif
@endforeach
