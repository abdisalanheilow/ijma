<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'رفع تقرير جديد' : 'Upload New Report' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'إضافة ملف تقرير جديد إلى نظام التقارير' : 'Add a new report file to the system' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-2 px-5 py-2.5 bg-white border border-slate-100 text-slate-400 rounded-xl font-bold hover:text-slate-600 transition-all">
            <i data-lucide="arrow-{{ $isRTL ? 'right' : 'left' }}" class="w-4 h-4"></i>
            <span>{{ $isRTL ? 'رجوع' : 'Back' }}</span>
        </a>
    </x-slot>

    <form action="{{ route('admin.reports.store') }}" method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-2 gap-8">
        @csrf
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 space-y-6">
            <div class="space-y-4">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'عنوان التقرير (عربي)' : 'Report Title (AR)' }}</label>
                <input type="text" name="title_ar" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
            </div>
            <div class="space-y-4">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Report Title (EN)</label>
                <input type="text" name="title_en" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'السنة' : 'Year' }}</label>
                    <input type="number" name="year" value="{{ date('Y') }}" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'الفئة' : 'Category' }}</label>
                    <select name="type" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                        <option value="annual">{{ $isRTL ? 'سنوي' : 'Annual' }}</option>
                        <option value="quarterly">{{ $isRTL ? 'ربع سنوي' : 'Quarterly' }}</option>
                        <option value="special">{{ $isRTL ? 'خاص' : 'Special' }}</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 flex flex-col justify-between">
            <div class="space-y-6">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'ملف التقرير (PDF)' : 'Report File (PDF)' }}</label>
                <div class="relative group">
                    <input type="file" name="file" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <div class="w-full h-48 border-2 border-dashed border-slate-200 rounded-3xl flex flex-col items-center justify-center text-slate-400 group-hover:border-[#16A34A] group-hover:text-[#16A34A] transition-all">
                        <i data-lucide="file-up" class="w-12 h-12 mb-3"></i>
                        <span class="text-sm font-bold">{{ $isRTL ? 'اضغط لاختيار ملف PDF' : 'Click to select PDF file' }}</span>
                        <span class="text-xs opacity-60 mt-2">Max: 10MB</span>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <input type="hidden" name="is_active" value="1">
                    <input type="checkbox" checked class="w-6 h-6 rounded-lg border-2 border-slate-200 text-[#16A34A] focus:ring-[#16A34A]/20">
                    <label class="text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'نشر مباشرة' : 'Publish Directly' }}</label>
                </div>
            </div>
            <button type="submit" class="mt-8 w-full px-10 py-5 bg-[#16A34A] text-white rounded-2xl font-black shadow-xl shadow-green-500/20 hover:scale-105 active:scale-95 transition-all">
                {{ $isRTL ? 'حفظ ونشر التقرير' : 'Save and Publish' }}
            </button>
        </div>
    </form>
</x-admin-layout>
