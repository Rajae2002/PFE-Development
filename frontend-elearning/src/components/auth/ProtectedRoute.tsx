import { Navigate } from 'react-router-dom';
import { useAuth } from '../hooks/UseAuth';

interface ProtectedRouteProps {
  children: JSX.Element;
  roles?:string[];
}

export default function ProtectedRoute({ children, roles }: ProtectedRouteProps) {
  const { isAuthenticated, user } = useAuth();

  if (!isAuthenticated) {
    return <Navigate to="/auth" replace />;
  }

  if (roles && user && !roles.includes(user.role)){
    return <Navigate to="/unauthorized" replace />;
  }
  return children;
}
