const btnNotification = document.getElementById('btnNotification');

if (btnNotification) {
    const icone = btnNotification.querySelector('i');

    // Afficher une cloche pleine lorsque la fenêtre de notifications s'ouvre
    btnNotification.addEventListener('show.bs.dropdown', () => {
        icone.classList.replace('bi-bell', 'bi-bell-fill');
    });

    // Afficher une cloche vide lorsque la fenêtre de notifications se ferme
    btnNotification.addEventListener('hide.bs.dropdown', () => {
        icone.classList.replace('bi-bell-fill', 'bi-bell');
    });
}