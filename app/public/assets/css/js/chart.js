document.addEventListener('DOMContentLoaded', () => {

    const chartElement = document.getElementById('statistikChart');

    if (!chartElement) {
        return;
    }

    const mahasiswa = parseInt(
        chartElement.dataset.mahasiswa || 0
    );

    const matakuliah = parseInt(
        chartElement.dataset.matakuliah || 0
    );

    const nilai = parseInt(
        chartElement.dataset.nilai || 0
    );

    new Chart(chartElement, {
        type: 'bar',
        data: {
            labels: [
                'Mahasiswa',
                'Mata Kuliah',
                'Data Nilai'
            ],
            datasets: [{
                label: 'Statistik Sistem',
                data: [
                    mahasiswa,
                    matakuliah,
                    nilai
                ],
                borderWidth: 1,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: true
                },

                title: {
                    display: true,
                    text: 'Dashboard Statistik Akademik'
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

});