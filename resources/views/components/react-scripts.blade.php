@verbatim
<script type="text/babel">
    const { useState, useEffect, useRef } = React;

    const LucideIcon = ({ name, className = '', size = 24, strokeWidth = 2, color = 'currentColor' }) => {
        const iconMap = {
            'heart': 'fa-solid fa-heart',
            'globe': 'fa-solid fa-globe',
            'users': 'fa-solid fa-users',
            'target': 'fa-solid fa-bullseye',
            'quote': 'fa-solid fa-quote-right',
            'mail': 'fa-solid fa-envelope',
            'phone': 'fa-solid fa-phone',
            'bell': 'fa-solid fa-bell',
            'search': 'fa-solid fa-search',
            'menu': 'fa-solid fa-bars',
            'x': 'fa-solid fa-xmark',
            'chevron-down': 'fa-solid fa-chevron-down',
            'arrow-left': 'fa-solid fa-arrow-left',
            'arrow-right': 'fa-solid fa-arrow-right',
            'arrow-up': 'fa-solid fa-arrow-up',
            'calendar': 'fa-solid fa-calendar',
            'user': 'fa-solid fa-user',
            'download': 'fa-solid fa-download',
            'eye': 'fa-solid fa-eye',
            'file-text': 'fa-solid fa-file-lines',
            'map-pin': 'fa-solid fa-map-pin',
            'layout-dashboard': 'fa-solid fa-table-columns',
            'briefcase': 'fa-solid fa-briefcase',
            'newspaper': 'fa-solid fa-newspaper',
            'monitor': 'fa-solid fa-desktop',
            'handshake': 'fa-solid fa-handshake',
            'image': 'fa-solid fa-image',
            'shield-check': 'fa-solid fa-shield-halved',
            'settings': 'fa-solid fa-gear',
            'log-out': 'fa-solid fa-right-from-bracket',
            'layers': 'fa-solid fa-layer-group',
            'droplets': 'fa-solid fa-droplet'
        };

        const faClass = iconMap[name] || 'fa-solid fa-question';
        
        return (
            <i 
                className={faClass + " " + className} 
                style={{ fontSize: size, width: size, textAlign: 'center', color: color }}
            ></i>
        );
    };

    const SocialIcon = ({ name, icon, url, size = '14px', className = '' }) => {
        if (!url || url === '#' || url === '') return null;
        const isHeader = size === '14px';
        const baseClass = isHeader 
            ? "w-7 h-7 rounded-full bg-white/10 flex items-center justify-center hover:bg-white hover:text-[#16A34A] transition-all duration-300 hover:scale-110 shadow-sm"
            : "w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-[#16A34A] hover:text-white transition-all border border-white/10 hover:scale-110 shadow-lg shadow-black/20";
        
        let iconClass = icon.includes('fa-') ? icon : 'fa-' + icon;
        // Fix for X (Twitter) icon if needed
        if (icon === 'x-twitter') iconClass = 'fa-x-twitter';
        
        return (
            <a href={url} target="_blank" className={baseClass + " " + className} title={name}>
                <i className={"fa-brands " + iconClass} style={{ fontSize: size }}></i>
            </a>
        );
    };

    // Global Language Persistence Logic
    const useLanguage = () => {
        const [language, setLangState] = useState(localStorage.getItem('ijmaa_lang') || 'ar');
        
        useEffect(() => {
            const isRTL = language === 'ar';
            document.documentElement.setAttribute('lang', language);
            document.documentElement.setAttribute('dir', isRTL ? 'rtl' : 'ltr');
            
            // Adjust body font based on language
            if (isRTL) {
                document.body.classList.add('font-cairo');
                document.body.classList.remove('font-rajdhani');
            } else {
                document.body.classList.add('font-rajdhani');
                document.body.classList.remove('font-cairo');
            }

            localStorage.setItem('ijmaa_lang', language);
        }, [language]);

        const toggleLanguage = () => {
            setLangState(prev => prev === 'ar' ? 'en' : 'ar');
        };

        return [language, toggleLanguage];
    };

    const Header = ({ isRTL, toggleLanguage, settings, navProjects }) => {
        const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
        const [mobileProjectsOpen, setMobileProjectsOpen] = useState(false);

        return (
            <div className="fixed top-0 left-0 w-full z-50 flex flex-col transition-all duration-300 shadow-sm">
                
                {/* Backdrop for Mobile Menu */}
                <div 
                    className={`fixed inset-0 bg-[#0F172A]/60 backdrop-blur-sm z-[998] transition-opacity duration-300 ${
                        mobileMenuOpen ? 'opacity-100 pointer-events-auto' : 'opacity-0 pointer-events-none'
                    }`}
                    onClick={() => setMobileMenuOpen(false)}
                />

                {/* Mobile Menu Drawer */}
                <div 
                    className={`fixed top-0 bottom-0 w-[320px] max-w-[85vw] bg-white z-[999] shadow-2xl transition-transform duration-300 ease-in-out flex flex-col ${
                        isRTL 
                            ? 'right-0 font-cairo' 
                            : 'left-0 font-rajdhani'
                    } ${
                        isRTL 
                            ? (mobileMenuOpen ? 'translate-x-0' : 'translate-x-full') 
                            : (mobileMenuOpen ? 'translate-x-0' : '-translate-x-full')
                    }`}
                >
                    {/* Drawer Header */}
                    <div className="p-5 flex items-center justify-between border-b border-slate-100">
                        <div className="flex items-center">
                            {settings.site_logo ? (
                                <img 
                                    src={settings.site_logo.startsWith('branding/') ? `/storage/${settings.site_logo}` : `/${settings.site_logo}`} 
                                    alt="Ijmaa Foundation" 
                                    className="h-10 w-auto object-contain" 
                                />
                            ) : (
                                <img src="/images/logo/Ijma-logo.png" alt="Ijmaa Foundation" className="h-10 w-auto object-contain" />
                            )}
                        </div>
                        <button 
                            onClick={() => setMobileMenuOpen(false)} 
                            className="p-2 text-slate-500 hover:text-[#16A34A] rounded-xl hover:bg-slate-50 transition-colors"
                        >
                            <LucideIcon name="x" size={24} />
                        </button>
                    </div>

                    {/* Drawer Content */}
                    <div className="flex-1 overflow-y-auto px-6 py-6 flex flex-col gap-3">
                        {[
                            { ar: 'الرئيسية', en: 'Home', href: '/' },
                            { ar: 'من نحن', en: 'About', href: '/about' },
                            { ar: 'المشاريع', en: 'Projects', href: '/projects', isDynamic: true },
                            { ar: 'الأخبار', en: 'News', href: '/news' },
                            { ar: 'معرض الصور', en: 'Gallery', href: '/gallery' },
                            { ar: 'تواصل معنا', en: 'Contact', href: '/contact' },
                        ].map((item, i) => {
                            if (item.isDynamic && navProjects && navProjects.length > 0) {
                                return (
                                    <div key={i} className="flex flex-col gap-2">
                                        <button 
                                            onClick={() => setMobileProjectsOpen(!mobileProjectsOpen)}
                                            className="flex items-center justify-between w-full text-[18px] font-extrabold text-slate-800 hover:text-[#16A34A] py-2 transition-colors text-start"
                                        >
                                            <span>{isRTL ? item.ar : item.en}</span>
                                            <LucideIcon 
                                                name="chevron-down" 
                                                size={16} 
                                                className={`transition-transform duration-200 opacity-60 ${mobileProjectsOpen ? 'rotate-180' : ''}`} 
                                            />
                                        </button>
                                        
                                        <div className={`transition-all duration-300 overflow-hidden ${
                                            mobileProjectsOpen ? 'max-h-[500px] opacity-100 mb-2' : 'max-h-0 opacity-0 pointer-events-none'
                                        }`}>
                                            <div className={`ps-4 border-slate-100 flex flex-col gap-3 pt-2 pb-1 ${isRTL ? 'border-r-2 pe-4' : 'border-l-2 ps-4'}`}>
                                                {navProjects.map((proj, j) => (
                                                    <a 
                                                        key={j} 
                                                        href={`/projects/${proj.slug}`}
                                                        className="text-base font-bold text-slate-600 hover:text-[#16A34A] transition-colors"
                                                    >
                                                        {isRTL ? proj.title_ar : proj.title_en}
                                                    </a>
                                                ))}
                                                <a 
                                                    href="/projects"
                                                    className="text-base font-black text-[#16A34A] transition-colors"
                                                >
                                                    {isRTL ? 'عرض جميع المشاريع ←' : 'View All Projects →'}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                );
                            }

                            return (
                                <a 
                                    key={i} 
                                    href={item.href} 
                                    className="text-[18px] font-extrabold text-slate-800 hover:text-[#16A34A] py-2 transition-colors"
                                >
                                    {isRTL ? item.ar : item.en}
                                </a>
                            );
                        })}

                        <div className="border-t border-slate-100 my-4 pt-4">
                            <button 
                                onClick={() => {
                                    toggleLanguage();
                                    setMobileMenuOpen(false);
                                }}
                                className="flex items-center gap-3 w-full py-2 text-slate-800 hover:text-[#16A34A] font-extrabold text-base transition-colors"
                            >
                                <LucideIcon name="globe" size={20} className="text-[#16A34A]" />
                                <span>{isRTL ? 'English' : 'العربية'}</span>
                            </button>
                        </div>
                        
                        <button className="bg-[#16A34A] text-white w-full px-6 py-3.5 rounded-xl font-bold shadow-lg shadow-green-500/20 hover:bg-[#15803D] active:scale-95 transition-all flex items-center justify-center gap-2 mt-2">
                            <LucideIcon name="heart" size={18} />
                            <span>{isRTL ? 'تبرع الآن' : 'Donate Now'}</span>
                        </button>
                    </div>

                    {/* Drawer Footer */}
                    <div className="p-6 border-t border-slate-100 bg-slate-50 flex flex-col gap-4">
                        <div className="flex justify-center gap-4">
                            <SocialIcon name="facebook" icon="fa-facebook" url={settings['facebook_url']} size="16px" />
                            <SocialIcon name="twitter" icon="fa-x-twitter" url={settings['twitter_url']} size="16px" />
                            <SocialIcon name="instagram" icon="fa-instagram" url={settings['instagram_url']} size="16px" />
                            <SocialIcon name="youtube" icon="fa-youtube" url={settings['youtube_url']} size="16px" />
                            <SocialIcon name="linkedin" icon="fa-linkedin" url={settings['linkedin_url']} size="16px" />
                        </div>
                        <div className="text-center text-xs text-slate-400 font-bold">
                            {settings['contact_email'] || 'info@ijmaa.org'}
                        </div>
                    </div>
                </div>

                {/* Top Bar (Two Rows) */}
                <div className="text-white flex flex-col text-sm shadow-sm" dir={isRTL ? 'rtl' : 'ltr'}>
                    {/* Row 1: Bismillah (Hidden on very small screens) */}
                    <div className="bg-[#0F172A] hidden sm:flex justify-center items-center py-1.5 border-b border-white/5">
                        <span className="font-cairo font-bold tracking-widest text-[14px] md:text-[16px] text-white/95">
                            بِسْمِ ٱللَّٰهِ ٱلرَّحْمَٰنِ ٱلرَّحِيمِ
                        </span>
                    </div>
                    
                    {/* Row 2: Contact & Social */}
                    <div className="bg-[#16A34A] flex flex-col md:flex-row items-center justify-between px-4 md:px-12 py-2 gap-2 md:gap-0">
                        {/* Contact Info */}
                        <div className="flex flex-wrap justify-center items-center gap-4 md:gap-6 font-bold opacity-100">
                            <a href={`mailto:${settings['contact_email'] || 'info@ijmaa.org'}`} className="flex items-center gap-2 hover:text-white/80 transition-colors text-[12px] md:text-[13px]">
                                <LucideIcon name="mail" size={14} strokeWidth={2.5} />
                                <span>{settings['contact_email'] || 'info@ijmaa.org'}</span>
                            </a>
                            <a href={`tel:${settings['contact_phone'] || '+252 123 456 789'}`} className="flex items-center gap-2 hover:text-white/80 transition-colors text-[12px] md:text-[13px]" dir="ltr">
                                <LucideIcon name="phone" size={14} strokeWidth={2.5} />
                                <span>{settings['contact_phone'] || '+252 123 456 789'}</span>
                            </a>
                        </div>

                        {/* Social Media */}
                        <div className="flex items-center gap-4 md:gap-5">
                            <SocialIcon name="facebook" icon="fa-facebook" url={settings['facebook_url']} />
                            <SocialIcon name="twitter" icon="fa-x-twitter" url={settings['twitter_url']} />
                            <SocialIcon name="instagram" icon="fa-instagram" url={settings['instagram_url']} />
                            <SocialIcon name="youtube" icon="fa-youtube" url={settings['youtube_url']} />
                            <SocialIcon name="linkedin" icon="fa-linkedin" url={settings['linkedin_url']} />
                        </div>
                    </div>
                </div>

                {/* Main Header */}
                <header className="w-full bg-white border-b border-black/5" dir={isRTL ? 'rtl' : 'ltr'}>
                    <div className="w-full px-4 md:px-12 flex items-center justify-between" style={ { paddingTop: '16px', paddingBottom: '16px' }}>
                        
                        <div className="flex items-center gap-4 flex-1 justify-start order-1">
                            <a href="/" className="inline-block transition-transform hover:scale-105">
                                {settings.site_logo ? (
                                    <img 
                                        src={settings.site_logo.startsWith('branding/') ? `/storage/${settings.site_logo}` : `/${settings.site_logo}`} 
                                        alt="Ijmaa Foundation" 
                                        className="h-14 md:h-20 w-auto object-contain" 
                                    />
                                ) : (
                                    <img src="/images/logo/Ijma-logo.png" alt="Ijmaa Foundation" className="h-14 md:h-20 w-auto object-contain" />
                                )}
                            </a>
                        </div>

                        {/* Center: Navigation Menu */}
                        <nav className="hidden lg:flex items-center gap-10 flex-[2] justify-center order-2">
                            {[
                                { ar: 'الرئيسية', en: 'Home', href: '/' },
                                { ar: 'من نحن', en: 'About', href: '/about' },
                                { ar: 'المشاريع', en: 'Projects', href: '/projects', isDynamic: true },
                                { ar: 'الأخبار', en: 'News', href: '/news' },
                                { ar: 'معرض الصور', en: 'Gallery', href: '/gallery' },
                                { ar: 'تواصل معنا', en: 'Contact', href: '/contact' },
                            ].map((item, i) => (
                                <div key={i} className="relative group py-2">
                                    <a 
                                        href={item.href} 
                                        className="text-[18px] font-semibold text-[#0F172A] hover:text-[#16A34A] transition-all flex items-center gap-1.5"
                                    >
                                        {isRTL ? item.ar : item.en}
                                        {item.isDynamic && navProjects && navProjects.length > 0 && (
                                            <LucideIcon name="chevron-down" size={14} className="group-hover:rotate-180 transition-transform opacity-60" />
                                        )}
                                    </a>
                                    <span className="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-0.5 bg-[#16A34A] transition-all group-hover:w-full"></span>
                                    
                                    {item.isDynamic && navProjects && navProjects.length > 0 && (
                                        <div className={`absolute top-[90%] ${isRTL ? 'right-0' : 'left-0'} pt-4 hidden group-hover:block z-[100] min-w-[260px]`}>
                                            <div className="bg-white rounded-[1.5rem] shadow-[0_20px_50px_-15px_rgba(0,0,0,0.15)] border border-slate-100 overflow-hidden p-2 backdrop-blur-xl">
                                                {navProjects.map((proj, j) => (
                                                    <a 
                                                        key={j} 
                                                        href={`/projects/${proj.slug}`}
                                                        className={`block px-5 py-3.5 text-[15px] font-bold text-slate-600 hover:text-[#16A34A] hover:bg-green-50/70 rounded-xl transition-all ${isRTL ? 'text-right' : 'text-left'}`}
                                                    >
                                                        {isRTL ? proj.title_ar : proj.title_en}
                                                    </a>
                                                ))}
                                                <div className="border-t border-slate-100 mt-1 pt-1">
                                                    <a 
                                                        href="/projects"
                                                        className={`block px-5 py-3 text-[13px] font-bold text-[#16A34A] hover:bg-green-50/70 rounded-xl transition-all ${isRTL ? 'text-right' : 'text-left'}`}
                                                    >
                                                        {isRTL ? 'عرض جميع المشاريع ←' : 'View All Projects →'}
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    )}
                                </div>
                            ))}
                        </nav>

                        {/* Language & Donate */}
                        <div className="flex items-center gap-6 flex-1 justify-end order-3">
                            <div className="hidden lg:flex items-center gap-4">
                                <button 
                                    onClick={toggleLanguage} 
                                    className="flex items-center gap-2 px-4 py-2 rounded-xl text-[#0F172A] hover:bg-black/5 transition-all font-bold text-base border border-black/5"
                                >
                                    <LucideIcon name="globe" size={18} className="text-[#16A34A]" />
                                    {isRTL ? 'English' : 'العربية'}
                                </button>
                                <button className="bg-[#16A34A] text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-green-500/20 hover:bg-[#15803D] hover:-translate-y-0.5 transition-all flex items-center gap-2">
                                    <LucideIcon name="heart" size={18} />
                                    {isRTL ? 'تبرع الآن' : 'Donate Now'}
                                </button>
                            </div>

                            {/* Mobile Menu Button */}
                            <button className="lg:hidden p-2 text-[#0F172A]" onClick={() => setMobileMenuOpen(true)}>
                                <LucideIcon name="menu" size={32} />
                            </button>
                        </div>
                    </div>
                </header>
            </div>
        );
    };

    const Footer = ({ isRTL, settings }) => {
        return (
            <footer className="bg-[#0B1120] text-white pt-14 pb-10 relative overflow-hidden">
                {/* Decorative background elements */}
                <div className="absolute top-0 right-0 w-96 h-96 bg-[#16A34A]/5 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/2"></div>
                <div className="absolute bottom-0 left-0 w-96 h-96 bg-[#2563EB]/5 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/2"></div>

                <div className="container mx-auto px-6 md:px-12 relative z-10">
                    {/* Top Footer Grid */}
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 mb-14">
                        
                        <div className="lg:col-span-2">
                            <div className="mb-8">
                                <a href="/" className="inline-block transition-transform hover:opacity-80">
                                    {settings.site_logo ? (
                                        <img 
                                            src={settings.site_logo.startsWith('branding/') ? `/storage/${settings.site_logo}` : `/${settings.site_logo}`} 
                                            alt="Ijmaa Foundation" 
                                            className="h-16 md:h-24 w-auto object-contain" 
                                        />
                                    ) : (
                                        <img src="/images/logo/Ijma-logo-footer.png" alt="Ijmaa Foundation" className="h-16 md:h-24 w-auto object-contain" />
                                    )}
                                </a>
                            </div>
                            <p className="text-white/60 leading-relaxed text-lg mb-8 max-w-sm">
                                {isRTL 
                                    ? (settings['footer_desc_ar'] || 'مؤسسة رائدة في العمل الإنساني، نسعى لتمكين المجتمعات وبناء مستقبل يسوده الأمل والكرامة.') 
                                    : (settings['footer_desc_en'] || 'A leading humanitarian foundation, we strive to empower communities and build a future of hope and dignity.')}
                            </p>
                            <div className="flex gap-4">
                                <SocialIcon name="facebook" icon="fa-facebook" url={settings['facebook_url']} size="18px" />
                                <SocialIcon name="twitter" icon="fa-x-twitter" url={settings['twitter_url']} size="18px" />
                                <SocialIcon name="instagram" icon="fa-instagram" url={settings['instagram_url']} size="18px" />
                                <SocialIcon name="youtube" icon="fa-youtube" url={settings['youtube_url']} size="18px" />
                                <SocialIcon name="linkedin" icon="fa-linkedin" url={settings['linkedin_url']} size="18px" />
                            </div>
                        </div>

                        {/* Link Columns */}
                        {[
                            {
                                title: isRTL ? 'المؤسسة' : 'Foundation',
                                links: [
                                    { ar: 'رسالتنا', en: 'Our Mission', href: '/about' },
                                    { ar: 'فريقنا', en: 'Our Team', href: '/about' },
                                    { ar: 'التقارير', en: 'Reports', href: '/reports' },
                                    { ar: 'الشركاء', en: 'Partners', href: '/#partners' }
                                ]
                            },
                            {
                                title: isRTL ? 'البرامج' : 'Programs',
                                links: [
                                    { ar: 'التعليم', en: 'Education', href: '/projects' },
                                    { ar: 'الصحة', en: 'Health', href: '/projects' },
                                    { ar: 'الإغاثة', en: 'Relief', href: '/projects' },
                                    { ar: 'التنمية', en: 'Development', href: '/projects' }
                                ]
                            },
                            {
                                title: isRTL ? 'شارك معنا' : 'Join Us',
                                links: [
                                    { ar: 'تبرع', en: 'Donate', href: '/contact' },
                                    { ar: 'تطوع', en: 'Volunteer', href: '/contact' },
                                    { ar: 'شراكات', en: 'Partnerships', href: '/contact' },
                                    { ar: 'حملات', en: 'Campaigns', href: '/news' }
                                ]
                            }
                        ].map((col, idx) => (
                            <div key={idx}>
                                <h4 className="text-xl font-bold mb-6 text-white">{col.title}</h4>
                                <ul className="space-y-4">
                                    {col.links.map((link, lIdx) => (
                                        <li key={lIdx}>
                                            <a href={link.href} className="text-white/50 hover:text-[#16A34A] transition-colors font-medium">
                                                {isRTL ? link.ar : link.en}
                                            </a>
                                        </li>
                                    ))}
                                </ul>
                            </div>
                        ))}
                    </div>
                    {/* Contact Info - Borderless Layout */}
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-12 py-12 border-y border-white/5 mb-12">
                        <div className="flex items-center gap-6">
                            <div className="text-[#16A34A]">
                                <LucideIcon name="mail" size={28} />
                            </div>
                            <div>
                                <div className="text-xs font-bold text-white/30 uppercase tracking-[0.2em] mb-1">{isRTL ? 'راسلنا' : 'Email Us'}</div>
                                <div className="font-bold text-xl text-white/90">{settings['contact_email'] || 'info@ijmaa.org'}</div>
                            </div>
                        </div>
                        <div className="flex items-center gap-6">
                            <div className="text-blue-500">
                                <LucideIcon name="phone" size={28} />
                            </div>
                            <div>
                                <div className="text-xs font-bold text-white/30 uppercase tracking-[0.2em] mb-1">{isRTL ? 'اتصل بنا' : 'Call Us'}</div>
                                <div className="font-bold text-xl text-white/90" dir="ltr">{settings['contact_phone'] || '+252 123 456 789'}</div>
                            </div>
                        </div>
                        <div className="flex items-center gap-6">
                            <div className="text-[#DB2777]">
                                <LucideIcon name="map-pin" size={28} />
                            </div>
                            <div>
                                <div className="text-xs font-bold text-white/30 uppercase tracking-[0.2em] mb-1">{isRTL ? 'موقعنا' : 'Location'}</div>
                                <div className="font-bold text-xl text-white/90">{isRTL ? (settings['location_ar'] || 'مقديشو، الصومال') : (settings['location_en'] || 'Mogadishu, Somalia')}</div>
                            </div>
                        </div>
                    </div>

                    {/* Bottom Bar */}
                    <div className="flex flex-col md:flex-row justify-between items-center gap-6">
                        <div className="text-white/40 font-bold order-2 md:order-1">
                            © 2026 {isRTL ? 'مؤسسة الإجماع للأعمال الإنسانية. جميع الحقوق محفوظة.' : 'Ijmaa Foundation. All Rights Reserved.'}
                        </div>
                        <div className="flex gap-8 order-1 md:order-2">
                            <a href="#" className="text-white/40 hover:text-white font-bold transition-colors">{isRTL ? 'سياسة الخصوصية' : 'Privacy Policy'}</a>
                            <a href="#" className="text-white/40 hover:text-white font-bold transition-colors">{isRTL ? 'شروط الخدمة' : 'Terms of Service'}</a>
                        </div>
                    </div>
                </div>

                {/* Back to Top */}
                <button 
                    onClick={() => window.scrollTo({ top: 0, behavior: 'smooth' })}
                    className={`fixed bottom-8 ${isRTL ? 'left-8' : 'right-8'} w-14 h-14 bg-[#16A34A] text-white rounded-full flex items-center justify-center shadow-2xl hover:scale-110 transition-all z-40 animate-bounce active:scale-95`}
                >
                    <LucideIcon name="arrow-up" size={28} strokeWidth={2.5} />
                </button>
            </footer>
        );
    };

    // Expose all shared components globally so separate babel script blocks can access them
    window.useLanguage = useLanguage;
    window.LucideIcon = LucideIcon;
    window.SocialIcon = SocialIcon;
    window.Header = Header;
    window.Footer = Footer;
</script>
@endverbatim
