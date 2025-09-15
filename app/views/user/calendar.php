<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<body>
  <!-- Header -->
  <div class="title-section">
    <h1>Kalender Kegiatan</h1>
    <p>Jadwal lengkap kegiatan Unit Pengembangan Spiritualitas</p>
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
          <i class="fa-regular fa-calendar"></i>
          <h4>Detail Kegiatan</h4>
        </div>
        <div id="detail-content">Pilih tanggal untuk melihat detail kegiatan</div>
      </div>


      <div class="legend-box">
        <h4>Keterangan</h4>
        <ul>
          <li><span class="dot dot-wjb"></span> Ibadah Wajib</li>
          <li><span class="dot dot-svt"></span> Ibadah Sivitas</li>
          <li><span class="dot dot-pm"></span> Ibadah PM</li>
          <li><span class="dot dot-pd"></span> Persekutuan Doa</li>
          <li><span class="dot dot-dsn"></span> Ibadah Dosen</li>
        </ul>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var calendarEl = document.getElementById('calendar');

      var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 'auto',
        events: {
          url: '<?= BASE_URL ?>user/calendar/getJadwalJSON',
          method: 'GET',
          failure: function () {
            alert('Gagal memuat jadwal ibadah.');
          }
        },
        dateClick: function (info) {
          document.getElementById("detail-content").innerHTML = `
            Tidak ada kegiatan pada tanggal ini
          `;
        },
        eventClick: function (info) {
          info.jsEvent.preventDefault();
          document.getElementById("detail-content").innerHTML = `
            <strong>${info.event.title}</strong><br>
            <b>Tanggal:</b> ${info.event.startStr}<br>
            <b>Deskripsi:</b> ${info.event.extendedProps.description || 'Tidak ada deskripsi.'}
          `;
        },
        eventDidMount: function (info) {
          // mapping kategori -> warna sesuai legend
          const colorMap = {
            'wjb': '#6c97f2',   // Ibadah Wajib
            'svt': '#e2fc85',   // Ibadah Sivitas
            'pm': '#f48787',    // Ibadah PM
            'pd': '#81e5a5',    // Persekutuan Doa
            'dsn': '#2563eb'    // Ibadah Dosen
          };

          let kategori = info.event.extendedProps.category;
          if (colorMap[kategori]) {
            info.el.style.backgroundColor = colorMap[kategori];
            info.el.style.border = "none";
            info.el.style.color = "#000"; // teks tetap terbaca
          }
        }
      });

      calendar.render();
    });
  </script>
</body>
