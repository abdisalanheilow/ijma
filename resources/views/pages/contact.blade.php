@extends('layouts.frontend')

@section('title', 'تواصل معنا | مؤسسة الإجماع للأعمال الإنسانية')

@section('content')
<div id="contact-page"></div>

@push('scripts')
@include('components.react-scripts')
<script type="text/babel">
    const { useState, useEffect, useRef } = React;
    const useLanguage = window.useLanguage;
    const LucideIcon = window.LucideIcon;
    const SocialIcon = window.SocialIcon;
    const Header = window.Header;
    const Footer = window.Footer;

    const ContactPage = () => {
        const [language, toggleLanguage] = useLanguage();
        const isRTL = language === 'ar';
        const [settings] = useState(@json($settings));
        const [navProjects] = useState(@json($navProjects));

        return (
            <div className={`min-h-screen relative font-sans bg-[#FAFAFA] ${isRTL ? 'font-cairo' : 'font-rajdhani'}`} dir={isRTL ? 'rtl' : 'ltr'}>
                <Header isRTL={isRTL} toggleLanguage={toggleLanguage} settings={settings} navProjects={navProjects} />
                
                <main className="pt-40 md:pt-44 pb-24">
                    <div className="container mx-auto px-6 max-w-7xl">
                        
                        {/* Header Section */}
                        <div className="text-center mb-16 max-w-3xl mx-auto mt-16">
                            <div className="inline-flex px-4 py-1.5 rounded-full bg-blue-50 border border-blue-200/70 text-[#2563EB] text-[13px] font-bold mb-5 shadow-sm">
                                {isRTL ? 'تواصل معنا' : 'Get in Touch'}
                            </div>
                            <h1 className={`text-4xl md:text-5xl lg:text-6xl font-black mb-6 text-[#0F172A] leading-tight ${!isRTL && 'font-rajdhani tracking-tighter'}`}>
                                {isRTL ? 'نحن هنا للإجابة على استفساراتك' : 'We are here to answer your questions'}
                            </h1>
                            <p className="text-slate-500 text-lg md:text-xl leading-relaxed font-medium mb-6">
                                {isRTL 
                                    ? 'سواء كنت ترغب في التبرع، أو التطوع، أو لديك استفسار حول مشاريعنا، لا تتردد في التواصل معنا. فريقنا متواجد دائماً لخدمتك.'
                                    : 'Whether you want to donate, volunteer, or have a question about our projects, do not hesitate to contact us. Our team is always here to help.'}
                            </p>
                            <div className="w-24 h-1.5 bg-gradient-to-r from-green-500 to-blue-500 rounded-full mx-auto"></div>
                        </div>

                        <div className="flex flex-col lg:flex-row gap-10 lg:gap-16">
                            
                            {/* Contact Info Cards */}
                            <div className="lg:w-1/3 flex flex-col gap-6">
                                <div className="bg-white rounded-3xl p-8 shadow-[0_20px_50px_-15px_rgba(0,0,0,0.05)] border border-slate-100 flex items-start gap-6 hover:-translate-y-1 transition-transform">
                                    <div className="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center text-[#16A34A] flex-shrink-0">
                                        <LucideIcon name="map-pin" size={28} />
                                    </div>
                                    <div>
                                        <div className="text-sm text-slate-400 font-bold mb-1">{isRTL ? 'المكتب الرئيسي' : 'Main Office'}</div>
                                        <div className="font-black text-[#0F172A] text-lg leading-snug">
                                            {isRTL ? (settings['location_ar'] || 'الصومال، مقديشو') : (settings['location_en'] || 'Somalia, Mogadishu')}
                                        </div>
                                    </div>
                                </div>
                                
                                <div className="bg-white rounded-3xl p-8 shadow-[0_20px_50px_-15px_rgba(0,0,0,0.05)] border border-slate-100 flex items-start gap-6 hover:-translate-y-1 transition-transform">
                                    <div className="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-[#2563EB] flex-shrink-0">
                                        <LucideIcon name="phone" size={28} />
                                    </div>
                                    <div>
                                        <div className="text-sm text-slate-400 font-bold mb-1">{isRTL ? 'اتصل بنا' : 'Call Us'}</div>
                                        <div className="font-black text-[#0F172A] text-xl" dir="ltr">
                                            {settings['contact_phone'] || '+252 61 000 000'}
                                        </div>
                                    </div>
                                </div>
                                
                                <div className="bg-white rounded-3xl p-8 shadow-[0_20px_50px_-15px_rgba(0,0,0,0.05)] border border-slate-100 flex items-start gap-6 hover:-translate-y-1 transition-transform">
                                    <div className="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center text-[#9333EA] flex-shrink-0">
                                        <LucideIcon name="mail" size={28} />
                                    </div>
                                    <div>
                                        <div className="text-sm text-slate-400 font-bold mb-1">{isRTL ? 'البريد الإلكتروني' : 'Email Us'}</div>
                                        <div className="font-black text-[#0F172A] text-lg" dir="ltr">
                                            {settings['contact_email'] || 'info@ijmaa.org'}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {/* Contact Form */}
                            <div className="lg:w-2/3">
                                <div className="bg-white p-8 md:p-12 rounded-[2.5rem] shadow-[0_30px_60px_-15px_rgba(0,0,0,0.08)] border border-slate-100 relative overflow-hidden">
                                    <div className="absolute top-0 right-0 w-64 h-64 bg-green-50 rounded-full blur-[80px] -z-10 translate-x-1/2 -translate-y-1/2"></div>
                                    
                                    <h2 className="text-3xl font-black text-[#0F172A] mb-8 relative z-10">{isRTL ? 'أرسل رسالة مباشرة' : 'Send a Direct Message'}</h2>
                                    
                                    <form className="space-y-6 relative z-10">
                                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div className="space-y-2">
                                                <label className="text-sm font-bold text-[#0F172A] ml-1">{isRTL ? 'الاسم الكامل' : 'Full Name'}</label>
                                                <div className="relative">
                                                    <div className={`absolute inset-y-0 start-0 ps-4 flex items-center pointer-events-none text-slate-400`}>
                                                        <LucideIcon name="user" size={18} />
                                                    </div>
                                                    <input 
                                                        type="text" 
                                                        placeholder={isRTL ? 'محمد أحمد' : 'John Doe'} 
                                                        className={`w-full bg-slate-50 border border-slate-200 rounded-2xl py-4 ps-12 pe-4 text-[#0F172A] font-medium placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#16A34A]/20 focus:border-[#16A34A] transition-all`}
                                                    />
                                                </div>
                                            </div>
                                            <div className="space-y-2">
                                                <label className="text-sm font-bold text-[#0F172A] ml-1">{isRTL ? 'البريد الإلكتروني' : 'Email Address'}</label>
                                                <div className="relative">
                                                    <div className={`absolute inset-y-0 start-0 ps-4 flex items-center pointer-events-none text-slate-400`}>
                                                        <LucideIcon name="mail" size={18} />
                                                    </div>
                                                    <input 
                                                        type="email" 
                                                        placeholder="email@example.com" 
                                                        dir="ltr"
                                                        className={`w-full bg-slate-50 border border-slate-200 rounded-2xl py-4 !pl-12 pr-4 text-left text-[#0F172A] font-medium placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#16A34A]/20 focus:border-[#16A34A] transition-all`}
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div className="space-y-2">
                                            <label className="text-sm font-bold text-[#0F172A] ml-1">{isRTL ? 'الموضوع' : 'Subject'}</label>
                                            <div className="relative">
                                                <div className={`absolute inset-y-0 start-0 ps-4 flex items-center pointer-events-none text-slate-400`}>
                                                    <LucideIcon name="message-square" size={18} />
                                                </div>
                                                <input 
                                                    type="text" 
                                                    placeholder={isRTL ? 'استفسار عن التبرع' : 'Donation Inquiry'} 
                                                    className={`w-full bg-slate-50 border border-slate-200 rounded-2xl py-4 ps-12 pe-4 text-[#0F172A] font-medium placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#16A34A]/20 focus:border-[#16A34A] transition-all`}
                                                />
                                            </div>
                                        </div>

                                        <div className="space-y-2">
                                            <label className="text-sm font-bold text-[#0F172A] ml-1">{isRTL ? 'نص الرسالة' : 'Message Body'}</label>
                                            <textarea 
                                                placeholder={isRTL ? 'اكتب رسالتك هنا...' : 'Write your message here...'} 
                                                className="w-full bg-slate-50 border border-slate-200 rounded-2xl p-5 text-[#0F172A] font-medium placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#16A34A]/20 focus:border-[#16A34A] transition-all min-h-[160px] resize-y"
                                            ></textarea>
                                        </div>
                                        
                                        <button 
                                            type="button"
                                            className="bg-[#16A34A] text-white w-full sm:w-auto px-10 py-4 rounded-2xl font-black text-lg hover:bg-[#15803d] hover:shadow-lg hover:-translate-y-1 transition-all flex items-center justify-center gap-3"
                                        >
                                            <span>{isRTL ? 'إرسال الرسالة' : 'Send Message'}</span>
                                            <LucideIcon name={isRTL ? 'send' : 'send'} size={20} className={isRTL ? 'rotate-180' : ''} />
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </main>

                <Footer isRTL={isRTL} settings={settings} />
            </div>
        );
    };

    const root = ReactDOM.createRoot(document.getElementById('contact-page'));
    root.render(<ContactPage />);
</script>
@endpush
@endsection
