const menuToggle = document.getElementById('menuToggle');
const navLinks = document.getElementById('navLinks');

if (menuToggle && navLinks) {
  menuToggle.addEventListener('click', () => {
    const isOpen = navLinks.classList.toggle('open');
    menuToggle.setAttribute('aria-expanded', String(isOpen));
  });

  navLinks.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      navLinks.classList.remove('open');
      menuToggle.setAttribute('aria-expanded', 'false');
    });
  });
}

// Saat tombol "Tanyakan produk" diklik, isi pesan secara otomatis.
document.querySelectorAll('.product-link').forEach(link => {
  link.addEventListener('click', () => {
    const productName = link.dataset.product || '';
    const message = document.getElementById('message');
    if (message) message.value = `Halo Jellito, saya ingin bertanya tentang ${productName}.`;
  });
});
