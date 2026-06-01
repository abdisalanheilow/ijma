<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'تعديل الدور' : 'Edit Role' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'تعديل بيانات الدور والصلاحيات المرتبطة به' : 'Modify role details and its associated permissions' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('admin.roles.index') }}" class="flex items-center gap-2 px-5 py-2.5 bg-white border border-slate-100 text-slate-400 rounded-xl font-bold hover:text-slate-600 transition-all">
            <i data-lucide="arrow-{{ $isRTL ? 'right' : 'left' }}" class="w-4 h-4"></i>
            <span>{{ $isRTL ? 'رجوع' : 'Back' }}</span>
        </a>
    </x-slot>

    <form action="{{ route('admin.roles.update', $role) }}" method="POST" class="max-w-4xl mx-auto space-y-8">
        @csrf
        @method('PUT')
        
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 space-y-8">
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'اسم الدور' : 'Role Name' }}</label>
                <input type="text" name="name" value="{{ old('name', $role->name) }}" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-[#16A34A]/5 font-bold outline-none placeholder:text-slate-300" {{ $role->name === 'super-admin' ? 'readonly' : '' }}>
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-4">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'تحديد الصلاحيات' : 'Assign Permissions' }}</label>
                <div class="grid md:grid-cols-3 gap-4">
                    @foreach($permissions as $permission)
                        <label class="flex items-center gap-3 p-4 bg-slate-50 rounded-2xl cursor-pointer hover:bg-green-50/50 transition-colors border border-transparent hover:border-green-100 group">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" 
                                class="w-5 h-5 rounded border-slate-300 text-green-600 focus:ring-green-600 bg-white"
                                {{ in_array($permission->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}
                                {{ $role->name === 'super-admin' ? 'checked disabled' : '' }}>
                            <span class="font-bold text-slate-600 capitalize group-hover:text-green-700">{{ str_replace('manage ', 'Manage ', $permission->name) }}</span>
                        </label>
                    @endforeach
                </div>
                @if($role->name === 'super-admin')
                    <p class="text-xs font-bold text-slate-400 mt-2">{{ $isRTL ? 'المدير العام يمتلك كافة الصلاحيات بشكل افتراضي ولا يمكن تعديلها.' : 'Super Admin has all permissions by default and they cannot be modified.' }}</p>
                @endif
                @error('permissions') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex justify-end pt-4">
            <button type="submit" class="px-12 py-5 text-white rounded-2xl font-black shadow-xl hover:scale-105 active:scale-95 transition-all text-lg" style="background-color: #16A34A; box-shadow: 0 10px 15px -3px rgba(22, 163, 74, 0.3), 0 4px 6px -2px rgba(22, 163, 74, 0.1);" {{ $role->name === 'super-admin' ? 'disabled' : '' }}>
                {{ $isRTL ? 'تحديث الدور' : 'Update Role' }}
            </button>
        </div>
    </form>
</x-admin-layout>
