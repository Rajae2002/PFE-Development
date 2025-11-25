import React from 'react';
import { useTranslation } from 'react-i18next';

type Option = {
  value: string;
  label: string;
};

type FormSelectProps = {
  name: string;
  value: string;
  onChange: (e: React.ChangeEvent<HTMLSelectElement>) => void;
  options: Option[];
  required?: boolean;
};

export default function FormSelect({
  name,
  value,
  onChange,
  options,
  required = true,
}: FormSelectProps) {

    const { t } = useTranslation();
  return (
    <select
      name={name}
      value={value}
      onChange={onChange}
      className="w-full border border-orange-400 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-300"
      required={required}
    >
      <option value="">{t("role")}</option>
      {options.map((option) => (
        <option key={option.value} value={option.value}>
          {option.label}
        </option>
      ))}
    </select>
  );
}
