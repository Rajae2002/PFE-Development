import { useState } from "react";
import { useTranslation } from "react-i18next";
import FormInput from "../forms/FormInput";
import FormSelect from "../forms/FormSelect";
import { register } from "../../services/authService";

export default function RegisterForm() {
  const { t } = useTranslation();

  const [formData, setFormData] = useState({
    email: "",
    nom: "",
    prenom: "",
    adresse: "",
    telephone: "",
    password: "",
    role: "",
    dateNaissance: "",
    cin: "",
  });

  const handleChange = (
    e: React.ChangeEvent<HTMLInputElement | HTMLSelectElement>
  ) => {
    const { name, value, type } = e.target;
    const newValue =
      type === "checkbox" ? (e.target as HTMLInputElement).checked : value;

    setFormData((prev) => ({
      ...prev,
      [name]: newValue,
    }));
  };

  const handleSubmit = async (e: React.FormEvent) => {
    console.log("sub");
    e.preventDefault();

    const payload: any = {
      nom: formData.nom,
      prenom: formData.prenom,
      adresse: formData.adresse,
      telephone: formData.telephone,
      dateNaissance: formData.dateNaissance,
      email: formData.email,
      motDePass: formData.password,
      role: formData.role,
    };

    if (formData.role === "tuteur") {
      payload.cin = formData.cin ;
    }

    try {
      const response = await register(payload);

        alert(t("account_created"));
       
    } catch (error) {
      alert(t("network_error") + error);
    }
  };

  return (
    <form onSubmit={handleSubmit} className="space-y-4">
      <FormInput
        type="email"
        name="email"
        value={formData.email}
        onChange={handleChange}
        placeholder={t("email")}
        required
      />
      <FormInput
        type="password"
        name="password"
        value={formData.password}
        onChange={handleChange}
        placeholder={t("password")}
        required
      />
      <FormInput
        type="text"
        name="nom"
        value={formData.nom}
        onChange={handleChange}
        placeholder={t("lastname")}
        required
      />
      <FormInput
        type="text"
        name="prenom"
        value={formData.prenom}
        onChange={handleChange}
        placeholder={t("firstname")}
        required
      />
      <FormInput
        type="text"
        name="adresse"
        value={formData.adresse}
        onChange={handleChange}
        placeholder={t("address")}
        required
      />
      <FormInput
        type="text"
        name="telephone"
        value={formData.telephone}
        onChange={handleChange}
        placeholder={t("phone")}
        required
      />
      <FormSelect
        name="role"
        value={formData.role}
        onChange={handleChange}
        options={[
          { value: "apprenant", label: t("student") },
          { value: "tuteur", label: t("tutor") },
        ]}
      />
      <FormInput
        type="date"
        name="dateNaissance"
        value={formData.dateNaissance}
        onChange={handleChange}
        placeholder={t("birthdate")}
        required
      />
      {formData.role === "tuteur" && (
        <FormInput
          type="text"
          name="cin"
          value={formData.cin}
          onChange={handleChange}
          placeholder={t("cin")}
          required
        />
      )}
      <button
        type="submit"
        className="w-full bg-orange-400 text-white font-bold py-2 rounded-full hover:bg-orange-500"
      >
        {t("register")}
      </button>
    </form>
  );
}
