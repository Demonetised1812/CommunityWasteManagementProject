/**
 * Small progressive enhancements. Every page works without JavaScript.
 */

// Auto-dismiss flash messages.
document.querySelectorAll('[data-toast]').forEach((toast) => {
    const close = () => {
        toast.style.transition = 'opacity .25s, transform .25s';
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-6px)';
        setTimeout(() => toast.remove(), 260);
    };
    toast.querySelector('[data-toast-close]')?.addEventListener('click', close);
    setTimeout(close, 6000);
});

// Ask before destructive actions.
document.addEventListener('submit', (event) => {
    const message = event.target.dataset?.confirm;
    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

// One-tap demo accounts on the sign-in screen.
document.querySelectorAll('[data-demo-email]').forEach((button) => {
    button.addEventListener('click', () => {
        const form = document.getElementById('login-form');
        form.querySelector('[name=email]').value = button.dataset.demoEmail;
        form.querySelector('[name=password]').value = button.dataset.demoPassword;
        form.requestSubmit();
    });
});

// Photo pickers with previews and a running count.
document.querySelectorAll('[data-photo-picker]').forEach((picker) => {
    const input = picker.querySelector('input[type=file]');
    const preview = picker.querySelector('[data-photo-preview]');
    const counter = picker.querySelector('[data-photo-count]');
    const consent = document.querySelector('[data-photo-consent]');
    const max = Number(input.dataset.max || 4);
    let files = [];

    const sync = () => {
        const transfer = new DataTransfer();
        files.forEach((file) => transfer.items.add(file));
        input.files = transfer.files;

        preview.replaceChildren(
            ...files.map((file, index) => {
                const tile = document.createElement('div');
                tile.className = 'group relative aspect-square overflow-hidden rounded-xl border border-zinc-200 bg-zinc-100';

                const image = document.createElement('img');
                image.src = URL.createObjectURL(file);
                image.alt = '';
                image.className = 'size-full object-cover';

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'absolute top-1.5 right-1.5 grid size-7 place-items-center rounded-full bg-zinc-900/75 text-white backdrop-blur transition hover:bg-zinc-900';
                remove.setAttribute('aria-label', `Remove ${file.name}`);
                remove.innerHTML = '<svg viewBox="0 0 24 24" class="size-3.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>';
                remove.addEventListener('click', () => {
                    files.splice(index, 1);
                    sync();
                });

                tile.append(image, remove);
                return tile;
            }),
        );

        if (counter) counter.textContent = files.length ? `${files.length} of ${max} selected` : `Up to ${max} photos`;
        if (consent) consent.hidden = files.length === 0;
    };

    input.addEventListener('change', () => {
        const picked = Array.from(input.files).filter((file) => file.type.startsWith('image/'));
        files = [...files, ...picked].slice(0, max);
        sync();
    });
});

// Live reward estimate on the log/verify forms.
document.querySelectorAll('[data-reward-estimate]').forEach((form) => {
    const output = form.querySelector('[data-reward-output]');
    const currency = form.dataset.currency || 'RM';

    const update = () => {
        const material = form.querySelector('[name=material_type]:checked') || form.querySelector('[data-rate]');
        const rate = Number(material?.dataset.rate || 0);
        const weight = Number(form.querySelector('[data-weight]')?.value || 0);
        output.textContent = `${currency} ${(rate * weight).toFixed(2)}`;
    };

    form.addEventListener('input', update);
    form.addEventListener('change', update);
    update();
});
