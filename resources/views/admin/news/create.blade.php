<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'إضافة خبر جديد' : 'Add New Article' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'إنشاء ونشر خبر جديد في قسم الأخبار' : 'Create and publish a new news article' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('admin.news.index') }}" class="flex items-center gap-2 px-5 py-2.5 bg-white border border-slate-100 text-slate-400 rounded-xl font-bold hover:text-slate-600 transition-all">
            <i data-lucide="arrow-{{ $isRTL ? 'right' : 'left' }}" class="w-4 h-4"></i>
            <span>{{ $isRTL ? 'رجوع' : 'Back' }}</span>
        </a>
    </x-slot>

    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-2 gap-8">
        @csrf
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 space-y-6">
            <h3 class="text-xl font-black text-[#16A34A] border-b border-slate-50 pb-4 mb-4">{{ $isRTL ? 'المحتوى العربي' : 'Arabic Content' }}</h3>
            
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'عنوان الخبر' : 'Article Title' }}</label>
                <input type="text" name="title_ar" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-[#16A34A]/5 font-bold outline-none placeholder:text-slate-300" placeholder="أدخل العنوان بالعربية">
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'المحتوى' : 'Content' }}</label>
                <textarea name="content_ar" rows="8" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-[#16A34A]/5 font-bold outline-none placeholder:text-slate-300" placeholder="أدخل محتوى الخبر بالعربية"></textarea>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'التصنيف' : 'Category' }}</label>
                <input type="text" name="category_ar" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-[#16A34A]/5 font-bold outline-none placeholder:text-slate-300" placeholder="مثال: تعليم، إغاثة">
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 space-y-6">
            <h3 class="text-xl font-black text-[#2563EB] border-b border-slate-50 pb-4 mb-4">{{ $isRTL ? 'المحتوى الإنجليزي' : 'English Content' }}</h3>
            
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Article Title (EN)</label>
                <input type="text" name="title_en" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-[#2563EB]/5 font-bold outline-none placeholder:text-slate-300" placeholder="Enter title in English">
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Content (EN)</label>
                <textarea name="content_en" rows="8" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-[#2563EB]/5 font-bold outline-none placeholder:text-slate-300" placeholder="Enter content in English"></textarea>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Category (EN)</label>
                <input type="text" name="category_en" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-[#2563EB]/5 font-bold outline-none placeholder:text-slate-300" placeholder="e.g., Education, Relief">
            </div>
        </div>

        <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="w-full md:w-1/2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-4">{{ $isRTL ? 'الصورة الرئيسية' : 'Featured Image' }}</label>
                <div class="relative group">
                    <input type="file" name="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <div class="w-full h-32 border-2 border-dashed border-slate-200 rounded-3xl flex flex-col items-center justify-center text-slate-400 group-hover:border-[#16A34A] group-hover:text-[#16A34A] transition-all">
                        <i data-lucide="cloud-upload" class="w-8 h-8 mb-2"></i>
                        <span class="text-sm font-bold">{{ $isRTL ? 'اضغط لرفع صورة' : 'Click to upload image' }}</span>
                    </div>
                </div>
            </div>
            <button type="submit" class="w-full md:w-auto px-10 py-5 bg-[#16A34A] text-white rounded-2xl font-black shadow-xl shadow-green-500/20 hover:scale-105 active:scale-95 transition-all text-lg">
                {{ $isRTL ? 'نشر الخبر' : 'Publish Article' }}
            </button>
        </div>
    </form>
</x-admin-layout>
