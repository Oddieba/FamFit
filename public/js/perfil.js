const editDialog = document.querySelector('[data-profile-edit-dialog]');

document.querySelectorAll('[data-profile-edit-trigger]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        if (!editDialog || editDialog.open) return;

        editDialog.showModal();
        editDialog.querySelector('input')?.focus({ preventScroll: true });
    });
});

document.querySelectorAll('[data-profile-edit-close]').forEach((button) => {
    button.addEventListener('click', () => editDialog?.close());
});

const profilePhotoInput = document.querySelector('[data-profile-photo-input]');
const profilePhotoPreview = document.querySelector('[data-profile-photo-preview]');
const profilePhotoPlaceholder = document.querySelector('[data-profile-photo-placeholder]');
let profilePhotoPreviewUrl = null;

profilePhotoInput?.addEventListener('change', () => {
    if (!profilePhotoPreview) return;

    if (profilePhotoPreviewUrl) URL.revokeObjectURL(profilePhotoPreviewUrl);

    const [file] = profilePhotoInput.files ?? [];
    if (file) {
        profilePhotoPreviewUrl = URL.createObjectURL(file);
        profilePhotoPreview.src = profilePhotoPreviewUrl;
        profilePhotoPreview.hidden = false;
        if (profilePhotoPlaceholder) profilePhotoPlaceholder.hidden = true;
        return;
    }

    profilePhotoPreviewUrl = null;
    const originalPhoto = profilePhotoPreview.dataset.originalSrc;
    profilePhotoPreview.src = originalPhoto ?? '';
    profilePhotoPreview.hidden = !originalPhoto;
    if (profilePhotoPlaceholder) profilePhotoPlaceholder.hidden = Boolean(originalPhoto);
});

window.addEventListener('pagehide', () => {
    if (profilePhotoPreviewUrl) URL.revokeObjectURL(profilePhotoPreviewUrl);
});

editDialog?.addEventListener('click', (event) => {
    if (event.target === editDialog) editDialog.close();
});

if (editDialog?.hasAttribute('data-open-on-load')) {
    editDialog.showModal();
    editDialog.querySelector(':invalid')?.focus({ preventScroll: true });
}

const retakeDialog = document.querySelector('[data-retake-dialog]');

document.querySelector('[data-retake-open]')?.addEventListener('click', (event) => {
    if (!retakeDialog) return;

    event.preventDefault();
    retakeDialog.showModal();
});

retakeDialog?.addEventListener('click', (event) => {
    if (event.target === retakeDialog) retakeDialog.close();
});
