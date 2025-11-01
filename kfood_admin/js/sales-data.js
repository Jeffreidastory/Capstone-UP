// Utility functions
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
        minimumFractionDigits: 2
    }).format(amount);
}

function formatDate(dateStr) {
    const date = new Date(dateStr);
    return new Intl.DateTimeFormat('en-PH', {
        year: 'numeric',
        month: 'short',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    }).format(date);
}

// Data loading functions
async function loadStats() {
    try {
        // Get the base URL dynamically
        const baseUrl = window.location.pathname.split('/kfood_admin/')[0];
        
        const response = await fetch(baseUrl + '/kfood_admin/get_sales_stats.php', {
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
        
        // Make sure all required DOM elements exist
        const statCards = document.querySelectorAll('.stat-card .stat-value');
        if (statCards.length >= 4) {
            statCards[0].textContent = data.stats.total_orders.toLocaleString();
            statCards[1].textContent = formatCurrency(data.stats.total_sales);
            statCards[2].textContent = data.stats.total_customers.toLocaleString();
            statCards[3].textContent = formatCurrency(data.stats.avg_order_value);
        } else {
            console.warn('Stat cards not found in the DOM');
        }
        
        // Return sales data for table population
        return data.sales || [];
    } catch (error) {
        console.error('Error loading stats:', error);
        showNotification('Error', `Failed to load sales statistics: ${error.message}`, 'error');
        return [];
    }
}

async function populateSalesTable() {
    const tbody = document.getElementById('salesTableBody');
    tbody.innerHTML = ''; // Clear existing content
    
    const sales = await loadStats();
    
    if (sales.length === 0) {
        const row = document.createElement('tr');
        row.innerHTML = '<td colspan="10" class="no-data">No sales data available</td>';
        tbody.appendChild(row);
        return;
    }

    sales.forEach(sale => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>#${String(sale.order_id).padStart(5, '0')}</td>
            <td>${formatDate(sale.date_time)}</td>
            <td>${sale.customer}</td>
            <td>${sale.product}</td>
            <td>${sale.category}</td>
            <td>${sale.quantity}</td>
            <td>${formatCurrency(sale.unit_price)}</td>
            <td>${formatCurrency(sale.total)}</td>
            <td><span class="payment-badge ${sale.payment}">${sale.payment === 'cod' ? 'COD' : 'GCash'}</span></td>
            <td><span class="status-badge status-${sale.status}">${sale.status}</span></td>
        `;
        tbody.appendChild(row);
    });

    // Update filters with available data
    updateFilters(sales);
}

function updateFilters(sales) {
    // Get unique values for each filter
    const products = [...new Set(sales.map(s => s.product))];
    const categories = [...new Set(sales.map(s => s.category))];
    const paymentMethods = [...new Set(sales.map(s => s.payment))];
    const statuses = [...new Set(sales.map(s => s.status))];

    // Update product filter
    const productFilter = document.getElementById('productFilter');
    products.forEach(product => {
        const option = document.createElement('option');
        option.value = product;
        option.textContent = product;
        productFilter.appendChild(option);
    });

    // Update category filter
    const categoryFilter = document.getElementById('categoryFilter');
    categories.forEach(category => {
        const option = document.createElement('option');
        option.value = category;
        option.textContent = category;
        categoryFilter.appendChild(option);
    });

    // Update payment filter
    const paymentFilter = document.getElementById('paymentFilter');
    paymentMethods.forEach(method => {
        if (!paymentFilter.querySelector(`option[value="${method}"]`)) {
            const option = document.createElement('option');
            option.value = method;
            option.textContent = method === 'cod' ? 'Cash on Delivery' : 'GCash';
            paymentFilter.appendChild(option);
        }
    });

    // Update status filter
    const statusFilter = document.getElementById('statusFilter');
    statuses.forEach(status => {
        if (!statusFilter.querySelector(`option[value="${status}"]`)) {
            const option = document.createElement('option');
            option.value = status;
            option.textContent = status.charAt(0).toUpperCase() + status.slice(1);
            statusFilter.appendChild(option);
        }
    });
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('salesTableBody')) {
        populateSalesTable();
        
        // Add filter event listeners
        ['productFilter', 'categoryFilter', 'paymentFilter', 'statusFilter'].forEach(id => {
            document.getElementById(id)?.addEventListener('change', function() {
                filterSalesTable();
            });
        });
    }
});

// Filter functionality
function filterSalesTable() {
    const productFilter = document.getElementById('productFilter').value;
    const categoryFilter = document.getElementById('categoryFilter').value;
    const paymentFilter = document.getElementById('paymentFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;

    document.querySelectorAll('#salesTableBody tr').forEach(row => {
        const cells = row.cells;
        const matchesProduct = !productFilter || cells[3].textContent === productFilter;
        const matchesCategory = !categoryFilter || cells[4].textContent === categoryFilter;
        const matchesPayment = !paymentFilter || cells[8].textContent.toLowerCase().includes(paymentFilter.toLowerCase());
        const matchesStatus = !statusFilter || cells[9].textContent.toLowerCase() === statusFilter.toLowerCase();

        row.style.display = matchesProduct && matchesCategory && matchesPayment && matchesStatus ? '' : 'none';
    });
}