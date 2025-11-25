import { Trans, useTranslation } from 'react-i18next';
import { useNavigate } from 'react-router-dom';
import Navbar from '../components/landing/NavBar';
import i18n from '../i18n';

export default function LandingPage() {
  const { t } = useTranslation();
  const isRTL = i18n.language === 'ar';
  const navigate = useNavigate();

  const scrollToSection = (id: string) => {
    const section = document.getElementById(id);
    if (section) {
      section.scrollIntoView({ behavior: 'smooth' });
    }
  };

  return (
    <div className="min-h-screen font-sans overflow-hidden " dir={isRTL ? 'rtl' : 'ltr'}>
      {/* Navbar */}
      <Navbar scrollToSection={scrollToSection} />

      {/* Hero Section */}
      <section id="hero" className="min-h-screen flex flex-col-reverse lg:flex-row items-center justify-between px-8 py-12 text-white" style={{ backgroundColor: '#F48C06' }}>
        <div className="lg:w-1/2 space-y-4">
          <h1 className="text-4xl lg:text-5xl font-bold">{t('online_easy')}</h1>
          <p><Trans i18nKey="hero_description" components={[<strong />]} /></p>
          <button onClick={() => navigate('/auth')} className="px-6 py-3 bg-white text-orange-600 rounded-full font-semibold hover:bg-orange-100">{t('join')}</button>
        </div>
        <div className="lg:w-1/2">
          <img src="/images/hero-character.png" alt="Hero" className="w-full max-w-sm mx-auto" />
        </div>
      </section>

      {/* Stats */}
      <section className=" grid grid-cols-2 md:grid-cols-4 text-center py-12 text-orange-800 bg-white">
        <div><h2 className="text-2xl font-bold">15K+</h2><p>{t('students')}</p></div>
        <div><h2 className="text-2xl font-bold">90%</h2><p>{t('success_rate')}</p></div>
        <div><h2 className="text-2xl font-bold">35</h2><p>{t('main_questions')}</p></div>
        <div><h2 className="text-2xl font-bold">26</h2><p>{t('teacher_experts')}</p></div>
      </section>

      {/* Features */}
      <section id="about" className="py-12 px-6 text-center">
        <h3 className="text-xl font-semibold text-orange-500 mb-4"><Trans i18nKey="platform_intro" components={[<strong />]} /></h3>
      </section>
      <section id="blog" className="py-12 px-6 text-center">
        <div className="grid md:grid-cols-3 gap-6 max-w-6xl mx-auto">
          <div className="bg-white p-6 rounded shadow"><h4 className="font-bold mb-2">{t('billing')}</h4><p>{t('billing_text')}</p></div>
          <div className="bg-white p-6 rounded shadow"><h4 className="font-bold mb-2">{t('scheduling')}</h4><p>{t('scheduling_text')}</p></div>
          <div className="bg-white p-6 rounded shadow"><h4 className="font-bold mb-2">{t('tracking')}</h4><p>{t('tracking_text')}</p></div>
        </div>
      </section>

      {/* Explore Packs */}
      <section id="courses" className="py-12 px-6 bg-blue-50">
        <h3 className="text-xl font-bold text-center mb-6">{t('explore_packs')}</h3>
        <div className="max-w-4xl mx-auto space-y-8">
          {["Gold", "VIP", "Standard"].map((pack) => (
            <div key={pack} className="bg-white p-4 rounded shadow">
              <h4 className="text-lg font-bold mb-2">{pack}</h4>
              <div className="flex gap-4 items-center">
                <img src={`/assets/${pack.toLowerCase()}.svg`} alt={pack} className="w-20 h-20 rounded" />
                <div>
                  <p className="font-semibold">{t(`pack_titles.${pack}`)}</p>
                  <p className="text-sm text-gray-600">{t('pack_description')}</p>
                  <button
                    onClick={() => navigate('/membership')}
                    className="mt-2 px-4 py-1 border border-orange-500 text-orange-500 rounded-full text-sm hover:bg-orange-50"
                  >
                    {t('explore')}
                  </button>
                </div>
              </div>
            </div>
          ))}
        </div>
      </section>

      {/* Testimonials */}
      <section id="testimonials" className="py-12 px-6 text-center">
        <h3 className="text-xl font-bold mb-6">{t('testimonials_title')}</h3>
        <div className="max-w-xl mx-auto">
          <img src="/images/jb.webp" alt="User" className="w-24 h-24 rounded-full mx-auto mb-4" />
          <blockquote className="italic text-gray-600">“{t('testimonial_text')}”</blockquote>
          <p className="font-semibold mt-2">Hamid</p>
        </div>
      </section>
    </div>
  );
}
