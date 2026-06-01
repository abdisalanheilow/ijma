<section>
    <header class="mb-8">
        <h2 class="text-2xl font-black text-[#2563EB] border-b border-slate-50 pb-4">
            {{ $isRTL ? 'تحديث كلمة المرور' : 'Update Password' }}
        </h2>
        <p class="mt-2 text-sm text-slate-500 font-bold">
            {{ $isRTL ? 'تأكد من استخدامك لكلمة مرور قوية وعشوائية للبقاء آمناً.' : 'Ensure your account is using a long, random password to stay secure.' }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div class="grid md:grid-cols-2 gap-6">
            <div class="space-y-2 lg:col-span-2 md:w-1/2">
                <label for="current_password" class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'كلمة المرور الحالية' : 'Current Password' }}</label>
                <input id="current_password" name="current_password" type="password" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-[#2563EB]/5 font-bold outline-none text-slate-700" autocomplete="current-password" />
                @error('current_password', 'updatePassword') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label for="password" class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'كلمة المرور الجديدة' : 'New Password' }}</label>
                <input id="password" name="password" type="password" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-[#2563EB]/5 font-bold outline-none text-slate-700" autocomplete="new-password" />
                @error('password', 'updatePassword') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label for="password_confirmation" class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'تأكيد كلمة المرور' : 'Confirm Password' }}</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-[#2563EB]/5 font-bold outline-none text-slate-700" autocomplete="new-password" />
                @error('password_confirmation', 'updatePassword') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="px-8 py-3 text-white rounded-xl font-black shadow-lg hover:scale-105 active:scale-95 transition-all" style="background-color: #2563EB; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.2), 0 4px 6px -2px rgba(37, 99, 235, 0.1);">
                {{ $isRTL ? 'حفظ' : 'Save' }}
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm font-bold text-blue-600">
                    <i data-lucide="check-circle" class="w-4 h-4 inline-block mr-1"></i> {{ $isRTL ? 'تم الحفظ.' : 'Saved.' }}
                </p>
            @endif
        </div>
    </form>
</section>
