import { useState } from 'react';
import { useTranslation } from 'react-i18next';
import FormInput from '../forms/FormInput';
import { useAuth } from '../hooks/UseAuth'; // <-- use your context
import { useNavigate } from 'react-router-dom';

export default function LoginForm() {
  const { t } = useTranslation();
  const { login } = useAuth(); // <-- use login from context
  const navigate = useNavigate();

  const [formData, setFormData] = useState({ email: '', motDePass: '' });

  const handleChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const { name, value } = e.target;
    setFormData((prev) => ({ ...prev, [name]: value }));
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      await login(formData.email, formData.motDePass); // <-- use context login
      alert(t('login_success'));
      navigate('/');
    } catch (error) {
      alert(t('network_error') + error);
    }
  };

  return (
    <form onSubmit={handleSubmit} className="space-y-4">
      <FormInput
        type="email"
        name="email"
        value={formData.email}
        onChange={handleChange}
        placeholder={t('email')}
        required
      />
      <FormInput
        type="password"
        name="motDePass"
        value={formData.motDePass}
        onChange={handleChange}
        placeholder={t('password')}
        required
      />
      <button
        type="submit"
        className="w-full bg-orange-400 text-white font-bold py-2 rounded-full hover:bg-orange-500"
      >
        {t('login')}
      </button>
    </form>
  );
}
