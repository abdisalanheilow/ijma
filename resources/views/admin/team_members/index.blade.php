<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'إدارة فريق العمل' : 'Manage Team' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'إدارة أعضاء مجلس الإدارة وفريق الميدان' : 'Manage board members and field team' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('admin.team-members.create') }}" class="flex items-center gap-2 px-6 py-3 bg-[#16A34A] text-white rounded-2xl font-bold shadow-lg shadow-green-500/20 hover:scale-105 transition-all">
            <i data-lucide="user-plus" class="w-5 h-5"></i>
            <span>{{ $isRTL ? 'إضافة عضو جديد' : 'Add New Member' }}</span>
        </a>
    </x-slot>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl font-bold flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($members as $member)
        <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 flex flex-col items-center group relative">
            <div class="w-32 h-32 rounded-full overflow-hidden mb-4 border-4 border-slate-50 shadow-inner">
                @if($member->image)
                    <img src="{{ asset('storage/' . $member->image) }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-300">
                        <i data-lucide="user" class="w-12 h-12"></i>
                    </div>
                @endif
            </div>
            <h3 class="text-xl font-black text-[#0F172A] text-center mb-1">{{ $member->name_ar }}</h3>
            <p class="text-[#16A34A] font-bold text-sm text-center mb-2">{{ $member->role_ar }}</p>
            <p class="text-slate-400 font-bold text-[10px] uppercase tracking-tighter text-center">{{ $member->name_en }} | {{ $member->role_en }}</p>
            
            <form action="{{ route('admin.team-members.destroy', $member) }}" method="POST" class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity delete-form">
                @csrf
                @method('DELETE')
                <button class="w-10 h-10 flex items-center justify-center rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition-all shadow-lg">
                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                </button>
            </form>
        </div>
        @endforeach
    </div>
</x-admin-layout>
