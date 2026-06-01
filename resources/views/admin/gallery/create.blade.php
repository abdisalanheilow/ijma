<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'إضافة صورة جديدة' : 'Add New Photo' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'إضافة لقطة ميدانية جديدة إلى معرض الصور' : 'Add a new field photo to the gallery' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('admin.gallery.index') }}" class="flex items-center gap-2 px-5 py-2.5 bg-white border border-slate-100 text-slate-400 rounded-xl font-bold hover:text-slate-600 transition-all">
            <i data-lucide="arrow-{{ $isRTL ? 'right' : 'left' }}" class="w-4 h-4"></i>
            <span>{{ $isRTL ? 'رجوع' : 'Back' }}</span>
        </a>
    </x-slot>

    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="max-w-2xl">
        @csrf
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 space-y-6">
            <div class="grid md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'العنوان (عربي)' : 'Title (AR)' }}</label>
                    <input type="text" name="title_ar" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Title (EN)</label>
                    <input type="text" name="title_en" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                </div>
            </div>

            <div class="space-y-4">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'الصورة' : 'Image' }}</label>
                <div class="relative group">
                    <input type="file" name="image" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <div class="w-full h-48 border-2 border-dashed border-slate-200 rounded-3xl flex flex-col items-center justify-center text-slate-400 group-hover:border-[#16A34A] group-hover:text-[#16A34A] transition-all">
                        <i data-lucide="image-plus" class="w-12 h-12 mb-3"></i>
                        <span class="text-sm font-bold">{{ $isRTL ? 'اضغط لرفع صورة' : 'Click to upload image' }}</span>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full px-10 py-5 bg-[#16A34A] text-white rounded-2xl font-black shadow-xl shadow-green-500/20 hover:scale-105 active:scale-95 transition-all text-lg">
                {{ $isRTL ? 'إضافة للصورة' : 'Add to Gallery' }}
            </button>
        </div>
    </form>
</x-admin-layout>
