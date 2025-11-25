import { useState, useEffect } from "react";
import { useTranslation } from "react-i18next";
import api from "../../services/api";
import { useNavigate } from "react-router-dom";

type Pack = {
  idPack: number;
  titre: string;
  description: string;
  prix: number;
  mode: string;
};
type PacksSectionProps = {
  apprenantId?: string | null;
};

export default function PacksSection({ apprenantId }: PacksSectionProps) {
  const { t } = useTranslation();
  const [packs, setPacks] = useState<Pack[]>([]);
  const [loading, setLoading] = useState(true);
  const navigate = useNavigate();

  useEffect(() => {
    const fetchPacks = async () => {
      try {
        const response = await api.get("/packs");
        setPacks(response.data);
      } catch (error) {
        console.error("Error fetching packs:", error);
      } finally {
        setLoading(false); // 🌀 Stop loading after request
      }
    };

    fetchPacks();
  }, []);

  if (loading) {
    return (
      <div className="flex justify-center items-center h-screen">
        <div className="animate-spin rounded-full h-16 w-16 border-t-4 border-orange-500 border-solid"></div>
      </div>
    );
  }

  return (
    <section className="py-16 bg-gray-50">
      <h2 className="text-3xl text-center font-bold text-orange-500 mb-12">
        {t("plans")}
      </h2>
      <div className="flex justify-center gap-8">
        {packs.map((pack) => (
          <div
            key={pack.idPack}
            className="bg-white p-6 rounded-lg shadow-lg text-center max-w-sm"
          >
            <h3 className="text-lg font-semibold mb-4">{pack.titre}</h3>
            <p className="text-gray-600 mb-4 whitespace-pre-line">
              {pack.description}
            </p>
            <p className="text-2xl font-bold text-orange-500 mb-4">
              {pack.prix} DH / Mois
            </p>
            <p className="text-2xl font-bold text-orange-500 mb-4">
              Mode: {pack.mode}
            </p>
            <button
              onClick={() =>
                navigate("/checkout", {
                  state: {
                    pack,
                    apprenantId,
                  },
                })
              }
              className="px-6 py-2 bg-orange-400 text-white rounded-full hover:bg-orange-500"
            >
              {t("choose_plan")}
            </button>
          </div>
        ))}
      </div>
    </section>
  );
}
