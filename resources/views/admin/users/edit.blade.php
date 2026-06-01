<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'تعديل المستخدم' : 'Edit User' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'تعديل بيانات المستخدم وصلاحياته' : 'Modify user details and roles' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2 px-5 py-2.5 bg-white border border-slate-100 text-slate-400 rounded-xl font-bold hover:text-slate-600 transition-all">
            <i data-lucide="arrow-{{ $isRTL ? 'right' : 'left' }}" class="w-4 h-4"></i>
            <span>{{ $isRTL ? 'رجوع' : 'Back' }}</span>
        </a>
    </x-slot>

    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="max-w-4xl mx-auto space-y-8">
        @csrf
        @method('PUT')
        
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 space-y-6">
            <div class="grid md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'الاسم الكامل' : 'Full Name' }}</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-[#16A34A]/5 font-bold outline-none placeholder:text-slate-300">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'البريد الإلكتروني' : 'Email Address' }}</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-[#16A34A]/5 font-bold outline-none placeholder:text-slate-300">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="p-6 bg-slate-50 rounded-3xl space-y-4">
                <h4 class="font-black text-slate-700 uppercase tracking-widest text-xs">{{ $isRTL ? 'تغيير كلمة المرور (اختياري)' : 'Change Password (Optional)' }}</h4>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-black text-slate-400 uppercase tracking-widest text-[10px]">{{ $isRTL ? 'كلمة المرور الجديدة' : 'New Password' }}</label>
                        <input type="password" name="password" class="w-full px-5 py-4 bg-white border-none rounded-2xl focus:ring-4 focus:ring-[#16A34A]/5 font-bold outline-none placeholder:text-slate-300">
                        @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-black text-slate-400 uppercase tracking-widest text-[10px]">{{ $isRTL ? 'تأكيد كلمة المرور' : 'Confirm Password' }}</label>
                        <input type="password" name="password_confirmation" class="w-full px-5 py-4 bg-white border-none rounded-2xl focus:ring-4 focus:ring-[#16A34A]/5 font-bold outline-none placeholder:text-slate-300">
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'الدور' : 'User Role' }}</label>
                <select name="role" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-[#16A34A]/5 font-bold outline-none appearance-none">
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ (old('role') ?? ($user->roles->first()->name ?? '')) == $role->name ? 'selected' : '' }}>{{ strtoupper($role->name) }}</option>
                    @endforeach
                </select>
                @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex justify-end pt-4">
            <button type="submit" class="px-12 py-5 text-white rounded-2xl font-black shadow-xl hover:scale-105 active:scale-95 transition-all text-lg" style="background-color: #16A34A; box-shadow: 0 10px 15px -3px rgba(22, 163, 74, 0.3), 0 4px 6px -2px rgba(22, 163, 74, 0.1);">
                {{ $isRTL ? 'تحديث المستخدم' : 'Update User' }}
            </button>
        </div>
    </form>
</x-admin-layout>
