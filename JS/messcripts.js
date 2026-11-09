document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('calendrier');
    if (!el) return;

    const calendrier = new FullCalendar.Calendar(el, {
        initialView: 'dayGridMonth',   // vue mois
        locale: 'fr',
        firstDay: 1,                   // semaine commence le lundi
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: [
            { title: 'Réunion', start: '2026-11-10T14:00:00', end: '2026-11-10T15:30:00' },
            { title: 'Rendu projet', start: '2026-11-15' }
        ]
    });

    calendrier.render();
});