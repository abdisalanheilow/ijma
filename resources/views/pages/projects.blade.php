@extends('layouts.frontend')

@section('title', 'مشاريعنا | مؤسسة الإجماع للأعمال الإنسانية')

@section('content')
<div id="projects-page"></div>

@push('scripts')
@include('components.react-scripts')
<script type="text/babel">
    const { useState, useEffect, useRef } = React;
    const useLanguage = window.useLanguage;
    const LucideIcon = window.LucideIcon;
    const SocialIcon = window.SocialIcon;
    const Header = window.Header;
    const Footer = window.Footer;

    const ProjectsPage = () => {
        const [language, toggleLanguage] = useLanguage();
        const isRTL = language === 'ar';
        const [settings] = useState(@json($settings));
        const [navProjects] = useState(@json($navProjects));
        const [projects] = useState(@json($projects));

        const iconMap = {
            0: 'book-open',
            1: 'heart',
            2: 'trending-up',
            3: 'shield',
            4: 'activity',
            5: 'building',
            6: 'sun',
        };

        const gradients = [
            ['#2563EB', '#1d4ed8'],
            ['#16A34A', '#15803d'],
            ['#7c3aed', '#6d28d9'],
            ['#dc2626', '#b91c1c'],
            ['#0891b2', '#0e7490'],
            ['#d97706', '#b45309'],
            ['#be185d', '#9d174d'],
        ];

        return (
            <div className={`min-h-screen relative font-sans ${isRTL ? 'font-cairo' : 'font-rajdhani'}`} dir={isRTL ? 'rtl' : 'ltr'}>
                <Header isRTL={isRTL} toggleLanguage={toggleLanguage} settings={settings} navProjects={navProjects} />
                
                <main className="pt-40 md:pt-48 pb-24">
                    {/* Page Header */}
                    <div className="bg-[#FAFAFA] text-[#0F172A] py-16 px-6 text-center relative overflow-hidden border-b border-slate-100">
                        <div className="absolute inset-0 islamic-pattern opacity-[0.04] pointer-events-none"></div>
                        <div className="relative z-10 max-w-3xl mx-auto">
                            <div className="inline-flex px-4 py-1.5 rounded-full bg-green-50 border border-green-200/70 text-[#16A34A] text-[13px] font-bold mb-5 shadow-sm">
                                {isRTL ? 'مجالات العمل' : 'Areas of Work'}
                            </div>
                            <h1 className={`text-4xl md:text-6xl font-black mb-5 leading-tight text-[#0F172A] ${!isRTL && 'font-rajdhani tracking-tighter'}`}>
                                {isRTL ? 'مشاريع الإجماع' : 'Ijmaa Projects'}
                            </h1>
                            <p className="text-slate-600 text-lg md:text-xl max-w-2xl mx-auto leading-relaxed font-medium">
                                {isRTL
                                    ? 'مسارات متكاملة تجمع بين الإغاثة العاجلة والتنمية المستدامة لبناء مستقبل أفضل للمجتمعات المحتاجة في الصومال.'
                                    : 'Integrated tracks combining immediate relief and sustainable development to build a better future for communities in need across Somalia.'}
                            </p>
                        </div>
                    </div>

                    {/* Projects Grid */}
                    <div className="container mx-auto px-6 max-w-7xl mt-16">
                        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                            {projects.map((proj, idx) => {
                                const meta = (() => { try { return JSON.parse(proj.meta_data || '{}'); } catch(e) { return {}; } })();
                                const [g1, g2] = gradients[idx % gradients.length];
                                const iconName = iconMap[idx % Object.keys(iconMap).length];
                                return (
                                    <a
                                        key={idx}
                                        href={`/projects/${proj.slug}`}
                                        className="group bg-white rounded-[1.75rem] overflow-hidden shadow-[0_4px_24px_-8px_rgba(0,0,0,0.08)] border border-slate-100 hover:shadow-[0_20px_60px_-15px_rgba(0,0,0,0.15)] hover:-translate-y-2 transition-all duration-300 flex flex-col"
                                    >
                                        {/* Colored Top Banner */}
                                        <div
                                            className="h-[120px] flex items-center justify-center relative overflow-hidden"
                                            style={ { background: `linear-gradient(135deg, ${g1}, ${g2})` } }
                                        >
                                            <div className="absolute inset-0 opacity-10">
                                                <div className="absolute top-2 right-2 w-24 h-24 rounded-full border-4 border-white/30"></div>
                                                <div className="absolute -bottom-4 -left-4 w-28 h-28 rounded-full border-4 border-white/20"></div>
                                            </div>
                                            <div className="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-white border border-white/30 group-hover:scale-110 transition-transform duration-300">
                                                <LucideIcon name={iconName} size={32} strokeWidth={1.5} />
                                            </div>
                                        </div>

                                        {/* Card Body */}
                                        <div className="p-6 flex flex-col flex-grow">
                                            <h3 className={`text-[18px] font-black text-[#0F172A] mb-2 leading-snug group-hover:text-[#16A34A] transition-colors ${isRTL ? 'text-right' : 'text-left'}`}>
                                                {isRTL ? proj.title_ar : proj.title_en}
                                            </h3>
                                            <p className={`text-slate-500 text-[13px] font-medium leading-relaxed mb-4 flex-grow ${isRTL ? 'text-right' : 'text-left'}`}>
                                                {isRTL ? proj.description_ar : proj.description_en}
                                            </p>
                                            <div className={`flex items-center gap-2 text-[13px] font-bold mt-auto`}
                                                style={ { color: g1 } }>
                                                <span>{isRTL ? 'اعرف المزيد' : 'Learn More'}</span>
                                                <LucideIcon name={isRTL ? 'arrow-left' : 'arrow-right'} size={14} />
                                            </div>
                                        </div>
                                    </a>
                                );
                            })}
                        </div>
                    </div>
                </main>

                <Footer isRTL={isRTL} settings={settings} />
            </div>
        );
    };

    const root = ReactDOM.createRoot(document.getElementById('projects-page'));
    root.render(<ProjectsPage />);
</script>
@endpush
@endsection
