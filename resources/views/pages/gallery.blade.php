@extends('layouts.frontend')

@section('title', 'معرض الصور | مؤسسة الإجماع للأعمال الإنسانية')

@section('content')
<div id="gallery-page"></div>

@push('scripts')
@include('components.react-scripts')
<script type="text/babel">
    const { useState, useEffect, useRef } = React;
    const useLanguage = window.useLanguage;
    const LucideIcon = window.LucideIcon;
    const SocialIcon = window.SocialIcon;
    const Header = window.Header;
    const Footer = window.Footer;

    const GalleryPage = () => {
        const [language, toggleLanguage] = useLanguage();
        const isRTL = language === 'ar';
        const [settings] = useState(@json($settings));
        const [navProjects] = useState(@json($navProjects));
        const [images] = useState(@json($images));
        const [selectedImage, setSelectedImage] = useState(null);

        return (
            <div className={`min-h-screen relative font-sans ${isRTL ? 'font-cairo' : 'font-rajdhani'}`} dir={isRTL ? 'rtl' : 'ltr'}>
                <Header isRTL={isRTL} toggleLanguage={toggleLanguage} settings={settings} navProjects={navProjects} />
                
                <main className="pt-40 md:pt-48 pb-24 bg-[#FAFAFA]">
                    {/* Page Header */}
                    <div className="container mx-auto px-6 text-center max-w-4xl mb-16 mt-16">
                        <div className="inline-flex px-4 py-1.5 rounded-full bg-green-50 border border-green-200/70 text-[#16A34A] text-[13px] font-bold mb-5 shadow-sm">
                            {isRTL ? 'معرض الصور' : 'Photo Gallery'}
                        </div>
                        <h1 className={`text-4xl md:text-5xl lg:text-6xl font-black mb-6 text-[#0F172A] leading-tight ${!isRTL && 'font-rajdhani tracking-tighter'}`}>
                            {isRTL ? 'لقطات من الميدان' : 'Snapshots from the Field'}
                        </h1>
                        <p className="text-slate-500 text-lg md:text-xl leading-relaxed font-medium mb-6">
                            {isRTL 
                                ? 'نوثق أثر عطائكم ولحظات الأمل التي نصنعها معاً في مختلف مناطق الصومال.'
                                : 'Documenting the impact of your giving and the moments of hope we create together across various regions of Somalia.'}
                        </p>
                        <div className="w-24 h-1.5 bg-gradient-to-r from-green-500 to-blue-500 rounded-full mx-auto"></div>
                    </div>

                    {/* Gallery Grid */}
                    <div className="container mx-auto px-6 max-w-7xl">
                        {images && images.length > 0 ? (
                            <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                                {images.map((img, idx) => (
                                    <div 
                                        key={idx}
                                        onClick={() => setSelectedImage(img)}
                                        className="group relative aspect-square rounded-2xl overflow-hidden cursor-pointer shadow-sm hover:shadow-2xl transition-all duration-300"
                                    >
                                        <img 
                                            src={img.url} 
                                            alt={isRTL ? img.title : img.title_en}
                                            className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                            loading="lazy"
                                        />
                                        <div className="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                                            <div className="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                                <div className="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white mb-3">
                                                    <LucideIcon name="zoom-in" size={20} />
                                                </div>
                                                <h3 className="text-white font-bold text-lg leading-snug line-clamp-2">
                                                    {isRTL ? img.title : img.title_en}
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        ) : (
                            <div className="text-center py-20 bg-white rounded-3xl border border-slate-100 shadow-sm">
                                <LucideIcon name="image" size={48} className="mx-auto text-slate-300 mb-4" />
                                <h3 className="text-xl font-bold text-[#0F172A] mb-2">{isRTL ? 'لا توجد صور حالياً' : 'No images available'}</h3>
                                <p className="text-slate-500">{isRTL ? 'سيتم إضافة صور الميدان قريباً.' : 'Field images will be added soon.'}</p>
                            </div>
                        )}
                    </div>
                </main>

                {/* Lightbox Modal */}
                {selectedImage && (
                    <div className="fixed inset-0 z-[100] flex items-center justify-center bg-black/95 backdrop-blur-sm p-4 md:p-8">
                        <button 
                            onClick={() => setSelectedImage(null)}
                            className="absolute top-6 right-6 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-colors z-10"
                        >
                            <LucideIcon name="x" size={24} />
                        </button>
                        
                        <div className="relative w-full max-w-5xl max-h-full flex flex-col items-center">
                            <img 
                                src={selectedImage.url} 
                                alt={isRTL ? selectedImage.title : selectedImage.title_en}
                                className="max-w-full max-h-[80vh] object-contain rounded-lg shadow-2xl"
                            />
                            <div className="mt-6 text-center max-w-2xl">
                                <h3 className="text-white text-xl md:text-2xl font-bold leading-relaxed">
                                    {isRTL ? selectedImage.title : selectedImage.title_en}
                                </h3>
                            </div>
                        </div>
                    </div>
                )}

                <Footer isRTL={isRTL} settings={settings} />
            </div>
        );
    };

    const root = ReactDOM.createRoot(document.getElementById('gallery-page'));
    root.render(<GalleryPage />);
</script>
@endpush

@endsection
