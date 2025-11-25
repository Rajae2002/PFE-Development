import axios from 'axios';

const api = axios.create({

  baseURL: 'http://localhost:8000/api/v1',

  headers: {
    'Content-Type': 'application/json',
  },
});


// Maintenance guard (redirect non admin users on 503 from backend)
api.interceptors.response.use(
  (response) => response,
  (error) => {
    const status = error?.response?.status;

    if (status === 503 && window.location.pathname !== '/maintenance') {
      window.location.replace('/maintenance');
      return new Promise(() => {});
    }

    return Promise.reject(error);
  }
);

// get token -> attach it when exists -> send it to backend to check if user is admin -> bypass maintenance else block
api.interceptors.request.use((config) => {
    const token = localStorage.getItem('token');
    if (token) {
        config.headers = config.headers ?? {};
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

export default api;
