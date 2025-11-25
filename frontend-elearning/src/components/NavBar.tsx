import { useTranslation } from "react-i18next";
import LanguageSwitcher from "./landing/LanguageSwitcher";
import { useAuth } from "./hooks/UseAuth";
import { useNavigate } from "react-router-dom";
import { useState } from "react";
import i18n from "../i18n";

export default function Navbar() {
  const { t } = useTranslation();
  const isRTL = i18n.language === "ar";
  const { user, isAuthenticated, logout } = useAuth();
  const navigate = useNavigate();

  const [isDropdownOpen, setDropdownOpen] = useState(false);

  const handleLogout = () => {
    logout();
    navigate("/auth");
  };

  return (
    <header
      className="flex justify-between items-center p-6"
      style={{ backgroundColor: "#F48C06" }}
    >
      <div className="text-2xl font-bold text-white">
        <div className="w-12 h-12 bg-white rounded-sm transform rotate-45 overflow-hidden shadow-lg">
          <img
            src="/images/arissala.png"
            alt="Logo"
            className="w-full h-full object-contain transform -rotate-45"
          />
        </div>
      </div>
      <nav className="flex gap-6 items-center">
        <button
          onClick={() => navigate("/")}
          className="text-white hover:text-gray-100"
        >
          {t("home")}
        </button>
        <button
          onClick={() => navigate("/")}
          className="text-white hover:text-gray-100"
        >
          {t("courses")}
        </button>
        <button
          onClick={() => navigate("/")}
          className="text-white hover:text-gray-100"
        >
          {t("blog")}
        </button>
        <button
          onClick={() => navigate("/")}
          className="text-white hover:text-gray-100"
        >
          {t("aboutUs")}
        </button>
        {isAuthenticated && user?.role === "admin" && (
          <button
            onClick={() => navigate("/admin")}
            className="text-white hover:text-gray-100"
          >
            {t("dashboard")}
          </button>
        )}
        {isAuthenticated && user?.role === "tuteur" && (
          <button
            onClick={() => navigate("/tuteur")}
            className="text-white hover:text-gray-100"
          >
            {t("actions")}
          </button>
        )}
        <LanguageSwitcher />
        {isAuthenticated ? (
          <div className="relative">
            <button
              onClick={() => setDropdownOpen(!isDropdownOpen)}
              className="flex items-center gap-2 text-white focus:outline-none"
            >
              <span>{user?.name}</span>
              <svg
                className="w-4 h-4 ml-1"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  strokeWidth="2"
                  d="M19 9l-7 7-7-7"
                />
              </svg>
            </button>
            {isDropdownOpen && (
              <div
                className={`absolute mt-2 w-48 bg-white rounded-md shadow-lg py-2 z-20 ${
                  isRTL ? "left-0" : "right-0"
                }`}
              >
                <button
                  onClick={handleLogout}
                  className="block px-4 py-2 text-gray-800 hover:bg-orange-100 w-full text-left"
                >
                  {t("logout")}
                </button>
              </div>
            )}
          </div>
        ) : (
          <>
            <button
              onClick={() => navigate("auth")}
              className="px-4 py-2 rounded bg-white text-orange-600 font-semibold hover:bg-orange-100"
            >
              {t("login")}
            </button>
            <button
              onClick={() => navigate("/auth")}
              className="px-4 py-2 rounded bg-white text-orange-600 font-semibold hover:bg-orange-100"
            >
              {t("register")}
            </button>
          </>
        )}
      </nav>
    </header>
  );
}
