import { createContext, useContext, useState, useEffect } from "react";
import api from "../../services/api";

interface User {
  id: number;
  name: string;
  email: string;
  role: string;
}

interface AuthContextType {
  user: User | null;
  isAuthenticated: boolean;
  login: (email: string, motDePass: string) => Promise<void>;
  logout: () => void;
}

const AuthContext = createContext<AuthContextType | undefined>(undefined);

export const AuthProvider = ({ children }: { children: React.ReactNode }) => {
  const [user, setUser] = useState<User | null>(() => {
    const storedUser = localStorage.getItem("user");
    return storedUser ? JSON.parse(storedUser) : null;
  });
  const [token, setToken] = useState<string | null>(
    localStorage.getItem("token")
  );

  useEffect(() => {
    if (token) {
      api.defaults.headers.common["Authorization"] = `Bearer ${token}`;
      fetchUser();
    }
  }, [token]);

  const fetchUser = async () => {
    try {
      const response = await api.get("/user");
      const userData = {
        id: response.data.id,
        name: `${response.data.nom} ${response.data.prenom}`,
        email: response.data.email,
        role: response.data.role,
        personne_id: response.data.personne_id,
      };
      setUser(userData);
      localStorage.setItem("user", JSON.stringify(userData));
    } catch (error) {
      console.error("Error fetching user:", error);
      logout();
    }
  };

  const login = async (email: string, motDePass: string) => {
    try {
      const response = await api.post("/login", { email, motDePass });
      const { token } = response.data;

      // Save the token
      localStorage.setItem("token", token);
      setToken(token);
      api.defaults.headers.common["Authorization"] = `Bearer ${token}`;

      // Now fetch the user info
      const userResponse = await api.get("/user");
      const userData = {
        id: userResponse.data.id,
        name: `${userResponse.data.nom} ${userResponse.data.prenom}`,
        email: userResponse.data.email,
        role: userResponse.data.role,
        personne_id: userResponse.data.personne_id,
      };
      setUser(userData);
      localStorage.setItem("user", JSON.stringify(userData));

    } catch (error) {
      console.error("Login error:", error);
      throw error;
    }
  };

  const logout = () => {
    localStorage.removeItem("token");
    localStorage.removeItem("user");
    delete api.defaults.headers.common["Authorization"];
    setUser(null);
    setToken(null);
  };

  return (
    <AuthContext.Provider
      value={{ user, isAuthenticated: !!user, login, logout }}
    >
      {children}
    </AuthContext.Provider>
  );
};

export const useAuth = (): AuthContextType => {
  const context = useContext(AuthContext);
  if (context === undefined) {
    throw new Error("useAuth must be used within an AuthProvider");
  }
  return context;
};
