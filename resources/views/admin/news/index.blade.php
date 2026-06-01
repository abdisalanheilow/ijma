<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'إدارة الأخبار' : 'Manage News' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'نشر وتعديل أخبار المؤسسة' : 'Publish and edit foundation news' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('admin.news.create') }}" class="flex items-center gap-2 px-6 py-3 bg-[#16A34A] text-white rounded-2xl font-bold shadow-lg shadow-green-500/20 hover:scale-105 transition-all">
            <i data-lucide="plus" class="w-5 h-5"></i>
            <span>{{ $isRTL ? 'إضافة خبر جديد' : 'Add New Article' }}</span>
        </a>
    </x-slot>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl font-bold flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-slate-50/50">
                    <tr>
                        <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest">{{ $isRTL ? 'الخبر' : 'ARTICLE' }}</th>
                        <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest">{{ $isRTL ? 'التاريخ' : 'DATE' }}</th>
                        <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest text-center">{{ $isRTL ? 'الإجراءات' : 'ACTIONS' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($news as $article)
                    <tr class="hover:bg-slate-50/50 transition-all group">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                @if($article->image)
                                    <img src="{{ asset('storage/' . $article->image) }}" class="w-12 h-12 rounded-xl object-cover shadow-sm">
                                @else
                                    <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400">
                                        <i data-lucide="image" class="w-6 h-6"></i>
                                    </div>
                                @endif
                                <div>
                                    <a href="/news/{{ $article->id }}" target="_blank" class="font-black text-[#0F172A] hover:text-[#16A34A] transition-colors">{{ $article->title_ar }}</a>
                                    <div class="text-xs text-slate-400 font-bold uppercase tracking-tighter">{{ $article->title_en }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 font-bold text-slate-500">
                            {{ $article->published_at ? $article->published_at->format('Y/m/d') : '-' }}
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center justify-center gap-2">
                                <a href="/news/{{ $article->id }}" target="_blank" class="w-10 h-10 flex items-center justify-center rounded-xl bg-green-50 text-green-600 hover:bg-green-600 hover:text-white transition-all shadow-sm" title="{{ $isRTL ? 'عرض' : 'View' }}">
                                    <i data-lucide="eye" class="w-5 h-5"></i>
                                </a>
                                <a href="{{ route('admin.news.edit', $article) }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                    <i data-lucide="edit-3" class="w-5 h-5"></i>
                                </a>
                                <form action="{{ route('admin.news.destroy', $article) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button class="w-10 h-10 flex items-center justify-center rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition-all shadow-sm">
                                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
