<?php $datas = $data["users"]; ?>

<h2 class="fw-bold m-2" data-aos="fade-right"><i class="bi bi-person-lines-fill me-2"></i>Daftar Manager</h2>
</div>
</div>

<div class="content container-fluid px-4 pt-0 pb-4">
  <div class="mb-3">
    <?php if (isset($_SESSION['flash'])) : ?>

      <div class="alert my-alert my-alert-<?= $_SESSION['flash']['type']; ?> d-flex align-items-center" id="flash-alert">
        <i class="bi <?= ($_SESSION['flash']['type'] === 'success') ? 'bi-check-circle-fill' : 'bi-x-circle-fill'; ?> me-2"></i>
        <span>
          <strong><?= $_SESSION['flash']['message']; ?></strong> <?= $_SESSION['flash']['action']; ?>
        </span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
  </div>

  <div class="row my-lg-5">
    <div class="col-12">

      <div class="card border-0 bg-light">
        <div class="card-body form-custom-border">
          <div class="table-responsive tabel-overflow">
            <table id="customerTable" class="table table-striped table-hover align-middle mb-0">
              <thead class="table-dark text-center">
                <tr>
                  <th>No</th>
                  <th>Photo</th>
                  <th>Nama Pengguna</th>
                  <th>Nama Lengkap</th>
                  <th>Role</th>
                  <th>Status</th>
                  <th>Terakhir Online</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                foreach ($datas as $key => $dtUser) : ?>
                  <tr>
                    <td class="text-center"><?= $key + 1; ?></td>
                    <td class="text-center">
                      <img src="<?= !empty($dtUser["photo"]) ? BASE_URL . $dtUser["photo"] : BASE_URL . "/img/person-square.svg" ?>" alt="<?= $dtUser["fullname"] ?>" width="50" height="50">
                    </td>
                    <td><?= htmlspecialchars($dtUser['username']); ?></td>
                    <td><?= htmlspecialchars($dtUser['fullname']); ?></td>
                    <td><?= htmlspecialchars($dtUser['role']); ?></td>
                    <td>
                      <?php if ($dtUser['status'] === "aktif"):  ?>
                        <div class="badge badge-success"><?= $dtUser['status'] ?></div>
                      <?php else: ?>
                        <div class="badge badge-danger"><?= $dtUser['status'] ?></div>
                      <?php endif; ?>
                    </td>

                    <td class="text-center">
                      <?php if (!empty($dtUser['last_online'])): ?>
                        <?php
                        if (time() - strtotime($dtUser['last_online']) < 300):
                        ?>
                          <span class="badge bg-success">Online</span>
                        <?php else: ?>
                          <?= date("d M Y H:i", strtotime($dtUser['last_online'])); ?>
                        <?php endif; ?>
                      <?php else: ?>
                        <span class="text-muted">Belum login</span>
                      <?php endif; ?>
                    </td>

                    <td>
                      <a href="<?= BASE_URL; ?>/users/detailUser/<?= $dtUser["user_id"] ?>"
                        class="text-decoration-none btn btn-sm btn-outline-primary text-primary details"
                        data-tooltip="Detail">
                        <i class="bi bi-eye dts"></i>
                      </a>

                      <a href="<?= BASE_URL; ?>/users/editUser/<?= $dtUser["user_id"] ?>"
                        class="text-decoration-none btn btn-sm btn-outline-success text-success edits"
                        data-tooltip="Edit">
                        <i class="bi bi-pencil eds"></i>
                      </a>

                      <a href="#"
                        class="text-decoration-none btn btn-sm btn-outline-danger text-danger dels btn-delUser"
                        data-iduser="<?= $dtUser["user_id"] ?>"
                        data-nameuser="<?= $dtUser['fullname']; ?>"
                        data-bs-toggle="modal" data-bs-target="#confirmDelUser"
                        data-tooltip="Delete">
                        <i class="bi bi-trash del"></i>
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<!-- Modal Confirm Hapus -->
<div class="modal fade" id="confirmDelUser" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 shadow-lg border-0">

      <div class="modal-header bg-danger text-white rounded-top-4">
        <h5 class="modal-title fw-bold">
          <i class="bi bi-exclamation-triangle-fill me-2"></i> Konfirmasi Hapus
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center p-4">
        <i class="bi bi-trash-fill text-danger" style="font-size: 3rem;"></i>
        <h5 class="mt-3">Yakin ingin menghapus <b id="delNameUser"></b>?</h5>
        <p class="text-muted">Tindakan ini tidak bisa dibatalkan.</p>
      </div>

      <div class="modal-footer d-flex justify-content-center gap-2">
        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">
          <i class="bi bi-x-circle me-1"></i> Batal
        </button>
        <a href="#" id="confDelUser" class="btn btn-danger rounded-pill">
          <i class="bi bi-trash me-1"></i> Hapus
        </a>
      </div>

    </div>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const elements = document.querySelectorAll(".fade-up");
    elements.forEach((el, ind) => {
      setTimeout(() => el.classList.add("show"), 700 * (ind + 1));
    });
  });

  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl, {
      container: 'body',
      trigger: 'hover focus'
    });
  });
</script>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const delBtnUsers = document.querySelectorAll(".btn-delUser");
    const delNameUser = document.getElementById("delNameUser");
    const confDelUser = document.getElementById("confDelUser");
    const baseUrls = document.body.getAttribute("data-base-url");

    delBtnUsers.forEach((btnUserDel) => {
      btnUserDel.addEventListener("click", () => {
        const idUser = btnUserDel.getAttribute("data-iduser");
        const nameUser = btnUserDel.getAttribute("data-nameuser");

        delNameUser.textContent = nameUser;
        confDelUser.setAttribute("href", baseUrls + "/users/hapusUser/" + idUser);
      });
    });
  });
</script>

<script>
  (() => {
    'use strict'

    const forms = document.querySelectorAll('.needs-validation')

    Array.from(forms).forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
  })()
</script>

<script>
  setTimeout(() => {
    let alertBox = document.getElementById("flash-alert");
    if (alertBox) {
      alertBox.classList.add("fade");
      alertBox.classList.remove("show");
      setTimeout(() => alertBox.remove(), 500);
    }
  }, 3000);
</script>

<script>
  document.getElementById("phone").addEventListener("input", function(e) {
    this.value = this.value.replace(/[^0-9]/g, "");
  });
</script>