<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'إدارة السلايدر' : 'Manage Sliders' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'إدارة الصور والعناوين الظاهرة في بداية الموقع' : 'Manage homecoming hero sliders' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('admin.sliders.create') }}" class="flex items-center gap-2 px-6 py-3 bg-[#16A34A] text-white rounded-2xl font-bold shadow-lg shadow-green-500/20 hover:scale-105 transition-all">
            <i data-lucide="plus" class="w-5 h-5"></i>
            <span>{{ $isRTL ? 'إضافة سلايد جديد' : 'Add New Slide' }}</span>
        </a>
    </x-slot>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl font-bold flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($sliders as $slider)
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden group">
            <div class="relative h-48">
                <img src="{{ asset('storage/' . $slider->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                <div class="absolute inset-0 bg-black/20"></div>
                <div class="absolute top-4 right-4 flex gap-2">
                    <a href="{{ route('admin.sliders.edit', $slider) }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white/90 text-[#0F172A] hover:bg-[#2563EB] hover:text-white transition-all shadow-lg">
                        <i data-lucide="edit-3" class="w-5 h-5"></i>
                    </a>
                    <form action="{{ route('admin.sliders.destroy', $slider) }}" method="POST" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button class="w-10 h-10 flex items-center justify-center rounded-xl bg-white/90 text-red-600 hover:bg-red-600 hover:text-white transition-all shadow-lg">
                            <i data-lucide="trash-2" class="w-5 h-5"></i>
                        </button>
                    </form>
                </div>
            </div>
            <div class="p-6">
                <div class="font-black text-[#0F172A] mb-1 line-clamp-1">{{ $slider->title_ar }}</div>
                <div class="text-xs text-slate-400 font-bold uppercase tracking-tighter line-clamp-1 mb-4">{{ $slider->title_en }}</div>
                <div class="flex items-center justify-between">
                    <span class="px-3 py-1 bg-slate-100 rounded-full text-[10px] font-black text-slate-600 uppercase">{{ $isRTL ? 'الترتيب' : 'ORDER' }}: {{ $slider->order_column }}</span>
                    <span class="text-[10px] font-black {{ $slider->is_active ? 'text-green-500' : 'text-slate-300' }} uppercase">{{ $slider->is_active ? ($isRTL ? 'نشط' : 'ACTIVE') : ($isRTL ? 'غير نشط' : 'INACTIVE') }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</x-admin-layout>
