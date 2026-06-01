<section class="space-y-6">
    <header class="mb-8">
        <h2 class="text-2xl font-black text-red-600 border-b border-slate-50 pb-4">
            {{ $isRTL ? 'حذف الحساب' : 'Delete Account' }}
        </h2>
        <p class="mt-2 text-sm text-slate-500 font-bold">
            {{ $isRTL ? 'بمجرد حذف حسابك، سيتم حذف جميع موارده وبياناته بشكل دائم.' : 'Once your account is deleted, all of its resources and data will be permanently deleted.' }}
        </p>
    </header>

    <x-danger-button
        class="px-8 py-3 bg-red-600 !text-white rounded-xl font-black shadow-lg shadow-red-500/20 hover:scale-105 active:scale-95 transition-all text-sm uppercase tracking-widest border-none"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        {{ $isRTL ? 'حذف الحساب للمستخدم' : 'Delete Account' }}
    </x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8">
            @csrf
            @method('delete')

            <h2 class="text-2xl font-black text-slate-900 border-b border-slate-50 pb-4">
                {{ $isRTL ? 'هل أنت متأكد من رغبتك في حذف حسابك؟' : 'Are you sure you want to delete your account?' }}
            </h2>

            <p class="mt-4 text-sm font-bold text-slate-500 leading-relaxed">
                {{ $isRTL ? 'بمجرد حذف حسابك، سيتم حذف جميع موارده وبياناته بشكل دائم. الرجاء إدخال كلمة المرور الخاصة بك لتأكيد رغبتك في حذف الحساب نهائياً.' : 'Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.' }}
            </p>

            <div class="mt-6">
                <label for="password" class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'كلمة المرور' : 'Password' }}</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-2 w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-red-600/5 font-bold outline-none text-slate-700"
                    placeholder="{{ $isRTL ? 'كلمة المرور' : 'Password' }}"
                />
                @error('password', 'userDeletion') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mt-8 flex justify-end gap-4">
                <button type="button" x-on:click="$dispatch('close')" class="px-8 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl font-black hover:bg-slate-50 transition-all text-sm uppercase tracking-widest">
                    {{ $isRTL ? 'إلغاء' : 'Cancel' }}
                </button>

                <button type="submit" class="px-8 py-3 bg-red-600 text-white rounded-xl font-black shadow-lg shadow-red-500/20 hover:scale-105 active:scale-95 transition-all text-sm uppercase tracking-widest">
                    {{ $isRTL ? 'حذف الحساب' : 'Delete Account' }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
