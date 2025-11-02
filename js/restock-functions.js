// Restock modal handling functions
function showRestockModal(productId, productName) {
    // Create modal element
    const modal = document.createElement('div');
    modal.className = 'restock-modal';
    modal.style.display = 'block';

    // Set minimum date to 90 days from now
    const today = new Date();
    const minDate = new Date(today);
    minDate.setDate(today.getDate() + 90);
    const minDateString = minDate.toISOString().split('T')[0];

    // Modal content
    modal.innerHTML = `
        <div class="restock-modal-content">
            <div class="restock-modal-header">
                <h3>Restock Product</h3>
                <button type="button" class="close-modal">&times;</button>
            </div>
            <form id="restockForm">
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
                    <input type="date" id="expiration_date" name="expiration_date" min="${minDateString}" required>
                    <div class="expiration-note">
                        Must be at least 3 months (90 days) after today to prevent waste.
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

    // Setup event listeners
    const form = modal.querySelector('#restockForm');
    const closeBtn = modal.querySelector('.close-modal');
    const cancelBtn = modal.querySelector('.btn-cancel');

    // Close modal function
    const closeModal = () => {
        modal.style.display = 'none';
        setTimeout(() => modal.remove(), 300);
    };

    // Add event listeners
    closeBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        handleRestockSubmit(e, closeModal);
    });
}

async function handleRestockSubmit(event, closeModalCallback) {
    const form = event.target;
    const formData = new FormData(form);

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
            // Close modal
            if (closeModalCallback) closeModalCallback();
            
            // Show success message
            if (typeof showNotification === 'function') {
                showNotification('Success', 'Product restocked successfully', 'success');
            } else {
                alert('Product restocked successfully');
            }
            
            // Refresh page to show updated stock
            setTimeout(() => location.reload(), 1000);
        } else {
            throw new Error(data.message || 'Failed to restock product');
        }
    } catch (error) {
        console.error('Error:', error);
        if (typeof showNotification === 'function') {
            showNotification('Error', error.message, 'error');
        } else {
            alert('Error: ' + error.message);
        }
    }
}

// Initialize click handlers for product rows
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