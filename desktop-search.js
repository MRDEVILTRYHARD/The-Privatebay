// Search functionality for desktop version
document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.getElementById('search');
  const productsGrid = document.querySelector('.products-grid');
  const allProducts = window.productsData || [];

  if (!searchInput) return;

  searchInput.addEventListener('input', function () {
    const query = this.value.toLowerCase().trim();

    if (query === '') {
      // Show all products
      const cards = document.querySelectorAll('.desktop-product-card');
      cards.forEach(card => {
        card.style.display = 'flex';
      });
      return;
    }

    // Filter products
    const cards = document.querySelectorAll('.desktop-product-card');
    let visibleCount = 0;

    cards.forEach((card, index) => {
      const product = allProducts[index];
      if (!product) return;

      const name = product.name.toLowerCase();
      const desc = product.description.toLowerCase();

      if (name.includes(query) || desc.includes(query)) {
        card.style.display = 'flex';
        visibleCount++;
      } else {
        card.style.display = 'none';
      }
    });

    // Show "no results" message if needed
    if (visibleCount === 0 && productsGrid) {
      if (!document.querySelector('.no-results-message')) {
        const message = document.createElement('div');
        message.className = 'no-results-message';
        message.textContent = `No products found matching "${query}"`;
        message.style.cssText = `
          grid-column: 1 / -1;
          text-align: center;
          padding: 40px;
          color: #999;
          font-size: 1.1rem;
        `;
        productsGrid.appendChild(message);
      }
    } else {
      const message = document.querySelector('.no-results-message');
      if (message) message.remove();
    }
  });

  // Clear search on escape key
  searchInput.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      this.value = '';
      this.dispatchEvent(new Event('input'));
    }
  });
});
