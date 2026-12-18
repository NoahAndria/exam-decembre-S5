const previewForm = document.querySelector('#booking-preview');
const dialog = document.querySelector('#booking-dialog');
const confirmationForm = document.querySelector('#booking-confirmation');
const total = document.querySelector('#confirmation-total');
const formatter = new Intl.NumberFormat('fr-FR');

if (dialog.open && typeof dialog.showModal === 'function') {
    dialog.close();
    dialog.showModal();
}

previewForm.addEventListener('submit', (event) => {
    if (typeof dialog.showModal !== 'function') {
        return;
    }
    event.preventDefault();
    const places = String(document.querySelector('#places').valueAsNumber);
    document.querySelector('#confirmed-places').value = places;
    document.querySelector('#confirmation-places').textContent = places;
    total.textContent = formatter.format(BigInt(total.dataset.unitPrice) * BigInt(places)) + ' Ar';
    dialog.showModal();
});

document.querySelector('#booking-cancel').addEventListener('click', (event) => {
    if (!location.search && dialog.open) {
        event.preventDefault();
        dialog.close();
    }
});

confirmationForm.addEventListener('submit', () => {
    confirmationForm.querySelector('button[type="submit"]').disabled = true;
});

window.addEventListener('pageshow', () => {
    confirmationForm.querySelector('button[type="submit"]').disabled = false;
});
