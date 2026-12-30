document.querySelectorAll('[data-delete-form]').forEach((form) => {
    const dialog = form.querySelector('dialog');
    const opener = form.querySelector('[data-open-delete]');

    opener.addEventListener('click', () => dialog.showModal());
    dialog.querySelector('[data-cancel-delete]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('close', () => opener.focus());
});
