@extends('layouts.frontend')

@section('title', 'الأخبار | مؤسسة الإجماع للأعمال الإنسانية')

@section('content')
<div id="news-page"></div>

@push('scripts')
@include('components.react-scripts')
<script type="text/babel">
    const { useState, useEffect, useRef } = React;
    const useLanguage = window.useLanguage;
    const LucideIcon = window.LucideIcon;
    const SocialIcon = window.SocialIcon;
    const Header = window.Header;
    const Footer = window.Footer;

    const NewsPage = () => {
        const [language, toggleLanguage] = useLanguage();
        const isRTL = language === 'ar';
        const [settings] = useState(@json($settings));
        const [navProjects] = useState(@json($navProjects));
        const [newsList] = useState(@json($newsList));

        return (
            <div className={`min-h-screen relative font-sans ${isRTL ? 'font-cairo' : 'font-rajdhani'}`} dir={isRTL ? 'rtl' : 'ltr'}>
                <Header isRTL={isRTL} toggleLanguage={toggleLanguage} settings={settings} navProjects={navProjects} />
                
                <main className="pt-40 md:pt-44 pb-20">
                    <div className="container mx-auto px-6">
                        <div className="text-center mb-16 max-w-4xl mx-auto mt-16">
                            <div className="inline-flex px-4 py-1.5 rounded-full bg-green-50 border border-green-200/70 text-[#16A34A] text-[13px] font-bold mb-5 shadow-sm">
                                {isRTL ? 'الأخبار والفعاليات' : 'News & Events'}
                            </div>
                            <h1 className={`text-4xl md:text-5xl lg:text-6xl font-black mb-5 leading-tight text-[#0F172A] ${!isRTL && 'font-rajdhani tracking-tighter'}`}>
                                {isRTL ? 'آخر الأخبار' : 'Latest News'}
                            </h1>
                            <p className="text-slate-500 text-lg md:text-xl max-w-2xl mx-auto leading-relaxed font-medium mb-6">
                                {isRTL 
                                    ? 'كن على اطلاع دائم بآخر مستجداتنا الميدانية وأخبار مشاريعنا الإنسانية في مختلف أنحاء الصومال.'
                                    : 'Stay updated with our latest field developments and humanitarian project news across Somalia.'}
                            </p>
                            <div className="w-24 h-1.5 bg-gradient-to-r from-green-500 to-blue-500 rounded-full mx-auto"></div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            {newsList.map((news, idx) => (
                                <a key={idx} href={`/news/${news.id}`} className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group flex flex-col">
                                    <div className="relative h-52 overflow-hidden">
                                        <img src={`/storage/${news.image}`} className="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt={news.title_en} />
                                    </div>
                                    <div className="p-6">
                                        <div className="flex justify-between items-center mb-4">
                                            <span className="text-slate-400 text-xs">{new Date(news.created_at).toLocaleDateString()}</span>
                                            <span className="px-3 py-1 bg-green-50 text-ijmaa-green rounded-full text-xs font-bold">{isRTL ? news.category_ar : news.category_en}</span>
                                        </div>
                                        <h3 className="text-xl font-black mb-3 group-hover:text-ijmaa-green transition-colors">{isRTL ? news.title_ar : news.title_en}</h3>
                                        <div className="text-ijmaa-green font-bold text-sm">{isRTL ? 'اقرأ المزيد' : 'Read More'} →</div>
                                    </div>
                                </a>
                            ))}
                        </div>
                    </div>
                </main>

                <Footer isRTL={isRTL} settings={settings} />
            </div>
        );
    };

    const root = ReactDOM.createRoot(document.getElementById('news-page'));
    root.render(<NewsPage />);
</script>
@endpush
@endsection
