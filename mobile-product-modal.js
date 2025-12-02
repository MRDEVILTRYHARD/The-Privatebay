document.addEventListener('DOMContentLoaded', () => {
  const grid = document.querySelector('.products-grid') || document.querySelector('.products-grid');
  const cards = Array.from(document.querySelectorAll('.mobile-product-card'));

  if (!cards.length) return;

  function createModal(product, cardRect) {
    // Create overlay
    const overlay = document.createElement('div');
    overlay.className = 'mobile-modal-overlay';

    // Create content container
    const content = document.createElement('div');
    content.className = 'mobile-modal-content';

    // Image
    const img = document.createElement('img');
    img.src = `images/products/${product.id}.png`;
    img.alt = product.name;
    img.className = 'mobile-modal-image';

    // Title
    const title = document.createElement('h3');
    title.className = 'mobile-modal-title';
    title.textContent = product.name;

    // Description
    const desc = document.createElement('p');
    desc.className = 'mobile-modal-desc';
    desc.textContent = product.description;

    // Close button
    const closeBtn = document.createElement('button');
    closeBtn.className = 'mobile-modal-close';
    closeBtn.innerHTML = '×';

    content.appendChild(img);
    content.appendChild(title);
    content.appendChild(desc);
    content.appendChild(closeBtn);
    overlay.appendChild(content);
    document.body.appendChild(overlay);

    // Initial FLIP position based on cardRect
    const vw = Math.max(document.documentElement.clientWidth || 0, window.innerWidth || 0);
    const vh = Math.max(document.documentElement.clientHeight || 0, window.innerHeight || 0);

    // Position content same as card rect
    content.style.position = 'fixed';
    content.style.left = cardRect.left + 'px';
    content.style.top = cardRect.top + 'px';
    content.style.width = cardRect.width + 'px';
    content.style.height = cardRect.height + 'px';
    content.style.transform = 'none';
    content.style.transition = 'all 450ms cubic-bezier(0.2,0,0,1)';
    overlay.style.opacity = '0';

    // Force repaint
    void content.offsetWidth;

    // Animate to center/expanded
    requestAnimationFrame(() => {
      overlay.style.opacity = '1';
      const targetWidth = Math.min(vw - 32, 720);
      const targetHeight = Math.min(vh - 120, 720);
      content.style.left = Math.round((vw - targetWidth) / 2) + 'px';
      content.style.top = Math.round((vh - targetHeight) / 2) + 'px';
      content.style.width = targetWidth + 'px';
      content.style.height = targetHeight + 'px';
    });

    function closeOverlay() {
      // animate back to card
      overlay.style.opacity = '0';
      content.style.left = cardRect.left + 'px';
      content.style.top = cardRect.top + 'px';
      content.style.width = cardRect.width + 'px';
      content.style.height = cardRect.height + 'px';
      setTimeout(() => overlay.remove(), 470);
    }

    overlay.addEventListener('click', (e) => {
      if (e.target === overlay || e.target === closeBtn) closeOverlay();
    });

    window.addEventListener('resize', closeOverlay, { once: true });
  }

  cards.forEach((card, idx) => {
    card.style.cursor = 'pointer';
    card.addEventListener('click', (e) => {
      const product = (window.productsData || [])[idx];
      if (!product) return;
      const rect = card.getBoundingClientRect();
      createModal(product, rect);
    });
  });
});
