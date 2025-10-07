// script untuk menghandle tombol delete
document.addEventListener("DOMContentLoaded", () => {
  const deleteButtons = document.querySelectorAll(".btn-delete");
  const deleteName = document.getElementById("deleteName");
  const confirmDeleteBtn = document.getElementById("confirmDeleteBtn");
  const baseUrls = document.body.getAttribute("data-base-url");

  deleteButtons.forEach((btnDel) => {
    btnDel.addEventListener("click", () => {
      const id = btnDel.getAttribute("data-id");
      const name = btnDel.getAttribute("data-name");

      deleteName.textContent = name;
      confirmDeleteBtn.setAttribute("href", baseUrls + "/costumer/hapus/" + id);
    });
  });
});



//   // handle Update Versi Fetch API
//   const submitIcon = document.getElementById("submitIcon");
//   const submitText = document.getElementById("submitText");
//   const modalLabel = document.getElementById("modalTambahLabel");
//   const formData = document.querySelector(".modal-body form");

//   const tombolTambah = document.getElementById("tombolTambahData");
//   const tombolUbahList = document.querySelectorAll(".tampilModalUbah");

//   function setModalLabel(iconClass, text) {
//     modalLabel.innerHTML = `<i class="${iconClass}"></i> ${text}`;
//   }

//   function setBtnSubmit(className, text) {
//     submitIcon.className = className;
//     submitText.textContent = text;
//   }

//   function setFormAction(actionUrl) {
//     formData.setAttribute("action", actionUrl);
//   }

//   // Tombol Tambah Data
//   if (tombolTambah) {
//     tombolTambah.addEventListener("click", function () {
//       setModalLabel("bi bi-person-plus-fill me-2", "Tambah Customer Baru");
//       setBtnSubmit("bi bi-save2-fill me-1", "Tambah Data");
//       setFormAction(baseUrls + "/costumer/tambahData");

//       formData.reset();
//       document.getElementById("id").value = "";
//     });
//   }

//   // Tombol Ubah Data
//   tombolUbahList.forEach(function (btnUbah) {
//     btnUbah.addEventListener("click", function () {
//       setModalLabel("bi bi-pencil-square me-2", "Ubah Data Costumer");
//       setBtnSubmit("bi bi-database-fill-up me-1", "Ubah Data");
//       setFormAction(baseUrls + "/costumer/ubahData");

//       const id = this.dataset.id;

//       fetch("http://localhost/phpmvc/public/costumer/getUbah", {
//         method: "POST",
//         headers: {
//           "Content-Type": "application/x-www-form-urlencoded",
//         },
//         body: "id=" + encodeURIComponent(id),
//       })
//         .then((response) => response.json())
//         .then((data) => {
//           document.getElementById("name").value = data.name;
//           document.getElementById("email").value = data.email;
//           document.getElementById("phone").value = data.phone;
//           document.getElementById("address").value = data.address;
//           document.getElementById("note").value = data.note;
//           document.getElementById("joindate").value = data.joindate;
//           document.getElementById("status").value = data.status;
//           document.getElementById("id").value = data.id;
//           if (data.photo) {
//             let preview = document.querySelector("#photo-preview img");
//             preview.src = baseUrls + data.photo;
//             preview.style.display = "block";
//             document.getElementById("old_photo").value = data.photo;
//           } else {
//             document.querySelector("#photo-preview img").style.display = "none";
//             document.getElementById("old_photo").value = "";
//           }
//         })
//         .catch((error) => console.error("Error:", error));
//     });
//   });

// Edit Versi Ajax
// $(function () {
//   $("#tombolTambahData").on("click", function () {
//     $("#modalTambahLabel").html(
//       "<i class='bi bi-pencil-square'></i> Tambah Data Costumer"
//     );
//     $(".modal-footer button[type=submit]").html("Tambah Data");

//     $(".modal-body form").attr(
//       "action",
//       "http://localhost/phpmvc/public/costumer/tambahData"
//     );

//     $(".modal-body form")[0].reset();
//     $("#id").val("");
//   });

//   $(".tampilModalUbah").on("click", function () {
//     $("#modalTambahLabel").html(
//       "<i class='bi bi-pencil-square'></i> Ubah Data Costumer"
//     );

//     $(".modal-footer button[type=submit]").html("Ubah Data");
//     $(".modal-body form").attr(
//       "action",
//       "http://localhost/phpmvc/public/costumer/ubahData"
//     );

//     const id = $(this).data("id");

//     $.ajax({
//       url: "http://localhost/phpmvc/public/costumer/getUbah",
//       data: { id: id },
//       method: "post",
//       dataType: "json",
//       success: function (data) {
//         console.log(data);
//         $("#name").val(data.name);
//         $("#email").val(data.email);
//         $("#phone").val(data.phone);
//         $("#address").val(data.address);
//         $("#note").val(data.note);
//         $("#status").val(data.status);
//         $("#id").val(data.id);
//       },
//     });
//   });
// });
