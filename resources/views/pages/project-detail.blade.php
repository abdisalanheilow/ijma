@extends('layouts.frontend')

@section('title')
    {{ $project->title_ar }} | مؤسسة الإجماع للأعمال الإنسانية
@endsection

@section('content')
<div id="project-detail-page"></div>

@push('scripts')
@include('components.react-scripts')
<script type="text/babel">
    const { useState, useEffect, useRef } = React;
    const useLanguage = window.useLanguage;
    const LucideIcon = window.LucideIcon;
    const SocialIcon = window.SocialIcon;
    const Header = window.Header;
    const Footer = window.Footer;

    const ProjectDetailPage = () => {
        const [language, toggleLanguage] = useLanguage();
        const isRTL = language === 'ar';
        const [settings] = useState(@json($settings));
        const [navProjects] = useState(@json($navProjects));
        const [project] = useState(@json($project));

        const meta = (() => { try { return JSON.parse(project.meta_data || '{}'); } catch(e) { return {}; } })();
        
        // Use a default gradient if none is mapped, but try to infer from project category or id
        const gradients = [
            ['#2563EB', '#1d4ed8'],
            ['#16A34A', '#15803d'],
            ['#7c3aed', '#6d28d9'],
            ['#dc2626', '#b91c1c'],
            ['#0891b2', '#0e7490'],
            ['#d97706', '#b45309'],
            ['#be185d', '#9d174d'],
        ];
        const colorIndex = project.id ? (project.id % gradients.length) : 1;
        const [g1, g2] = gradients[colorIndex];

        return (
            <div className={`min-h-screen relative font-sans bg-[#FAFAFA] ${isRTL ? 'font-cairo' : 'font-rajdhani'}`} dir={isRTL ? 'rtl' : 'ltr'}>
                <Header isRTL={isRTL} toggleLanguage={toggleLanguage} settings={settings} navProjects={navProjects} />
                
                <main className="pt-28 md:pt-36 pb-24">
                    {/* Hero Section */}
                    <div className="relative overflow-hidden bg-[#0F172A] text-white py-24 md:py-32">
                        <div className="absolute inset-0 z-0">
                            <div className="absolute inset-0 bg-gradient-to-r from-black/80 to-transparent z-10"></div>
                            <div className="w-full h-full bg-slate-900 opacity-50 relative">
                                {/* Abstract background shapes using the gradient */}
                                <div className="absolute -top-[20%] -right-[10%] w-[60%] lg:w-[40%] aspect-square rounded-full blur-[120px]" style={ { background: g1, opacity: 0.15 } }></div>
                                <div className="absolute -bottom-[20%] -left-[10%] w-[50%] lg:w-[30%] aspect-square rounded-full blur-[100px]" style={ { background: g2, opacity: 0.2 } }></div>
                                <div className="absolute top-[20%] left-[20%] w-[30%] lg:w-[20%] aspect-square rounded-full blur-[80px] bg-white opacity-5"></div>
                            </div>
                        </div>

                        <div className="container mx-auto px-6 relative z-20">
                            <div className="max-w-4xl">
                                <div className="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 text-white/90 text-sm font-bold mb-6 backdrop-blur-md">
                                    <LucideIcon name="target" size={16} />
                                    {isRTL ? project.category_ar : project.category_en}
                                </div>
                                <h1 className={`text-4xl md:text-5xl md:leading-[1.4] lg:text-7xl lg:leading-[1.2] font-black mb-6 ${!isRTL && 'font-rajdhani tracking-tighter'}`}>
                                    {isRTL ? project.title_ar : project.title_en}
                                </h1>
                                <p className="text-xl md:text-2xl text-white/80 font-medium leading-relaxed max-w-2xl">
                                    {isRTL 
                                        ? "نعمل على إحداث تأثير إيجابي ومستدام من خلال هذا المشروع، لتوفير الدعم اللازم لمن هم في أمس الحاجة إليه." 
                                        : "We work to create a positive and sustainable impact through this project, providing necessary support to those in dire need."}
                                </p>
                            </div>
                        </div>
                    </div>

                    {/* Content Section */}
                    <div className="container mx-auto px-6 max-w-7xl -mt-10 relative z-30">
                        <div className="flex flex-col lg:flex-row gap-8 lg:gap-12">
                            
                            {/* Main Content */}
                            <div className="lg:w-2/3">
                                <div className="bg-white rounded-3xl p-8 md:p-12 shadow-[0_20px_50px_-15px_rgba(0,0,0,0.05)] border border-slate-100 mb-8">
                                    <h2 className="text-3xl font-black text-[#0F172A] mb-6 inline-flex items-center gap-4">
                                        <div className="p-3 rounded-2xl bg-slate-50 text-[#16A34A]">
                                            <LucideIcon name="info" size={28} />
                                        </div>
                                        {isRTL ? 'تفاصيل المشروع' : 'Project Details'}
                                    </h2>
                                    
                                    <div className="prose prose-lg max-w-none prose-p:text-slate-500 prose-p:leading-[1.9] prose-p:font-medium">
                                        <p className="text-xl mb-6">
                                            {isRTL ? project.description_ar : project.description_en}
                                        </p>
                                        <p>
                                            {isRTL 
                                                ? "تقوم مؤسسة الإجماع بتنفيذ هذا المشروع بعناية فائقة، مستندة إلى دراسات ميدانية دقيقة لضمان وصول الدعم إلى مستحقيه الفعليين. نحن نؤمن بأن كل مساهمة تصنع فارقاً حقيقياً."
                                                : "Ijmaa Foundation implements this project with utmost care, based on accurate field studies to ensure support reaches its rightful beneficiaries. We believe every contribution makes a real difference."}
                                        </p>
                                    </div>
                                </div>

                                {/* Impact Stats */}
                                <div className="grid grid-cols-1 sm:grid-cols-3 gap-6">
                                    {[
                                        { val: '+10K', label: isRTL ? 'مستفيد سنوياً' : 'Beneficiaries/Yr', icon: 'users', color: 'text-blue-500', bg: 'bg-blue-50' },
                                        { val: '15', label: isRTL ? 'منطقة مغطاة' : 'Regions Covered', icon: 'map-pin', color: 'text-green-500', bg: 'bg-green-50' },
                                        { val: '100%', label: isRTL ? 'شفافية' : 'Transparency', icon: 'check-circle', color: 'text-purple-500', bg: 'bg-purple-50' },
                                    ].map((stat, i) => (
                                        <div key={i} className="bg-white rounded-[2rem] p-6 flex flex-col items-center justify-center text-center shadow-[0_15px_40px_-15px_rgba(0,0,0,0.05)] border border-slate-50 hover:-translate-y-1 transition-transform cursor-default">
                                            <div className={`w-14 h-14 rounded-2xl ${stat.bg} ${stat.color} flex items-center justify-center mb-4`}>
                                                <LucideIcon name={stat.icon} size={28} strokeWidth={2.5} />
                                            </div>
                                            <div className="text-3xl font-black text-[#0F172A] mb-1">{stat.val}</div>
                                            <div className="text-[14px] font-bold text-slate-400">{stat.label}</div>
                                        </div>
                                    ))}
                                </div>
                            </div>

                            {/* Sidebar Options */}
                            <div className="lg:w-1/3">
                                <div className="bg-white rounded-3xl p-8 shadow-[0_20px_50px_-15px_rgba(0,0,0,0.05)] border border-slate-100 sticky top-32">
                                    <h3 className="text-2xl font-black text-[#0F172A] mb-6">
                                        {isRTL ? 'كيف يمكنك المساعدة؟' : 'How can you help?'}
                                    </h3>
                                    <p className="text-slate-500 font-medium leading-relaxed mb-8">
                                        {isRTL 
                                            ? 'دعمك لهذا المشروع يساهم مباشرة في تحسين حياة الكثيرين. اختر الطريقة التي تناسبك للمساهمة.'
                                            : 'Your support for this project contributes directly to improving many lives. Choose how you would like to contribute.'}
                                    </p>
                                    
                                    <div className="flex flex-col gap-4">
                                        <button className="w-full bg-[#16A34A] text-white px-6 py-4 rounded-2xl font-bold text-lg hover:bg-[#15803d] transition-colors flex items-center justify-center gap-3 shadow-lg shadow-green-500/20">
                                            <LucideIcon name="heart" size={20} />
                                            {isRTL ? 'تبرع للمشروع الآن' : 'Donate to Project Now'}
                                        </button>
                                        <button className="w-full bg-slate-50 text-[#0F172A] border border-slate-200 px-6 py-4 rounded-2xl font-bold text-lg hover:bg-slate-100 transition-colors flex items-center justify-center gap-3">
                                            <LucideIcon name="share-2" size={20} />
                                            {isRTL ? 'شارك المشروع' : 'Share Project'}
                                        </button>
                                    </div>
                                    
                                    <div className="mt-8 pt-8 border-t border-slate-100">
                                        <div className="flex items-center gap-4">
                                            <div className="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                                                <LucideIcon name="phone-call" size={20} />
                                            </div>
                                            <div>
                                                <div className="text-[13px] font-bold text-slate-400 mb-1">{isRTL ? 'استفسارات ومزيد من التفاصيل' : 'Inquiries & More Details'}</div>
                                                <div className="text-[#0F172A] font-black text-lg" dir="ltr">{settings.contact_phone || '+252 61 0000000'}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>

                <Footer isRTL={isRTL} settings={settings} />
            </div>
        );
    };

    const root = ReactDOM.createRoot(document.getElementById('project-detail-page'));
    root.render(<ProjectDetailPage />);
</script>
@endpush
@endsection
