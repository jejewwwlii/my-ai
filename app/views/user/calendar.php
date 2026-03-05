<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

  <!-- Header -->
  <div class="title-section">
    <h1>Kalender Kegiatan</h1>
    <p>Jadwal Kegiatan Unit Pengembangan Spiritualitas</p>
  </div>

  <!-- Layout -->
  <div class="calendar-container">

    <!-- Kalender -->
    <div class="calendar-box">
      <div id='calendar'></div>
    </div>

    <!-- Sidebar -->
    <div class="calendar-sidebar">
      <div class="detail-box">
        <div class="detail-header">
          <!-- <i class="fa-regular fa-calendar"> </i> -->
          <h4>Detail Kegiatan</h4>
        </div>
        <div id="detail-content">Pilih tanggal untuk melihat detail kegiatan</div>
      </div>

      <div class="legend-box">
        <h4>Keterangan</h4>
        <ul>
          <li><span class="dot dot-wjb"></span> Ibadah Wajib</li>
          <li><span class="dot dot-hr"></span> Ibadah Hari Raya</li>
          <li><span class="dot dot-svt"></span> Ibadah Sivitas Akademika</li>
          <li><span class="dot dot-pm"></span> Ibadah PM</li>
          <li><span class="dot dot-dsn"></span> Ibadah Dosen dan Staf</li>
        </ul>
      </div>
    </div>
  </div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var calendarEl = document.getElementById('calendar');

    const colorMap = {
      'WJ': '#4a90e2',   // Ibadah Wajib
      'HR': '#f5a142',   // Hari Raya
      'SV': '#a6d74f',   // Ibadah Sivitas Akademika
      'PM': '#e25d5d',   // Ibadah PM
      'DS': '#2563eb'    // Ibadah Dosen dan Staf
    };

    var calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      height: 'auto',
      contentHeight: 'auto',
      eventDisplay: 'block',

      events: {
        url: '<?= BASE_URL ?>user/calendar/getJadwalJSON',
        method: 'GET',
        failure: function () {
          alert('Gagal memuat jadwal ibadah.');
        }
      },

      eventDataTransform: function (eventData) {
        const category = eventData.category;
        if (colorMap[category]) {
          eventData.backgroundColor = colorMap[category];
          eventData.borderColor = colorMap[category];
          eventData.textColor = "#fff";
        }
        return eventData;
      },

      eventContent: function (arg) {
        const wrapper = document.createElement('div');
        wrapper.classList.add('event-fullcell');

        const title = document.createElement('div');
        title.classList.add('event-title');
        title.innerText = arg.event.title;

        const btn = document.createElement('button');
        btn.classList.add('event-btn');
        btn.innerHTML = '<i class="fa-solid fa-circle-info"></i> Detail';
        btn.onclick = (e) => {
          e.stopPropagation();
          document.getElementById("detail-content").innerHTML = `
            <div class="detail-highlight">
              <h3>${arg.event.title}</h3>
              <p><b>Tanggal:</b> ${arg.event.startStr}</p>
              <p><b>Deskripsi:</b> ${arg.event.extendedProps.description || 'Tidak ada deskripsi.'}</p>
            </div>
          `;
        };

        wrapper.appendChild(title);
        wrapper.appendChild(btn);
        return { domNodes: [wrapper] };
      },

      eventClick: function (info) {
        info.jsEvent.preventDefault();
        document.getElementById("detail-content").innerHTML = `
          <div class="detail-highlight">
            <h3>${info.event.title}</h3>
            <p><b>Tanggal:</b> ${info.event.startStr}</p>
            <p><b>Deskripsi:</b> ${info.event.extendedProps.description || 'Tidak ada deskripsi.'}</p>
          </div>
        `;
      }
    });

    calendar.render();
  });
</script>



