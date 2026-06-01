@extends('layouts.frontend')

@section('content')
<div id="welcome-page"></div>

@push('scripts')
<script>
    window.addEventListener('error', function(e) {
        document.body.innerHTML += '<div style="padding: 50px; background: white; color: red; font-family: monospace; z-index: 999999; position: relative;"><h2>JavaScript Error:</h2><p>' + e.message + '</p><pre>' + (e.error ? e.error.stack : '') + '</pre></div>';
    });
    const oldError = console.error;
    console.error = function(...args) {
        document.body.innerHTML += '<div style="padding: 50px; background: white; color: darkred; font-family: monospace; z-index: 999999; position: relative;"><h2>Console Error:</h2><pre>' + Array.from(args).join(' ') + '</pre></div>';
        oldError.apply(console, args);
    };
</script>
@include('components.react-scripts')
<script type="text/babel">
    // Pull shared components from window (defined in react-scripts.blade.php)
    const { useState, useEffect, useRef } = React;
    const useLanguage = window.useLanguage;
    const LucideIcon = window.LucideIcon;
    const SocialIcon = window.SocialIcon;
    const Header = window.Header;
    const Footer = window.Footer;

    const WelcomePage = () => {
        const [language, toggleLanguage] = useLanguage();
        const [currentSlide, setCurrentSlide] = useState(0);
        const isRTL = language === 'ar';

        const [heroSlides] = useState(@json($sliders));
        const [projects] = useState(@json($projects));
        const [newsItems] = useState(@json($newsList));
        const [reportsList] = useState(@json($reports));
        const [regions] = useState(@json($reaches));
        const [partnerLogos] = useState(@json($partners));
        const [settings] = useState(@json($settings));
        const [navProjects] = useState(@json($navProjects));

        useEffect(() => {
            const timer = setInterval(() => {
                setCurrentSlide((prev) => (prev + 1) % heroSlides.length);
            }, 6000);
            return () => clearInterval(timer);
        }, [heroSlides.length]);

        return (
            <div className={`min-h-screen relative font-sans ${isRTL ? 'font-cairo' : 'font-rajdhani'}`} dir={isRTL ? 'rtl' : 'ltr'}>
                <div className="fixed inset-0 islamic-pattern opacity-[0.03] pointer-events-none z-0"></div>
                
                <Header isRTL={isRTL} toggleLanguage={toggleLanguage} settings={settings} navProjects={navProjects} />

                {/* Hero Slider */}
                <section className="relative h-screen min-h-[600px] flex items-center justify-center text-center bg-[#0F172A] text-white overflow-hidden">
                    {heroSlides.map((slide, idx) => (
                        <div 
                            key={idx}
                            className={`absolute inset-0 transition-opacity duration-1000 ease-in-out ${idx === currentSlide ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none'}`}
                        >
                            <div className="absolute inset-0 opacity-40">
                                <img src={`/storage/${slide.image}`} className="w-full h-full object-cover" alt="NGO impact" />
                            </div>
                            <div className="absolute inset-0 flex items-center justify-center bg-gradient-to-t from-[#0F172A]/90 via-[#0F172A]/20 to-[#0F172A]/40 pt-28 md:pt-36">
                                <div className="relative z-20 px-6 max-w-4xl transform transition-transform duration-1000" style={ { transform: idx === currentSlide ? 'translateY(0)' : 'translateY(20px)' } }>
                                    <h1 className={`text-5xl md:text-7xl font-black mb-8 leading-tight drop-shadow-xl ${!isRTL && 'tracking-tighter'}`}>
                                        {isRTL ? slide.title_ar : slide.title_en}
                                    </h1>
                                    <p className={`text-xl md:text-2xl text-white/90 mb-12 drop-shadow-md ${isRTL ? 'font-medium' : 'font-medium tracking-tight'}`}>
                                        {isRTL ? slide.desc_ar : slide.desc_en}
                                    </p>
                                    <div className="flex justify-center gap-6">
                                        <button className="bg-[#16A34A] text-white px-10 py-4 rounded-2xl font-black text-xl shadow-xl hover:scale-105 transition-transform flex items-center justify-center gap-3">
                                            <LucideIcon name="heart" size={24} />
                                            {isRTL ? 'سجل تبرعك' : 'Donate Now'}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    ))}

                    {/* Slider Controls */}
                    <div className="absolute bottom-12 z-20 flex gap-3">
                        {heroSlides.map((_, idx) => (
                            <button
                                key={idx}
                                onClick={() => setCurrentSlide(idx)}
                                className={`h-3 rounded-full transition-all duration-300 ${idx === currentSlide ? 'bg-[#16A34A] w-12' : 'bg-white/50 w-3 hover:bg-white'}`}
                            />
                        ))}
                    </div>
                </section>

                {/* Latest News Animated Ticker */}
                <div className="bg-[#16A34A] text-white py-3 overflow-hidden relative flex items-center shadow-md border-b-[3px] border-[#0c8238]" dir="ltr">
                    <div className="absolute left-0 z-10 bg-gradient-to-r from-[#16A34A] to-transparent w-12 h-full pointer-events-none"></div>
                    <div className="absolute right-0 z-10 bg-gradient-to-l from-[#16A34A] to-transparent w-12 h-full pointer-events-none"></div>
                    <div className={`whitespace-nowrap flex gap-12 text-[15px] md:text-[16px] font-bold tracking-wide w-full ${isRTL ? 'animate-ticker-rtl' : 'animate-ticker-ltr'}`}>
                        {newsItems.length > 0 ? (
                            newsItems.map((news, idx) => (
                                <span key={idx}>
                                    {isRTL ? `🔴 عاجل: ${news.title_ar}` : `🔴 BREAKING: ${news.title_en}`}
                                </span>
                            ))
                        ) : (
                            <>
                                <span>{isRTL ? '🔴 عاجل: مؤسسة الإجماع تطلق حملتها الشتوية لإغاثة النازحين في القرن الأفريقي.' : '🔴 BREAKING: Ijmaa Foundation launches its winter relief campaign for displaced people.'}</span>
                                <span>{isRTL ? '✨ إنجاز: افتتاح ٥ آبار مياه ارتوازية جديدة لتوفير مياه الشرب النظيفة في المناطق النائية.' : '✨ MILESTONE: 5 new artesian water wells opened to provide clean drinking water in remote areas.'}</span>
                            </>
                        )}
                    </div>
                </div>

                {/* About Us & Stats Section */}
                <section id="about" className="py-14 bg-[#FAFAFA] relative overflow-hidden z-10">
                    <div className="container mx-auto px-6">
                        <div className="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
                            
                            {/* Text & Stats Side */}
                            <div className={`lg:w-1/2 flex flex-col order-1 ${isRTL ? 'items-start' : 'items-start'}`}>
                                <div className={`flex flex-col ${isRTL ? 'items-start' : 'items-start'} w-full mb-6`}>
                                    <div className="inline-flex px-3 py-1 rounded-full bg-green-50 border border-green-200/70 text-[#16A34A] text-[13px] font-semibold mb-3">
                                        {isRTL ? 'من نحن' : 'About Us'}
                                    </div>
                                    <h2 className={`text-2xl md:text-[36px] font-black text-[#0F172A] leading-tight tracking-tight mb-4 ${isRTL ? 'text-right' : 'text-left font-rajdhani'}`}>
                                        {isRTL ? (settings['about_title_ar'] || 'بصمة خيرية عالمية') : (settings['about_title_en'] || 'Global Charitable Footprint')}
                                    </h2>
                                    <p className={`text-slate-500 text-lg md:text-xl leading-relaxed max-w-lg ${isRTL ? 'text-right' : 'text-left font-medium tracking-tight'}`}>
                                        {isRTL 
                                            ? (settings['about_desc_ar'] || 'مؤسسة الإجماع للأعمال الإنسانية هي منظمة إقليمية غير حكومية تأسست في عام ٢٠١٤...') 
                                            : (settings['about_desc_en'] || 'Ijmaa for Humanitarian Action is a regional NGO established in 2014...')}
                                    </p>
                                </div>

                                {/* Stats Grid 2x2 */}
                                <div className="grid grid-cols-2 gap-4 md:gap-5 w-full">
                                    {[
                                        { label: isRTL ? 'إقليم / منطقة' : 'Regions', val: settings['stat_regions'] || '+15', icon: 'globe', colorBg: 'bg-[#f0f9ff]', colorText: 'text-[#3b82f6]' },
                                        { label: isRTL ? 'مستفيد' : 'Beneficiaries', val: settings['stat_beneficiaries'] || '+250K', icon: 'users', colorBg: 'bg-[#ecfdf5]', colorText: 'text-[#10b981]' },
                                        { label: isRTL ? 'متطوع' : 'Volunteers', val: settings['stat_volunteers'] || '+1.2K', icon: 'heart', colorBg: 'bg-[#ecfdf5]', colorText: 'text-[#10b981]' },
                                        { label: isRTL ? 'مشروع' : 'Projects', val: settings['stat_projects'] || '+500', icon: 'target', colorBg: 'bg-[#fdf4ff]', colorText: 'text-[#d946ef]' },
                                    ].map((stat, i) => (
                                        <div key={i} className="bg-white rounded-[2rem] p-6 flex flex-col items-center justify-center text-center shadow-[0_15px_40px_-15px_rgba(0,0,0,0.05)] border border-slate-50 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                                            <div className={`w-14 h-14 md:w-16 md:h-16 rounded-[1.25rem] ${stat.colorBg} ${stat.colorText} flex items-center justify-center mb-5`}>
                                                <LucideIcon name={stat.icon} size={30} strokeWidth={2.5} />
                                            </div>
                                            <div className="text-3xl md:text-[34px] leading-none font-black text-[#0F172A] mb-2">{stat.val}</div>
                                            <div className="text-[14px] md:text-[15px] font-bold text-slate-500">{stat.label}</div>
                                        </div>
                                    ))}
                                </div>
                            </div>

                            {/* Image Side */}
                            <div className="lg:w-1/2 relative order-2 mt-8 lg:mt-0">
                                <div className="relative rounded-3xl overflow-hidden shadow-2xl shadow-slate-300/60 aspect-[4/5] md:aspect-[3/4] lg:aspect-[4/5] w-full">
                                    <img src={settings.about_image ? `/storage/${settings.about_image}` : "/images/about_us_children.png"} alt="About Ijmaa" className="w-full h-full object-cover" />
                                    <div className="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                                </div>

                                {/* Floating Quote Box */}
                                <div className={`absolute -bottom-6 ${isRTL ? '-right-4 md:-right-8' : '-left-4 md:-left-8'} bg-white rounded-2xl p-6 md:p-7 shadow-2xl shadow-slate-200/80 border border-slate-100 max-w-[310px] z-10`}>
                                    <div className={`flex ${isRTL ? 'justify-end' : 'justify-start'} mb-4`}>
                                        <LucideIcon name="quote" size={48} className="text-green-400 opacity-60 flex-shrink-0" />
                                    </div>
                                    <p className={`text-[#0F172A] font-bold text-base md:text-lg mb-5 leading-[1.7] ${isRTL ? 'text-right' : 'text-left'}`}>
                                        {isRTL ? (settings.about_quote_ar || 'عملنا ليس مجرد أرقام، بل هي أرواح نلمسها وقلوب نعمرها بالأمل كل يوم.') : (settings.about_quote_en || 'Our work is not just numbers; these are souls we touch and hearts we fill with hope every day.')}
                                    </p>
                                    <div className={`flex items-center gap-4 ${isRTL ? 'justify-end' : 'justify-start'}`}>
                                        <div className={`text-sm ${isRTL ? 'text-left' : 'text-right'}`}>
                                            <div className="font-bold text-[#0F172A] text-base">{isRTL ? (settings.about_quote_author_ar || 'فريق الإجماع') : (settings.about_quote_author_en || 'Ijmaa Team')}</div>
                                            <div className="text-slate-400 font-semibold">{isRTL ? (settings.about_quote_role_ar || 'مكتب الميدان') : (settings.about_quote_role_en || 'Field Office')}</div>
                                        </div>
                                        <div className="w-12 h-12 rounded-full bg-green-200/50 flex flex-shrink-0 items-center justify-center"></div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>

                {/* Geographic Reach Section (Somalia Focus) */}
                <section id="reach" className="py-14 bg-white relative z-10">
                    <div className="container mx-auto px-6">
                        <div className="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
                            
                            {/* Text Side */}
                            <div className="lg:w-1/2 flex flex-col order-1">
                                <div className="flex flex-col w-full mb-4 items-start">
                                    <div className="inline-flex px-4 py-1.5 rounded-full bg-[#f0f9ff] border border-blue-100 text-[#3b82f6] text-[13px] font-bold mb-4">
                                        {isRTL ? 'انتشارنا الجغرافي' : 'Geographic Reach'}
                                    </div>
                                    <h2 className={`text-3xl md:text-[44px] font-black text-[#0F172A] leading-tight tracking-tight mb-10 w-full ${isRTL ? 'text-start' : 'text-left font-rajdhani'}`}>
                                        {isRTL ? 'نصل إلى حيث تكون الحاجة في الصومال' : 'Reaching Where the Need Is in Somalia'}
                                    </h2>
                                    
                                    <div className="flex flex-col gap-8 w-full">
                                        {regions.map((region, idx) => (
                                            <div key={idx} className="relative ps-6 border-s-[3px] text-start w-full" style={ { borderColor: region.color } }>
                                                <h3 className="text-2xl font-black text-[#0F172A] mb-3">{isRTL ? region.title_ar : region.title_en}</h3>
                                                <p className="text-slate-500 font-medium text-[15px] leading-relaxed">
                                                    {isRTL ? region.desc_ar : region.desc_en}
                                                </p>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            </div>

                            {/* Map & Card Side */}
                            <div className="lg:w-1/2 relative order-2 mt-8 lg:mt-0 flex flex-col items-center">
                                <div className="relative rounded-[2.5rem] overflow-hidden w-full bg-[#FAFAFA] flex items-center justify-center p-8 md:p-14 pb-24 md:pb-14">
                                    {/* Image Wrapper (Pins removed as requested) */}
                                    <div className="relative w-full max-w-[85%] md:max-w-[75%] mx-auto" dir="ltr">
                                        <img src="/images/regions-of-somalia-map.png" alt="Map of Somalia" className="w-full h-auto object-contain opacity-95 transition-transform duration-700 hover:scale-[1.03]" />
                                    </div>
                                </div>

                                {/* Floating Card matched precisely */}
                                <div className={`absolute -bottom-4 ${isRTL ? 'left-4 lg:-left-8' : 'right-4 lg:-right-8'} bg-white rounded-[2rem] p-5 md:p-6 shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] border border-slate-50 w-[90%] md:w-auto md:min-w-[320px] z-10`}>

                                    <div className={`flex flex-row items-center gap-4 mb-4 ${isRTL ? 'justify-end' : 'justify-start'}`}>
                                        <div className={`flex flex-col ${isRTL ? 'items-end text-right' : 'items-start text-left'}`}>
                                            <div className="font-black text-[#0F172A] text-2xl md:text-[28px] leading-none mb-1">
                                                {isRTL ? (settings['reach_stats_count_ar'] || '٦ ولايات') : (settings['reach_stats_count_en'] || '6 States')}
                                            </div>
                                            <div className="text-slate-400 font-bold text-[13px]">
                                                {isRTL ? (settings['reach_stats_subtitle_ar'] || 'نغطي الصومال') : (settings['reach_stats_subtitle_en'] || 'Covering Somalia')}
                                            </div>
                                        </div>
                                        {/* Blank rounded light blue shape */}
                                        <div className="w-10 h-10 md:w-12 md:h-12 rounded-2xl bg-[#F0F9FF]"></div>
                                    </div>
                                    <p className={`text-slate-500 text-[13px] font-semibold leading-relaxed mt-2 ${isRTL ? 'text-right' : 'text-left'}`}>
                                        {isRTL 
                                            ? (settings['reach_stats_desc_ar'] || 'من بنادر إلى بونتلاند، نعمل على إيصال الأمل أينما كان.') 
                                            : (settings['reach_stats_desc_en'] || 'From Benadir to Puntland, we work to deliver hope wherever it is.')}
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>

                {/* Ijmaa Projects Section (Wheel Designs) */}
                <section id="projects" className="py-14 bg-[#FAFAFA] relative z-10 overflow-hidden">
                    <div className="absolute inset-0 islamic-pattern opacity-[0.04] pointer-events-none z-0"></div>
                    <div className="container mx-auto px-6 relative z-10">
                        {/* Header */}
                        <div className="flex flex-col items-center text-center mb-8">
                            <div className="inline-flex px-3 py-1 rounded-full bg-blue-50 border border-blue-200/70 text-[#2563EB] text-[13px] font-semibold mb-3">
                                {isRTL ? 'مجالات العمل' : 'Areas of Work'}
                            </div>
                            <h2 className={`text-2xl md:text-[36px] font-black text-[#0F172A] leading-tight tracking-tight mb-4 ${!isRTL && 'font-rajdhani'}`}>
                                {isRTL ? 'مشاريع الإجماع' : 'Ijmaa Projects'}
                            </h2>
                            <p className="text-slate-500 text-base md:text-lg max-w-2xl mx-auto leading-relaxed">
                                {isRTL 
                                    ? 'سبعة مسارات رئيسية تتكامل فيها جهودنا لبناء حياة أفضل ومستقبل مشرق للمجتمعات المحتاجة.' 
                                    : 'Seven main tracks where our efforts integrate to build a better life and bright future for communities in need.'}
                            </p>
                        </div>

                        {/* Projects Wheel */}
                        <div className="hidden lg:flex relative w-full max-w-[750px] h-[700px] mx-auto items-center justify-center mt-8 mb-12">
                            <div className="absolute w-[300px] h-[300px] rounded-full bg-white border-4 border-[#2563EB] shadow-2xl flex flex-col items-center justify-center p-6 z-20">
                                {settings.site_logo ? (
                                    <img 
                                        src={settings.site_logo.startsWith('branding/') ? `/storage/${settings.site_logo}` : `/${settings.site_logo}`} 
                                        alt="Ijmaa Foundation" 
                                        className="h-20 w-auto mb-4 object-contain" 
                                    />
                                ) : (
                                    <img src="/images/logo/Ijma-logo.png" alt="Ijmaa Foundation" className="h-20 w-auto mb-4 object-contain" />
                                )}
                                <h3 className="text-2xl font-black text-[#0F172A] text-center leading-tight">{isRTL ? 'مشاريع الإجماع' : 'IJMAA PROJECTS'}</h3>
                            </div>
                            <div className="absolute inset-0 z-0 flex items-center justify-center pointer-events-none opacity-20">
                                <div className="w-[90%] h-0.5 bg-slate-400 absolute rotate-0"></div>
                                <div className="w-[90%] h-0.5 bg-slate-400 absolute rotate-45"></div>
                                <div className="w-[90%] h-0.5 bg-slate-400 absolute -rotate-45"></div>
                                <div className="w-[90%] h-0.5 bg-slate-400 absolute rotate-90"></div>
                            </div>
                            {[
                                { pos: 'top-[2%] left-1/2 -translate-x-1/2' },
                                { pos: 'top-[18%] right-[5%]' },
                                { pos: 'bottom-[35%] -right-[2%]' },
                                { pos: 'bottom-[5%] right-[20%]' },
                                { pos: 'bottom-[5%] left-[20%]' },
                                { pos: 'bottom-[35%] -left-[2%]' },
                                { pos: 'top-[18%] left-[5%]' },
                            ].map((pos, idx) => {
                                const proj = projects[idx] || { title_ar: 'مشروع', title_en: 'Project', meta_data: '{"color": "border-t-green-600"}' };
                                const meta = JSON.parse(proj.meta_data || '{}');
                                return (
                                    <div key={idx} className={`absolute ${pos.pos} w-[220px] bg-white rounded-3xl p-5 shadow-xl border border-slate-100 flex flex-col items-center justify-center text-center z-10 hover:scale-110 transition-transform duration-300 border-t-[8px] ${meta.color || 'border-t-green-600'}`}>
                                        <h3 className="font-extrabold text-[#0F172A] text-[16px] leading-snug">{isRTL ? proj.title_ar : proj.title_en}</h3>
                                    </div>
                                );
                            })}
                        </div>

                        {/* Mobile Grid */}
                        <div className="flex lg:hidden flex-wrap justify-center gap-6 mt-8">
                            {projects.map((proj, idx) => (
                                <div key={idx} className="w-full sm:w-[calc(50%-12px)] bg-white rounded-2xl p-5 shadow-sm border border-slate-100 flex items-center gap-4 border-l-[6px] border-l-[#16A34A]">
                                    <h3 className={`font-bold text-[#0F172A] ${isRTL ? 'text-right' : 'text-left'}`}>{isRTL ? proj.title_ar : proj.title_en}</h3>
                                </div>
                            ))}
                        </div>
                    </div>
                </section>

                {/* Latest News & Field Coverage */}
                <section id="news" className="py-20 bg-white relative">
                    <div className="container mx-auto px-6">
                        <div className="flex flex-col md:flex-row md:items-center justify-between mb-12 gap-6">
                            <div className="flex flex-col w-full md:w-auto items-start">
                                <div className="inline-flex px-4 py-1.5 rounded-full bg-white border border-[#10b981]/30 text-[#10b981] text-[13px] font-bold mb-4">
                                    {isRTL ? 'آخر الأخبار' : 'Latest News'}
                                </div>
                                <h2 className={`text-4xl md:text-[46px] font-black text-[#0F172A] leading-tight tracking-tight ${isRTL ? 'text-start' : 'text-left font-rajdhani'}`}>
                                    {isRTL ? 'تغطية ميدانية مباشرة' : 'Direct Field Coverage'}
                                </h2>
                            </div>
                            <div className="flex-shrink-0">
                                <a href="/news" className="bg-white border border-slate-200 text-[#0F172A] px-6 py-3 rounded-2xl font-bold text-[15px] hover:bg-slate-50 transition-all flex items-center gap-2">
                                    {isRTL ? <><LucideIcon name="arrow-left" size={18} /><span>جميع الأخبار</span></> : <><span>All News</span><LucideIcon name="arrow-right" size={18} /></>}
                                </a>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            {newsItems.slice(0, 3).map((news, idx) => (
                                <a href={`/news/${news.id || '#'}`} key={idx} className="bg-white rounded-[1.5rem] border-[1.5px] border-slate-100 shadow-sm overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group flex flex-col">
                                    <div className="relative h-[220px] overflow-hidden">
                                        <img src={`/storage/${news.image}`} alt={news.title_en} className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
                                    </div>
                                    <div className="p-6 md:p-8 flex flex-col flex-grow">
                                        
                                        <div className="flex items-center justify-between mb-5 w-full">
                                            {/* Right side in RTL (Category Pill) */}
                                            <div className="px-4 py-1 rounded-full border border-green-200 bg-[#ecfdf5] text-[#10b981] text-[12px] font-bold whitespace-nowrap">
                                                {isRTL ? news.category_ar : news.category_en}
                                            </div>
                                            
                                            {/* Left side in RTL (Date) */}
                                            <div className="flex items-center gap-1.5 text-slate-400 text-[13px] font-semibold whitespace-nowrap">
                                                <LucideIcon name="calendar" size={14} strokeWidth={2.5} />
                                                <span className="pt-0.5">{new Date(news.published_at || news.created_at).toLocaleDateString(isRTL ? 'ar-EG' : 'en-US', { day: 'numeric', month: 'long', year: 'numeric' })}</span>
                                            </div>
                                        </div>

                                        <h3 className={`text-[20px] font-black text-[#0F172A] mb-3 leading-[1.5] transition-colors group-hover:text-[#10b981] ${isRTL ? 'text-right' : 'text-left'}`}>
                                            {isRTL ? news.title_ar : news.title_en}
                                        </h3>
                                        
                                        <p className={`text-slate-500 font-medium text-[14px] leading-[1.8] mb-6 line-clamp-2 ${isRTL ? 'text-right' : 'text-left'}`}>
                                            {isRTL ? news.content_ar : news.content_en}
                                        </p>
                                        
                                        {/* Left aligned in RTL (Author) */}
                                        <div className={`mt-auto flex items-center w-full ${isRTL ? 'justify-end' : 'justify-start'}`}>
                                            <div className="flex items-center gap-1.5 text-slate-400">
                                                <LucideIcon name="user" size={14} strokeWidth={2.5} />
                                                <span className="text-[13px] font-bold pt-0.5">{isRTL ? 'فريق الإعلام' : 'Media Team'}</span>
                                            </div>
                                        </div>

                                    </div>
                                </a>
                            ))}
                        </div>
                    </div>
                </section>

                {/* Transparency & Reports */}
                {/* Transparency & Reports */}
                <section id="reports" className="py-24 bg-[#0f1523] relative overflow-hidden">
                    <div className="container mx-auto px-6 relative z-10">
                        <div className="flex flex-col lg:flex-row items-center gap-16">
                            
                            {/* Text Side (Right on desktop in RTL) */}
                            <div className="lg:w-1/2 flex flex-col items-start order-1 w-full">
                                <div className="inline-flex items-center justify-center px-4 py-1.5 rounded-full border border-white/10 text-white/80 text-[12px] font-bold mb-6">
                                    {isRTL ? 'التقارير' : 'Reports'}
                                </div>
                                <h2 className={`text-4xl md:text-[52px] font-black text-white leading-tight mb-6 ${!isRTL && 'font-rajdhani'}`}>
                                    {isRTL ? 'الشفافية في أرقام' : 'Transparency in Numbers'}
                                </h2>
                                <p className="text-white/60 text-lg leading-relaxed mb-10 max-w-xl font-medium text-start">
                                    {isRTL 
                                        ? 'نؤمن بأن الشفافية هي أساس الثقة. اطلع على تقاريرنا السنوية والمالية المفصلة التي ترصد أثر مساهماتكم في الميدان.' 
                                        : 'At Ijmaa, we believe transparency is the foundation of trust. View our detailed annual and financial reports tracking the impact of your contributions.'}
                                </p>
                                <div className="flex flex-wrap gap-4 w-full justify-start">
                                    <button className="bg-[#3b82f6] hover:bg-[#2563eb] text-white px-8 py-3.5 rounded-xl font-bold md:text-[15px] shadow-lg shadow-blue-900/20 transition-all flex items-center justify-center gap-3">
                                        <LucideIcon name="download" size={18} />
                                        {isRTL ? 'تحميل التقرير السنوي ٢٠٢٤' : 'Download Annual Report 2024'}
                                    </button>
                                    <button className="bg-transparent border border-white/20 text-white px-8 py-3.5 rounded-xl font-bold md:text-[15px] hover:bg-white/5 transition-all flex items-center justify-center gap-3">
                                        <LucideIcon name="eye" size={18} />
                                        {isRTL ? 'تصفح أونلاين' : 'Browse Online'}
                                    </button>
                                </div>
                            </div>

                            {/* Cards Side (Left on desktop in RTL) */}
                            <div className="lg:w-1/2 grid grid-cols-1 sm:grid-cols-2 gap-6 order-2 w-full">
                                {reportsList.slice(0, 2).map((report, idx) => (
                                    <div key={idx} className="bg-[#1c2235] border border-white/5 p-8 rounded-3xl hover:-translate-y-2 hover:shadow-2xl transition-all duration-300 group flex flex-col items-start text-start min-h-[260px]">
                                        <div className="w-12 h-12 rounded-2xl bg-[#263554] flex items-center justify-center text-[#60a5fa] mb-8 transition-colors group-hover:bg-[#3b82f6] group-hover:text-white">
                                            <LucideIcon name="file-text" size={20} />
                                        </div>
                                        <h4 className="text-[18px] font-black text-white mb-2">{isRTL ? report.title_ar : report.title_en}</h4>
                                        <div className="flex items-center gap-4 text-white/40 text-[12px] font-bold mb-8 uppercase tracking-widest mt-2">
                                            <span>{isRTL ? report.year : report.pages}</span>
                                            <span>{report.size}</span>
                                            <span>{isRTL ? report.pages : report.year}</span>
                                        </div>
                                        <a href={`/storage/${report.file_path}`} target="_blank" className="flex items-center gap-2 text-[#3b82f6] font-bold hover:gap-3 transition-all mt-auto self-end text-[13px]">
                                            {isRTL ? <><LucideIcon name="arrow-left" size={16} /> <span>تحميل PDF</span></> : <><span>Download PDF</span> <LucideIcon name="arrow-right" size={16} /></>}
                                        </a>
                                    </div>
                                ))}
                            </div>

                        </div>
                    </div>
                </section>

                {/* Call to Action */}
                <section className="bg-[#16A34A] py-10">
                    <div className="container mx-auto px-6">
                        <div className="bg-[#1DB954]/20 backdrop-blur-md rounded-3xl p-8 md:p-12 text-center border border-white/10 shadow-2xl relative overflow-hidden group">
                            <h2 className={`text-2xl md:text-4xl font-black text-white mb-4 ${!isRTL && 'font-rajdhani'}`}>{isRTL ? 'كن جزءاً من مسيرة الخير' : 'Be Part of the Journey of Goodness'}</h2>
                            <p className="text-white/90 text-lg mb-6 leading-relaxed font-medium">{isRTL ? 'مساهمتكم اليوم تبني مسجداً، تحفر بئراً، وتكفل يتيماً.' : 'Your contribution today builds a mosque, digs a well, and sponsors an orphan.'}</p>
                            <div className="flex flex-col sm:flex-row items-center justify-center gap-4">
                                <button className="bg-white text-[#16A34A] px-8 py-3 rounded-xl font-black text-lg shadow-lg hover:scale-105 transition-all flex items-center gap-2"><LucideIcon name="heart" size={20} />{isRTL ? 'تبرع الآن' : 'Donate Now'}</button>
                            </div>
                        </div>
                    </div>
                </section>

                {/* Partners Section - Infinite Marquee */}
                <section id="partners" className="bg-[#f4f6f9] py-14 md:py-20 relative z-10 overflow-hidden border-t border-b border-gray-100">
                    <div className="container mx-auto px-6 mb-12 flex flex-col items-center text-center">
                        <div className="inline-flex px-3 py-1 rounded-full bg-blue-50 border border-blue-200/70 text-[#2563EB] text-[13px] font-semibold mb-4">
                            {isRTL ? 'شركاؤنا' : 'Our Partners'}
                        </div>
                        <h2 className={`text-3xl md:text-[42px] font-black text-[#0F172A] tracking-tight mb-4 ${!isRTL && 'font-rajdhani'}`}>
                            {isRTL ? 'شركاء العمل الخيري' : 'Partners in Charitable Work'}
                        </h2>
                        <p className="text-slate-500 text-lg md:text-xl max-w-3xl mx-auto leading-relaxed font-bold">
                            {isRTL 
                                ? (settings.partners_desc_ar || "نعتز بشراكتنا مع مؤسسات وجمعيات رائدة...")
                                : (settings.partners_desc_en || "We are proud of our partnerships with leading institutions...")}
                        </p>
                    </div>

                    <div className="w-full relative overflow-hidden pb-4" dir="ltr">
                        <div className="animate-logo-marquee flex items-center">
                            {[...partnerLogos, ...partnerLogos].map((partner, idx) => (
                                <div key={idx} className="px-3">
                                    <div className="flex-shrink-0 w-[140px] h-[80px] md:w-[180px] md:h-[100px] flex items-center justify-center p-3 md:p-4 bg-white rounded-2xl shadow-[0_2px_10px_rgba(0,0,0,0.06)] border border-gray-100 hover:shadow-[0_8px_20px_rgba(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300">
                                        <img 
                                            src={partner.logo.startsWith('images/') ? `/${partner.logo}` : `/storage/${partner.logo}`} 
                                            alt={partner.name} 
                                            className="max-h-full max-w-full object-contain" 
                                        />
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>

                    <style dangerouslySetInnerHTML={ { __html: `
                        @keyframes marquee {
                            0% { transform: translateX(0); }
                            100% { transform: translateX(-50%); }
                        }
                        .animate-logo-marquee {
                            display: flex;
                            width: max-content;
                            animation: marquee 35s linear infinite;
                        }
                        .animate-logo-marquee:hover {
                            animation-play-state: paused;
                        }
                    ` } } />
                </section>

                <Footer isRTL={isRTL} settings={settings} />
            </div>
        );
    };

    const root = ReactDOM.createRoot(document.getElementById('welcome-page'));
    root.render(<WelcomePage />);
</script>
@endpush

@endsection
