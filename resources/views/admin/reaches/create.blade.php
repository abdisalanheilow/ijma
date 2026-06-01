<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'إضافة منطقة جديدة' : 'Add New Region' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'إدارة المناطق الجغرافية ومراكز الأثر' : 'Manage geographic regions and impact centers' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('admin.reaches.index') }}" class="flex items-center gap-2 px-5 py-2.5 bg-white border border-slate-100 text-slate-400 rounded-xl font-bold hover:text-slate-600 transition-all">
            <i data-lucide="arrow-{{ $isRTL ? 'right' : 'left' }}" class="w-4 h-4"></i>
            <span>{{ $isRTL ? 'رجوع' : 'Back' }}</span>
        </a>
    </x-slot>

    <form action="{{ route('admin.reaches.store') }}" method="POST" class="grid lg:grid-cols-2 gap-8">
        @csrf
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 space-y-6">
            <h3 class="text-xl font-black text-[#16A34A] border-b border-slate-50 pb-4 mb-4">{{ $isRTL ? 'المحتوى العربي' : 'Arabic Content' }}</h3>
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'اسم المنطقة' : 'Region Name' }}</label>
                <input type="text" name="title_ar" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
            </div>
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'وصف العمل الميداني' : 'Field Work Description' }}</label>
                <textarea name="desc_ar" rows="4" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none"></textarea>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 space-y-6">
            <h3 class="text-xl font-black text-[#2563EB] border-b border-slate-50 pb-4 mb-4">English Content</h3>
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Region Name (EN)</label>
                <input type="text" name="title_en" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
            </div>
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Description (EN)</label>
                <textarea name="desc_en" rows="4" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none"></textarea>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 grid md:grid-cols-2 gap-8">
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'الأيقونة (Lucide)' : 'Icon (Lucide)' }}</label>
                <input type="text" name="icon" value="map-pin" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none" placeholder="e.g., globe, heart, target">
            </div>
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'اللون المميز (Hex)' : 'Brand Color (Hex)' }}</label>
                <input type="color" name="color" value="#16A34A" class="w-full h-14 bg-slate-50 border-none rounded-2xl p-1 outline-none relative opacity-100 cursor-pointer">
            </div>
        </div>
        
        <div class="lg:col-span-2 flex justify-end">
            <button type="submit" class="px-12 py-5 bg-[#16A34A] text-white rounded-2xl font-black shadow-xl shadow-green-500/20 hover:scale-105 active:scale-95 transition-all text-lg">
                {{ $isRTL ? 'حفظ المنطقة' : 'Save Region' }}
            </button>
        </div>
    </form>
</x-admin-layout>
