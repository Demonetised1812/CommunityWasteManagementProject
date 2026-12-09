for (const trigger of document.querySelectorAll('[data-dialog-open]')) {
    const dialog = document.getElementById(trigger.dataset.dialogOpen);

    if (dialog instanceof HTMLDialogElement) {
        trigger.addEventListener('click', () => dialog.showModal());
    }
}

for (const list of document.querySelectorAll('[data-filter-list]')) {
    const filters = [...list.querySelectorAll('[data-filter-value]')];
    const rows = [...list.querySelectorAll('[data-filter-row]')];
    const emptyNotice = list.querySelector('[data-filter-empty]');
    const summary = list.querySelector('[data-filter-summary]');

    for (const filter of filters) {
        filter.addEventListener('click', () => {
            const status = filter.dataset.filterValue;
            let visibleCount = 0;

            for (const row of rows) {
                const visible = status === 'all' || row.dataset.filterRow === status;
                row.hidden = !visible;
                visibleCount += Number(visible);
            }

            for (const otherFilter of filters) {
                otherFilter.setAttribute('aria-pressed', String(otherFilter === filter));
            }

            emptyNotice.hidden = visibleCount !== 0 || rows.length === 0;
            summary.textContent = visibleCount + (visibleCount === 1 ? ' report shown.' : ' reports shown.');
        });
    }
}
