import { BrowserRouter, Routes, Route } from 'react-router-dom';
import AuthPage from '../pages/AuthPage';
import LandingPage from '../pages/LandingPage';
import { AuthProvider } from '../components/hooks/UseAuth';
import ProtectedRoute from '../components/auth/ProtectedRoute';
import MembershipPage from '../pages/MembershipPage';
import CheckoutPage from '../pages/CheckoutPage';
import AdminPage from '../pages/AdminPage';
import TuteurPage from '../pages/TuteurPage';
import Maintenance from "../components/systemSettings/Maintenance";


import AdminDashboard from '../pages/admin/Dashboard';
import 'bootstrap/dist/css/bootstrap.min.css'; //for ez bootstrap tableaux (filtering / pagination / sorting ...)

import UnauthorizedPage from '../pages/UnauthorizedPage';
import NotFoundPage from '../pages/NotFoundPage';


export default function AppRouter() {
  return (
    <AuthProvider>

    <BrowserRouter>
      <Routes>


        {/* Maintenance page */}
        <Route path="/maintenance" element={<Maintenance />} />


        {/* Page d'authentification avec tabs */}
        <Route path="/auth" element={<AuthPage />} />


        {/* Redirection racine */}
        <Route path="/" element={<LandingPage/>} />

        <Route path="/membership" element={
          <ProtectedRoute>
            <MembershipPage/>
          </ProtectedRoute>
        }/>

        <Route path="/checkout" element={
          <ProtectedRoute>
            <CheckoutPage />
          </ProtectedRoute>
          }
        />


        <Route path="/admin" element={
          <ProtectedRoute roles={["admin"]}>
            <AdminPage />
          </ProtectedRoute>
          } 
        />

        <Route
           path="/tuteur"
           element={
             <ProtectedRoute roles={["tuteur"]}>
               <TuteurPage />
             </ProtectedRoute>
           }
        />
        
        <Route path="/unauthorized" element={<UnauthorizedPage />} />

         <Route path="*" element={<NotFoundPage />} />


      </Routes>
    </BrowserRouter>
    </AuthProvider>
  );
}
