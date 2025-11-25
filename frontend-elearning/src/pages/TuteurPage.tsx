import { useState } from "react";
import { useTranslation } from "react-i18next";
import Navbar from "../components/NavBar";
import FormInput from "../components/forms/FormInput";
import i18n from "../i18n";
import api from "../services/api";
import { useNavigate } from "react-router-dom";

export default function TuteurPage() {
  const { t } = useTranslation();
  const [showInput, setShowInput] = useState(false);
  const [email, setEmail] = useState("");
  const [message, setMessage] = useState("");
  const [apprenants, setApprenants] = useState([]);
  const isRTL = i18n.language === "ar";
    const navigate = useNavigate();

   const handleAssociateClick = () => {
    setShowInput(true);
  };

  const handleListApprenantsClick = async () => {
    setShowInput(false);
    try {
      const response = await api.get("/tuteur/mes-apprenants", {
        headers: {
          Authorization: `Bearer ${localStorage.getItem("token")}`,
        },
      });
      setApprenants(response.data.apprenants);
    } catch (error) {
      setMessage(error.response?.data?.error || t("unknown_loading_error"));
    }
  };

  const handleAssociateSubmit = async () => {
    try {
      const response = await api.post(
        "/tuteur/link-apprenant",
        { email },
        {
          headers: {
            Authorization: `Bearer ${localStorage.getItem("token")}`,
          },
        }
      );
      setMessage(response.data.message);
      setEmail("");
      setShowInput(false);
    } catch (error) {
      setMessage(error.response?.data?.error || t("unknown_error"));
    }
  };

  const handleRowClick = (apprenantId) => {
    navigate(`/membership?apprenant_id=${apprenantId}`);
  };

  return (
    <div dir={isRTL ? "rtl" : "ltr"} className="min-h-screen bg-gray-100">
      <Navbar />
      <div className="flex items-start justify-center gap-8 p-10">
        {/* Left Side - Actions */}
        <div className="bg-white p-8 rounded-xl shadow-md w-1/3">
          <h2 className="text-xl font-bold mb-6">{t("tutor_admin")}</h2>
          <div className="flex flex-col gap-4">
            <button
              className="bg-orange-500 text-white py-3 rounded-lg hover:bg-orange-600"
              onClick={handleAssociateClick}
            >
              {t("associate_apprenant")}
            </button>
            <button
              className="bg-orange-500 text-white py-3 rounded-lg hover:bg-orange-600"
              onClick={handleListApprenantsClick}
            >
              {t("list_apprenants")}
            </button>
          </div>

          {message && (
            <div className="mt-4 text-center text-sm text-blue-600">{message}</div>
          )}
        </div>

        {/* Right Side - Table or Input */}
        <div className="bg-orange-50 p-8 rounded-xl shadow-md w-1/2">
          {showInput ? (
            <div>
              <FormInput
                type="email"
                label={t("apprenant_email_label")}
                value={email}
                onChange={(e) => setEmail(e.target.value)}
                placeholder={t("apprenant_email_placeholder")}
              />
              <button
                onClick={handleAssociateSubmit}
                className="mt-4 w-full bg-green-500 text-white py-2 rounded-lg hover:bg-green-600"
              >
                {t("associate")}
              </button>
            </div>
          ) : (
            <table className="min-w-full table-auto">
              <thead>
                <tr className="bg-white">
                  <th className="px-4 py-2 text-right">{t("name")}</th>
                  <th className="px-4 py-2 text-right">{t("surname")}</th>
                  <th className="px-4 py-2 text-right">{t("email")}</th>
                  <th className="px-4 py-2 text-right">{t("minor")}</th>
                </tr>
              </thead>
              <tbody>
                {apprenants.length > 0 ? (
                  apprenants.map((apprenant) => (
                    <tr
                      key={apprenant.id}
                      className="border-t cursor-pointer hover:bg-orange-100"
                      onClick={() => handleRowClick(apprenant.id)}
                    >
                      <td className="px-4 py-2">{apprenant.nom}</td>
                      <td className="px-4 py-2">{apprenant.prenom}</td>
                      <td className="px-4 py-2">{apprenant.email}</td>
                      <td className="px-4 py-2">{apprenant.mineur ? t("yes") : t("no")}</td>
                    </tr>
                  ))
                ) : (
                  <tr>
                    <td colSpan="4" className="text-center py-4">
                      {t("no_data")}
                    </td>
                  </tr>
                )}
              </tbody>
            </table>
          )}
        </div>
      </div>
    </div>
  );
}
