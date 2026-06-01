<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'إضافة سلايد جديد' : 'Add New Slide' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'إضافة صورة جديدة إلى شريط العرض الرئيسي' : 'Add a new slide to the homepage hero section' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('admin.sliders.index') }}" class="flex items-center gap-2 px-5 py-2.5 bg-white border border-slate-100 text-slate-400 rounded-xl font-bold hover:text-slate-600 transition-all">
            <i data-lucide="arrow-{{ $isRTL ? 'right' : 'left' }}" class="w-4 h-4"></i>
            <span>{{ $isRTL ? 'رجوع' : 'Back' }}</span>
        </a>
    </x-slot>

    <form action="{{ route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-2 gap-8">
        @csrf
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 space-y-6">
            <h3 class="text-xl font-black text-[#16A34A] border-b border-slate-50 pb-4 mb-4">{{ $isRTL ? 'المحتوى العربي' : 'Arabic Content' }}</h3>
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">العنوان</label>
                <input type="text" name="title_ar" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none placeholder:text-slate-300">
            </div>
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">الوصف</label>
                <textarea name="desc_ar" rows="3" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none placeholder:text-slate-300"></textarea>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 space-y-6">
            <h3 class="text-xl font-black text-[#2563EB] border-b border-slate-50 pb-4 mb-4">English Content</h3>
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Title (EN)</label>
                <input type="text" name="title_en" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none placeholder:text-slate-300">
            </div>
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Description (EN)</label>
                <textarea name="desc_en" rows="3" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none placeholder:text-slate-300"></textarea>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 grid md:grid-cols-2 gap-8">
            <div>
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-4">Image (1920x1080 recommended)</label>
                <input type="file" name="image" required class="w-full">
            </div>
            <div class="flex items-center justify-end gap-6">
                <div class="flex items-center gap-3">
                    <label class="text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'نشط' : 'Active' }}</label>
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" checked class="w-6 h-6 rounded-lg border-2 border-slate-200 text-[#16A34A] focus:ring-[#16A34A]/20">
                </div>
                <button type="submit" class="px-10 py-5 bg-[#16A34A] text-white rounded-2xl font-black shadow-xl shadow-green-500/20 hover:scale-105 active:scale-95 transition-all">
                    {{ $isRTL ? 'حفظ السلايدر' : 'Save Slide' }}
                </button>
            </div>
        </div>
    </form>
</x-admin-layout>
