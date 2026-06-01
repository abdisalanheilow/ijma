@extends('layouts.frontend')

@section('title', 'من نحن | مؤسسة الإجماع للأعمال الإنسانية')

@section('content')
<div id="about-page"></div>

@push('scripts')
@include('components.react-scripts')
<script type="text/babel">
    const { useState, useEffect, useRef } = React;
    const useLanguage = window.useLanguage;
    const LucideIcon = window.LucideIcon;
    const SocialIcon = window.SocialIcon;
    const Header = window.Header;
    const Footer = window.Footer;

    const SectionBadge = ({ color, icon, title, isRTL }) => {
        const bgColors = {
            blue: "#2b5fd1",
            pink: "#cf2561",
            green: "#289c38"
        };

        const outerStyle = { backgroundColor: 'white', borderRadius: '9999px', padding: '6px', boxShadow: '0 5px 15px rgba(0,0,0,0.12)', border: '1px solid #f1f5f9', display: 'flex', alignItems: 'center' };
        const innerStyle = { backgroundColor: bgColors[color], borderRadius: '9999px', display: 'flex', alignItems: 'center', padding: isRTL ? '6px 6px 6px 32px' : '6px 32px 6px 6px', outline: '2px solid rgba(255,255,255,0.3)' };
        const iconWrapStyle = { backgroundColor: 'rgba(255,255,255,0.2)', borderRadius: '9999px', padding: '8px', color: 'white', border: '1px solid rgba(255,255,255,0.2)' };
        const spanStyle = Object.assign(
            {
                color: 'white',
                fontWeight: '900',
                fontStyle: isRTL ? 'normal' : 'italic',
                fontFamily: isRTL ? "'Cairo', sans-serif" : 'inherit',
                letterSpacing: isRTL ? '0' : '0.05em',
                fontSize: '1.25rem',
                textTransform: isRTL ? 'none' : 'uppercase'
            },
            isRTL ? { marginRight: '12px' } : { marginLeft: '12px' }
        );

        return (
            <div className="relative inline-flex items-center mt-0 mb-3">
                <div style={outerStyle}>
                    <div style={innerStyle}>
                        <div style={iconWrapStyle}>
                            {icon}
                        </div>
                        <span style={spanStyle}>
                            {title}
                        </span>
                    </div>
                </div>
            </div>
        );
    };


    const ValueCircle = ({ title, desc, colorClass, isRTL }) => (
        <div className="flex flex-col items-center text-center max-w-[240px] relative group">
            <div className={`w-32 h-32 md:w-36 md:h-36 rounded-full border-[8px] border-white shadow-xl flex items-center justify-center bg-white transition-all duration-300 group-hover:scale-105 group-hover:shadow-2xl z-10 ${colorClass}`}>
                <div className="flex flex-col items-center px-4">
                    <span className="text-sm md:text-base font-black text-gray-900 leading-tight mb-1">{title}</span>
                </div>
            </div>
            <div className="mt-4 px-2">
                <p className="text-xs md:text-sm text-gray-600 font-bold leading-relaxed">{desc}</p>
            </div>
        </div>
    );

    const StatCounter = ({ icon, number, text, color1, color2 }) => {
        const bgStyle = { backgroundImage: "linear-gradient(to bottom right, " + color1 + ", " + color2 + ")" };
        return (
            <div className="flex flex-col items-center text-center p-8 bg-white rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 group hover:-translate-y-2 transition-all duration-300">
                <div style={bgStyle} className="w-20 h-20 rounded-[1.25rem] flex items-center justify-center text-white shadow-lg mb-6 group-hover:scale-110 transition-transform duration-300">
                    {icon}
                </div>
                <h3 className="text-4xl md:text-5xl font-black text-gray-900 leading-tight mb-2 tracking-tighter" dir="ltr">{number}</h3>
                <p className="text-gray-600 font-bold text-lg md:text-xl">{text}</p>
            </div>
        );
    };

    const TeamMember = ({ name, role, placeholderClass }) => (
        <div className="flex flex-col items-center group">
            <div className="w-48 h-48 md:w-56 md:h-56 rounded-full overflow-hidden mb-6 border-8 border-white shadow-xl relative group-hover:border-green-100 transition-colors duration-300">
                <div className={`w-full h-full ${placeholderClass} flex items-center justify-center text-slate-300`}>
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1" strokeLinecap="round" strokeLinejoin="round" className="opacity-50"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
            </div>
            <h3 className="text-2xl font-black text-gray-900 mb-1">{name}</h3>
            <p className="text-green-600 font-bold text-lg">{role}</p>
        </div>
    );

    const AboutPage = () => {
        const [language, toggleLanguage] = useLanguage();
        const isRTL = language === 'ar';
        const [settings] = useState(@json($settings));
        const [projects] = useState(@json($projects));
        const [navProjects] = useState(@json($navProjects));
        const [reaches] = useState(@json($reaches));
        const [partners] = useState(@json($partners));
        const [teamMembers] = useState(@json($team_members));


        return (
            <div className={`min-h-screen relative font-sans overflow-x-hidden ${isRTL ? 'font-cairo' : 'font-rajdhani'}`} dir={isRTL ? 'rtl' : 'ltr'}>
                <Header isRTL={isRTL} toggleLanguage={toggleLanguage} settings={settings} navProjects={navProjects} />
                
                <main className="pt-40 md:pt-44 pb-20 overflow-x-hidden">

                    {/* PAGE TITLE */}
                    <div className="text-center mb-14 px-6 mt-16 pb-1">
                        <div className="inline-flex px-4 py-1.5 rounded-full bg-green-50 border border-green-200/70 text-[#16A34A] text-[13px] font-bold mb-6 shadow-sm">
                            {isRTL ? "عن المؤسسة" : "About Ijmaa"}
                        </div>
                        <h1 className={`text-4xl md:text-5xl lg:text-6xl font-black text-[#16A34A] leading-tight mb-3 tracking-tighter ${!isRTL && 'font-rajdhani'}`}>
                            {isRTL ? "من نحن" : "ABOUT US"}
                        </h1>
                        <p className={`text-gray-500 text-lg md:text-xl font-bold mb-4 max-w-xl mx-auto leading-relaxed ${isRTL ? 'font-cairo' : ''}`}>
                            {isRTL ? "تعرّف على مؤسسة الإجماع الإنسانية ورسالتها ورؤيتها" : "Learn about Ijmaa Foundation, our mission and vision"}
                        </p>
                        <div className="w-24 h-1.5 bg-gradient-to-r from-green-500 to-blue-500 rounded-full mx-auto"></div>
                    </div>

                    <section className="py-14 bg-[#FAFAFA] relative overflow-hidden z-10 w-full mt-0">
                        <div className="container mx-auto px-6 max-w-6xl">
                            <div className="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
                                
                                {/* Text Side */}
                                <div className={`lg:w-1/2 flex flex-col order-1 ${isRTL ? 'items-start' : 'items-start'}`} dir={isRTL ? 'rtl' : 'ltr'}>
                                    
                                    {/* About Us Paragraph */}
                                    <div className="flex flex-col mb-10 items-start">
                                        <div className="inline-flex px-4 py-1.5 rounded-full bg-green-50 border border-green-200/70 text-[#16A34A] text-[13px] font-bold mb-4">
                                            {isRTL ? "من نحن" : "About Us"}
                                        </div>
                                        <h2 className={`text-3xl md:text-[44px] font-black text-[#0F172A] leading-tight tracking-tight mb-6 ${isRTL ? 'text-right' : 'text-left font-rajdhani'}`}>
                                            {isRTL ? (settings.about_title_ar || "مؤسسة الإجماع الإنسانية - الصومال") : (settings.about_title_en || "Ijma' Humanitarian Foundation - Somalia")}
                                        </h2>
                                        <p className={`text-slate-500 text-lg md:text-xl leading-relaxed max-w-lg ${isRTL ? 'text-right text-start' : 'text-left tracking-tight font-medium'}`}>
                                            {isRTL 
                                                ? (settings.about_desc_ar || "تأسست مؤسسة الإجماع الإنسانية في عام 2015...") 
                                                : (settings.about_desc_en || "Established in 2015, Ijma' Humanitarian Foundation...")}
                                        </p>
                                    </div>

                                    {/* Vision */}
                                    <div className="flex flex-col mb-10 items-start opacity-95">
                                        <div className="inline-flex px-4 py-1.5 rounded-full bg-[#fdf4ff] border border-pink-200 text-[#d946ef] text-[13px] font-bold mb-4">
                                            {isRTL ? "الرؤية" : "Vision"}
                                        </div>
                                        <p className={`text-[#0F172A] text-xl md:text-2xl leading-relaxed max-w-lg ${isRTL ? 'text-right text-start' : 'text-left tracking-tight font-black'}`}>
                                            {isRTL 
                                                ? (settings.vision_ar || "أن نصبح إحدى المؤسسات الصومالية الرائدة في العمل الخيري...")
                                                : (settings.vision_en || "To become one of the leading Somali foundations in charitable work...")}
                                        </p>
                                    </div>

                                    {/* Mission */}
                                    <div className="flex flex-col mb-4 items-start opacity-95">
                                        <div className="inline-flex px-4 py-1.5 rounded-full bg-[#f0f9ff] border border-blue-200 text-[#3b82f6] text-[13px] font-bold mb-4">
                                            {isRTL ? "الرسالة" : "Mission"}
                                        </div>
                                        <p className={`text-[#0F172A] text-xl md:text-2xl leading-relaxed max-w-lg ${isRTL ? 'text-right text-start' : 'text-left tracking-tight font-black'}`}>
                                            {isRTL 
                                                ? (settings.mission_ar || "تقدم المؤسسة برامج ومشاريع خيرية تهدف إلى تمكين الأمة...")
                                                : (settings.mission_en || "The foundation provides charitable programs and projects aimed at empowering the nation...")}
                                        </p>
                                    </div>

                                </div>

                                {/* Image Side */}
                                <div className="lg:w-1/2 relative order-2 mt-8 lg:mt-0">
                                    <div className="relative rounded-3xl overflow-hidden shadow-2xl shadow-slate-300/60 aspect-[4/5] md:aspect-[3/4] lg:aspect-[4/5] w-full">
                                        <img src="/images/about_us_children.png" alt="About Ijmaa" className="w-full h-full object-cover" />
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

                        {/* PROJECTS SECTION (Wheel Designs) */}
                        <section className="py-20 relative z-10 overflow-hidden w-full">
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
                                    <p className="text-slate-500 text-base md:text-lg max-w-2xl mx-auto leading-relaxed font-bold">
                                        {isRTL 
                                            ? 'سبعة مسارات رئيسية تتكامل فيها جهودنا لبناء حياة أفضل ومستقبل مشرق للمجتمعات المحتاجة.' 
                                            : 'Seven main tracks where our efforts integrate to build a better life and bright future for communities in need.'}
                                    </p>
                                </div>

                                {/* Projects Wheel */}
                                <div className="hidden lg:flex relative w-full max-w-[750px] h-[700px] mx-auto items-center justify-center mt-8 mb-12">
                                    <div className="absolute w-[300px] h-[300px] rounded-full bg-white border-4 border-[#2563EB] shadow-2xl flex flex-col items-center justify-center p-6 z-20">
                                        <img src="/images/logo/Ijma-logo.png" alt="Ijmaa Foundation" className="h-20 w-auto mb-4 object-contain" />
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
                                    {projects.slice(0, 7).map((proj, idx) => (
                                        <div key={idx} className="w-full sm:w-[calc(50%-12px)] bg-white rounded-2xl p-5 shadow-sm border border-slate-100 flex items-center gap-4 border-l-[6px] border-l-[#16A34A]">
                                            <h3 className={`font-bold text-[#0F172A] ${isRTL ? 'text-right' : 'text-left'}`}>{isRTL ? proj.title_ar : proj.title_en}</h3>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </section>

                        {/* Geographic Reach Section (Somalia Focus) */}
                        <section id="reach" className="py-14 bg-[#FAFAFA] relative z-10">
                            <div className="container mx-auto px-6 max-w-6xl">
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
                                                {reaches.map((region, idx) => (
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
                                            {/* Image Wrapper */}
                                            <div className="relative w-full max-w-[85%] md:max-w-[75%] mx-auto" dir="ltr">
                                                <img src="/images/regions-of-somalia-map.png" alt="Map of Somalia" className="w-full h-auto object-contain opacity-95 transition-transform duration-700 hover:scale-[1.03]" />
                                            </div>
                                        </div>

                                        {/* Floating Card matched precisely */}
                                        <div className={`absolute -bottom-4 ${isRTL ? 'left-4 lg:-left-8' : 'right-4 lg:-right-8'} bg-white rounded-[2rem] p-5 md:p-6 shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] border border-slate-50 w-[90%] md:w-auto md:min-w-[320px] z-10`}>

                                            <div className={`flex flex-row items-center gap-4 mb-4 ${isRTL ? 'justify-end' : 'justify-start'}`}>
                                                <div className={`flex flex-col ${isRTL ? 'items-end text-right' : 'items-start text-left'}`}>
                                                    <div className="font-black text-[#0F172A] text-2xl md:text-[28px] leading-none mb-1">{isRTL ? '٦ ولايات' : '6 States'}</div>
                                                    <div className="text-slate-400 font-bold text-[13px]">{isRTL ? 'نغطي الصومال' : 'Covering Somalia'}</div>
                                                </div>
                                                {/* Blank rounded light blue shape */}
                                                <div className="w-10 h-10 md:w-12 md:h-12 rounded-2xl bg-[#F0F9FF]"></div>
                                            </div>
                                            <p className={`text-slate-500 text-[13px] font-semibold leading-relaxed mt-2 ${isRTL ? 'text-right' : 'text-left'}`}>
                                                {isRTL ? 'من بنادر إلى بونتلاند، نعمل على إيصال الأمل أينما كان.' : 'From Benadir to Puntland, we work to deliver hope wherever it is.'}
                                            </p>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </section>

                        {/* TEAM SECTION */}
                        <section className="py-20 relative z-10 bg-white">
                            <div className="container mx-auto px-6 max-w-6xl">
                                <div className="text-center mb-16">
                                    <div className="inline-flex px-3 py-1 rounded-full bg-green-50 border border-green-200/70 text-[#16A34A] text-[13px] font-semibold mb-3">
                                        {isRTL ? 'فريق العمل' : 'Our Team'}
                                    </div>
                                    <h2 className={`text-2xl md:text-[36px] font-black text-[#0F172A] leading-tight tracking-tight mb-4 ${!isRTL && 'font-rajdhani'}`}>
                                        {isRTL ? 'قيادة التغيير' : 'Leading Change'}
                                    </h2>
                                </div>
                                
                                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
                                    {teamMembers.map((member, idx) => (
                                        <TeamMember 
                                            key={idx}
                                            name={isRTL ? member.name_ar : member.name_en}
                                            role={isRTL ? member.role_ar : member.role_en}
                                            placeholderClass="bg-slate-50"
                                        />
                                    ))}
                                </div>
                            </div>
                        </section>

                        {/* PARTNERS SECTION */}

                    {/* PARTNERS SECTION (Charity Work Partners) */}
                    <div className="w-full bg-[#f4f6f9] py-10 md:py-16 mt-16 md:mt-24 border-t border-b border-gray-100">
                        <style>{`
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
                        `}</style>
                        <div className="container mx-auto px-6 mb-10 mt-2 flex flex-col items-center">
                            <h2 className={`text-3xl md:text-4xl font-black text-[#1e2e4a] text-center tracking-tight mb-4 ${!isRTL && 'font-rajdhani'}`}>
                                {isRTL ? "شركاء العمل الخيري" : "Charity Work Partners"}
                            </h2>
                            <p className="text-slate-500 text-base md:text-lg max-w-3xl mx-auto text-center leading-relaxed font-bold">
                                {isRTL 
                                    ? (settings.partners_desc_ar || "نعتز بشراكتنا مع مؤسسات وجمعيات رائدة...")
                                    : (settings.partners_desc_en || "We are proud of our partnerships with leading institutions...")}
                            </p>
                        </div>

                        <div className="w-full relative overflow-hidden pb-8 pt-2" dir="ltr">
                            <div className="animate-logo-marquee">
                                {[...partners, ...partners].map((partner, idx) => (
                                    <div key={idx} className="px-2 md:px-3">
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
                    </div>
                </main>

                <Footer isRTL={isRTL} settings={settings} />
            </div>
        );
    };

    const root = ReactDOM.createRoot(document.getElementById('about-page'));
    root.render(<AboutPage />);
</script>
@endpush
@endsection
