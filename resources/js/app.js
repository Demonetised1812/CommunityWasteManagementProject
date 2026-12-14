/**
 * Small, optional enhancements. Every page also works without JavaScript.
 *
 * Each feature looks for a data-* attribute in the HTML, so it's easy to see
 * from a Blade view which behaviour applies to which element.
 */

/* Theme --------------------------------------------------------------------
 * <div data-theme-switcher> <button data-theme-option="system|light|dark"> </div>
 * Saves the choice in localStorage. "system" follows the device setting, even
 * if it changes while the page is open. The initial theme is applied by an
 * inline script in components/head.blade.php so the page never flashes.
 */
const systemDark = window.matchMedia('(prefers-color-scheme: dark)');

function applyTheme(theme) {
    const dark = theme === 'dark' || (theme === 'system' && systemDark.matches);
    document.documentElement.classList.toggle('dark', dark);
    document.querySelectorAll('[data-theme-option]').forEach((option) => {
        option.setAttribute('aria-checked', String(option.dataset.themeOption === theme));
    });
}

const currentTheme = () => localStorage.getItem('theme') ?? 'system';

document.querySelectorAll('[data-theme-option]').forEach((option) => {
    option.addEventListener('click', () => {
        localStorage.setItem('theme', option.dataset.themeOption);
        applyTheme(option.dataset.themeOption);
    });
});
systemDark.addEventListener('change', () => applyTheme(currentTheme()));
applyTheme(currentTheme());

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
 *   <button data-photo-camera>                    "Take photo"
 *   <input type="file" name="photos[]" multiple>  "Upload" (the input that is submitted)
 *   <input type="file" capture data-photo-capture> opens the phone camera
 *   <div data-photo-preview></div>
 *   <label data-photo-consent hidden>...</label>   (optional)
 * </div>
 *
 * "Take photo" opens the camera: the native camera app on phones, or a live
 * webcam view on laptops. Every photo is resized to at most 1600px and saved
 * as JPEG before upload, which keeps uploads fast on mobile data.
 */
const MAX_PHOTO_SIZE = 1600;

/** Draw an image (file or video frame) onto a canvas no bigger than MAX_PHOTO_SIZE and return a JPEG file. */
async function toJpeg(source, width, height, name) {
    const scale = Math.min(1, MAX_PHOTO_SIZE / Math.max(width, height));
    const canvas = document.createElement('canvas');
    canvas.width = Math.round(width * scale);
    canvas.height = Math.round(height * scale);
    canvas.getContext('2d').drawImage(source, 0, 0, canvas.width, canvas.height);

    const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.8));
    return new File([blob], name, { type: 'image/jpeg' });
}

async function compressPhoto(file) {
    try {
        const bitmap = await createImageBitmap(file);
        return await toJpeg(bitmap, bitmap.width, bitmap.height, file.name.replace(/\.\w+$/, '') + '.jpg');
    } catch {
        // If the browser can't decode the image, upload the original instead.
        return file;
    }
}

/** Show a full-screen webcam view. Resolves with a photo, or null if cancelled. */
async function takeWebcamPhoto(labels) {
    const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false });

    const dialog = document.createElement('dialog');
    dialog.className = 'm-auto w-full max-w-xl rounded-3xl bg-surface p-3 backdrop:bg-black/70';
    dialog.innerHTML = `
        <video autoplay playsinline muted class="aspect-[4/3] w-full rounded-2xl bg-black object-cover"></video>
        <div class="mt-3 grid grid-cols-2 gap-2">
            <button type="button" data-cancel class="btn btn-outline">${labels.cancel}</button>
            <button type="button" data-shoot class="btn btn-primary">${labels.capture}</button>
        </div>`;
    const video = dialog.querySelector('video');
    video.srcObject = stream;
    document.body.append(dialog);
    dialog.showModal();

    return new Promise((resolve) => {
        const finish = (photo) => {
            stream.getTracks().forEach((track) => track.stop());
            dialog.remove();
            resolve(photo);
        };
        dialog.addEventListener('cancel', () => finish(null));
        dialog.querySelector('[data-cancel]').addEventListener('click', () => finish(null));
        dialog.querySelector('[data-shoot]').addEventListener('click', async () => {
            finish(await toJpeg(video, video.videoWidth, video.videoHeight, `photo-${Date.now()}.jpg`));
        });
    });
}

document.querySelectorAll('[data-photo-picker]').forEach((picker) => {
    const input = picker.querySelector('input[name="photos[]"]');
    const capture = picker.querySelector('[data-photo-capture]');
    const preview = picker.querySelector('[data-photo-preview]');
    const consent = picker.querySelector('[data-photo-consent]');
    const max = Number(picker.dataset.max || 3);
    let photos = [];

    // Put the current list of photos into the submitted input and redraw the previews.
    const render = () => {
        const files = new DataTransfer();
        photos.forEach((photo) => files.items.add(photo));
        input.files = files.files;

        preview.replaceChildren(...photos.map((photo, index) => {
            const tile = document.createElement('div');
            tile.className = 'relative aspect-square overflow-hidden rounded-xl bg-neutral-100';

            const image = document.createElement('img');
            image.src = URL.createObjectURL(photo);
            image.alt = `${picker.dataset.labelPhoto} ${index + 1}`;
            image.className = 'size-full object-cover';

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.textContent = '×';
            remove.setAttribute('aria-label', `${picker.dataset.labelRemove} ${index + 1}`);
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

    const add = async (files) => {
        const images = Array.from(files).filter((file) => file.type.startsWith('image/'));
        photos = [...photos, ...(await Promise.all(images.map(compressPhoto)))].slice(0, max);
        render();
    };

    input.addEventListener('change', () => add(input.files));
    capture.addEventListener('change', () => {
        add(capture.files);
        capture.value = '';
    });

    // Phones and tablets get their own camera app; laptops get the webcam view.
    picker.querySelector('[data-photo-camera]').addEventListener('click', async () => {
        const hasWebcamApi = navigator.mediaDevices?.getUserMedia;
        if (!hasWebcamApi || window.matchMedia('(pointer: coarse)').matches) {
            capture.click();
            return;
        }
        try {
            const photo = await takeWebcamPhoto({ capture: picker.dataset.labelCapture, cancel: picker.dataset.labelCancel });
            if (photo) {
                photos = [...photos, photo].slice(0, max);
                render();
            }
        } catch {
            // No webcam or permission denied: fall back to the file picker.
            capture.click();
        }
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
        const reason = window.prompt(button.dataset.rejectPrompt);
        if (!reason) {
            event.preventDefault();
            return;
        }
        button.form.elements.verifier_note.value = reason;
    });
});
