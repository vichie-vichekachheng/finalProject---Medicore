<section>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Current Password -->
        <div>
            <label for="update_password_current_password" class="block text-sm font-semibold text-gray-700 mb-2">
                Current Password
            </label>

            <div class="relative">
                <i class="bi bi-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                <input
                    id="update_password_current_password"
                    name="current_password"
                    type="password"
                    autocomplete="current-password"
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 pl-11 pr-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#087E8B] focus:bg-white focus:ring-2 focus:ring-[#087E8B]/10"
                    placeholder="Enter your current password"
                >
            </div>

            @if ($errors->updatePassword->get('current_password'))
                <p class="text-sm text-red-500 mt-2">
                    {{ $errors->updatePassword->first('current_password') }}
                </p>
            @endif
        </div>

        <!-- New Password -->
        <div>
            <label for="update_password_password" class="block text-sm font-semibold text-gray-700 mb-2">
                New Password
            </label>

            <div class="relative">
                <i class="bi bi-shield-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                <input
                    id="update_password_password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 pl-11 pr-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#087E8B] focus:bg-white focus:ring-2 focus:ring-[#087E8B]/10"
                    placeholder="Enter your new password"
                >
            </div>

            @if ($errors->updatePassword->get('password'))
                <p class="text-sm text-red-500 mt-2">
                    {{ $errors->updatePassword->first('password') }}
                </p>
            @endif
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="update_password_password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                Confirm New Password
            </label>

            <div class="relative">
                <i class="bi bi-shield-check absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                <input
                    id="update_password_password_confirmation"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 pl-11 pr-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#087E8B] focus:bg-white focus:ring-2 focus:ring-[#087E8B]/10"
                    placeholder="Confirm your new password"
                >
            </div>

            @if ($errors->updatePassword->get('password_confirmation'))
                <p class="text-sm text-red-500 mt-2">
                    {{ $errors->updatePassword->first('password_confirmation') }}
                </p>
            @endif
        </div>

        <!-- Password Tip -->
        <div class="flex items-start gap-3 rounded-xl bg-blue-50 border border-blue-100 p-4">
            <i class="bi bi-info-circle-fill text-blue-500 mt-0.5"></i>
            <p class="text-xs leading-5 text-blue-700">
                Use at least 8 characters and combine letters, numbers, and symbols to create a strong password.
            </p>
        </div>

        <!-- Save Button -->
        <div class="flex items-center gap-4 pt-2">
            <button
                type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-[#087E8B] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#066875] focus:outline-none focus:ring-2 focus:ring-[#087E8B]/30"
            >
                <i class="bi bi-shield-check text-lg"></i>
                Update Password
            </button>

            @if (session('status') === 'password-updated')
                <span
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-medium text-green-600"
                >
                    <i class="bi bi-check-circle-fill mr-1"></i>
                    Password updated
                </span>
            @endif
        </div>

    </form>

</section>