// Restock functionality
function showRestockModal(productId, productName) {
    // Create modal element
    const modal = document.createElement('div');
    modal.className = 'restock-modal';
    modal.style.display = 'block';

    // Set date range: only 3 months from today
    const today = new Date();
    const minDate = new Date(today);
    minDate.setDate(today.getDate() + 1); // Tomorrow
    const minDateString = minDate.toISOString().split('T')[0];
    
    // Maximum date is 3 months (90 days) from today
    const maxDate = new Date(today);
    maxDate.setDate(today.getDate() + 90);
    const maxDateString = maxDate.toISOString().split('T')[0];

    // Set modal content
    modal.innerHTML = `
        <div class="restock-modal-content">
            <div class="restock-modal-header">
                <h3>Restock Product</h3>
                <button type="button" class="close-modal">&times;</button>
            </div>
            <form id="restockForm" onsubmit="return handleRestock(event)">
                <input type="hidden" name="product_id" value="${productId}">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" value="${productName}" readonly>
                </div>
                <div class="form-group">
                    <label for="restock_quantity">Quantity</label>
                    <input type="number" id="restock_quantity" name="restock_quantity" min="1" required>
                </div>
                <div class="form-group">
                    <label for="cost_per_unit">Cost per Unit</label>
                    <input type="number" id="cost_per_unit" name="cost_per_unit" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="expiration_date">Expiration Date</label>
                    <input type="date" id="expiration_date" name="expiration_date" min="${minDateString}" max="${maxDateString}" required>
                    <div class="expiration-note">
                        Select a date within 3 months from today (up to 90 days).
                    </div>
                </div>
                <div class="modal-buttons">
                    <button type="button" class="btn-cancel">Cancel</button>
                    <button type="submit" class="btn-restock">Restock</button>
                </div>
            </form>
        </div>
    `;

    // Add modal to document
    document.body.appendChild(modal);

    // Set up event listeners
    const closeBtn = modal.querySelector('.close-modal');
    const cancelBtn = modal.querySelector('.btn-cancel');

    const closeModal = () => {
        modal.style.display = 'none';
        setTimeout(() => modal.remove(), 300);
    };

    closeBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
}

// Handle restock form submission
function handleRestock(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);

    // Show loading state
    const submitBtn = form.querySelector('.btn-restock');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Processing...';
    submitBtn.disabled = true;

    fetch('../kfood_admin/process_restock_new2.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        return response.text().then(text => {
            try {
                const data = JSON.parse(text);
                if (!response.ok) {
                    throw new Error(data.message || 'Network response was not ok');
                }
                return data;
            } catch (e) {
                console.error('Server response:', text);
                throw new Error(text || 'Invalid server response');
            }
        });
    })
    .then(data => {
        if (data.success) {
            // Close modal
            const modal = form.closest('.restock-modal');
            if (modal) {
                modal.style.display = 'none';
                setTimeout(() => modal.remove(), 300);
            }

            // Show success message
            showNotification('Success', 'Product restocked successfully', 'success');

            // Reload page after a short delay
            setTimeout(() => location.reload(), 1000);
        } else {
            throw new Error(data.message || 'Failed to restock product');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error', error.message, 'error');
        
        // Reset button
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    });

    return false;
}

// Initialize event listeners when document is ready
document.addEventListener('DOMContentLoaded', function() {
    const productRows = document.querySelectorAll('.clickable-row');
    productRows.forEach(row => {
        row.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            const productName = this.querySelector('td:nth-child(2)').textContent;
            showRestockModal(productId, productName);
        });
    });
});