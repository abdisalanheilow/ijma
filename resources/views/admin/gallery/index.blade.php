<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'معرض الصور' : 'Photo Gallery' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'إدارة صور الميدان والتوثيق' : 'Manage field photos and documentation' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('admin.gallery.create') }}" class="flex items-center gap-2 px-6 py-3 bg-[#16A34A] text-white rounded-2xl font-bold shadow-lg shadow-green-500/20 hover:scale-105 transition-all">
            <i data-lucide="plus" class="w-5 h-5"></i>
            <span>{{ $isRTL ? 'إضافة صور جديدة' : 'Add New Photos' }}</span>
        </a>
    </x-slot>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl font-bold flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($images as $image)
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden group aspect-square relative">
            <img src="{{ asset('storage/' . $image->image) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-6">
                <div class="flex items-center justify-between gap-3">
                    <div class="text-white">
                        <div class="font-bold text-sm line-clamp-1">{{ $isRTL ? $image->title_ar : $image->title_en }}</div>
                    </div>
                    <form action="{{ route('admin.gallery.destroy', $image) }}" method="POST" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button class="w-10 h-10 flex items-center justify-center rounded-xl bg-white/20 backdrop-blur-md text-white hover:bg-red-600 transition-all">
                            <i data-lucide="trash-2" class="w-5 h-5"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($images->isEmpty())
    <div class="bg-white p-20 rounded-[2.5rem] border border-dashed border-slate-200 text-center">
        <i data-lucide="image" class="w-12 h-12 mx-auto text-slate-200 mb-4"></i>
        <h3 class="text-xl font-black text-slate-400">{{ $isRTL ? 'لا توجد صور في المعرض' : 'No images in gallery yet' }}</h3>
    </div>
    @endif
</x-admin-layout>
