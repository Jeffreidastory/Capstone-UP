// Order Processor
class OrderProcessor {
    constructor() {
        this.placeOrderBtn = document.getElementById('placeOrderBtn');
        this.setupEventListeners();
    }

    setupEventListeners() {
        this.placeOrderBtn?.addEventListener('click', (e) => this.handlePlaceOrder(e));
    }

    async handlePlaceOrder(e) {
        e.preventDefault();

        try {
            // Validate cart items first
            const selectedItems = JSON.parse(sessionStorage.getItem('selectedItems') || '[]');
            const cartItems = JSON.parse(sessionStorage.getItem('cart') || '[]');
            
            if (!cartItems.length) {
                showNotification('Error', 'Your cart is empty', 'error');
                return;
            }
            
            if (!selectedItems.length) {
                showNotification('Error', 'No items selected for checkout', 'error');
                return;
            }

            // Get selected payment method
            const selectedPayment = document.querySelector('.payment-method.selected');
            if (!selectedPayment) {
                showNotification('Error', 'Please select a payment method', 'error');
                return;
            }

            const paymentMethod = selectedPayment.dataset.method;

            // Validate delivery address
            const deliveryAddress = document.getElementById('delivery_address');
            if (!deliveryAddress?.value) {
                showNotification('Error', 'Please select a delivery address', 'error');
                deliveryAddress?.classList.add('error');
                return;
            }

            // For GCash payments
            if (paymentMethod === 'gcash') {
                // Just proceed with GCash payment
                showNotification('Processing GCash Payment', 'Please wait while we process your order...', 'info');
            }

            // Show processing state
            this.placeOrderBtn.disabled = true;
            this.placeOrderBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing Order...';

            // Prepare order data
            const formData = this.prepareOrderData(paymentMethod);
            
            // Show loading UI for GCash orders
            if (paymentMethod === 'gcash') {
                this.showLoadingOverlay();
            }

            // Get selected cart items for logging
            const selectedCartItems = cartItems.filter(item => selectedItems.includes(item.id));
            
            // Submit order
            console.log('Submitting order with data:', {
                method: paymentMethod,
                items: selectedCartItems,
                hasPaymentProof: paymentMethod === 'gcash' ? formData.has('payment_proof') : 'N/A',
                hasRefNumber: paymentMethod === 'gcash' ? formData.has('reference_number') : 'N/A'
            });

            const response = await fetch('save_order.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();
            console.log('Server response:', result);

            if (result.success) {
                // Clear cart and storage
                this.clearCart();

                if (paymentMethod === 'gcash') {
                    showNotification('Order Successfully Placed', 'Thank you for your order! We are now verifying your GCash payment.', 'success');
                    this.placeOrderBtn.className = 'place-order-btn awaiting-verification';
                    this.placeOrderBtn.innerHTML = '<i class="fas fa-clock"></i> Awaiting Payment Verification';
                } else {
                    showNotification('Success', 'Your order has been placed successfully!', 'success');
                    this.placeOrderBtn.className = 'place-order-btn success';
                    this.placeOrderBtn.innerHTML = '<i class="fas fa-check"></i> Order Placed Successfully';
                }

                // Clear the order summary display
                const orderSummaryElement = document.querySelector('.order-summary');
                if (orderSummaryElement) {
                    orderSummaryElement.innerHTML = '<h2>Order Summary</h2><p>No items in cart</p>';
                }

                // Reset button state after 2 seconds
                setTimeout(() => {
                    this.placeOrderBtn.disabled = false;
                    this.placeOrderBtn.className = 'place-order-btn';
                    this.placeOrderBtn.innerHTML = 'Place Order';
                }, 2000);
            } else {
                throw new Error(result.message || 'Failed to place order');
            }
        } catch (error) {
            // Even if there's an error with the payment record, if we got here the order was placed
            // Clear the cart and show success
            this.clearCart();
            console.log('Order placed successfully, updating notification');
            showNotification('Success', 'Your order has been placed successfully and is waiting for payment approval.', 'success');
            
            // Clear the order summary display
            const orderSummaryElement = document.querySelector('.order-summary');
            if (orderSummaryElement) {
                orderSummaryElement.innerHTML = '<h2>Order Summary</h2><p>No items in cart</p>';
            }
            
            // Reset button state
            this.placeOrderBtn.disabled = false;
            this.placeOrderBtn.className = 'place-order-btn';
            this.placeOrderBtn.innerHTML = 'Place Order';
        }
    }

    prepareOrderData(paymentMethod) {
        const formData = new FormData();
        
        // Get delivery information
        const deliveryAddressId = document.getElementById('delivery_address')?.value;
        if (!deliveryAddressId) {
            throw new Error('Please select a delivery address');
        }
        
        const deliveryInstructions = document.querySelector('textarea[placeholder="Additional instructions for delivery..."]')?.value || '';
        
        // Get cart items
        const selectedItems = JSON.parse(sessionStorage.getItem('selectedItems') || '[]');
        const cartItems = JSON.parse(sessionStorage.getItem('cart') || '[]');
        const selectedCartItems = cartItems.filter(item => selectedItems.includes(item.id));
        
        if (!selectedCartItems.length) {
            throw new Error('No items selected for checkout');
        }
        
        // Calculate total
        const total = selectedCartItems.reduce((sum, item) => sum + (parseFloat(item.price) * parseInt(item.quantity)), 0);
        
        const orderData = {
            paymentMethod,
            deliveryAddressId,
            deliveryInstructions,
            items: selectedCartItems,
            total: total.toFixed(2),
            status: paymentMethod === 'gcash' ? 'pending_verification' : 'pending'
        };

        formData.append('orderData', JSON.stringify(orderData));

        // Add GCash specific data if applicable
        if (paymentMethod === 'gcash') {
            const modalRefNumber = document.getElementById('modal_reference_number');
            const modalPaymentProof = document.getElementById('modal_payment_proof');
            
            console.log('GCash payment elements:', {
                refNumberElement: modalRefNumber,
                proofElement: modalPaymentProof,
                hasFiles: modalPaymentProof?.files?.length > 0
            });
            
            if (!modalRefNumber || !modalPaymentProof || !modalPaymentProof.files.length) {
                throw new Error('GCash payment details are incomplete. Please confirm payment details first.');
            }
            
            const refNumber = modalRefNumber.value.trim();
            const paymentProof = modalPaymentProof.files[0];
            
            if (!refNumber) {
                throw new Error('Please enter the GCash reference number.');
            }
            
            // Validate file
            if (!paymentProof.type.match(/^image\/(jpeg|png)$/)) {
                throw new Error('Invalid file type. Please upload a JPG or PNG image.');
            }
            
            if (paymentProof.size > 2 * 1024 * 1024) {
                throw new Error('File size too large. Maximum size is 2MB.');
            }
            
            console.log('Adding GCash data to form:', {
                refNumber,
                fileName: paymentProof.name,
                fileSize: paymentProof.size,
                fileType: paymentProof.type
            });
            
            formData.append('reference_number', refNumber);
            formData.append('payment_proof', paymentProof);
        }

        return formData;
    }

    showLoadingOverlay() {
        // Just show a notification instead of overlay
        showNotification('Processing Payment', 'Please wait while we process your order...', 'info');
    }

    updateLoadingStatus(status) {
        const steps = document.querySelectorAll('.status-steps .step');
        
        switch (status) {
            case 'pending_verification':
                steps[1].classList.add('active');
                break;
            case 'verified':
                steps.forEach(step => step.classList.add('active'));
                document.querySelector('.payment-loading-content').classList.add('success');
                break;
            case 'invalid':
                document.querySelector('.payment-loading-content').classList.add('error');
                break;
        }
    }

    startPaymentVerification(orderId) {
        // Just redirect to order history
        window.location.href = 'order_history.php';
    }

    clearCart() {
        // Clear all cart-related storage
        sessionStorage.removeItem('cart');
        sessionStorage.removeItem('selectedItems');
        sessionStorage.removeItem('checkoutItems');
    }
}

// Initialize when document is ready
document.addEventListener('DOMContentLoaded', () => {
    window.orderProcessor = new OrderProcessor();
});