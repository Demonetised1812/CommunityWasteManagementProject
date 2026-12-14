/**
 * Small, optional enhancements. Every page also works without JavaScript.
 *
 * Each feature looks for a data-* attribute in the HTML, so it's easy to see
 * from a Blade view which behaviour applies to which element.
 */

/* Flash message ------------------------------------------------------------
 * <div data-flash> ... <button data-flash-close>
 * Hides itself after a few seconds, or when the close button is pressed.
 */
document.querySelectorAll('[data-flash]').forEach((flash) => {
    const hide = () => flash.remove();
    flash.querySelector('[data-flash-close]')?.addEventListener('click', hide);
    setTimeout(hide, 6000);
});

/* Confirmation -------------------------------------------------------------
 * <form data-confirm="Are you sure?">
 * Asks before submitting destructive forms such as "Withdraw report".
 */
document.addEventListener('submit', (event) => {
    const message = event.target.dataset?.confirm;
    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

/* Demo sign-in -------------------------------------------------------------
 * <button data-demo-email="..." data-demo-password="...">
 * Fills the sign-in form with a demo account and submits it.
 */
document.querySelectorAll('[data-demo-email]').forEach((button) => {
    button.addEventListener('click', () => {
        const form = document.getElementById('login-form');
        form.elements.email.value = button.dataset.demoEmail;
        form.elements.password.value = button.dataset.demoPassword;
        form.requestSubmit();
    });
});

/* Photo picker -------------------------------------------------------------
 * <div data-photo-picker data-max="3">
 *   <input type="file" multiple>
 *   <div data-photo-preview></div>
 *   <label data-photo-consent hidden>...</label>   (optional)
 * </div>
 *
 * Phone cameras produce 3-10 MB photos. Each photo is resized to at most
 * 1600px and re-encoded as JPEG before upload, which keeps uploads fast on
 * mobile data and well under the server's size limit.
 */
const MAX_PHOTO_SIZE = 1600;

async function compressPhoto(file) {
    try {
        const bitmap = await createImageBitmap(file);
        const scale = Math.min(1, MAX_PHOTO_SIZE / Math.max(bitmap.width, bitmap.height));
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(bitmap.width * scale);
        canvas.height = Math.round(bitmap.height * scale);
        canvas.getContext('2d').drawImage(bitmap, 0, 0, canvas.width, canvas.height);

        const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.8));
        const name = file.name.replace(/\.\w+$/, '') + '.jpg';

        return new File([blob], name, { type: 'image/jpeg' });
    } catch {
        // If the browser can't decode the image, upload the original instead.
        return file;
    }
}

document.querySelectorAll('[data-photo-picker]').forEach((picker) => {
    const input = picker.querySelector('input[type=file]');
    const preview = picker.querySelector('[data-photo-preview]');
    const consent = picker.querySelector('[data-photo-consent]');
    const max = Number(picker.dataset.max || 3);
    let photos = [];

    // Put the current list of photos back into the file input and redraw the previews.
    const render = () => {
        const files = new DataTransfer();
        photos.forEach((photo) => files.items.add(photo));
        input.files = files.files;

        preview.replaceChildren(...photos.map((photo, index) => {
            const tile = document.createElement('div');
            tile.className = 'relative aspect-square overflow-hidden rounded-xl bg-neutral-100';

            const image = document.createElement('img');
            image.src = URL.createObjectURL(photo);
            image.alt = `Photo ${index + 1}`;
            image.className = 'size-full object-cover';

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.textContent = '×';
            remove.setAttribute('aria-label', `Remove photo ${index + 1}`);
            remove.className = 'absolute top-1.5 right-1.5 grid size-7 place-items-center rounded-full bg-black/60 text-lg leading-none text-white';
            remove.addEventListener('click', () => {
                photos.splice(index, 1);
                render();
            });

            tile.append(image, remove);
            return tile;
        }));

        if (consent) {
            consent.hidden = photos.length === 0;
        }
    };

    input.addEventListener('change', async () => {
        const picked = Array.from(input.files).filter((file) => file.type.startsWith('image/'));
        const compressed = await Promise.all(picked.map(compressPhoto));
        photos = [...photos, ...compressed].slice(0, max);
        render();
    });
});

/* Weight stepper -----------------------------------------------------------
 * <div data-stepper> <button data-step="-0.5"> <input> <button data-step="0.5"> </div>
 * Large +/- buttons so residents don't have to type decimals on a phone.
 */
document.querySelectorAll('[data-stepper]').forEach((stepper) => {
    const input = stepper.querySelector('input');

    stepper.querySelectorAll('[data-step]').forEach((button) => {
        button.addEventListener('click', () => {
            const next = Math.max(0, (Number(input.value) || 0) + Number(button.dataset.step));
            input.value = next ? next.toFixed(1) : '';
            input.dispatchEvent(new Event('input', { bubbles: true }));
        });
    });
});

/* Reward estimate ----------------------------------------------------------
 * <form data-reward-estimate data-currency="RM">
 *   material radios or a hidden element with data-rate, an input with data-weight,
 *   and an element with data-reward-output
 * Shows weight × rate as the user types. The real reward uses the verified weight.
 */
document.querySelectorAll('[data-reward-estimate]').forEach((form) => {
    const currency = form.dataset.currency || 'RM';

    const update = () => {
        const material = form.querySelector('[data-rate]:checked') || form.querySelector('[data-rate]:not(input)');
        const rate = Number(material?.dataset.rate || 0);
        const weight = Number(form.querySelector('[data-weight]')?.value || 0);

        form.querySelectorAll('[data-reward-output]').forEach((output) => {
            output.textContent = `${currency} ${(rate * weight).toFixed(2)}`;
        });
    };

    form.addEventListener('input', update);
    form.addEventListener('change', update);
    update();
});

/* Reject with a reason -----------------------------------------------------
 * <button data-reject name="decision" value="reject"> inside a form with
 * <input type="hidden" name="verifier_note">
 * Asks the verifier why, because the resident sees the reason.
 */
document.querySelectorAll('[data-reject]').forEach((button) => {
    button.addEventListener('click', (event) => {
        const reason = window.prompt('Why is this drop-off being rejected? The resident will see this.');
        if (!reason) {
            event.preventDefault();
            return;
        }
        button.form.elements.verifier_note.value = reason;
    });
});
