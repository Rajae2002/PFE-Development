import { useLocation, useNavigate } from "react-router-dom";
import { PayPalScriptProvider, PayPalButtons } from "@paypal/react-paypal-js";
import { useAuth } from "../components/hooks/UseAuth";
import api from "../services/api";
import { useTranslation } from "react-i18next";
import Navbar from "../components/NavBar";
import { useEffect, useState } from "react";
import { toast } from "react-toastify";

export default function CheckoutPage() {
  const { state } = useLocation();
  const { user } = useAuth();
  const navigate = useNavigate();
  const { t } = useTranslation();

  const [orderId, setOrderId] = useState<string | null>(null);
  const [isUploading, setIsUploading] = useState(false);
  const [receiptUrl, setReceiptUrl] = useState<string | null>(null);
  const [selectedMethod, setSelectedMethod] = useState<string | null>(null);

  const { pack, apprenantId } = state || {};
  const token = localStorage.getItem('token');

  useEffect(() => {
    if (!user) {
      navigate("/auth");
    }
  }, [user, navigate]);

  if (!user || !pack) {
    return null;
  }

  const createOrder = async () => {
    try {
      if (apprenantId) {
        // TUTEUR
        const response = await api.post(
          "payments/tuteur/init",
          {
            pack_id: pack.idPack,
            apprenant_id: apprenantId,
            methode: "paypal",
          },
          {
            headers: {
              Authorization: `Bearer ${token}`,
            },
          }
        );
        setOrderId(response.data.order_id);
        return response.data.order_id;
      } else {
        // APPRENANT
        const response = await api.post(
          "/payments/paypal/create",
          { amount: pack.prix },
          {
            headers: {
              Authorization: `Bearer ${token}`,
            },
          }
        );
        setOrderId(response.data.order_id);
        return response.data.order_id;
      }
    } catch (error) {
      console.error("Error creating PayPal order:", error);
      throw error;
    }
  };

  const handleApprove = async (data: any) => {
    try {
      const response = await api.post(
        "/payments/paypal/capture",
        {
          orderID: data.orderID,
          pack_id: pack.idPack,
          apprenant_id: apprenantId || user.personne_id,
        },
        {
          headers: {
            Authorization: `Bearer ${token}`,
          },
        }
      );
       console.log("✅ Capture response:", response.data); 

      toast.success("✅ Payment Successful!");

      if (response.data?.receipt_url) {
        setReceiptUrl(response.data.receipt_url);
      }
    } catch (error) {
      console.error("Payment error:", error);
      toast.error("❌ Payment failed. Please try again.");
    }
  };

  const handleFileUpload = async (event: React.ChangeEvent<HTMLInputElement>) => {
    const file = event.target.files?.[0];
    if (!file) return;

    setIsUploading(true);

    try {
      const formData = new FormData();
      formData.append('apprenant_id', apprenantId || user.personne_id);
      formData.append('pack_id', pack.idPack);
      formData.append('receipt', file);

      const response = await api.post("/payments/bank-transfer", formData, {
        headers: {
          Authorization: `Bearer ${token}`,
          'Content-Type': 'multipart/form-data',
        },
      });

      toast.success("✅ Virement receipt uploaded successfully!");

      if (response.data?.receipt_url) {
        setReceiptUrl(response.data.receipt_url);
      }
    } catch (error) {
      console.error("Virement error:", error);
      toast.error("❌ Failed to upload receipt. Please try again.");
    } finally {
      setIsUploading(false);
    }
  };

  const handleMethodSelect = (method: string) => {
    setSelectedMethod(method);
    if (method === 'bank_transfer') {
      toast.info("📄 Please upload your bank transfer receipt.");
    }
  };

  return (
    <div className="min-h-screen flex flex-col bg-gray-100">
      <Navbar />
      <main className="flex flex-col items-center justify-center flex-grow p-4">
        <div className="bg-white shadow-lg p-8 rounded-lg max-w-lg w-full">
          {!receiptUrl ? (
            <>
              <h1 className="text-2xl font-bold mb-4">{t("checkout")}</h1>
              <h2 className="text-xl font-semibold mb-2">{pack.titre}</h2>
              <p className="mb-4 whitespace-pre-line">{pack.description}</p>
              <p className="text-lg font-bold mb-4">{pack.prix} MAD</p>

              {/* Choose Payment Method */}
              {!selectedMethod && (
                <div className="flex flex-col gap-4 mb-6">
                  <button
                    onClick={() => handleMethodSelect('paypal')}
                    className="bg-yellow-500 text-white px-6 py-3 rounded-md hover:bg-yellow-600"
                  >
                    {t("pay_with_paypal")}
                  </button>
                  <button
                    onClick={() => handleMethodSelect('bank_transfer')}
                    className="bg-blue-500 text-white px-6 py-3 rounded-md hover:bg-blue-600"
                  >
                    {t("pay_with_bank_transfer")}
                  </button>
                </div>
              )}

              {/* PayPal Section */}
              {selectedMethod === 'paypal' && (
                <PayPalScriptProvider options={{ clientId: "PAYPAL_CLIENT_SECRET", currency: "USD" }}>
                  <PayPalButtons
                    style={{ layout: "vertical" }}
                    createOrder={() => createOrder()}
                    onApprove={(data) => handleApprove(data)}
                  />
                </PayPalScriptProvider>
              )}

              {/* Virement Section */}
              {selectedMethod === 'bank_transfer' && (
                <div className="flex flex-col items-center">
                  <label
                    htmlFor="receipt-upload"
                    className="cursor-pointer bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700"
                  >
                    {isUploading ? t("uploading") : t("upload_receipt")}
                  </label>
                  <input
                    id="receipt-upload"
                    type="file"
                    accept="image/*,application/pdf"
                    onChange={handleFileUpload}
                    className="hidden"
                    disabled={isUploading}
                  />
                </div>
              )}
            </>
          ) : (
            <div className="flex flex-col items-center justify-center">
              <h2 className="text-2xl font-bold mb-4 text-green-600">✅ {t("payment_confirmed")}</h2>
              <a
                href={receiptUrl}
                target="_blank"
                rel="noopener noreferrer"
                className="bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700"
              >
                📄 {t("download_receipt")}
              </a>

              <button
                onClick={() => navigate("/")}
                className="mt-6 bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700"
              >
                {t("back_to_home")}
              </button>
            </div>
          )}
        </div>
      </main>
    </div>
  );
}
