<section>

    <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('PATCH')

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                Full Name
            </label>

            <div class="relative">
                <i class="bi bi-person absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name', $user->name) }}"
                    required
                    autofocus
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 pl-11 pr-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#087E8B] focus:bg-white focus:ring-2 focus:ring-[#087E8B]/10"
                    placeholder="Enter your full name"
                >
            </div>

            @error('name')
                <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                Email Address
            </label>

            <div class="relative">
                <i class="bi bi-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', $user->email) }}"
                    required
                    autocomplete="username"
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 pl-11 pr-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#087E8B] focus:bg-white focus:ring-2 focus:ring-[#087E8B]/10"
                    placeholder="Enter your email address"
                >
            </div>

            @error('email')
                <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 rounded-xl bg-amber-50 border border-amber-100 p-4">
                    <p class="text-sm text-amber-700">
                        Your email address is not verified.
                    </p>

                    <button
                        form="send-verification"
                        class="text-sm font-semibold text-[#087E8B] hover:underline mt-2"
                    >
                        Resend verification email
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="text-sm text-green-600 mt-2">
                            A new verification link has been sent.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Save Button -->
        <div class="flex items-center gap-4 pt-2">
            <button
                type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-[#087E8B] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#066875] focus:outline-none focus:ring-2 focus:ring-[#087E8B]/30"
            >
                <i class="bi bi-check-lg text-lg"></i>
                Save Changes
            </button>

            @if (session('status') === 'profile-updated')
                <span
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-medium text-green-600"
                >
                    <i class="bi bi-check-circle-fill mr-1"></i>
                    Saved successfully
                </span>
            @endif
        </div>

    </form>

    <!-- Verification Form -->
    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
        @csrf
    </form>

</section>