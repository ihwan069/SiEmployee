<div class="container mt-4 pt-6">

  <div class="row align-items-center">
    <h2 class="fw-bold" data-aos="fade-right">About Me
      <i class="bi bi-person-lines-fill me-2" data-aos="fade-right"></i>
    </h2>

    <div class="col-md-3 text-center my-4" data-aos="fade-right" data-aos-delay="200">
      <div class="square-container mx-auto">
        <img src="<?= BASE_URL; ?>/img/ihwan.png"
          class="rounded-circle img-fluid border"
          alt="Foto Saya">
      </div>
    </div>

    <div class="col-md-1"></div>

    <div class="col-md-8">
      <p class="fs-5" data-aos="fade-right" data-aos-delay="400">
        Halo, saya <strong><?= $data["name"]; ?></strong><i class="bi bi-emoji-smile-fill text-warning"></i>, umur <?= $data["age"]; ?>. Saya sedang belajar PHP MVC, Bootstrap, dan pengembangan web.
        Website ini saya buat untuk latihan sekaligus berbagi informasi sederhana. Pekerjaan saya saat ini adalah <?= $data["job"]; ?>, yang fokus dalam <strong>Fullstack Web Developer</strong> untuk mengembangkan Modern Website.
        <br>
        <br>
        <span class="fw-bold text-dark" data-aos="zoom-in" data-aos-delay="500">Mau Kenalan Lebih Dekat!?</span>
        <br>
        <br>
        <button class="btn btn-dark border me-2" data-bs-toggle="modal" data-bs-target="#modalYa" data-aos="fade-right" data-aos-delay="500">Ya</button>
        <button class="btn btn-light border" data-bs-toggle="modal" data-bs-target="#modalTidak" data-aos="fade-left" data-aos-delay="500">Tidak</button>
      </p>

      <div class="mt-4" data-aos="zoom-in" data-aos-delay="600">
        <a href="<?= BASE_URL; ?>/about/downloadCV"
          target="_blank"
          class="btn btn-outline-dark btn-md rounded-pill shadow-sm">
          <i class="bi bi-file-earmark-person"></i> Download CV
        </a>
      </div>
    </div>

  </div>

  <!-- link social media -->
  <div class="container pt-6 pb-5">
    <h2 class="text-starts mb-4 fw-bold" data-aos="fade-right">Social Media
      <i class="bi bi-link-45deg"></i>
    </h2>
    <div class="row row-cols-1 row-cols-md-3 g-4">

      <!-- Card 1 -->
      <div class="col" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100 text-center shadow-sm">
          <div class="card-body">
            <h5 class="card-title"> <i class="bi bi-github fs-1 text-dark"></i></h5>
            <p class="card-text">Kunjungi repositori proyek-proyek website saya di GitHub.</p>
            <a href="https://www.github.com/ihwan069" target="_blank" class="btn btn-dark">Lihat</a>
          </div>
        </div>
      </div>
      <!-- Card 2 -->
      <div class="col" data-aos="fade-up" data-aos-delay="200">
        <div class="card h-100 text-center shadow-sm">
          <div class="card-body">
            <h5 class="card-title"> <i class="bi bi-linkedin fs-1 text-primary"></i></h5>
            <p class="card-text">Terhubung dengan saya secara profesional di LinkedIn.</p>
            <a href="https://www.linkedin.com/in/ihwan-adli-75ab8232a" target="_blank" class="btn btn-primary">Kunjungi</a>
          </div>
        </div>
      </div>
      <!-- Card 3 -->
      <div class="col" data-aos="fade-up" data-aos-delay="300">
        <div class="card h-100 text-center shadow-sm">
          <div class="card-body">
            <h5 class="card-title"> <i class="bi bi-briefcase-fill fs-1 text-secondary"></i></h5>
            <p class="card-text">Lihat koleksi website dan aplikasi yang pernah saya buat.</p>
            <a href="https://ihwan069.github.io/portfolio-baru" target="_blank" class="btn btn-secondary">Buka</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- My Skills -->
  <div class="row my-5" data-aos="fade-up" data-aos-delay="600">
    <h3 class="fw-bold mb-3">My Skills <i class="bi bi-arrow-up-right-square"></i></h3>

    <div class="col-md-6 mb-3">
      <p class="mb-1 fw-semibold">PHP</p>
      <div class="progress">
        <div class="progress-bar bg-dark progress-bar-striped progress-bar-animated" role="progressbar" style="width: 85%;" aria-valuenow="85"
          aria-valuemin="0" aria-valuemax="100">85%</div>
      </div>
    </div>

    <div class="col-md-6 mb-3">
      <p class="mb-1 fw-semibold">JavaScript</p>
      <div class="progress">
        <div class="progress-bar bg-warning text-dark progress-bar-striped progress-bar-animated" role="progressbar" style="width: 75%;" aria-valuenow="75"
          aria-valuemin="0" aria-valuemax="100">75%</div>
      </div>
    </div>

    <div class="col-md-6 mb-3">
      <p class="mb-1 fw-semibold">React</p>
      <div class="progress">
        <div class="progress-bar bg-info progress-bar-striped progress-bar-animated" role="progressbar" style="width: 70%;" aria-valuenow="70"
          aria-valuemin="0" aria-valuemax="100">70%</div>
      </div>
    </div>

    <div class="col-md-6 mb-3">
      <p class="mb-1 fw-semibold">Laravel</p>
      <div class="progress">
        <div class="progress-bar bg-danger progress-bar-striped progress-bar-animated" role="progressbar" style="width: 80%;" aria-valuenow="80"
          aria-valuemin="0" aria-valuemax="100">80%</div>
      </div>
    </div>

    <div class="col-md-6 mb-3">
      <p class="mb-1 fw-semibold">MS Office</p>
      <div class="progress">
        <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: 90%;" aria-valuenow="90"
          aria-valuemin="0" aria-valuemax="100">95%</div>
      </div>
    </div>
  </div>

  <!-- Experience -->
  <div class="row my-5" data-aos="fade-up" data-aos-delay="700">
    <h3 class="fw-bold mb-4">Experience <i class="bi bi-briefcase-fill text-dark"></i></h3>

    <!-- Fullstack Developer -->
    <div class="col-md-6 mb-4">
      <div class="p-4 shadow-sm rounded-4 bg-white h-100">
        <h5 class="fw-semibold mb-1">
          <i class="bi bi-code-slash text-primary me-2"></i>Fullstack Developer - Freelance
        </h5>
        <p class="text-muted mb-2">2023 - Sekarang</p>
        <ul class="mb-0 ps-3">
          <li>Mengembangkan aplikasi web modern menggunakan <strong>PHP</strong>, <strong>Laravel</strong>, dan <strong>React.js</strong>.</li>
          <li>Menerapkan <em>RESTful API</em> untuk integrasi sistem dengan pihak ketiga.</li>
          <li>Mengelola database menggunakan <strong>MySQL</strong> & <strong>PostgreSQL</strong>.</li>
          <li>Membuat antarmuka responsif dengan <strong>Bootstrap 5</strong> & <strong>Tailwind CSS</strong>.</li>
          <li>Kolaborasi dengan tim melalui <strong>GitHub</strong> & <strong>Trello</strong>.</li>
        </ul>
      </div>
    </div>

    <!-- Radio Republik Indonesia -->
    <div class="col-md-6 mb-4">
      <div class="p-4 shadow-sm rounded-4 bg-white h-100">
        <h5 class="fw-semibold mb-1">
          <i class="bi bi-broadcast-pin text-danger me-2"></i>Radio Republik Indonesia (RRI) Mataram
        </h5>
        <p class="text-muted mb-2">2022</p>
        <ul class="mb-0 ps-3">
          <li>Mendukung kegiatan siaran dan produksi program radio harian.</li>
          <li>Mengelola arsip audio dan dokumentasi berita lokal.</li>
          <li>Melakukan input data pendengar & laporan kegiatan ke sistem internal.</li>
          <li>Bekerja sama dengan tim redaksi dalam menyiapkan materi siaran.</li>
          <li>Membantu memastikan kelancaran operasional studio saat live broadcast.</li>
        </ul>
      </div>
    </div>
  </div>


  <!-- Certification -->
  <div class="row my-5" data-aos="fade-up" data-aos-delay="1000">
    <h3 class="fw-bold mb-3">Certifications <i class="bi bi-award-fill text-warning"></i></h3>

    <ul class="list-group list-group-flush">
      <li class="list-group-item d-flex justify-content-start align-items-center">
        Magang - Radio Republik Indonesia Mataram (2022)
        <a href="<?= BASE_URL; ?>/about/downloadCer" class="badge bg-warning text-dark text-decoration-none ms-3">Download</a>
      </li>

      <li class="list-group-item d-flex justify-content-start align-items-center">
        Google & Dicoding - Junior Cyber Security (2024)
        <a href="<?= BASE_URL; ?>/about/downloadGoogle" class="badge bg-success text-decoration-none ms-3">Download</a>
      </li>

    </ul>
  </div>


</div>


<!-- Modal Ya -->
<div class="modal fade" id="modalYa" tabindex="-1" aria-labelledby="modalYaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 shadow">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title" id="modalYaLabel">
          <i class="bi bi-hand-thumbs-up-fill me-2"></i>Terima Kasih!
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body fs-5 text-center">
        <p>Senang banget bisa kenalan sama kamu 🎉</p>

        <!-- 🔹 Sosial Media -->
        <div class="d-flex justify-content-center gap-3 mt-3">
          <a href="https://github.com/ihwan069" target="_blank" class="text-dark fs-3">
            <i class="bi bi-github"></i>
          </a>
          <a href="https://linkedin.com/in/username" target="_blank" class="text-primary fs-3">
            <i class="bi bi-linkedin"></i>
          </a>
          <a href="https://instagram.com/username" target="_blank" class="text-danger fs-3">
            <i class="bi bi-instagram"></i>
          </a>
          <a href="mailto:ihwan@example.com" class="text-success fs-3">
            <i class="bi bi-envelope-fill"></i>
          </a>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>


<!-- Modal Tidak -->
<div class="modal fade" id="modalTidak" tabindex="-1" aria-labelledby="modalTidakLabel" aria-hidden="true">
  <div class="modal-dialog  modal-dialog-centered">
    <div class="modal-content rounded-4 shadow">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="modalTidakLabel"><i class="bi bi-hand-thumbs-down-fill me-2"></i>Ohh Oke 😅</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body fs-5">
        Tidak apa-apa, mungkin lain kali bisa kenalan 😊
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>