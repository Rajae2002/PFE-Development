import React from 'react';

type FormInputProps = {
  type: string;
  name: string;
  value: string;
  onChange: (e: React.ChangeEvent<HTMLInputElement>) => void;
  placeholder?: string;
  required?: boolean;
};

export default function FormInput({
  type,
  name,
  value,
  onChange,
  placeholder = '',
  required = false,
}: FormInputProps) {
  return (
    <input
      type={type}
      name={name}
      value={value}
      onChange={onChange}
      placeholder={placeholder}
      required={required}
      className="w-full border border-orange-400 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-300"
    />
  );
}
