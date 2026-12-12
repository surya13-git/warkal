const lightbox = document.querySelector('[data-lightbox]');

if (lightbox) {
    const image = lightbox.querySelector('[data-lightbox-image]');
    const caption = lightbox.querySelector('[data-lightbox-caption]');
    const closeButton = lightbox.querySelector('[data-lightbox-close]');
    let lastTrigger = null;

    document.querySelectorAll('[data-lightbox-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            lastTrigger = trigger;
            image.src = trigger.dataset.src ?? '';
            image.alt = trigger.dataset.alt ?? '';
            caption.textContent = trigger.dataset.caption ?? '';

            lightbox.showModal();
        });
    });

    const closeLightbox = () => {
        lightbox.close();
    };

    closeButton?.addEventListener('click', closeLightbox);

    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox) {
            closeLightbox();
        }
    });

    lightbox.addEventListener('close', () => {
        lastTrigger?.focus();
        lastTrigger = null;
    });
}

document.querySelectorAll('[data-image-input]').forEach((input) => {
    input.addEventListener('change', () => {
        const field = input.closest('[data-image-field]');
        const preview = field?.querySelector('[data-image-preview]');
        const placeholder = field?.querySelector('[data-image-placeholder]');
        const file = input.files?.[0];

        if (!preview || !file) {
            return;
        }

        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        preview.classList.add('block');
        placeholder?.classList.add('hidden');
        placeholder?.classList.remove('grid');
    });
});

const slugify = (value) =>
    value
        .toLowerCase()
        .normalize('NFKD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');

document.querySelectorAll('[data-slug-source]').forEach((source) => {
    const target = document.querySelector(source.dataset.slugSource);

    if (!target || target.value !== '') {
        return;
    }

    source.addEventListener('input', () => {
        target.value = slugify(source.value);
    });
});

document.querySelectorAll('[data-confirm]').forEach((element) => {
    element.addEventListener('submit', (event) => {
        if (!window.confirm(element.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

const checkoutForm = document.querySelector('[data-checkout-form]');

if (checkoutForm) {
    const radios = checkoutForm.querySelectorAll('[data-order-type-input]');
    const address = checkoutForm.querySelector('[data-delivery-address]');
    const deliveryRow = checkoutForm.querySelector('[data-delivery-row]');
    const total = checkoutForm.querySelector('[data-order-total]');

    const syncOrderType = () => {
        const selected = checkoutForm.querySelector('[data-order-type-input]:checked');
        const isDelivery = selected?.value === 'delivery';

        address?.classList.toggle('hidden', !isDelivery);
        address?.querySelectorAll('input, textarea').forEach((input) => {
            input.disabled = !isDelivery;
        });

        deliveryRow?.classList.toggle('hidden', !isDelivery);

        if (total) {
            total.textContent = isDelivery ? total.dataset.deliveryTotal : total.dataset.pickupTotal;
        }
    };

    radios.forEach((radio) => radio.addEventListener('change', syncOrderType));
    syncOrderType();
}
