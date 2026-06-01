<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'إضافة شريك جديد' : 'Add New Partner' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'إضافة شريك نجاح جديد إلى القائمة' : 'Add a new success partner to the directory' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('admin.partners.index') }}" class="flex items-center gap-2 px-5 py-2.5 bg-white border border-slate-100 text-slate-400 rounded-xl font-bold hover:text-slate-600 transition-all">
            <i data-lucide="arrow-{{ $isRTL ? 'right' : 'left' }}" class="w-4 h-4"></i>
            <span>{{ $isRTL ? 'رجوع' : 'Back' }}</span>
        </a>
    </x-slot>

    <form action="{{ route('admin.partners.store') }}" method="POST" enctype="multipart/form-data" class="max-w-xl">
        @csrf
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 space-y-6">
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'اسم الشريك' : 'Partner Name' }}</label>
                <input type="text" name="name" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none placeholder:text-slate-300">
            </div>

            <div class="space-y-4">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'الشعار (Logo)' : 'Partner Logo' }}</label>
                <div class="relative group">
                    <input type="file" name="logo" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <div class="w-full h-32 border-2 border-dashed border-slate-200 rounded-3xl flex flex-col items-center justify-center text-slate-400 group-hover:border-[#16A34A] group-hover:text-[#16A34A] transition-all">
                        <i data-lucide="image" class="w-8 h-8 mb-2"></i>
                        <span class="text-sm font-bold">{{ $isRTL ? 'رفع الشعار' : 'Upload Logo' }}</span>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="px-12 py-5 bg-[#16A34A] text-white rounded-2xl font-black shadow-xl shadow-green-500/20 hover:scale-105 active:scale-95 transition-all text-lg">
                    {{ $isRTL ? 'إضافة الشريك' : 'Add Partner' }}
                </button>
            </div>
        </div>
    </form>
</x-admin-layout>
