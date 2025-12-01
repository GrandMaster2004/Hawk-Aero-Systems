
// Sidebar toggle
document.addEventListener('DOMContentLoaded', function () {
  const sidebar = document.getElementById('sidebar');
  const menuToggle = document.getElementById('menuToggle');
  const darkToggle = document.getElementById('darkToggle');

  if (menuToggle && sidebar) {
    menuToggle.addEventListener('click', () => {
      sidebar.classList.toggle('open');
    });
  }

  // Dark mode toggle
  if (darkToggle) {
    darkToggle.addEventListener('click', () => {
      document.body.classList.toggle('dark');
      const isDark = document.body.classList.contains('dark');
      try {
        localStorage.setItem('adminDark', isDark ? '1' : '0');
      } catch(e) {}
    });
  }

  // apply saved theme
  try {
    const saved = localStorage.getItem('adminDark');
    if (saved === '1') {
      document.body.classList.add('dark');
    }
  } catch(e) {}

  // Table search filters
  document.querySelectorAll('.table-search').forEach(input => {
    input.addEventListener('input', () => {
      const targetId = input.dataset.target;
      const table = document.getElementById(targetId);
      if (!table) return;
      const term = input.value.toLowerCase();
      table.querySelectorAll('tbody tr').forEach(tr => {
        const txt = tr.textContent.toLowerCase();
        tr.style.display = txt.includes(term) ? '' : 'none';
      });
    });
  });

  // Charts using Chart.js
  if (typeof Chart !== 'undefined') {
    const trafficCtx = document.getElementById('trafficChart');
    if (trafficCtx && Array.isArray(trafficLabels)) {
      new Chart(trafficCtx.getContext('2d'), {
        type: 'line',
        data: {
          labels: trafficLabels,
          datasets: [{
            label: 'Visits',
            data: trafficData,
            tension: 0.3,
            borderWidth: 2,
            fill: false
          }]
        },
        options: {
          responsive:true,
          plugins:{ legend:{ display:false } },
          scales:{
            x:{ ticks:{ font:{ size:11 } } },
            y:{ ticks:{ stepSize:1, precision:0 } }
          }
        }
      });
    }

    const deviceCtx = document.getElementById('deviceChart');
    if (deviceCtx && Array.isArray(deviceLabels)) {
      new Chart(deviceCtx.getContext('2d'), {
        type: 'doughnut',
        data: {
          labels: deviceLabels,
          datasets: [{
            data: deviceData,
            borderWidth:1
          }]
        },
        options: {
          responsive:true,
          plugins:{ legend:{ position:'bottom' } },
          cutout:'55%'
        }
      });
    }
  }
});
