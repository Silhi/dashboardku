document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('dosenChart').getContext('2d');

    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: window.chartLabels,
            datasets: window.chartDatasets
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' },
                title: {
                    display: true,
                    text: 'Distribusi Dosen Tetap Berdasarkan Jabatan Akademik'
                }
            },
            scales: {
                x: {
                    stacked: true,
                    title: {
                        display: true,
                        text: 'Program Studi'
                    }
                },
                y: {
                    stacked: true,
                    title: {
                        display: true,
                        text: 'Jumlah Dosen'
                    },
                    beginAtZero: true
                }
            }
        }
    });
});
