document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.mobile-toggle');
    const nav = document.querySelector('nav');

    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            nav.classList.toggle('open');
        });
    }

    const galleryLinks = document.querySelectorAll('[data-lightbox]');
    galleryLinks.forEach(link => {
        link.addEventListener('click', event => {
            event.preventDefault();
            const image = new Image();
            image.src = link.href;
            const overlay = document.createElement('div');
            overlay.className = 'lightbox-overlay';
            overlay.innerHTML = '<div class="lightbox-content"></div>';
            overlay.querySelector('.lightbox-content').appendChild(image);
            document.body.appendChild(overlay);
            overlay.addEventListener('click', () => overlay.remove());
        });
    });
});
