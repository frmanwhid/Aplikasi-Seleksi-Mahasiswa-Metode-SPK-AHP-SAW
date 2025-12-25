<footer class="footer text-center">
  <small>
    © Copyright <b>Kelompok 4</b>. All Rights Reserved
  </small>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const sidebar = document.getElementById("sidebarMenu");

  // Restore scroll position
  const savedScroll = localStorage.getItem("sidebar-scroll");
  if (savedScroll) {
    sidebar.scrollTop = savedScroll;
  }

  // Save scroll position
  sidebar.addEventListener("scroll", function () {
    localStorage.setItem("sidebar-scroll", sidebar.scrollTop);
  });
});
</script>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const content = document.getElementById("page-content");

  // Page masuk
  requestAnimationFrame(() => {
    content.classList.add("page-loaded");
  });

  // Intercept klik sidebar
  document.querySelectorAll(".sidebar-menu a").forEach(link => {
    link.addEventListener("click", e => {
      const href = link.getAttribute("href");

      if (
        href &&
        !href.startsWith("#") &&
        !href.startsWith("javascript")
      ) {
        e.preventDefault();
        document.body.classList.add("page-exit");

        setTimeout(() => {
          window.location.href = href;
        }, 250);
      }
    });
  });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
function initPage() {
  const ctx = document.getElementById('dashboardChart');
  if (!ctx) return;

  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Kriteria', 'Mahasiswa', 'Hasil Seleksi', 'User'],
      datasets: [{
        label: 'Jumlah Data',
        data: [
          <?= $jml_kriteria ?>,
          <?= $jml_mahasiswa ?>,
          <?= $jml_hasil ?>,
          <?= $jml_user ?>
        ],
        backgroundColor: '#0d6efd'
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { stepSize: 1 }
        }
      }
    }
  });
}
initPage();
</script>

</body>
</html>
