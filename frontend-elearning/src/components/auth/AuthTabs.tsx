import { useTranslation } from 'react-i18next';

type Props = {
  active: 'login' | 'register';
  onChange: (tab: 'login' | 'register') => void;
};

export default function AuthTabs({ active, onChange }: Props) {
  const { t } = useTranslation();
  return (
    <div className="flex w-full bg-orange-300 rounded-full p-1 mb-6 shadow-md">
      <button
        onClick={() => onChange('login')}
        className={`w-1/2 py-2 rounded-full font-semibold transition 
          ${active === 'login'
            ? 'bg-orange-400 text-white shadow'
            : 'text-gray-700 hover:bg-orange-400'}`}
      >
        {t('login')}
      </button>
      <button
        onClick={() => onChange('register')}
        className={`w-1/2 py-2 rounded-full font-semibold transition 
          ${active === 'register'
            ? 'bg-orange-400 text-white shadow'
            : 'text-gray-700 hover:bg-orange-400'}`}
      >
        {t('register')}
      </button>
    </div>
  );
}
