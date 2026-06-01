<!DOCTYPE html>
@php
    $isRTL = app()->getLocale() === 'ar';
@endphp
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $isRTL ? 'rtl' : 'ltr' }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $siteTitle }} | {{ $isRTL ? 'لوحة التحكم' : 'Admin Dashboard' }}</title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ $siteLogoUrl }}">
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Scripts -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  <style>
    /* Custom Styles */
    :root {
      --ijmaa-green: #16A34A;
      --ijmaa-blue: #2563EB;
      --ijmaa-magenta: #DB2777;
    }
    
    body {
      font-family: 'Cairo', sans-serif;
      margin: 0;
      padding: 0;
    }
    
    .font-english {
      font-family: 'Rajdhani', sans-serif;
    }
    
    .tabular-nums {
      font-variant-numeric: tabular-nums;
    }
    
    /* Glass-morphism effect */
    .glass-effect {
      background: rgba(255, 255, 255, 0.7);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
    }
    
    /* Islamic pattern background */
    .islamic-pattern {
      background-image: url('https://www.transparenttextures.com/patterns/islamic-art.png');
      opacity: 0.03;
    }
    
    /* Hover transitions */
    .stat-card {
      transition: all 0.3s ease;
    }
    
    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    /* Smooth transitions */
    * {
      transition-property: color, background-color, border-color, text-decoration-color, fill, stroke;
      transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
      transition-duration: 150ms;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }
    
    ::-webkit-scrollbar-track {
      background: #f1f5f9;
    }
    
    ::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }
    /* Sidebar Dark Theme Overrides */
    .admin-sidebar {
      background-color: #0F172A !important;
      border-color: rgba(255,255,255,0.05) !important;
    }
    .admin-sidebar nav a {
      color: #94a3b8 !important; /* default text */
    }
    .admin-sidebar nav a:hover {
      background-color: rgba(255,255,255,0.05) !important;
      color: #ffffff !important;
    }
    /* Target the active link */
    .admin-sidebar nav a.bg-\[\#16A34A\]\\\/10 {
      background-color: rgba(22, 163, 74, 0.2) !important;
      color: #4ade80 !important; /* Bright green */
      border-color: #4ade80 !important;
    }
    .admin-sidebar .help-card-bg {
      background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0.02)) !important;
      border: 1px solid rgba(255,255,255,0.05);
    }
    .admin-sidebar .help-card-button {
      background-color: #16A34A !important;
      color: white !important;
      border: none !important;
    }
    .admin-sidebar .logout-btn {
      color: #f87171 !important;
      border: 1px solid transparent !important;
    }
    .admin-sidebar .logout-btn:hover {
      background-color: rgba(239, 68, 68, 0.1) !important;
      color: #fca5a5 !important;
      border-color: rgba(239, 68, 68, 0.2) !important;
    }
    /* Sidebar Scrollbar */
    .admin-sidebar .overflow-y-auto::-webkit-scrollbar {
      width: 4px;
    }
    .admin-sidebar .overflow-y-auto::-webkit-scrollbar-track {
      background: transparent;
    }
    .admin-sidebar .overflow-y-auto::-webkit-scrollbar-thumb {
      background: rgba(255,255,255,0.1);
      border-radius: 4px;
    }
    .admin-sidebar .overflow-y-auto::-webkit-scrollbar-thumb:hover {
      background: rgba(255,255,255,0.2);
    }
  </style>
</head>
<body class="bg-[#f7f8fa] overflow-x-hidden antialiased">
  <!-- Islamic Pattern Background -->
  <div class="islamic-pattern fixed inset-0 pointer-events-none z-0"></div>
  
  <!-- Main Container -->
  <div class="min-h-screen flex relative" id="app">
    <!-- Sidebar -->
    <aside class="w-72 admin-sidebar {{ $isRTL ? 'border-l' : 'border-r' }} border-slate-100 h-screen sticky top-0 z-20 flex flex-col shrink-0 overflow-hidden">
      <div class="flex-1 overflow-y-auto p-8 pt-8 pb-4">
        <!-- Logo -->
        <a href="{{ route('dashboard') }}" class="flex items-center justify-center mb-10 bg-white/95 px-6 py-4 rounded-2xl shadow-xl shadow-black/10 border border-white/10 hover:scale-105 transition-transform duration-300">
          <img src="{{ $siteLogoUrl }}" alt="{{ $siteTitle }}" class="h-10 w-auto object-contain drop-shadow-sm">
        </a>
        
        <!-- Navigation -->
        <nav class="space-y-2">
          <a href="{{ route('admin.dashboard') }}" class="w-full flex items-center gap-4 px-4 py-3.5 rounded-xl font-bold {{ request()->routeIs('admin.dashboard') ? 'bg-[#16A34A]/10 text-[#16A34A] ' . ($isRTL ? 'border-r-4' : 'border-l-4') . ' border-[#16A34A]' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
            <i class="fa-solid fa-table-columns w-5 h-5"></i>
            <span>{{ $isRTL ? 'الرئيسية' : 'Dashboard' }}</span>
          </a>
          <a href="{{ route('admin.projects.index') }}" class="w-full flex items-center gap-4 px-4 py-3 rounded-xl font-bold {{ request()->routeIs('admin.projects.*') ? 'bg-[#16A34A]/10 text-[#16A34A] ' . ($isRTL ? 'border-r-4' : 'border-l-4') . ' border-[#16A34A]' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
            <i class="fa-solid fa-briefcase w-5 h-5"></i>
            <span>{{ $isRTL ? 'المشاريع' : 'Projects' }}</span>
          </a>
          <a href="{{ route('admin.news.index') }}" class="w-full flex items-center gap-4 px-4 py-3 rounded-xl font-bold {{ request()->routeIs('admin.news.*') ? 'bg-[#16A34A]/10 text-[#16A34A] ' . ($isRTL ? 'border-r-4' : 'border-l-4') . ' border-[#16A34A]' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
            <i class="fa-solid fa-newspaper w-5 h-5"></i>
            <span>{{ $isRTL ? 'الأخبار' : 'News' }}</span>
          </a>
          <a href="{{ route('admin.sliders.index') }}" class="w-full flex items-center gap-4 px-4 py-3 rounded-xl font-bold {{ request()->routeIs('admin.sliders.*') ? 'bg-[#16A34A]/10 text-[#16A34A] ' . ($isRTL ? 'border-r-4' : 'border-l-4') . ' border-[#16A34A]' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
            <i class="fa-solid fa-desktop w-5 h-5"></i>
            <span>{{ $isRTL ? 'السلايدر' : 'Slider' }}</span>
          </a>
          <a href="{{ route('admin.reports.index') }}" class="w-full flex items-center gap-4 px-4 py-3 rounded-xl font-bold {{ request()->routeIs('admin.reports.*') ? 'bg-[#16A34A]/10 text-[#16A34A] ' . ($isRTL ? 'border-r-4' : 'border-l-4') . ' border-[#16A34A]' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
            <i class="fa-solid fa-file-lines w-5 h-5"></i>
            <span>{{ $isRTL ? 'التقارير' : 'Reports' }}</span>
          </a>
          <a href="{{ route('admin.partners.index') }}" class="w-full flex items-center gap-4 px-4 py-3 rounded-xl font-bold {{ request()->routeIs('admin.partners.*') ? 'bg-[#16A34A]/10 text-[#16A34A] ' . ($isRTL ? 'border-r-4' : 'border-l-4') . ' border-[#16A34A]' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
            <i class="fa-solid fa-handshake w-5 h-5"></i>
            <span>{{ $isRTL ? 'الشركاء' : 'Partners' }}</span>
          </a>
          <a href="{{ route('admin.reaches.index') }}" class="w-full flex items-center gap-4 px-4 py-3 rounded-xl font-bold {{ request()->routeIs('admin.reaches.*') ? 'bg-[#16A34A]/10 text-[#16A34A] ' . ($isRTL ? 'border-r-4' : 'border-l-4') . ' border-[#16A34A]' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
            <i class="fa-solid fa-map-pin w-5 h-5"></i>
            <span>{{ $isRTL ? 'النطاق الجغرافي' : 'Geo Reach' }}</span>
          </a>
          <a href="{{ route('admin.team-members.index') }}" class="w-full flex items-center gap-4 px-4 py-3 rounded-xl font-bold {{ request()->routeIs('admin.team-members.*') ? 'bg-[#16A34A]/10 text-[#16A34A] ' . ($isRTL ? 'border-r-4' : 'border-l-4') . ' border-[#16A34A]' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
            <i class="fa-solid fa-users w-5 h-5"></i>
            <span>{{ $isRTL ? 'فريق العمل' : 'Team' }}</span>
          </a>
          <a href="{{ route('admin.gallery.index') }}" class="w-full flex items-center gap-4 px-4 py-3 rounded-xl font-bold {{ request()->routeIs('admin.gallery.*') ? 'bg-[#16A34A]/10 text-[#16A34A] ' . ($isRTL ? 'border-r-4' : 'border-l-4') . ' border-[#16A34A]' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
            <i class="fa-solid fa-image w-5 h-5"></i>
            <span>{{ $isRTL ? 'المعرض' : 'Gallery' }}</span>
          </a>
          @role('super-admin')
          <a href="{{ route('admin.users.index') }}" class="w-full flex items-center gap-4 px-4 py-3 rounded-xl font-bold {{ request()->routeIs('admin.users.*') ? 'bg-[#16A34A]/10 text-[#16A34A] ' . ($isRTL ? 'border-r-4' : 'border-l-4') . ' border-[#16A34A]' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
            <i data-lucide="users" class="w-5 h-5"></i>
            <span>{{ $isRTL ? 'المستخدمين' : 'Users' }}</span>
          </a>
          <a href="{{ route('admin.roles.index') }}" class="w-full flex items-center gap-4 px-4 py-3 rounded-xl font-bold {{ request()->routeIs('admin.roles.*') ? 'bg-[#16A34A]/10 text-[#16A34A] ' . ($isRTL ? 'border-r-4' : 'border-l-4') . ' border-[#16A34A]' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
            <i class="fa-solid fa-shield-halved w-5 h-5"></i>
            <span>{{ $isRTL ? 'الأدوار' : 'Roles' }}</span>
          </a>
          <a href="{{ route('admin.settings.index') }}" class="w-full flex items-center gap-4 px-4 py-3 rounded-xl font-bold {{ request()->routeIs('admin.settings.*') ? 'bg-[#16A34A]/10 text-[#16A34A] ' . ($isRTL ? 'border-r-4' : 'border-l-4') . ' border-[#16A34A]' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
            <i class="fa-solid fa-gear w-5 h-5"></i>
            <span>{{ $isRTL ? 'الإعدادات' : 'Settings' }}</span>
          </a>
          @endrole
        </nav>
      </div>

      <div class="mt-auto p-8 border-t border-white/5">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn w-full flex items-center gap-4 px-4 py-3 rounded-xl font-bold transition-all outline-none">
                <i class="fa-solid fa-right-from-bracket w-5 h-5"></i>
                <span>{{ $isRTL ? 'تسجيل الخروج' : 'Logout' }}</span>
            </button>
        </form>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 relative z-10 overflow-x-hidden min-w-0">
        <!-- TOP UTILITY BAR -->
        <div class="flex items-center justify-end mb-8 gap-4">
            <!-- Search -->
            <div class="relative hidden lg:block">
                <input 
                    type="text" 
                    placeholder="{{ $isRTL ? 'بحث سريع...' : 'Quick search...' }}" 
                    class="w-[320px] h-14 bg-white border border-slate-50 rounded-full px-14 focus:border-[#16A34A]/30 focus:ring-8 focus:ring-[#16A34A]/5 outline-none font-bold text-sm transition-all shadow-[0_10px_30px_-15px_rgba(0,0,0,0.05)] placeholder:text-slate-300" 
                />
                <i class="fa-solid fa-magnifying-glass w-5 h-5 absolute {{ $isRTL ? 'right-5' : 'left-5' }} top-1/2 -translate-y-1/2 text-slate-300"></i>
            </div>
            
            <div class="flex items-center gap-3">
                <button class="w-14 h-14 rounded-[1.5rem] bg-white border border-slate-50 flex items-center justify-center text-slate-400 hover:text-[#16A34A] hover:bg-slate-50 shadow-[0_10px_30px_-15px_rgba(0,0,0,0.05)] transition-all relative group">
                    <i class="fa-solid fa-bell w-6 h-6"></i>
                    <span class="absolute top-4 right-4 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white shadow-sm ring-2 ring-white"></span>
                </button>
                <a href="{{ route('lang.switch', $isRTL ? 'en' : 'ar') }}" 
                   class="h-14 px-6 rounded-[1.5rem] bg-white border border-slate-50 flex items-center gap-3 font-bold text-slate-700 shadow-[0_10px_30px_-15px_rgba(0,0,0,0.05)] hover:bg-slate-50 transition-all group">
                    <i class="fa-solid fa-globe w-5 h-5 text-[#16A34A] group-hover:rotate-12 transition-transform"></i>
                    <span class="text-sm uppercase tracking-wide">{{ $isRTL ? 'English' : 'العربية' }}</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="w-14 h-14 rounded-full border-[3px] border-white shadow-xl shadow-slate-200/60 overflow-hidden cursor-pointer bg-slate-100 ring-2 ring-slate-100/50 hover:scale-105 transition-all flex items-center justify-center">
                    @if(auth()->user()->profile_photo)
                        <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" alt="Avatar" class="w-full h-full object-cover" />
                    @else
                        <span class="font-black text-slate-400">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    @endif
                </a>
            </div>
        </div>

        <!-- PAGE HEADER -->
        <header class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-6">
            <div>
              <h2 class="text-[32px] font-black text-[#0F172A] leading-tight">
                {{ $title ?? ($isRTL ? 'لوحة التحكم' : 'Dashboard') }}
              </h2>
              @if(isset($subtitle))
              <p class="text-slate-500 font-medium mt-1">
                {{ $subtitle }}
              </p>
              @endif
            </div>
            
            @isset($actions)
                <div class="flex items-center gap-3">
                    {{ $actions }}
                </div>
            @endisset
        </header>

        {{ $slot }}
    </main>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Automatic icon transformation from Lucide to Font Awesome
        const lucideToFA = {
            'layout-dashboard': 'fa-solid fa-table-columns',
            'briefcase': 'fa-solid fa-briefcase',
            'newspaper': 'fa-solid fa-newspaper',
            'monitor': 'fa-solid fa-desktop',
            'file-text': 'fa-solid fa-file-lines',
            'handshake': 'fa-solid fa-handshake',
            'map-pin': 'fa-solid fa-map-pin',
            'users': 'fa-solid fa-users',
            'image': 'fa-solid fa-image',
            'shield-check': 'fa-solid fa-shield-halved',
            'settings': 'fa-solid fa-gear',
            'log-out': 'fa-solid fa-right-from-bracket',
            'search': 'fa-solid fa-magnifying-glass',
            'bell': 'fa-solid fa-bell',
            'globe': 'fa-solid fa-globe',
            'plus': 'fa-solid fa-plus',
            'check-circle': 'fa-solid fa-check-circle',
            'upload-cloud': 'fa-solid fa-upload',
            'info': 'fa-solid fa-info-circle',
            'quote': 'fa-solid fa-quote-right',
            'bar-chart-3': 'fa-solid fa-chart-line',
            'map': 'fa-solid fa-map',
            'eye': 'fa-solid fa-eye',
            'target': 'fa-solid fa-bullseye',
            'phone': 'fa-solid fa-phone',
            'share-2': 'fa-solid fa-share-nodes',
            'layout': 'fa-solid fa-window-restore',
            'mail': 'fa-solid fa-envelope',
            'heart': 'fa-solid fa-heart',
            'trash-2': 'fa-solid fa-trash-can',
            'edit-3': 'fa-solid fa-pen-to-square',
            'palette': 'fa-solid fa-palette'
        };

        document.querySelectorAll('i[data-lucide]').forEach(icon => {
            const name = icon.getAttribute('data-lucide');
            if (lucideToFA[name]) {
                const faClass = lucideToFA[name];
                icon.className = icon.className + ' ' + faClass;
                // Add fixed-width for better alignment if not already present
                if (!icon.className.includes('fa-fw')) {
                    icon.className += ' fa-fw';
                }
            } else {
                icon.className = icon.className + ' fa-solid fa-question';
            }
        });

        // Global SweetAlert Delete Confirmation
        document.addEventListener('submit', (e) => {
            if (e.target.closest('.delete-form')) {
                e.preventDefault();
                const form = e.target.closest('.delete-form');
                
                Swal.fire({
                    title: '{{ $isRTL ? "هل أنت متأكد؟" : "Are you sure?" }}',
                    text: '{{ $isRTL ? "لا يمكنك التراجع عن هذا الإجراء!" : "You won\'t be able to revert this!" }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#16A34A',
                    cancelButtonColor: '#f1f5f9',
                    confirmButtonText: '{{ $isRTL ? "نعم، احذف!" : "Yes, delete it!" }}',
                    cancelButtonText: '{{ $isRTL ? "إلغاء" : "Cancel" }}',
                    customClass: {
                        confirmButton: 'rounded-xl font-bold px-6 py-3',
                        cancelButton: 'rounded-xl font-bold px-6 py-3 text-slate-500'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            }
        });
    });
  </script>
  @stack('scripts')
</body>
</html>
