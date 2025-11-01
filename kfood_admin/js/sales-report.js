// Charts and data storage
let charts = {};
let currentData = {};

// Initialize Charts with data from the server
async function initializeCharts() {
    try {
        // Wait for DOM to be fully loaded
        await new Promise(resolve => setTimeout(resolve, 100));
        
        // Get the base URL dynamically
        const baseUrl = window.location.pathname.split('/kfood_admin/')[0];
        
        // Fetch data from the server with full path
        const response = await fetch(baseUrl + '/kfood_admin/get_sales_data.php', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Cache-Control': 'no-cache'
            }
        });
        
        // Check if the response is JSON
        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            throw new Error('Server returned non-JSON response');
        }
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        if (data.error) {
            throw new Error(data.message || 'Server returned an error');
        }
        
        currentData = data;

        // Store the current data for export functionality
        updateChartsWithData(data);
    } catch (error) {
        console.error('Error loading sales data:', error);
        // Show more detailed error message to user
        showNotification('Error', `Failed to load sales data: ${error.message}`, 'error');
    }
}

function updateChartsWithData(data) {
    // Destroy existing charts to prevent memory leaks
    Object.values(charts).forEach(chart => {
        if (chart) chart.destroy();
    });
    
    // Sales Trend Chart
    const salesTrendCanvas = document.getElementById('salesTrendChart');
    if (!salesTrendCanvas) {
        console.error('Sales trend chart canvas not found');
        return;
    }
    const salesTrendCtx = salesTrendCanvas.getContext('2d');
    charts.salesTrend = new Chart(salesTrendCtx, {
        type: 'line',
        data: {
            labels: data.salesTrend.labels,
            datasets: [{
                label: 'Daily Sales',
                data: data.salesTrend.data,
                borderColor: '#FF7F50',
                tension: 0.4,
                fill: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Sales Trend',
                    color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#ffffff' : '#333333'
                },
                legend: {
                    labels: {
                        color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#ffffff' : '#333333'
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#ffffff' : '#333333'
                    },
                    grid: {
                        color: document.documentElement.getAttribute('data-theme') === 'dark' ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.1)'
                    }
                },
                y: {
                    ticks: {
                        color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#ffffff' : '#333333',
                        callback: function(value) {
                            return '₱' + value.toLocaleString();
                        }
                    },
                    grid: {
                        color: document.documentElement.getAttribute('data-theme') === 'dark' ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.1)'
                    }
                }
            }
        }
    });

    // Top Products Chart
    const topProductsCtx = document.getElementById('topProductsChart').getContext('2d');
    charts.topProducts = new Chart(topProductsCtx, {
        type: 'bar',
        data: {
            labels: data.topProducts.labels,
            datasets: [{
                label: 'Units Sold',
                data: data.topProducts.data,
                backgroundColor: '#FF7F50'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: {
                title: {
                    display: true,
                    text: 'Top 5 Best-Selling Products',
                    color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#ffffff' : '#333333'
                },
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#ffffff' : '#333333'
                    },
                    grid: {
                        color: document.documentElement.getAttribute('data-theme') === 'dark' ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.1)'
                    }
                },
                y: {
                    ticks: {
                        color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#ffffff' : '#333333'
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Sales by Category Chart
    const categoryCtx = document.getElementById('salesByCategoryChart').getContext('2d');
    charts.salesByCategory = new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: data.salesByCategory.labels,
            datasets: [{
                data: data.salesByCategory.data,
                backgroundColor: ['#FF7F50', '#FFB75E', '#FF6B6B', '#4ECDC4', '#45B7D1']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Sales by Category',
                    color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#ffffff' : '#333333'
                },
                legend: {
                    position: 'right',
                    labels: {
                        color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#ffffff' : '#333333'
                    }
                }
            }
        }
    });

    // Payment Methods Chart
    const paymentCtx = document.getElementById('paymentMethodChart').getContext('2d');
    charts.paymentMethods = new Chart(paymentCtx, {
        type: 'bar',
        data: {
            labels: data.paymentMethods.labels,
            datasets: [{
                label: 'Transactions',
                data: data.paymentMethods.data,
                backgroundColor: ['#FF7F50', '#FFB75E']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Payment Methods Distribution (%)',
                    color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#ffffff' : '#333333'
                },
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#ffffff' : '#333333'
                    },
                    grid: {
                        display: false
                    }
                },
                y: {
                    ticks: {
                        color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#ffffff' : '#333333',
                        callback: function(value) {
                            return value + '%';
                        }
                    },
                    grid: {
                        color: document.documentElement.getAttribute('data-theme') === 'dark' ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.1)'
                    }
                }
            }
        }
    });
}

// Date Range Handler
document.getElementById('dateRangeType')?.addEventListener('change', function(e) {
    const startDate = document.getElementById('startDate');
    const endDate = document.getElementById('endDate');
    
    if (e.target.value === 'custom') {
        startDate.style.display = 'block';
        endDate.style.display = 'block';
    } else {
        startDate.style.display = 'none';
        endDate.style.display = 'none';
        // Refresh data with new date range
        refreshData(e.target.value);
    }
});

// Handle custom date range changes
document.getElementById('startDate')?.addEventListener('change', updateCustomDateRange);
document.getElementById('endDate')?.addEventListener('change', updateCustomDateRange);

function updateCustomDateRange() {
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;
    
    if (startDate && endDate) {
        refreshData('custom', { startDate, endDate });
    }
}

// Data refresh function
async function refreshData(range, customDates = null) {
    let url = 'get_sales_data.php?range=' + range;
    if (customDates) {
        url += `&start=${customDates.startDate}&end=${customDates.endDate}`;
    }
    
    try {
        const response = await fetch(url);
        const data = await response.json();
        currentData = data;
        updateChartsWithData(data);
    } catch (error) {
        console.error('Error refreshing data:', error);
        showNotification('Error', 'Failed to refresh sales data', 'error');
    }
}

// Export Functions
function exportReport(format) {
    if (!currentData) {
        showNotification('Error', 'No data available to export', 'error');
        return;
    }

    let content = '';
    const timestamp = new Date().toISOString().split('T')[0];

    switch (format) {
        case 'csv':
            content = generateCSV();
            download(`sales_report_${timestamp}.csv`, content, 'text/csv');
            break;
        case 'pdf':
            generatePDF();
            break;
        case 'excel':
            generateExcel();
            break;
    }
}

function generateCSV() {
    // Generate CSV content from currentData
    let csv = 'Date,Sales\n';
    currentData.salesTrend.labels.forEach((date, index) => {
        csv += `${date},${currentData.salesTrend.data[index]}\n`;
    });
    return csv;
}

function download(filename, content, type) {
    const blob = new Blob([content], { type });
    const url = window.URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    window.URL.revokeObjectURL(url);
}

// Generate PDF report
function generatePDF() {
    // Placeholder for PDF generation
    alert('PDF export functionality coming soon');
}

// Generate Excel report
function generateExcel() {
    // Placeholder for Excel generation
    alert('Excel export functionality coming soon');
}

// Initialize everything when the page loads
document.addEventListener('DOMContentLoaded', initializeCharts);

// Theme change listener
document.addEventListener('themeChanged', function(e) {
    if (currentData) {
        updateChartsWithData(currentData);
    }
});