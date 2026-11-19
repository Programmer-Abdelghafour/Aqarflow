@if (session('success') || session('error') || session('status'))
    <div class="pointer-events-none fixed inset-x-0 top-20 z-[60] flex justify-center px-4">
        @if (session('success'))
            <div data-flash class="pointer-events-auto flex items-center gap-3 rounded-2xl border border-success-500/20 bg-white px-4 py-3 text-sm font-medium text-ink-800 shadow-soft transition duration-300">
                <span class="grid h-7 w-7 place-items-center rounded-full bg-success-100 text-success-700">
                    <x-icon name="check" class="h-4 w-4" />
                </span>
                {{ session('success') }}
                <button type="button" data-dismiss class="ml-2 text-ink-400 hover:text-ink-900" aria-label="{{ __('Dismiss') }}">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>
        @elseif (session('error'))
            <div data-flash class="pointer-events-auto flex items-center gap-3 rounded-2xl border border-danger-500/20 bg-white px-4 py-3 text-sm font-medium text-ink-800 shadow-soft transition duration-300">
                <span class="grid h-7 w-7 place-items-center rounded-full bg-danger-100 text-danger-700">
                    <x-icon name="x" class="h-4 w-4" />
                </span>
                {{ session('error') }}
                <button type="button" data-dismiss class="ml-2 text-ink-400 hover:text-ink-900" aria-label="{{ __('Dismiss') }}">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>
        @else
            <div data-flash class="pointer-events-auto flex items-center gap-3 rounded-2xl border border-cream-300 bg-white px-4 py-3 text-sm font-medium text-ink-800 shadow-soft transition duration-300">
                <span class="grid h-7 w-7 place-items-center rounded-full bg-gold-200 text-gold-700">
                    <x-icon name="bell" class="h-4 w-4" />
                </span>
                {{ session('status') }}
                <button type="button" data-dismiss class="ml-2 text-ink-400 hover:text-ink-900" aria-label="{{ __('Dismiss') }}">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>
        @endif
    </div>
@endif
