const lightbox = document.querySelector('[data-lightbox]');

if (lightbox) {
    const image = lightbox.querySelector('[data-lightbox-image]');
    const caption = lightbox.querySelector('[data-lightbox-caption]');
    const closeButton = lightbox.querySelector('[data-lightbox-close]');

    document.querySelectorAll('[data-lightbox-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            image.src = trigger.dataset.src ?? '';
            image.alt = trigger.dataset.alt ?? '';
            caption.textContent = trigger.dataset.caption ?? '';

            lightbox.showModal();
        });
    });

    closeButton?.addEventListener('click', () => lightbox.close());

    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox) {
            lightbox.close();
        }
    });
}
