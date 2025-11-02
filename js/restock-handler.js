document.addEventListener('DOMContentLoaded', function() {
    // Add click event listeners to product rows
    const productRows = document.querySelectorAll('.products-table .clickable-row');
    productRows.forEach(row => {
        row.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            const productName = this.querySelector('td:nth-child(2)').textContent;
            showRestockModal(productId, productName);
        });
    });

    // Handle restock form submission
    document.addEventListener('submit', function(e) {
        if (e.target.closest('#restockForm')) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);
            
            fetch('process_restock.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Close modal
                    const modal = document.querySelector('.restock-modal');
                    if (modal) {
                        modal.style.display = 'none';
                        setTimeout(() => modal.remove(), 300);
                    }
                    // Show success notification
                    showNotification('Success', 'Product restocked successfully', 'success');
                    // Refresh the stock records
                    location.reload();
                } else {
                    throw new Error(data.message || 'Failed to restock product');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error', error.message, 'error');
            });
        }
    });
});