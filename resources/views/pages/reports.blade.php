@extends('layouts.frontend')

@section('title', 'التقارير | مؤسسة الإجماع للأعمال الإنسانية')

@section('content')
<div id="reports-page"></div>

@push('scripts')
@include('components.react-scripts')
<script type="text/babel">
    const { useState, useEffect, useRef } = React;
    const useLanguage = window.useLanguage;
    const LucideIcon = window.LucideIcon;
    const SocialIcon = window.SocialIcon;
    const Header = window.Header;
    const Footer = window.Footer;

    const ReportsPage = () => {
        const [language, toggleLanguage] = useLanguage();
        const isRTL = language === 'ar';
        const [settings] = useState(@json($settings));
        const [navProjects] = useState(@json($navProjects));
        const [reports] = useState(@json($reports));

        return (
            <div className={`min-h-screen relative font-sans ${isRTL ? 'font-cairo' : 'font-rajdhani'}`} dir={isRTL ? 'rtl' : 'ltr'}>
                <Header isRTL={isRTL} toggleLanguage={toggleLanguage} settings={settings} navProjects={navProjects} />
                
                <main className="pt-32 md:pt-48 pb-20">
                    <div className="container mx-auto px-6">
                        <div className="text-center mb-16">
                            <h1 className="text-4xl md:text-5xl font-black text-[#0F172A] mb-4">
                                {isRTL ? 'التقارير والشفافية' : 'Reports & Transparency'}
                            </h1>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                            {reports.map((report, idx) => (
                                <div key={idx} className="bg-white border border-slate-100 p-6 rounded-3xl shadow-lg flex flex-col items-center text-center">
                                    <div className="w-14 h-14 rounded-2xl bg-slate-50 flex items-center justify-center text-ijmaa-blue mb-6">
                                        {report.thumbnail 
                                            ? <img src={`/storage/${report.thumbnail}`} className="w-full h-full object-cover rounded-xl" />
                                            : <LucideIcon name="file-text" size={30} />
                                        }
                                    </div>
                                    <h4 className="text-lg font-bold mb-2">{isRTL ? report.title_ar : report.title_en}</h4>
                                    <div className="text-slate-400 text-xs mb-5">{report.year} • {report.size}</div>
                                    <a href={`/storage/${report.file_path}`} target="_blank" className="text-ijmaa-blue font-bold text-sm uppercase tracking-wider hover:underline">
                                        {isRTL ? 'تحميل PDF' : 'Download PDF'}
                                    </a>
                                </div>
                            ))}
                        </div>
                    </div>
                </main>

                <Footer isRTL={isRTL} settings={settings} />
            </div>
        );
    };

    const root = ReactDOM.createRoot(document.getElementById('reports-page'));
    root.render(<ReportsPage />);
</script>
@endpush
@endsection
