document.addEventListener('DOMContentLoaded', function() {
    // Initialize restock functionality
    const productRows = document.querySelectorAll('.products-table tr[data-id]');
    productRows.forEach(row => {
        row.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            const productName = this.cells[1].textContent; // Second cell contains product name
            showRestockModal(productId, productName);
        });
    });
});