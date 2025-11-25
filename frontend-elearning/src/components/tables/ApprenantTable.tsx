import React, { useMemo, useState } from "react";
import DataTable from "react-data-table-component";
import type { TableColumn } from "react-data-table-component";

// ---- Types ----
type Row = {
    name: string;
    apogee: string | number;
    userId: string | number;
    age: string | number;
    joinedAt: string;
    mode: string;
};

// ---- Columns ----
const columns: TableColumn<Row>[] = [
    { name: "Name", selector: (r) => r.name, sortable: true },
    { name: "Apogee", selector: (r) => String(r.apogee), sortable: true },
    { name: "User ID", selector: (r) => String(r.userId), sortable: true },
    { name: "Age", selector: (r) => String(r.age), sortable: true, right: false },
    { name: "Rejoint à", selector: (r) => r.joinedAt, sortable: true },
    { name: "Mode", selector: (r) => r.mode, sortable: true },
];

// ---- Static data placeholder (empty for now) ----
const DATA: Row[] = [];

// ---- Styles to mimic Bootstrap DataTables look ----
const customStyles = {
    table: {
        style: {
            border: "1px solid #dee2e6",
            borderRadius: "0.25rem",
        },
    },
    headRow: {
        style: {
            minHeight: "44px",
            backgroundColor: "#f8f9fa", // light gray header
            borderBottomWidth: "1px",
            borderBottomColor: "#dee2e6",
            borderBottomStyle: "solid",
        },
    },
    headCells: {
        style: {
            fontWeight: 600,
            color: "#212529",
        },
    },
    rows: {
        style: {
            minHeight: "44px",
            borderBottomColor: "#dee2e6",
            borderBottomStyle: "solid",
            borderBottomWidth: "1px",
        },
        stripedStyle: {
            backgroundColor: "#fcfcfd",
        },
        highlightOnHoverStyle: {
            backgroundColor: "#f2f2f2",
            transitionDuration: "0.15s",
            outline: "none",
        },
    },
    cells: {
        style: {
            paddingTop: "0.75rem",
            paddingBottom: "0.75rem",
        },
    },
    pagination: {
        style: {
            borderTop: "1px solid #dee2e6",
            padding: "0.5rem 1rem",
        },
        pageButtonsStyle: {
            borderRadius: "0.25rem",
            height: "36px",
            width: "36px",
            padding: "0",
            margin: "0 4px",
        },
    },
};

const SortIcon = () => <span style={{ opacity: 0.6, marginLeft: 6 }}>▾▴</span>;

export default function TableApprenants() {
    const [filterText, setFilterText] = useState("");
    const [rowsPerPage, setRowsPerPage] = useState(10);

    // filter logic (when you load real data, this stays)
    const filtered = useMemo(() => {
        const q = filterText.trim().toLowerCase();
        if (!q) return DATA;
        return DATA.filter(
            (d) =>
                d.name.toLowerCase().includes(q) ||
                String(d.apogee).toLowerCase().includes(q) ||
                String(d.userId).toLowerCase().includes(q) ||
                d.mode.toLowerCase().includes(q) ||
                d.joinedAt.toLowerCase().includes(q)
        );
    }, [filterText]);

    // Subheader with "entries per page" (left) and "Search" (right)
    const SubHeader = (
        <div className="d-flex w-100 align-items-center justify-content-between gap-2 mb-2">
            <div className="d-flex align-items-center gap-2">
                <select
                    className="form-select"
                    style={{ width: 90 }}
                    value={rowsPerPage}
                    onChange={(e) => setRowsPerPage(Number(e.target.value))}
                >
                    {[10, 25, 50, 100].map((n) => (
                        <option key={n} value={n}>
                            {n}
                        </option>
                    ))}
                </select>
                <span className="text-muted">entries per page</span>
            </div>

            <div className="d-flex" style={{ maxWidth: 280, width: "100%" }}>
                <input
                    className="form-control"
                    placeholder="Search..."
                    value={filterText}
                    onChange={(e) => setFilterText(e.target.value)}
                />
            </div>
        </div>
    );

    return (
        <div className="card mb-4">
            <div className="card-header">
                <i className="fas fa-table me-1" /> Table des apprenants
            </div>
            <div className="card-body">
                <DataTable
                    columns={columns}
                    data={filtered}
                    customStyles={customStyles}
                    striped
                    highlightOnHover
                    persistTableHead
                    sortIcon={<SortIcon />}
                    subHeader
                    subHeaderComponent={SubHeader}
                    pagination
                    paginationPerPage={rowsPerPage}
                    paginationRowsPerPageOptions={[10, 25, 50, 100]}
                    noDataComponent="Aucune donnée"
                />
            </div>
        </div>
    );
}
