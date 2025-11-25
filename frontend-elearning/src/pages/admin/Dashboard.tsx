//template page for admin dashboard
//route for testing > localhost:xxxx/dashboard/admin

import React, { useEffect, useState } from "react";
import TableApprenants from "../../components/tables/ApprenantTable";

import { Line, Bar } from "react-chartjs-2";
import {
    Chart as ChartJS,
    LineElement,
    PointElement,
    LinearScale,
    Title,
    CategoryScale,
    BarElement,
    Tooltip,
    Legend,
} from "chart.js";

ChartJS.register(
    LineElement,
    PointElement,
    LinearScale,
    Title,
    CategoryScale,
    BarElement,
    Tooltip,
    Legend
);

export default function Dashboard() {
    // <- maintenance stat endpoint ici
    const [loading, setLoading] = useState(false);
    const [enabled, setEnabled] = useState<boolean | null>(null);
    const [error, setError] = useState<string | null>(null);

    // fetch current status on mount
    useEffect(() => {
        let mounted = true;
        (async () => {
            try {
                const isOn = await getMaintenanceStatus(); //mockup fnction
                if (mounted) setEnabled(isOn);
            } catch {
                if (mounted) setError("");
            }
        })();
        return () => {
            mounted = false;
        };
    }, []);

    const toggle = async (e: React.MouseEvent) => {
        e.preventDefault();
        if (loading) return;
        setLoading(true);
        setError(null);
        try {
            const { enabled: isOn } = await toggleMaintenance();
            setEnabled(isOn);
        } catch {
            setError("Échec de la mise à jour du mode maintenance.");
        } finally {
            setLoading(false);
        }
    };

    // choose color by state
    const cardColorClass =
        enabled === null ? "bg-secondary" : enabled ? "bg-danger" : "bg-secondary";

    // ----- Charts: placeholders so axes show up -----
    const labels = ["Jan", "Feb", "Mar", "Apr", "May", "Jun"];
    const zeros = [0, 0, 0, 0, 0, 0];
    const chartOptions = {
        responsive: true,
        scales: {
            x: { grid: { display: true } },
            y: { beginAtZero: true, grid: { display: true } },
        },
    } as const;

    const emptyLineData = {
        labels,
        datasets: [
            {
                label: "Visiteurs",
                data: zeros,
                borderColor: "rgba(54, 162, 235, 1)",
                backgroundColor: "rgba(54, 162, 235, 0.2)",
                fill: true,
            },
        ],
    };

    const emptyBarData = {
        labels,
        datasets: [
            {
                label: "Nouveaux abonnés",
                data: zeros,
                backgroundColor: "rgba(0, 123, 255, 0.8)",
            },
        ],
    };

    return (
        <div className="container my-4">
            {/* Breadcrumb */}
            <ol className="breadcrumb mb-4">
                <li className="breadcrumb-item active">Dashboard</li>
            </ol>

            {/* Cards (all in one row) */}
            <div className="row">
                <div className="col-xl-3 col-md-6 mb-4">
                    <a href="#" className="card bg-primary text-white h-100 text-decoration-none">
                        <div className="card-body">Fonctionnalité 1</div>
                        <div className="card-footer d-flex align-items-center justify-content-between">
                            <span>Go</span>
                            <i className="fas fa-angle-right" />
                        </div>
                    </a>
                </div>

                <div className="col-xl-3 col-md-6 mb-4">
                    <a href="#" className="card bg-primary text-white h-100 text-decoration-none">
                        <div className="card-body">Fonctionnalité 2</div>
                        <div className="card-footer d-flex align-items-center justify-content-between">
                            <span>Go</span>
                            <i className="fas fa-angle-right" />
                        </div>
                    </a>
                </div>

                <div className="col-xl-3 col-md-6 mb-4">
                    <a href="#" className="card bg-primary text-white h-100 text-decoration-none">
                        <div className="card-body">Fonctionnalité 3</div>
                        <div className="card-footer d-flex align-items-center justify-content-between">
                            <span>Go</span>
                            <i className="fas fa-angle-right" />
                        </div>
                    </a>
                </div>

                {/* Maintenance card */}
                <div className="col-xl-3 col-md-6 mb-4">
                    <a
                        href="#"
                        onClick={toggle}
                        className={`card text-white h-100 text-decoration-none ${cardColorClass}`}
                        aria-disabled={loading}
                        style={{ opacity: loading ? 0.8 : 1, pointerEvents: loading ? "none" : "auto" }}
                        title="Basculer le mode maintenance"
                    >
                        <div className="card-body d-flex justify-content-between align-items-center">
                            <span>Mode maintenance</span>
                            {enabled === null ? (
                                <span className="badge bg-light text-dark">...</span>
                            ) : enabled ? (
                                <span className="badge bg-light text-dark">ON</span>
                            ) : (
                                <span className="badge bg-light text-dark">OFF</span>
                            )}
                        </div>
                        <div className="card-footer d-flex align-items-center justify-content-between">
                            <span>{loading ? "Mise à jour..." : "Go"}</span>
                            <i className="fas fa-angle-right" />
                        </div>
                    </a>
                    {error && <div className="text-danger small mt-2">{error}</div>}
                </div>
            </div>

            {/* Charts */}
            <div className="row">
                <div className="col-xl-6 mb-4">
                    <div className="card">
                        <div className="card-header">
                            <i className="fas fa-chart-line me-1" /> Table des visiteurs
                        </div>
                        <div className="card-body">
                            <Line data={emptyLineData} options={chartOptions} />
                        </div>
                    </div>
                </div>

                <div className="col-xl-6 mb-4">
                    <div className="card">
                        <div className="card-header">
                            <i className="fas fa-chart-bar me-1" /> Nouveaux abonnés
                        </div>
                        <div className="card-body">
                            <Bar data={emptyBarData} options={chartOptions} />
                        </div>
                    </div>
                </div>
            </div>

            {/* Users Table */}
            <TableApprenants />
        </div>
    );
}
