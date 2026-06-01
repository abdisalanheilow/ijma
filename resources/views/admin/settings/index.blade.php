<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'إعدادات الموقع' : 'Site Settings' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'إدارة محتوى الموقع العام والنصوص الثابتة' : 'Manage global site content and default configurations' }}</x-slot>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl font-bold flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        
        <!-- Branding & Logo -->
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
            <h3 class="text-xl font-black text-[#16A34A] mb-8 flex items-center gap-3">
                <i data-lucide="palette" class="w-6 h-6"></i>
                {{ $isRTL ? 'هوية الموقع' : 'Site Branding' }}
            </h3>
            <div class="grid lg:grid-cols-2 gap-8 mb-12">
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'اسم المؤسسة (عربي)' : 'Foundation Title (AR)' }}</label>
                    <input type="text" name="site_title_ar" value="{{ $settings->where('key', 'site_title_ar')->first()->value ?? '' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none focus:ring-4 focus:ring-[#16A34A]/5">
                </div>
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Foundation Title (EN)</label>
                    <input type="text" name="site_title_en" value="{{ $settings->where('key', 'site_title_en')->first()->value ?? '' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none focus:ring-4 focus:ring-[#2563EB]/5">
                </div>
            </div>

            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'شعار المؤسسة' : 'Foundation Logo' }}</label>
                    <div class="relative group">
                        <input type="file" name="site_logo" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="w-full h-40 border-2 border-dashed border-slate-200 rounded-[2rem] flex flex-col items-center justify-center text-slate-400 group-hover:border-[#16A34A] group-hover:text-[#16A34A] transition-all bg-slate-50/50">
                            <i data-lucide="upload-cloud" class="w-10 h-10 mb-2"></i>
                            <span class="font-bold text-sm">{{ $isRTL ? 'اضغط لتغيير الشعار' : 'Click to change logo' }}</span>
                            <span class="text-[10px] opacity-60 mt-1">PNG, JPG (Recommended: Transparent PNG)</span>
                        </div>
                    </div>
                </div>
                
                <div class="flex flex-col items-center justify-center p-8 bg-slate-50 rounded-[2rem] border border-slate-100">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 italic">{{ $isRTL ? 'المعاينة الحالية' : 'Current Preview' }}</span>
                    @php 
                        $currentLogo = $settings->where('key', 'site_logo')->first()->value ?? 'images/logo/Ijma-logo.png';
                        $logoPath = str_starts_with($currentLogo, 'branding/') ? asset('storage/' . $currentLogo) : asset($currentLogo);
                    @endphp
                    <div class="bg-white p-6 rounded-2xl shadow-sm">
                        <img src="{{ $logoPath }}" alt="Logo Preview" class="h-20 w-auto object-contain">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- About Foundation Section -->
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
            <h3 class="text-xl font-black text-[#16A34A] mb-8 flex items-center gap-3">
                <i data-lucide="info" class="w-6 h-6"></i>
                {{ $isRTL ? 'عن المؤسسة' : 'About Foundation' }}
            </h3>
            <div class="grid lg:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'العنوان (عربي)' : 'Title (AR)' }}</label>
                    <input type="text" name="about_title_ar" value="{{ $settings->where('key', 'about_title_ar')->first()->value ?? '' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none focus:ring-4 focus:ring-[#16A34A]/5">
                </div>
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Title (EN)</label>
                    <input type="text" name="about_title_en" value="{{ $settings->where('key', 'about_title_en')->first()->value ?? '' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none focus:ring-4 focus:ring-[#2563EB]/5">
                </div>
                <div class="space-y-4 lg:col-span-2">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'الوصف (عربي)' : 'Description (AR)' }}</label>
                    <textarea name="about_desc_ar" rows="4" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none focus:ring-4 focus:ring-[#16A34A]/5">{{ $settings->where('key', 'about_desc_ar')->first()->value ?? '' }}</textarea>
                </div>
                <div class="space-y-4 lg:col-span-2">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Description (EN)</label>
                    <textarea name="about_desc_en" rows="4" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none focus:ring-4 focus:ring-[#2563EB]/5">{{ $settings->where('key', 'about_desc_en')->first()->value ?? '' }}</textarea>
                </div>

                <!-- About Us Image -->
                <div class="space-y-4 lg:col-span-2 mt-4 pt-8 border-t border-slate-50">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'صورة قسم "من نحن"' : 'About Us Image' }}</label>
                    <div class="flex flex-col md:flex-row gap-8 items-center">
                        <div class="relative group w-full max-w-sm">
                            <input type="file" name="about_image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <div class="w-full h-32 border-2 border-dashed border-slate-200 rounded-3xl flex flex-col items-center justify-center text-slate-400 group-hover:border-[#16A34A] group-hover:text-[#16A34A] transition-all bg-slate-50/50">
                                <i data-lucide="image" class="w-8 h-8 mb-2"></i>
                                <span class="font-bold text-sm">{{ $isRTL ? 'تغيير الصورة' : 'Change Image' }}</span>
                            </div>
                        </div>
                        
                        @php 
                            $currentAboutImage = $settings->where('key', 'about_image')->first()->value ?? '';
                            $aboutImagePath = $currentAboutImage ? asset('storage/' . $currentAboutImage) : asset('images/about_us_children.png');
                        @endphp
                        <div class="h-32 rounded-2xl overflow-hidden shadow-md aspect-[4/3] flex-shrink-0 bg-slate-100">
                            <img src="{{ $aboutImagePath }}" alt="About Us Preview" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-12 border-t border-slate-50">
                <h4 class="text-lg font-black text-slate-700 mb-8 flex items-center gap-3">
                    <i data-lucide="quote" class="w-5 h-5 text-green-400"></i>
                    {{ $isRTL ? 'الاقتباس العائم' : 'Floating Quote Box' }}
                </h4>
                <div class="grid lg:grid-cols-2 gap-8">
                    <div class="space-y-4">
                        <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'نص الاقتباس (عربي)' : 'Quote Text (AR)' }}</label>
                        <textarea name="about_quote_ar" rows="2" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">{{ $settings->where('key', 'about_quote_ar')->first()->value ?? '' }}</textarea>
                    </div>
                    <div class="space-y-4">
                        <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Quote Text (EN)</label>
                        <textarea name="about_quote_en" rows="2" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">{{ $settings->where('key', 'about_quote_en')->first()->value ?? '' }}</textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4 lg:col-span-2">
                        <div class="space-y-4">
                            <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'اسم القائل (عربي)' : 'Author Name (AR)' }}</label>
                            <input type="text" name="about_quote_author_ar" value="{{ $settings->where('key', 'about_quote_author_ar')->first()->value ?? '' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                        </div>
                        <div class="space-y-4">
                            <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Author Name (EN)</label>
                            <input type="text" name="about_quote_author_en" value="{{ $settings->where('key', 'about_quote_author_en')->first()->value ?? '' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                        </div>
                        <div class="space-y-4">
                            <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'المنصب (عربي)' : 'Author Role (AR)' }}</label>
                            <input type="text" name="about_quote_role_ar" value="{{ $settings->where('key', 'about_quote_role_ar')->first()->value ?? '' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                        </div>
                        <div class="space-y-4">
                            <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Author Role (EN)</label>
                            <input type="text" name="about_quote_role_en" value="{{ $settings->where('key', 'about_quote_role_en')->first()->value ?? '' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Impact Stats Section -->
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
            <h3 class="text-xl font-black text-emerald-600 mb-8 flex items-center gap-3">
                <i data-lucide="bar-chart-3" class="w-6 h-6"></i>
                {{ $isRTL ? 'إحصائيات الأثر' : 'Impact Stats' }}
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'الأقاليم / المناطق' : 'Regions' }}</label>
                    <input type="text" name="stat_regions" value="{{ $settings->where('key', 'stat_regions')->first()->value ?? '+15' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none focus:ring-4 focus:ring-emerald-500/5">
                </div>
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'المستفيدين' : 'Beneficiaries' }}</label>
                    <input type="text" name="stat_beneficiaries" value="{{ $settings->where('key', 'stat_beneficiaries')->first()->value ?? '+250K' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none focus:ring-4 focus:ring-emerald-500/5">
                </div>
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'المتطوعين' : 'Volunteers' }}</label>
                    <input type="text" name="stat_volunteers" value="{{ $settings->where('key', 'stat_volunteers')->first()->value ?? '+1.2K' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none focus:ring-4 focus:ring-emerald-500/5">
                </div>
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'المشاريع' : 'Projects' }}</label>
                    <input type="text" name="stat_projects" value="{{ $settings->where('key', 'stat_projects')->first()->value ?? '+500' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none focus:ring-4 focus:ring-emerald-500/5">
                </div>
            </div>
        </div>

        <!-- Geographic Reach Stats -->
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
            <h3 class="text-xl font-black text-blue-500 mb-8 flex items-center gap-3">
                <i data-lucide="map" class="w-6 h-6"></i>
                {{ $isRTL ? 'إحصائيات الانتشار' : 'Reach Statistics' }}
            </h3>
            <div class="grid lg:grid-cols-2 gap-8 border-b border-slate-50 pb-8 mb-8">
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'العدد/العنوان (عربي)' : 'Count/Title (AR)' }}</label>
                    <input type="text" name="reach_stats_count_ar" value="{{ $settings->where('key', 'reach_stats_count_ar')->first()->value ?? '' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                </div>
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Count/Title (EN)</label>
                    <input type="text" name="reach_stats_count_en" value="{{ $settings->where('key', 'reach_stats_count_en')->first()->value ?? '' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                </div>
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'العنوان الفرعي (عربي)' : 'Subtitle (AR)' }}</label>
                    <input type="text" name="reach_stats_subtitle_ar" value="{{ $settings->where('key', 'reach_stats_subtitle_ar')->first()->value ?? '' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                </div>
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Subtitle (EN)</label>
                    <input type="text" name="reach_stats_subtitle_en" value="{{ $settings->where('key', 'reach_stats_subtitle_en')->first()->value ?? '' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                </div>
            </div>
            <div class="grid lg:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'الوصف (عربي)' : 'Description (AR)' }}</label>
                    <textarea name="reach_stats_desc_ar" rows="2" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">{{ $settings->where('key', 'reach_stats_desc_ar')->first()->value ?? '' }}</textarea>
                </div>
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Description (EN)</label>
                    <textarea name="reach_stats_desc_en" rows="2" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">{{ $settings->where('key', 'reach_stats_desc_en')->first()->value ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <!-- Vision & Mission -->
        <div class="grid lg:grid-cols-2 gap-8">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
                <h3 class="text-xl font-black text-[#DB2777] mb-8 flex items-center gap-3">
                    <i data-lucide="eye" class="w-6 h-6"></i>
                    {{ $isRTL ? 'الرؤية' : 'Vision' }}
                </h3>
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-2">{{ $isRTL ? 'الرؤية (عربي)' : 'Vision (AR)' }}</label>
                        <textarea name="vision_ar" rows="3" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none focus:ring-4 focus:ring-[#DB2777]/5">{{ $settings->where('key', 'vision_ar')->first()->value ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-2">Vision (EN)</label>
                        <textarea name="vision_en" rows="3" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none focus:ring-4 focus:ring-[#DB2777]/5">{{ $settings->where('key', 'vision_en')->first()->value ?? '' }}</textarea>
                    </div>
                </div>
            </div>
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
                <h3 class="text-xl font-black text-[#2563EB] mb-8 flex items-center gap-3">
                    <i data-lucide="target" class="w-6 h-6"></i>
                    {{ $isRTL ? 'الرسالة' : 'Mission' }}
                </h3>
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-2">{{ $isRTL ? 'الرسالة (عربي)' : 'Mission (AR)' }}</label>
                        <textarea name="mission_ar" rows="3" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none focus:ring-4 focus:ring-[#2563EB]/5">{{ $settings->where('key', 'mission_ar')->first()->value ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-2">Mission (EN)</label>
                        <textarea name="mission_en" rows="3" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none focus:ring-4 focus:ring-[#2563EB]/5">{{ $settings->where('key', 'mission_en')->first()->value ?? '' }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact & Social -->
        <div class="grid lg:grid-cols-2 gap-8">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
                <h3 class="text-xl font-black text-[#2563EB] mb-8 flex items-center gap-3">
                    <i data-lucide="phone" class="w-6 h-6"></i>
                    {{ $isRTL ? 'معلومات الاتصال' : 'Contact Info' }}
                </h3>
                <div class="grid gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Email</label>
                        <input type="email" name="contact_email" value="{{ $settings->where('key', 'contact_email')->first()->value ?? 'info@ijmaa.org' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Phone</label>
                        <input type="text" name="contact_phone" value="{{ $settings->where('key', 'contact_phone')->first()->value ?? '+252 61 000 000' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                    </div>
                </div>
            </div>
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
                <h3 class="text-xl font-black text-blue-400 mb-8 flex items-center gap-3">
                    <i data-lucide="share-2" class="w-6 h-6"></i>
                    {{ $isRTL ? 'روابط التواصل' : 'Social Links' }}
                </h3>
                <div class="grid gap-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Facebook Profile URL</label>
                            <input type="text" name="facebook_url" value="{{ $settings->where('key', 'facebook_url')->first()->value ?? '#' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">X (Twitter) URL</label>
                            <input type="text" name="twitter_url" value="{{ $settings->where('key', 'twitter_url')->first()->value ?? '#' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                        </div>
                    </div>
                    <div class="grid md:grid-cols-3 gap-6">
                        <div class="space-y-2">
                            <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Instagram URL</label>
                            <input type="text" name="instagram_url" value="{{ $settings->where('key', 'instagram_url')->first()->value ?? '#' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">YouTube URL</label>
                            <input type="text" name="youtube_url" value="{{ $settings->where('key', 'youtube_url')->first()->value ?? '#' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">LinkedIn URL</label>
                            <input type="text" name="linkedin_url" value="{{ $settings->where('key', 'linkedin_url')->first()->value ?? '#' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Settings -->
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
            <h3 class="text-xl font-black text-slate-700 mb-8 flex items-center gap-3">
                <i data-lucide="layout" class="w-6 h-6"></i>
                {{ $isRTL ? 'إعدادات أسفل الصفحة' : 'Footer Configuration' }}
            </h3>
            <div class="grid lg:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'وصف أسفل الصفحة (عربي)' : 'Footer Description (AR)' }}</label>
                    <textarea name="footer_desc_ar" rows="3" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">{{ $settings->where('key', 'footer_desc_ar')->first()->value ?? '' }}</textarea>
                </div>
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Footer Description (EN)</label>
                    <textarea name="footer_desc_en" rows="3" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">{{ $settings->where('key', 'footer_desc_en')->first()->value ?? '' }}</textarea>
                </div>
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'عنوان المكتب (عربي)' : 'Office Location (AR)' }}</label>
                    <input type="text" name="location_ar" value="{{ $settings->where('key', 'location_ar')->first()->value ?? '' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                </div>
                <div class="space-y-4">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Office Location (EN)</label>
                    <input type="text" name="location_en" value="{{ $settings->where('key', 'location_en')->first()->value ?? '' }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl font-bold outline-none">
                </div>
            </div>
        </div>

        <div class="sticky bottom-8 bg-white/80 backdrop-blur-xl p-6 rounded-[2rem] border border-slate-100 shadow-xl flex justify-center">
            <button type="submit" class="px-20 py-5 bg-[#16A34A] text-white rounded-2xl font-black shadow-xl shadow-green-500/20 hover:scale-105 active:scale-95 transition-all text-xl">
                {{ $isRTL ? 'حفظ كافة الإعدادات' : 'Save All Settings' }}
            </button>
        </div>
    </form>
</x-admin-layout>
