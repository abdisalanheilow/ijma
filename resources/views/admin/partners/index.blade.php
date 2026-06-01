<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'شركاء النجاح' : 'Success Partners' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'إدارة الشعارات والشركاء الميدانيين' : 'Manage logos and field partners' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('admin.partners.create') }}" class="flex items-center gap-2 px-6 py-3 bg-[#16A34A] text-white rounded-2xl font-bold shadow-lg shadow-green-500/20 hover:scale-105 transition-all">
            <i data-lucide="plus" class="w-5 h-5"></i>
            <span>{{ $isRTL ? 'إضافة شريك جديد' : 'Add New Partner' }}</span>
        </a>
    </x-slot>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl font-bold flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($partners as $partner)
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden group">
            <div class="relative h-48 bg-slate-50 flex items-center justify-center p-8 border-b border-slate-100">
                <img src="{{ $partner->logo && file_exists(public_path($partner->logo)) ? asset($partner->logo) : asset('storage/' . $partner->logo) }}" class="max-w-full max-h-full object-contain grayscale group-hover:grayscale-0 transition-transform duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute top-4 right-4 flex gap-2">
                    <a href="{{ route('admin.partners.edit', $partner) }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white/90 text-[#0F172A] hover:bg-[#2563EB] hover:text-white transition-all shadow-lg border border-slate-100">
                        <i data-lucide="edit-3" class="w-5 h-5"></i>
                    </a>
                    <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button class="w-10 h-10 flex items-center justify-center rounded-xl bg-white/90 text-red-600 hover:bg-red-600 hover:text-white transition-all shadow-lg border border-slate-100">
                            <i data-lucide="trash-2" class="w-5 h-5"></i>
                        </button>
                    </form>
                </div>
            </div>
            <div class="p-6">
                <div class="font-black text-[#0F172A] text-lg mb-1 line-clamp-1">{{ $partner->name }}</div>
                <div class="flex items-center justify-between mt-4">
                    <span class="px-3 py-1 bg-slate-100 rounded-full text-[10px] font-black text-slate-600 uppercase">{{ $isRTL ? 'الترتيب' : 'ORDER' }}: {{ $partner->order_column ?? 0 }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</x-admin-layout>
