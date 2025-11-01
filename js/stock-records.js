async function handleRestock(form) {
    try {
        const productId = form.querySelector('#productId').value;
        const quantity = form.querySelector('#quantity').value;
        const costPerUnit = form.querySelector('#costPerUnit').value;
        const expirationDate = form.querySelector('#expirationDate').value;
        
        if (!productId || !quantity || !costPerUnit || !expirationDate) {
            throw new Error('Please fill in all required fields');

    // Create form data
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('restock_quantity', quantity);
    formData.append('cost_per_unit', costPerUnit);
    formData.append('expiration_date', expirationDate);

    try {
        const response = await fetch('process_restock.php', {
            method: 'POST',
            body: formData
        });

        if (!response.ok) {
            throw new Error('Network response was not ok');
        }

        const data = await response.json();

        if (data.success) {
            // Add new card to the grid
            const stockRecordsGrid = document.querySelector('.stock-records-grid');
            if (stockRecordsGrid) {
                const newCard = createStockRecordCard(data.record);
                stockRecordsGrid.insertAdjacentHTML('afterbegin', newCard);
            }

            // Close modal
            const modal = document.querySelector('.restock-modal');
            if (modal) {
                modal.style.display = 'none';
                setTimeout(() => modal.remove(), 300);
            }

            // Show success message
            showNotification('Success', 'Stock has been updated successfully', 'success');
        } else {
            throw new Error(data.message || 'Failed to restock product');
        }
    } catch (error) {
        showNotification('Error', error.message, 'error');
    }
}

function createStockRecordCard(record) {
    const restockDate = new Date(record.restock_date).toLocaleString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        hour: 'numeric',
        minute: 'numeric',
        hour12: true
    });
    const expirationDate = new Date(record.expiration_date).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric'
    });
    
    return `
        <div class="stock-record-card">
            <div class="stock-record-header">
                <h3 class="stock-record-title">${record.product_name}</h3>
                ${record.image ? `<img src="../uploaded_img/${record.image}" alt="${record.product_name}">` : ''}
            </div>
            <div class="stock-record-quantity">
                Quantity: ${record.restock_quantity} ${record.unit_measurement || 'units'}
            </div>
            <div class="stock-record-price">
                <div>Cost: ₱${parseFloat(record.cost_per_unit).toFixed(2)}</div>
                <div>Final: ₱${parseFloat(record.final_price).toFixed(2)}</div>
            </div>
            <div class="stock-record-dates">
                <div>Restocked: ${restockDate}</div>
                <div>Expires: ${expirationDate}</div>
            </div>
        </div>
    `;
}