import React from 'react';

export default function MinorCheckbox({ checked, onChange }) {
    return (
        <div className="flex items-center">
            <input
                type="checkbox"
                name="estMineur"
                checked={checked}
                onChange={onChange}
                className="mr-2"
            />
            <label>Minor</label>
        </div>
    );
}
