document.addEventListener('DOMContentLoaded', async function () {
  const element = document.getElementById('calendrier');
  const dialogue = document.getElementById('detail-evenement');
  const format = { weekday: 'long', day: 'numeric', month: 'long', hour: '2-digit', minute: '2-digit' };

  document.getElementById('detail-fermer').addEventListener('click', () => dialogue.close());

  const config = {
    urlEvenements: element.dataset.url,
    heureDebut: element.dataset.debut,
    heureFin: element.dataset.fin,
    prefMin: element.dataset.prefMin,
    prefMax: element.dataset.prefMax,
  };

  const ajoutTache = document.getElementById('ajoutTache');

  const calendrier = new FullCalendar.Calendar(element, {
    initialView: 'timeGridWeek',
    locale: 'fr',
    firstDay: 1,
    height: 'auto',
    buttons: {myCustomButton: {text: 'Placer tache',click: function () {ajoutTache.showModal();}}},
    headerToolbar: { left: 'prev,next today', center: 'title', right:'myCustomButton'},
    todayText: "Aujourd'hui",
    eventColor: '#747272',

    eventDataTransform: function (e) {
        if (e.estTacheAuto) {
            e.color = '#9b6f11';
        }
        return e;
    },

    slotMinTime: config.heureDebut,
    slotMaxTime: config.heureFin,
    slotDuration: '00:30:00',
    slotHeaderFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
    allDaySlot: false,
    nowIndicator: true,

    events: config.urlEvenements,

    businessHours: {
      daysOfWeek: [0, 1, 2, 3, 4, 5, 6],
      startTime: config.prefMin,
      endTime: config.prefMax,
    },

    eventClick: function (info) {
      const e = info.event;
      document.getElementById('detail-titre').textContent = e.title;
      document.getElementById('detail-horaire').textContent =
        e.start.toLocaleString('fr-FR', format) +
        (e.end ? ' → ' + e.end.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' }) : '');
      document.getElementById('detail-desc').textContent = e.extendedProps.desc ?? '';
      document.getElementById('detail-lieu').textContent = 'Lieu : ' + (e.extendedProps.lieu ?? '');
      document.getElementById('detail-code').value = e.id;
      dialogue.showModal();
    },

    eventContent: function (arg) {
      const div = document.createElement('div');
      const titre = document.createElement('strong');
      titre.textContent = arg.event.title;
      const heure = document.createElement('small');
      heure.textContent = arg.timeText;
      const desc = document.createElement('small');
      desc.textContent = arg.event.extendedProps.desc ?? '';
      const lieu = document.createElement('small');
      lieu.textContent = arg.event.extendedProps.lieu ?? '';
      div.append(titre, document.createElement('br'), heure, document.createElement('br'), desc, document.createElement('br'), 'Lieu : ', lieu);
      return { domNodes: [div] };
    },

    eventDidMount: function (info) {
      info.el.style.cursor = 'pointer';
      info.el.style.overflow = 'hidden';
    }
  });

  calendrier.render();
  document.getElementById('formSupprimer').addEventListener('submit', (e) => {
    if (!confirm('Supprimer cette tâche ?')) e.preventDefault();
  });
  dialogue.addEventListener('click', (e) => {
    if (e.target == dialogue) dialogue.close();
  });
  document.getElementById('fermerAjout').addEventListener('click', () => ajoutTache.close());

ajoutTache.addEventListener('click', (e) => {
    if (e.target == ajoutTache) ajoutTache.close();
});
});