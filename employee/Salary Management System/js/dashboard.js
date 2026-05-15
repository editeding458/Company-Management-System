// js/dashboard.js
document.addEventListener('DOMContentLoaded', function() {
    // Set active navigation item
    var active = document.querySelector("#navList li:nth-child(1)");
    if (active) {
        active.classList.add("active");
    }
    
    // Prevent back navigation
    history.pushState(null, null, document.URL);
    window.addEventListener('popstate', function() {
        history.pushState(null, null, document.URL);
    });
    
    // Initialize chart if element exists
    const chartElement = document.getElementById('salaryChart');
    if (chartElement) {
        const ctx = chartElement.getContext('2d');
        const chart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Paid', 'Pending', 'Cancelled'],
                datasets: [{
                    data: [
                        parseInt(chartElement.getAttribute('data-paid') || 0),
                        parseInt(chartElement.getAttribute('data-pending') || 0),
                        parseInt(chartElement.getAttribute('data-cancelled') || 0)
                    ],
                    backgroundColor: [
                        '#28a745',
                        '#ffc107',
                        '#dc3545'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }
});