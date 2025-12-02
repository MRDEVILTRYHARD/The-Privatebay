const logo = document.getElementById('logo');
const welcome = document.getElementById('welcome');
const search = document.getElementById('search');

function ensureOnScreen(element) {
  const rect = element.getBoundingClientRect();
  const padding = 10;

  let needAdjust = false;
  let newLeft = null;
  let newTop = null;

  if (rect.left < padding) {
    needAdjust = true;
    newLeft = padding;
  }

  if (rect.right > window.innerWidth - padding) {
    needAdjust = true;
    newLeft = window.innerWidth - rect.width - padding;
  }

  if (rect.top < padding) {
    needAdjust = true;
    newTop = padding;
  }

  if (needAdjust) {
    if (newLeft !== null) element.style.left = `${newLeft}px`;
    if (newTop !== null) element.style.top = `${newTop}px`;
  } else {
    element.style.left = '';
    element.style.top = '';
  }
}

function onScrollUpdate() {
  const scrolled = window.scrollY > 50;
  const searchContainer = document.querySelector('.search-container');

  // Toggle scrolled state on elements
  logo.classList.toggle('scrolled', scrolled);
  welcome.classList.toggle('scrolled', scrolled);
  searchContainer.classList.toggle('scrolled', scrolled);

  requestAnimationFrame(() => {
    ensureOnScreen(logo);
    ensureOnScreen(welcome);
    ensureOnScreen(search);
  });
}

// Add event listeners
window.addEventListener('scroll', onScrollUpdate);
window.addEventListener('resize', onScrollUpdate);
document.addEventListener('DOMContentLoaded', onScrollUpdate);

