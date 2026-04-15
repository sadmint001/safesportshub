// Smooth Scroll for Navigation Links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    const targetId = this.getAttribute('href');
    if (targetId === '#') return;
    
    document.querySelector(targetId).scrollIntoView({
      behavior: 'smooth',
    });
  });
});

// Product Preview Modal Functionality
document.addEventListener('DOMContentLoaded', () => {
    const modalElement = document.getElementById('productModal');
    if (!modalElement) return;
    
    const modal = new bootstrap.Modal(modalElement);

    document.querySelectorAll('.view-details-btn').forEach(button => {
        button.addEventListener('click', function() {
            const name = this.getAttribute('data-name');
            const image = this.getAttribute('data-image');
            const price = this.getAttribute('data-price');
            
            document.getElementById('modalProductName').innerText = name;
            document.getElementById('modalProductImage').src = image;
            document.getElementById('modalProductPrice').innerText = price;
            
            modal.show();
        });
    });
});
