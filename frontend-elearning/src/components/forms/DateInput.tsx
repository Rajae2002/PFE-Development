import React from 'react';

type DateInputProps = {
  label: string;
  name: string;
  value: string;
  onChange: (e: React.ChangeEvent<HTMLInputElement>) => void;
};

export function DateInput({ label, name, value, onChange }: DateInputProps) {
  return (
    <div className="flex flex-col">
      <label className="text-gray-700 mb-1">{label}</label>
      <input
        type="date"
        name={name}
        value={value}
        onChange={onChange}
        className="w-full border border-orange-400 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-300"
      />
    </div>
  );
}
