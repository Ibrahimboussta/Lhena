<x-guest-layout>
    @section('title', 'SorvaRent - Réinitialiser le mot de passe')

    <div class="mx-auto w-full max-w-md space-y-6">
        <x-auth-session-status :status="session('status')" />

        <div>
            <span class="inline-flex items-center gap-2 rounded-full border border-[#f1dfca] bg-[#fbf5ee] px-3 py-1 text-[11px] font-medium text-[#985b25]">
                <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <rect x="5" y="10" width="14" height="11" rx="2" stroke-width="1.7" />
                    <path d="M8 10V7a4 4 0 0 1 8 0v3" stroke-width="1.7" stroke-linecap="round" />
                </svg>
                {{ __('ui.secure_space') }}
            </span>
            <h1 class="mt-4 text-2xl font-semibold tracking-tight text-[#171b18] sm:text-3xl">
                {{ __('ui.reset_password') }}
            </h1>
            <p class="mt-2 text-sm leading-6 text-[#85837f]">
                {{ __('ui.secure_password_hint') }}
            </p>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="space-y-5" x-data="{ showPassword: false, showConfirmation: false }">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div>
                <label for="email" class="block text-[10px] font-semibold uppercase tracking-wide text-[#272a27]">
                    {{ __('ui.email') }}
                </label>
                <div class="relative mt-2">
                    <svg aria-hidden="true" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#a6a39f]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <rect x="3.5" y="5.5" width="17" height="13" rx="2" stroke-width="1.6" />
                        <path d="m4.5 7 7.5 6 7.5-6" stroke-width="1.6" />
                    </svg>
                    <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                        placeholder="nom@exemple.ma"
                        class="block w-full rounded-xl border border-[#e7e5e2] bg-[#faf9f8] py-3 pl-10 pr-4 text-sm text-[#292b29] placeholder:text-[#aaa6a2] focus:border-[#a16e37] focus:outline-none focus:ring-2 focus:ring-[#a16e37]/20">
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <label for="password" class="block text-[10px] font-semibold uppercase tracking-wide text-[#272a27]">
                    {{ __('ui.new_password') }}
                </label>
                <div class="relative mt-2">
                    <svg aria-hidden="true" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#a6a39f]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <rect x="5" y="10" width="14" height="11" rx="2" stroke-width="1.6" />
                        <path d="M8 10V7a4 4 0 0 1 8 0v3" stroke-width="1.6" stroke-linecap="round" />
                    </svg>
                    <input id="password" name="password" required autocomplete="new-password" :type="showPassword ? 'text' : 'password'"
                        class="block w-full rounded-xl border border-[#e7e5e2] bg-[#faf9f8] py-3 pl-10 pr-11 text-sm text-[#292b29] focus:border-[#a16e37] focus:outline-none focus:ring-2 focus:ring-[#a16e37]/20">
                    <button type="button" @click="showPassword = !showPassword" :aria-label="showPassword ? @js(__('ui.hide_password')) : @js(__('ui.show_password'))"
                        class="absolute right-3 top-1/2 -translate-y-1/2 rounded p-1 text-[#918d88] transition hover:text-[#373a37] focus:outline-none focus:ring-2 focus:ring-[#a16e37]/30">
                        <svg x-show="!showPassword" aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z" stroke-width="1.6" />
                            <circle cx="12" cy="12" r="2.5" stroke-width="1.6" />
                        </svg>
                        <svg x-show="showPassword" aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.1 0 9.5 6 9.5 6a16 16 0 0 1-3.1 3.6M6.2 6.8C3.8 8.3 2.5 12 2.5 12s3.4 6 9.5 6c1.3 0 2.5-.3 3.5-.8" stroke-width="1.6" stroke-linecap="round" />
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <label for="password_confirmation" class="block text-[10px] font-semibold uppercase tracking-wide text-[#272a27]">
                    {{ __('ui.confirm_password') }}
                </label>
                <div class="relative mt-2">
                    <svg aria-hidden="true" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#a6a39f]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <rect x="5" y="10" width="14" height="11" rx="2" stroke-width="1.6" />
                        <path d="M8 10V7a4 4 0 0 1 8 0v3" stroke-width="1.6" stroke-linecap="round" />
                    </svg>
                    <input id="password_confirmation" name="password_confirmation" required autocomplete="new-password" :type="showConfirmation ? 'text' : 'password'"
                        class="block w-full rounded-xl border border-[#e7e5e2] bg-[#faf9f8] py-3 pl-10 pr-11 text-sm text-[#292b29] focus:border-[#a16e37] focus:outline-none focus:ring-2 focus:ring-[#a16e37]/20">
                    <button type="button" @click="showConfirmation = !showConfirmation" :aria-label="showConfirmation ? @js(__('ui.hide_password')) : @js(__('ui.show_password'))"
                        class="absolute right-3 top-1/2 -translate-y-1/2 rounded p-1 text-[#918d88] transition hover:text-[#373a37] focus:outline-none focus:ring-2 focus:ring-[#a16e37]/30">
                        <svg x-show="!showConfirmation" aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z" stroke-width="1.6" />
                            <circle cx="12" cy="12" r="2.5" stroke-width="1.6" />
                        </svg>
                        <svg x-show="showConfirmation" aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.1 0 9.5 6 9.5 6a16 16 0 0 1-3.1 3.6M6.2 6.8C3.8 8.3 2.5 12 2.5 12s3.4 6 9.5 6c1.3 0 2.5-.3 3.5-.8" stroke-width="1.6" stroke-linecap="round" />
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <button type="submit"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#a16e37] px-5 py-3 text-xs font-semibold uppercase tracking-[0.08em] text-white shadow-[0_6px_12px_rgba(114,73,32,0.2)] transition hover:bg-[#8e5e2e] focus:outline-none focus:ring-2 focus:ring-[#a16e37] focus:ring-offset-2">
                {{ __('ui.reset_password') }}
                <span aria-hidden="true">→</span>
            </button>
        </form>

        <p class="text-center text-xs text-[#817d78]">
            {{ __('ui.remembered_password') }}
            <a href="{{ route('login') }}" class="ml-1 font-medium text-[#8b4d19] transition hover:text-[#62340f]">
                {{ __('ui.login') }}
            </a>
        </p>
    </div>
</x-guest-layout>
