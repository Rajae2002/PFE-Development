import { useEffect, useState } from 'react';
import { useTranslation } from 'react-i18next';
import AuthTabs from '../components/auth/AuthTabs';
import LoginForm from '../components/auth/LoginForm';
import RegisterForm from '../components/auth/RegisterForm';
import LanguageSwitcher from '../components/auth/LanguageSwitcher';

const images = ['/images/quran.jpg', '/images/boy.jpg', '/images/image.png'];

export default function AuthPage() {
  const [activeTab, setActiveTab] = useState<'login' | 'register'>('login');
  const [imageIndex, setImageIndex] = useState(0);
  const { i18n } = useTranslation();
  const { t } = useTranslation();

  useEffect(() => {
    const interval = setInterval(() => {
      setImageIndex((prev) => (prev === images.length - 1 ? 0 : prev + 1));
    }, 5000);
    return () => clearInterval(interval);
  }, []);

  useEffect(() => {
    document.documentElement.dir = i18n.language === 'ar' ? 'rtl' : 'ltr';
  }, [i18n.language]);

  return (
   <div className="flex min-h-screen bg-white">
            <div className="hidden md:flex md:w-1/2  bg-cover bg-center transition-all duration-500 relative" 
                style={{  backgroundImage: `url(${images[imageIndex]})`, backgroundBlendMode : 'multiply'}}>
                <div className="absolute bottom-0 left-0 right-0 p-8">
                <div className="text-left text-white p-8 bg-black bg-opacity-10 rounded-xl place-content-end">
                    <h1 className="text-5xl font-bold mb-4">{t("arrisala")}</h1>
                    <p>{t("dar")}</p>
                </div>
                </div>
            </div>


  {/* Formulaire centré */}
  <div className="w-full md:w-1/2 flex items-center justify-center p-6">
    <div className="w-full max-w-md">
      <LanguageSwitcher />
      <AuthTabs active={activeTab} onChange={setActiveTab} />
      <div className="mt-6">
        {activeTab === 'login' ? <LoginForm /> : <RegisterForm />}
      </div>
    </div>
  </div>
</div>

  );
}
