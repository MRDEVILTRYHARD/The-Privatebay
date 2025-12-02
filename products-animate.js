// Paginated fade-in loading for product cards (scroll only triggers next batch, does not move cards)
document.addEventListener('DOMContentLoaded', function () {
  const productsList = document.querySelector('.products-list');
  const productSlots = Array.from(document.querySelectorAll('.product-card'));
  const batchSize = 4;
  let currentBatch = 0;
  let autoCycleInterval = null;

  // Get all products from PHP
  const allProducts = window.productsData || [];

  function fillSlots(batch) {
    const start = batch * batchSize;
    for (let slot = 0; slot < batchSize; slot++) {
      const card = productSlots[slot];
      const product = allProducts[start + slot];
      card.classList.remove('visible');
      card.innerHTML = '';
      if (product) {
        card.innerHTML = `
          <img src="images/products/${product.id}.png" alt="${product.name}" class="product-image" />
          <div class="product-info">
            <h2 class="product-name">${product.name}</h2>
            <p class="product-desc">${product.description}</p>
            <!-- Prices/cart removed per request -->
          </div>
        `;
        setTimeout(() => {
          card.classList.add('visible');
        }, slot * 100);
      }
    }
  }
  let isPaused = false;

  function startAutoCycle() {
    if (autoCycleInterval || isPaused) return;
    autoCycleInterval = setInterval(() => {
      nextBatch();
    }, 7000);
  }

  function nextBatch() {
    let batches = Math.ceil(allProducts.length / batchSize);
    currentBatch = (currentBatch + 1) % batches;
    fillSlots(currentBatch);
  }

  function prevBatch() {
    let batches = Math.ceil(allProducts.length / batchSize);
    currentBatch = (currentBatch - 1 + batches) % batches;
    fillSlots(currentBatch);
  }
  // Add event listeners for navigation buttons
  const prevBtn = document.querySelector('.products-nav.prev');
  const nextBtn = document.querySelector('.products-nav.next');
  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      stopAutoCycle();
      prevBatch();
    });
  }
  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      stopAutoCycle();
      nextBatch();
    });
  }

  function stopAutoCycle() {
    if (autoCycleInterval) {
      clearInterval(autoCycleInterval);
      autoCycleInterval = null;
    }
  }

  // Pause cycling on hover
  productSlots.forEach(card => {
    card.addEventListener('mouseenter', () => {
      isPaused = true;
      stopAutoCycle();
    });
    card.addEventListener('mouseleave', () => {
      isPaused = false;
      startAutoCycle();
    });
  });

  function showProductsList() {
    productsList.classList.add('visible');
    currentBatch = 0;
    fillSlots(currentBatch);
    startAutoCycle();
  }

  function hideProductsList() {
    productsList.classList.remove('visible');
    stopAutoCycle();
    productSlots.forEach(card => {
      card.classList.remove('visible');
      card.innerHTML = '';
    });
    currentBatch = 0;
  }

  let showTimeout = null;
  function onScroll() {
    if (window.scrollY > 50) {
      if (!productsList.classList.contains('visible')) {
        clearTimeout(showTimeout);
        showTimeout = setTimeout(showProductsList, 300);
      }
    } else {
      clearTimeout(showTimeout);
      hideProductsList();
    }
  }

  window.addEventListener('scroll', onScroll);
  onScroll();
});