document.addEventListener('DOMContentLoaded', function() {
    // Add click event listeners to table rows
    function initializeClickableRows() {
        const productRows = document.querySelectorAll('.clickable-row');
        productRows.forEach(row => {
            row.addEventListener('click', function() {
                const productId = this.getAttribute('data-id');
                const productName = this.querySelector('td:nth-child(2)').textContent;
                showRestockModal(productId, productName);
            });
        });
    }
    
    // Initial setup
    initializeClickableRows();
});

function showRestockModal(productId, productName) {
    // Create modal element
    const modal = document.createElement('div');
    modal.className = 'restock-modal';

    // Set minimum date to 90 days from now
    const today = new Date();
    const minDate = new Date(today);
    minDate.setDate(today.getDate() + 90); // Add 90 days
    const minDateString = minDate.toISOString().split('T')[0];

    // Modal content
    modal.innerHTML = `
        <div class="restock-modal-content">
            <div class="restock-modal-header">
                <h3>Restock Product</h3>
                <button class="close-modal">&times;</button>
            </div>
            <form id="restockForm">
                <input type="hidden" id="productId" value="${productId}">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" value="${productName}" readonly>
                </div>
                <div class="form-group">
                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" min="1" required>
                </div>
                <div class="form-group">
                    <label for="costPerUnit">Cost per Unit</label>
                    <input type="number" id="costPerUnit" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="expirationDate">Expiration Date</label>
                    <input type="date" id="expirationDate" min="${minDateString}" required>
                    <div class="expiration-note">
                        Must be at least 3 months (90 days) after today to prevent waste.
                    </div>
                </div>
                <div class="modal-buttons">
                    <button type="button" class="btn-cancel">Cancel</button>
                    <button type="button" class="btn-restock">Restock</button>
                </div>
            </form>
        </div>
    `;

    // Add modal to document
    document.body.appendChild(modal);

    // Show modal with animation
    setTimeout(() => modal.style.display = 'block', 0);

    // Close button functionality
    const closeBtn = modal.querySelector('.close-modal');
    const cancelBtn = modal.querySelector('.btn-cancel');
    const closeModal = () => {
        modal.style.display = 'none';
        setTimeout(() => modal.remove(), 300);
    };

    closeBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);

    // Close on outside click
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });

    // Restock button functionality
    const restockBtn = modal.querySelector('.btn-restock');
    restockBtn.addEventListener('click', function() {
        const form = modal.querySelector('#restockForm');
        if (form.checkValidity()) {
            handleRestock(form);
        } else {
            form.reportValidity();
        }
    });
}