<x-guest-layout>
    @section('title', 'SorvaRent - ' . __('ui.verify_email_heading'))

    @php
        $initialCooldown = (int) ($cooldownSeconds ?? 0);
    @endphp

    <div class="space-y-6" x-data="{
        cooldown: {{ $initialCooldown }},
        init() {
            if (this.cooldown > 0) {
                const timer = setInterval(() => {
                    if (this.cooldown > 0) {
                        this.cooldown--;
                    } else {
                        clearInterval(timer);
                    }
                }, 1000);
            }
        }
    }">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-[#171b18] sm:text-3xl">
                    {{ __('ui.verify_email_heading') }}
                </h1>
                <p class="mt-1.5 text-sm leading-6 text-[#67645f]">
                    {{ __('ui.verification_email_instructions') }}
                </p>
            </div>
            <span class="mt-1 inline-flex shrink-0 items-center gap-1.5 rounded-full border border-[#f1dfca] bg-[#fbf5ee] px-3 py-1 text-[11px] font-medium text-[#985b25]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#a16e37]" aria-hidden="true"></span>
                {{ __('ui.verification_status_pending') }}
            </span>
        </div>

        <div class="rounded-xl border border-[#e7e5e2] bg-[#faf9f8] px-4 py-3 text-xs text-[#4c4d49]">
            <span class="font-medium text-[#686660]">{{ __('ui.verification_sent_to') }}</span>
            <span class="mt-0.5 block font-semibold text-[#171b18] break-all">{{ auth()->user()->email }}</span>
        </div>

        @if (session('status') === 'verification-link-sent')
            <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ __('ui.verification_link_sent') }}
            </div>
        @endif

        @if ($errors->has('resend'))
            <div role="alert" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800">
                {{ $errors->first('resend') }}
            </div>
        @endif

        <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:items-center sm:justify-between">
            <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
                @csrf
                <button
                    type="submit"
                    :disabled="cooldown > 0"
                    :class="cooldown > 0 ? 'cursor-not-allowed opacity-60' : 'hover:bg-[#8e5e2e]'"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#a16e37] px-5 py-3 text-xs font-semibold uppercase tracking-[0.08em] text-white shadow-[0_6px_12px_rgba(114,73,32,0.2)] transition focus:outline-none focus:ring-2 focus:ring-[#a16e37] focus:ring-offset-2 sm:w-auto"
                >
                    <span x-show="cooldown === 0">{{ __('ui.resend_verification_email') }}</span>
                    <span x-cloak x-show="cooldown > 0">
                        {{ __('ui.resend_wait_prefix') }} <span x-text="cooldown"></span>s
                    </span>
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="w-full rounded-xl border border-[#e7e5e2] bg-white px-4 py-3 text-xs font-medium text-[#333533] transition hover:bg-[#faf9f8] focus:outline-none focus:ring-2 focus:ring-[#a16e37]/30 sm:w-auto"
                >
                    {{ __('ui.logout') }}
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
