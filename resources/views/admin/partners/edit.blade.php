<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'تعديل الشريك' : 'Edit Partner' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'تعديل بيانات الشريك الحالي' : 'Modify existing partner details' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('admin.partners.index') }}" class="flex items-center gap-2 px-5 py-2.5 bg-white border border-slate-100 text-slate-400 rounded-xl font-bold hover:text-slate-600 transition-all">
            <i data-lucide="arrow-{{ $isRTL ? 'right' : 'left' }}" class="w-4 h-4"></i>
            <span>{{ $isRTL ? 'رجوع' : 'Back' }}</span>
        </a>
    </x-slot>

    <form action="{{ route('admin.partners.update', $partner) }}" method="POST" enctype="multipart/form-data" class="max-w-4xl mx-auto space-y-8">
        @csrf
        @method('PUT')
        
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 space-y-6">
            <div class="space-y-4">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'اسم الشريك' : 'Partner Name' }}</label>
                <input type="text" name="name" value="{{ old('name', $partner->name) }}" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-[#16A34A]/5 font-bold outline-none placeholder:text-slate-300">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-4">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'تغيير الشعار' : 'Change Logo' }}</label>
                
                @if($partner->logo)
                    <div class="mb-4">
                        <p class="text-xs text-slate-500 mb-2 font-bold">{{ $isRTL ? 'الشعار الحالي:' : 'Current Logo:' }}</p>
                        <div class="w-32 h-32 bg-slate-50 rounded-2xl flex items-center justify-center p-4">
                            <img src="{{ file_exists(public_path($partner->logo)) ? asset($partner->logo) : asset('storage/' . $partner->logo) }}" class="max-w-full max-h-full object-contain">
                        </div>
                    </div>
                @endif

                <div class="relative group">
                    <input type="file" name="logo" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="previewImage(this)">
                    <div class="w-full flex justify-between items-center px-5 py-4 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200 group-hover:border-[#16A34A]/50 transition-colors">
                        <div class="flex items-center gap-3">
                            <i data-lucide="upload-cloud" class="w-6 h-6 text-slate-400 group-hover:text-[#16A34A]"></i>
                            <div>
                                <p class="text-sm font-bold text-slate-600 group-hover:text-[#16A34A]">{{ $isRTL ? 'اختر صورة يفضل أن تكون شفافة PNG' : 'Select image (preferably transparent PNG)' }}</p>
                                <p class="text-xs text-slate-400" id="file-name">{{ $isRTL ? 'لم يتم اختيار ملف' : 'No file chosen' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @error('logo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-12 py-5 bg-[#16A34A] text-white rounded-2xl font-black shadow-xl shadow-green-500/20 hover:scale-105 active:scale-95 transition-all text-lg">
                {{ $isRTL ? 'تحديث الشريك' : 'Update Partner' }}
            </button>
        </div>
    </form>

    <script>
        function previewImage(input) {
            const fileName = input.files[0]?.name || '{{ $isRTL ? "لم يتم اختيار ملف" : "No file chosen" }}';
            document.getElementById('file-name').textContent = fileName;
        }
    </script>
</x-admin-layout>
