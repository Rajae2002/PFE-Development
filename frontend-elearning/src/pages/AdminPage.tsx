import { useState, useEffect } from "react";
import Navbar from "../components/NavBar";
import api from "../services/api";
import { format } from "date-fns";
import FormInput from "../components/forms/FormInput";
import { DateInput } from "../components/forms/DateInput";
import { useTranslation } from "react-i18next";
import i18n from "../i18n";

export default function AdminPage() {
  const [view, setView] = useState<
    "none" | "migrate" | "payments" | "registerPersonnel" | "registerEnseignant"
  >("none");
  const [paymentsData, setPaymentsData] = useState<any[]>([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const token = localStorage.getItem("token");
  const { t } = useTranslation();
  const isRTL = i18n.language === "ar";

  const [formData, setFormData] = useState({
    nom: "",
    prenom: "",
    adresse: "",
    telephone: "",
    dateNaissance: "",
    email: "",
    motDePass: "",
    poste: "",
    specialite: "",
    dateRecrute: "",
  });

  useEffect(() => {
    if (view === "payments") {
      setLoading(true);
      api
        .get("/payments/list", {
          headers: {
            Authorization: `Bearer ${token}`,
            "Content-Type": "application/json",
            Accept: "application/json",
          },
        })
        .then((response) => {
          if (response.data && Array.isArray(response.data.paiements)) {
            setPaymentsData(response.data.paiements);
          } else {
            console.error("Invalid API response format", response.data);
            setPaymentsData([]);
          }
          setError(null);
        })
        .catch((error) => {
          setError("Erreur lors du chargement des paiements.");
          console.error("Error fetching payments:", error);
          setPaymentsData([]);
        })
        .finally(() => setLoading(false));
    }
  }, [view, token]);

  const handleMigrateClick = () => {
    setView("migrate");
  };

  const handleListPaymentsClick = () => {
    setView("payments");
  };

  const handleRegisterPersonnelClick = () => {
    setView("registerPersonnel");
  };

  const handleRegisterEnseignantClick = () => {
    setView("registerEnseignant");
  };

  const handleInputChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value,
    });
  };

  const handleFileUpload = async (
    event: React.ChangeEvent<HTMLInputElement>
  ) => {
    if (event.target.files && event.target.files[0]) {
      const file = event.target.files[0];
      const formData = new FormData();
      formData.append("file", file);

      try {
        setLoading(true);
        await api.post("/import/personnes", formData, {
          headers: {
            Authorization: `Bearer ${token}`,
            "Content-Type": "multipart/form-data",
            Accept: "application/json",
          },
        });
        alert("Importation réussie !");
      } catch (error) {
        console.error("Erreur lors de l'importation:", error);
        alert("Erreur lors de l'importation.");
      } finally {
        setLoading(false);
      }
    }
  };

  const handleSubmit = async (e: React.FormEvent<HTMLFormElement>) => {
    e.preventDefault();
    const payload = {
      ...formData,
      role: view === "registerPersonnel" ? "personnel" : "enseignant",
    };
    try {
      setLoading(true);
      await api.post("/admin/register-role", payload, {
        headers: {
          Authorization: `Bearer ${token}`,
          "Content-Type": "application/json",
          Accept: "application/json",
        },
      });
      alert("Enregistrement réussi !");
      setFormData({
        nom: "",
        prenom: "",
        adresse: "",
        telephone: "",
        dateNaissance: "",
        email: "",
        motDePass: "",
        poste: "",
        specialiste: "",
        dateRecrute: "",
      });
    } catch (error) {
      console.error("Erreur lors de l'enregistrement:", error);
      alert("Erreur lors de l'enregistrement.");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen" dir={isRTL ? "rtl" : "ltr"}>
      <Navbar />
      <div className="flex flex-col md:flex-row">
        {/* Left Panel */}
        <div className="md:w-1/3 w-full p-8 bg-white shadow-lg">
          <h2 className="text-2xl font-bold mb-8">Admin</h2>
          <div className="flex flex-col space-y-6">
            <button
              className="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded"
              onClick={handleMigrateClick}
            >
              {t("admin.migrateData")}
            </button>
            <button
              className="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded"
              onClick={handleListPaymentsClick}
            >
              {t("admin.listPayments")}
            </button>
            <button
              className="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded"
              onClick={handleRegisterPersonnelClick}
            >
              {t("admin.registerPersonnel")}
            </button>
            <button
              className="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded"
              onClick={handleRegisterEnseignantClick}
            >
              {t("admin.registerEnseignant")}
            </button>
          </div>
        </div>

        {/* Right Panel */}
        <div className="md:w-2/3 w-full p-8 bg-orange-50">
          {view === "migrate" && (
            <div className="bg-white p-8 rounded shadow">
              <input
                type="file"
                accept=".xlsx, .xls"
                onChange={handleFileUpload}
                className="block w-full text-sm text-gray-500"
              />
            </div>
          )}

          {view === "payments" && (
            <div className="bg-white p-4 rounded shadow mt-8 md:mt-0">
              {loading && <p>Loading...</p>}
              {error && <p className="text-red-500">{error}</p>}
              {!loading &&
              !error &&
              Array.isArray(paymentsData) &&
              paymentsData.length > 0 ? (
                <table className="min-w-full divide-y divide-gray-200">
                  <thead>
                    <tr>
                      <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Montant
                      </th>
                      <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Apprenant
                      </th>
                      <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Date Paiement
                      </th>
                    </tr>
                  </thead>
                  <tbody className="bg-white divide-y divide-gray-200">
                    {paymentsData.map((payment) => (
                      <tr key={payment.idPaiement}>
                        <td className="px-6 py-4 whitespace-nowrap">
                          {payment.montant} €
                        </td>
                        <td className="px-6 py-4 whitespace-nowrap">
                          {payment.abonnements.map((abonnement, index) => (
                            <div key={index}>
                              {abonnement.apprenant?.personne?.nom}{" "}
                              {abonnement.apprenant?.personne?.prenom}
                            </div>
                          ))}
                        </td>
                        <td className="px-6 py-4 whitespace-nowrap">
                          {format(
                            new Date(payment.dateDernierPaiement),
                            "dd MMMM yyyy"
                          )}
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              ) : (
                !loading && !error && <p>Aucun paiement trouvé.</p>
              )}
            </div>
          )}
          {(view === "registerPersonnel" || view === "registerEnseignant") && (
            <div className="bg-white p-8 rounded shadow">
              <form className="space-y-4" onSubmit={handleSubmit}>
                <FormInput
                  type="text"
                  name="nom"
                  value={formData.nom}
                  onChange={handleInputChange}
                  placeholder={t("lastname")}
                />
                <FormInput
                  type="text"
                  name="prenom"
                  value={formData.prenom}
                  onChange={handleInputChange}
                  placeholder={t("admin.form.prenom")}
                />
                <FormInput
                  type="text"
                  name="adresse"
                  value={formData.adresse}
                  onChange={handleInputChange}
                  placeholder={t("admin.form.adresse")}
                />
                <FormInput
                  type="text"
                  name="telephone"
                  value={formData.telephone}
                  onChange={handleInputChange}
                  placeholder={t("admin.form.telephone")}
                />
                <DateInput
                  label={t("admin.form.dateNaissance")}
                  name="dateNaissance"
                  value={formData.dateNaissance}
                  onChange={handleInputChange}
                />
                <FormInput
                  type="email"
                  name="email"
                  value={formData.email}
                  onChange={handleInputChange}
                  placeholder={t("admin.form.email")}
                />
                <FormInput
                  type="password"
                  name="motDePass"
                  value={formData.motDePass}
                  onChange={handleInputChange}
                  placeholder={t("admin.form.motDePass")}
                />

                {view === "registerPersonnel" && (
                  <FormInput
                    type="text"
                    name="poste"
                    value={formData.poste}
                    onChange={handleInputChange}
                    placeholder={t("admin.form.poste")}
                  />
                )}

                {view === "registerEnseignant" && (
                  <>
                    <FormInput
                      type="text"
                      name="specialite"
                      value={formData.specialite}
                      onChange={handleInputChange}
                      placeholder={t("admin.form.specialite")}
                    />
                    <DateInput
                      label={t("admin.form.dateRecrute")}
                      name="dateRecrute"
                      value={formData.dateRecrute}
                      onChange={handleInputChange}
                    />
                  </>
                )}
                <button
                  type="submit"
                  className="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded"
                >
                  {t("admin.form.enregistrer")}
                </button>
              </form>
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
