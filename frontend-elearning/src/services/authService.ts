import api from './api';

type LoginData = {
  email: string;
  motDePass: string;
};

type RegisterData = {
  personne: {
    nom: string;
    prenom: string;
    adresse: string;
    telephone: string;
    dateNaissance: string;
  };
  compte: {
    email: string;
    motDePasse: string;
    role: string;
  };
  roleSpecific?: Record<string, any>;
};

export async function login(data: LoginData) {
  const response = await api.post('/login', data);
  return response.data;
}

export async function register(data: RegisterData) {
  const response = await api.post('/register', data);
  return response.data;
}
