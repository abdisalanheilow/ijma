<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'إدارة النطاق الجغرافي' : 'Manage Geo Reach' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'تعديل المناطق والمكاتب الميدانية في الصومال' : 'Edit regions and field offices across Somalia' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('admin.reaches.create') }}" class="flex items-center gap-2 px-6 py-3 bg-[#16A34A] text-white rounded-2xl font-bold shadow-lg shadow-green-500/20 hover:scale-105 transition-all">
            <i data-lucide="plus" class="w-5 h-5"></i>
            <span>{{ $isRTL ? 'إضافة منطقة جديدة' : 'Add New Region' }}</span>
        </a>
    </x-slot>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl font-bold flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($reaches as $reach)
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 relative group">
            <div class="w-14 h-14 rounded-2xl mb-6 flex items-center justify-center text-white shadow-lg" style="background-color: {{ $reach->color }}">
                <i data-lucide="{{ $reach->icon ?: 'map-pin' }}" class="w-7 h-7"></i>
            </div>
            <h3 class="text-2xl font-black text-[#0F172A] mb-2">{{ $reach->title_ar }}</h3>
            <p class="text-slate-400 font-bold text-xs uppercase tracking-widest mb-4">{{ $reach->title_en }}</p>
            <p class="text-slate-500 text-sm leading-relaxed mb-6">{{ $reach->desc_ar }}</p>
            
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.reaches.edit', $reach) }}" class="flex-1 h-12 flex items-center justify-center rounded-xl bg-slate-50 text-slate-600 hover:bg-[#16A34A] hover:text-white transition-all font-bold">
                    {{ $isRTL ? 'تعديل' : 'Edit' }}
                </a>
                <form action="{{ route('admin.reaches.destroy', $reach) }}" method="POST" class="delete-form">
                    @csrf
                    @method('DELETE')
                    <button class="w-12 h-12 flex items-center justify-center rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition-all shadow-sm">
                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</x-admin-layout>
