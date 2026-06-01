<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'إضافة عضو جديد' : 'Add New Member' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'إضافة موظف أو عضو مجلس إدارة جديد إلى النظام' : 'Add a new staff or board member to the system' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('admin.team-members.index') }}" class="flex items-center gap-2 px-5 py-2.5 bg-white border border-slate-100 text-slate-400 rounded-xl font-bold hover:text-slate-600 transition-all">
            <i data-lucide="arrow-{{ $isRTL ? 'right' : 'left' }}" class="w-4 h-4"></i>
            <span>{{ $isRTL ? 'رجوع' : 'Back' }}</span>
        </a>
    </x-slot>

    <form action="{{ route('admin.team-members.store') }}" method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-2 gap-8">
        @csrf
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 space-y-6">
            <h3 class="text-xl font-black text-[#16A34A] border-b border-slate-50 pb-4 mb-4">{{ $isRTL ? 'المحتوى العربي' : 'Arabic Content' }}</h3>
            <div class="space-y-4">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'الاسم كاملاً' : 'Full Name' }}</label>
                <input type="text" name="name_ar" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
            </div>
            <div class="space-y-4">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'المسمى الوظيفي' : 'Job Role' }}</label>
                <input type="text" name="role_ar" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 space-y-6">
            <h3 class="text-xl font-black text-[#2563EB] border-b border-slate-50 pb-4 mb-4">English Content</h3>
            <div class="space-y-4">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Full Name (EN)</label>
                <input type="text" name="name_en" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
            </div>
            <div class="space-y-4">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Job Role (EN)</label>
                <input type="text" name="role_en" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
            </div>
        </div>

        <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="w-full md:w-1/2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-4">{{ $isRTL ? 'الصورة الشخصية' : 'Profile Picture' }}</label>
                <input type="file" name="image" class="w-full">
            </div>
            <div class="flex items-center gap-6">
                <div class="space-y-2">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'الترتيب' : 'Order' }}</label>
                    <input type="number" name="order_column" value="0" class="w-24 px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                </div>
                <button type="submit" class="px-10 py-5 bg-[#16A34A] text-white rounded-2xl font-black shadow-xl shadow-green-500/20 hover:scale-105 active:scale-95 transition-all">
                    {{ $isRTL ? 'إضافة العضو' : 'Add Member' }}
                </button>
            </div>
        </div>
    </form>
</x-admin-layout>
