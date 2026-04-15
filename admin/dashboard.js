document.addEventListener('DOMContentLoaded', function() {
    // Use the global variable set in dashboard.php
    const csrfToken = window.csrfToken;

    // Handle product delete button clicks
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            if (confirm('Are you sure you want to delete this product?')) {
                fetch('delete_product.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: `product_id=${productId}&csrf_token=${csrfToken}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const row = this.closest('tr');
                        row.remove(); // Remove the row from the table
                        renumberProductRows();
                    } else {
                        alert('Error: ' + data.error);
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        });
    });

    // Handle contact delete button clicks
    document.querySelectorAll('.delete-contact-btn').forEach(button => {
        button.addEventListener('click', function() {
            const contactId = this.getAttribute('data-contact-id');
            if (confirm('Are you sure you want to delete this contact message?')) {
                fetch('delete_contact.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: `contact_id=${contactId}&csrf_token=${csrfToken}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const row = this.closest('tr');
                        row.remove(); // Remove the row from the table
                        renumberContactRows();
                    } else {
                        alert('Error: ' + data.error);
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        });
    });

    // Handle form submission for adding products using AJAX only
    const addProductForm = document.querySelector('.add-product');
    if (addProductForm) {
        addProductForm.addEventListener('submit', function(e) {
            e.preventDefault(); // Prevent default form submission
            console.log('Form submitted.');
            // Disable the submit button to prevent double submission
            const submitButton = addProductForm.querySelector('input[type="submit"]');
            submitButton.disabled = true;

            const formData = new FormData(this);
            fetch('dashboard.php', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                console.log('Response:', data);
                if (data.success) {
                    // Reload the page to show the updated product list and flash message
                    window.location.reload();
                } else {
                    alert('Error: ' + data.error);
                    submitButton.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                submitButton.disabled = false;
            });
        });
    }

    // Function to renumber product rows sequentially
    function renumberProductRows() {
        const rows = document.querySelectorAll('#products table tr');
        let counter = 1;
        rows.forEach((row, index) => {
            if (index > 0) { // Skip header row
                const firstCell = row.querySelector('td:first-child');
                if (firstCell) {
                    firstCell.textContent = counter++;
                }
            }
        });
    }

    // Function to renumber contact rows sequentially
    function renumberContactRows() {
        const rows = document.querySelectorAll('#contacts table tr');
        let counter = 1;
        rows.forEach((row, index) => {
            if (index > 0) { // Skip header row
                const firstCell = row.querySelector('td:first-child');
                if (firstCell) {
                    firstCell.textContent = counter++;
                }
            }
        });
    }
});
