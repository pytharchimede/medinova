import Chart from "chart.js/auto";
import "bootstrap/dist/js/bootstrap.bundle";

window.Chart = Chart;

document.addEventListener("DOMContentLoaded", function () {
    const apiData = {
        stats: {
            urgent: 32,
            consultations: 15,
            hospitalisations: 8,
            imageries: 5,
        },
        weekly: [12, 18, 9, 15, 22, 30, 25],
        services: [25, 20, 15, 10],
    };

    const urgent = document.getElementById("urgentCount");
    if (!urgent) return;

    document.getElementById("urgentCount").innerText = apiData.stats.urgent;
    document.getElementById("consultCount").innerText =
        apiData.stats.consultations;
    document.getElementById("hospitalCount").innerText =
        apiData.stats.hospitalisations;
    document.getElementById("imagingCount").innerText = apiData.stats.imageries;

    new Chart(document.getElementById("weeklyChart"), {
        type: "line",
        data: {
            labels: ["Lun", "Mar", "Mer", "Jeu", "Ven", "Sam", "Dim"],
            datasets: [
                {
                    data: apiData.weekly,
                    borderColor: "#2563EB",
                    backgroundColor: "rgba(37,99,235,0.15)",
                    fill: true,
                    tension: 0.4,
                },
            ],
        },
    });

    new Chart(document.getElementById("serviceChart"), {
        type: "doughnut",
        data: {
            labels: ["Cardiologie", "Chirurgie", "Pédiatrie", "Autres"],
            datasets: [
                {
                    data: apiData.services,
                    backgroundColor: [
                        "#16A34A",
                        "#F97316",
                        "#2563EB",
                        "#A855F7",
                    ],
                },
            ],
        },
    });
});
