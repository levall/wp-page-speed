document.addEventListener("DOMContentLoaded", function () {

    if (typeof wpspeedData === "undefined") return;

    const ctx = document.getElementById('wpspeed-chart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: wpspeedData.labels,
            datasets: [{
                label: 'Page Load Time (sec)',
                data: wpspeedData.values,
                borderWidth: 2,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,

            plugins: {
                tooltip: {
                    callbacks: {

                        label: function(context) {
                            const index = context.dataIndex;

                            const time = context.parsed.y;
                            const url = wpspeedData.urls[index];

                            return [
                                `Load: ${time.toFixed(4)} sec`,
                                `URL: ${url}`
                            ];
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});