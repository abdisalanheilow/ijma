@extends('layouts.frontend')

@section('title', $article->title_ar . ' | مؤسسة الإجماع للأعمال الإنسانية')

@section('content')
<div id="news-single-page"></div>

@push('scripts')
@include('components.react-scripts')
<script type="text/babel">
    const { useState, useEffect, useRef } = React;
    const useLanguage = window.useLanguage;
    const LucideIcon = window.LucideIcon;
    const SocialIcon = window.SocialIcon;
    const Header = window.Header;
    const Footer = window.Footer;

    const NewsSinglePage = () => {
        const [language, toggleLanguage] = useLanguage();
        const isRTL = language === 'ar';
        const [settings] = useState(@json($settings));
        const [navProjects] = useState(@json($navProjects));
        const [article] = useState(@json($article));
        const [related] = useState(@json($related));

        const formatDate = (dateStr) => {
            return new Date(dateStr).toLocaleDateString(isRTL ? 'ar-EG' : 'en-US', {
                day: 'numeric', month: 'long', year: 'numeric'
            });
        };

        const contentStyle = {whiteSpace: 'pre-wrap', lineHeight: '1.9', fontSize: '1.1rem', color: '#374151'};

        return (
            <div className={`min-h-screen relative font-sans ${isRTL ? 'font-cairo' : 'font-rajdhani'}`} dir={isRTL ? 'rtl' : 'ltr'}>
                <Header isRTL={isRTL} toggleLanguage={toggleLanguage} settings={settings} navProjects={navProjects} />

                <main className="pt-40 md:pt-44 pb-20">
                    <div className="container mx-auto px-6 max-w-5xl mt-8">

                        {/* Back link */}
                        <a href="/news" className="inline-flex items-center gap-2 text-[#16A34A] font-bold text-sm mb-10 hover:underline">
                            <svg xmlns="http://www.w3.org/2000/svg" className={`w-4 h-4 ${isRTL ? '' : 'rotate-180'}`} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
                                <path strokeLinecap="round" strokeLinejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                            {isRTL ? 'العودة إلى الأخبار' : 'Back to News'}
                        </a>

                        {/* Category + Date */}
                        <div className="flex items-center gap-3 mb-5">
                            <span className="px-4 py-1.5 bg-green-50 text-[#16A34A] rounded-full text-xs font-black uppercase border border-green-100">
                                {isRTL ? article.category_ar : article.category_en}
                            </span>
                            <span className="text-slate-400 text-sm font-medium">
                                {formatDate(article.published_at || article.created_at)}
                            </span>
                        </div>

                        {/* Title */}
                        <h1 className={`text-3xl md:text-4xl lg:text-5xl font-black text-[#0F172A] leading-tight mb-8 ${!isRTL && 'font-rajdhani tracking-tight'}`}>
                            {isRTL ? article.title_ar : article.title_en}
                        </h1>

                        {/* Hero image */}
                        {article.image && (
                            <div className="w-full h-80 md:h-[480px] rounded-[2rem] overflow-hidden mb-10 shadow-xl">
                                <img
                                    src={`/storage/${article.image}`}
                                    alt={isRTL ? article.title_ar : article.title_en}
                                    className="w-full h-full object-cover"
                                />
                            </div>
                        )}

                        {/* Article content */}
                        <div className="prose prose-lg max-w-none text-slate-700 leading-relaxed text-lg">
                            <p style={contentStyle}>
                                {isRTL ? article.content_ar : article.content_en}
                            </p>
                        </div>

                        {/* Divider */}
                        <div className="w-full h-px bg-slate-100 my-16"></div>

                        {/* Related articles */}
                        {related.length > 0 && (
                            <div>
                                <h2 className={`text-2xl font-black text-[#0F172A] mb-8 ${!isRTL && 'font-rajdhani tracking-tight'}`}>
                                    {isRTL ? 'أخبار ذات صلة' : 'Related Articles'}
                                </h2>
                                <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    {related.map((item, idx) => (
                                        <a key={idx} href={`/news/${item.id}`} className="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group flex flex-col">
                                            <div className="relative h-44 overflow-hidden">
                                                {item.image ? (
                                                    <img src={`/storage/${item.image}`} className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt={item.title_en} />
                                                ) : (
                                                    <div className="w-full h-full bg-slate-100 flex items-center justify-center text-slate-300">
                                                        <svg xmlns="http://www.w3.org/2000/svg" className="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1.5} d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M14 8h.01M6 4h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2z" /></svg>
                                                    </div>
                                                )}
                                            </div>
                                            <div className="p-5">
                                                <span className="text-slate-400 text-xs block mb-2">{formatDate(item.created_at)}</span>
                                                <h3 className="font-black text-[#0F172A] text-base leading-snug group-hover:text-[#16A34A] transition-colors">
                                                    {isRTL ? item.title_ar : item.title_en}
                                                </h3>
                                            </div>
                                        </a>
                                    ))}
                                </div>
                            </div>
                        )}
                    </div>
                </main>

                <Footer isRTL={isRTL} settings={settings} />
            </div>
        );
    };

    const root = ReactDOM.createRoot(document.getElementById('news-single-page'));
    root.render(<NewsSinglePage />);
</script>
@endpush
@endsection
