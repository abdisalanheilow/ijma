<x-admin-layout>
@php $isRTL = app()->getLocale() === 'ar'; @endphp
<x-slot name="title">{{ $isRTL ? 'لوحة التحكم' : 'Dashboard' }}</x-slot>
<x-slot name="subtitle">{{ $isRTL ? 'مرحباً بك في نظام إدارة المحتوى لمؤسسة الإجماع' : 'Welcome back to Ijmaa Foundation CMS' }}</x-slot>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">
        <!-- Stat Card 1 -->
        <div class="stat-card glass-effect p-6 rounded-[2.5rem] shadow-sm border border-slate-100 flex flex-col justify-between">
          <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white shadow-lg bg-[#2563EB]">
              <i data-lucide="briefcase" class="w-6 h-6"></i>
            </div>
            <div class="text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1 bg-green-100 text-green-700">
              <i data-lucide="trending-up" class="w-3 h-3"></i>
              +12.5%
            </div>
          </div>
          <div>
            <h3 class="text-slate-500 text-sm font-bold mb-1 uppercase tracking-wider">{{ $isRTL ? 'إجمالي المشاريع' : 'TOTAL PROJECTS' }}</h3>
            <div class="text-3xl font-black text-slate-900 tabular-nums font-tech">{{ $stats['projects_count'] }}</div>
          </div>
        </div>

        <!-- Stat Card 2 -->
        <div class="stat-card glass-effect p-6 rounded-[2.5rem] shadow-sm border border-slate-100 flex flex-col justify-between">
          <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white shadow-lg bg-[#16A34A]">
              <i data-lucide="newspaper" class="w-6 h-6"></i>
            </div>
            <div class="text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1 bg-green-100 text-green-700">
              <i data-lucide="trending-up" class="w-3 h-3"></i>
              +3
            </div>
          </div>
          <div>
            <h3 class="text-slate-500 text-sm font-bold mb-1 uppercase tracking-wider">{{ $isRTL ? 'أحدث الأخبار' : 'LATEST NEWS' }}</h3>
            <div class="text-3xl font-black text-slate-900 tabular-nums font-tech">{{ $stats['news_count'] }}</div>
          </div>
        </div>

        <!-- Stat Card 3 -->
        <div class="stat-card glass-effect p-6 rounded-[2.5rem] shadow-sm border border-slate-100 flex flex-col justify-between">
          <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white shadow-lg bg-[#DB2777]">
              <i data-lucide="file-text" class="w-6 h-6"></i>
            </div>
            <div class="text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1 bg-green-100 text-green-700">
              <i data-lucide="trending-up" class="w-3 h-3"></i>
              +842
            </div>
          </div>
          <div>
            <h3 class="text-slate-500 text-sm font-bold mb-1 uppercase tracking-wider">{{ $isRTL ? 'التقارير المتاحة' : 'AVAILABLE REPORTS' }}</h3>
            <div class="text-3xl font-black text-slate-900 tabular-nums font-tech">{{ $stats['reports_count'] }}</div>
          </div>
        </div>

        <!-- Stat Card 4 -->
        <div class="stat-card glass-effect p-6 rounded-[2.5rem] shadow-sm border border-slate-100 flex flex-col justify-between">
          <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white shadow-lg bg-orange-500">
              <i data-lucide="handshake" class="w-6 h-6"></i>
            </div>
          </div>
          <div>
            <h3 class="text-slate-500 text-sm font-bold mb-1 uppercase tracking-wider">{{ $isRTL ? 'شركاء النجاح' : 'SUCCESS PARTNERS' }}</h3>
            <div class="text-3xl font-black text-slate-900 tabular-nums font-tech">{{ $stats['partners_count'] }}</div>
          </div>
        </div>
    </div>

    <!-- Recent Data Grids -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
        <!-- Recent Projects -->
        <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-black text-slate-800">{{ $isRTL ? 'أحدث المشاريع' : 'Recent Projects' }}</h3>
                <a href="{{ route('admin.projects.index') }}" class="text-[#16A34A] text-sm font-bold hover:underline">{{ $isRTL ? 'عرض الكل' : 'View All' }}</a>
            </div>
            <div class="space-y-4 flex-1">
                @foreach($recentProjects as $project)
                <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100/50 hover:bg-slate-100 transition-colors">
                    <div class="w-14 h-14 rounded-xl overflow-hidden shadow-sm shrink-0">
                        <img src="{{ Str::startsWith($project->image, 'http') ? $project->image : asset('storage/' . $project->image) }}" alt="Project image" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="font-bold text-slate-800 text-sm truncate">{{ $isRTL ? $project->title_ar : $project->title_en }}</h4>
                        <div class="text-xs font-bold text-slate-400 mt-1 flex items-center gap-2">
                            <i data-lucide="tag" class="w-3 h-3"></i>
                            {{ $isRTL ? $project->category_ar : $project->category_en }}
                        </div>
                    </div>
                </div>
                @endforeach
                @if($recentProjects->isEmpty())
                <div class="text-center text-slate-400 font-bold py-4">{{ $isRTL ? 'لا توجد مشاريع' : 'No projects found' }}</div>
                @endif
            </div>
        </div>

        <!-- Recent News -->
        <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-black text-slate-800">{{ $isRTL ? 'آخر الأخبار' : 'Latest News' }}</h3>
                <a href="{{ route('admin.news.index') }}" class="text-[#2563EB] text-sm font-bold hover:underline">{{ $isRTL ? 'عرض الكل' : 'View All' }}</a>
            </div>
            <div class="space-y-4 flex-1">
                @foreach($recentNews as $news)
                <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100/50 hover:bg-slate-100 transition-colors">
                    <div class="w-14 h-14 rounded-xl overflow-hidden shadow-sm shrink-0 bg-[#2563EB]/10 text-[#2563EB] flex items-center justify-center">
                        @if($news->image)
                            <img src="{{ Str::startsWith($news->image, 'http') ? $news->image : asset('storage/' . $news->image) }}" alt="News image" class="w-full h-full object-cover">
                        @else
                            <i data-lucide="newspaper" class="w-6 h-6"></i>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="font-bold text-slate-800 text-sm truncate">{{ $isRTL ? $news->title_ar : $news->title_en }}</h4>
                        <div class="text-xs font-bold text-slate-400 mt-1 flex items-center gap-2">
                            <i data-lucide="calendar" class="w-3 h-3"></i>
                            {{ $news->created_at->format('M j, Y') }}
                        </div>
                    </div>
                </div>
                @endforeach
                @if($recentNews->isEmpty())
                <div class="text-center text-slate-400 font-bold py-4">{{ $isRTL ? 'لا توجد أخبار' : 'No news found' }}</div>
                @endif
            </div>
        </div>
        
        <!-- Recent Users (Full Width) -->
        <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 lg:col-span-2">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-black text-slate-800">{{ $isRTL ? 'المنضمون حديثاً' : 'Recently Joined Users' }}</h3>
                @role('super-admin')
                <a href="{{ route('admin.users.index') }}" class="text-[#DB2777] text-sm font-bold hover:underline">{{ $isRTL ? 'عرض الكل' : 'View All' }}</a>
                @endrole
            </div>
            <div class="overflow-x-auto pb-4">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-xs font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">
                            <th class="pb-4 pr-6 pl-4">{{ $isRTL ? 'المستخدم' : 'User' }}</th>
                            <th class="pb-4 px-6">{{ $isRTL ? 'البريد الإلكتروني' : 'Email' }}</th>
                            <th class="pb-4 px-6">{{ $isRTL ? 'الدور' : 'Role' }}</th>
                            <th class="pb-4 px-6">{{ $isRTL ? 'تاريخ الانضمام' : 'Joined' }}</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @foreach($recentUsers as $user)
                        <tr class="border-b border-slate-50 last:border-none hover:bg-slate-50/50 transition-colors">
                            <td class="py-4 pr-6 pl-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full font-black bg-slate-100 text-slate-400 flex items-center justify-center shrink-0 overflow-hidden">
                                        @if($user->profile_photo)
                                            <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Avatar" class="w-full h-full object-cover">
                                        @else
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        @endif
                                    </div>
                                    <span class="font-bold text-slate-800">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6 font-semibold text-slate-500">{{ $user->email }}</td>
                            <td class="py-4 px-6">
                                <span class="px-3 py-1 bg-purple-50 text-purple-600 rounded-full text-xs font-black">{{ $user->roles->first()->name ?? 'User' }}</span>
                            </td>
                            <td class="py-4 px-6 font-semibold text-slate-400">{{ $user->created_at->diffForHumans() }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Stats logic can go here if needed
        });
    </script>
    @endpush
</x-admin-layout>
