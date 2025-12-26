<?php
require_once '../../includes/auth.php';
requireAdmin(); // Only admin can access this page
include '../../includes/header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Manajemen Kategori</h3>
                <p class="text-subtitle text-muted">Kelola data kategori barang</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Kategori</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Daftar Kategori</span>
                <button class="btn btn-primary" onclick="openModal()">
                    <i class="bi bi-plus-lg"></i> Tambah Kategori
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="tableCategories">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data loaded via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Form -->
<div class="modal fade" id="modalCategory" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formCategory">
                <div class="modal-body">
                    <input type="hidden" id="id" name="id">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php 
$extra_js = '
<script>
    var modal;
    var table;

    $(document).ready(function() {
        modal = new bootstrap.Modal(document.getElementById("modalCategory"));
        loadData();

        // Handle Form Submit
        $("#formCategory").on("submit", function(e) {
            e.preventDefault();
            saveData();
        });
    });

    function loadData() {
        $.ajax({
            url: "../../api/categories.php",
            type: "GET",
            success: function(response) {
                var rows = "";
                $.each(response, function(i, item) {
                    rows += `
                        <tr>
                            <td>${item.id}</td>
                            <td>${item.name}</td>
                            <td>${item.description}</td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="editData(${item.id})"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-sm btn-danger" onclick="deleteData(${item.id})"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    `;
                });
                $("#tableCategories tbody").html(rows);
                
                // Re-init DataTable if needed (destroy first)
                if ($.fn.DataTable.isDataTable("#tableCategories")) {
                    $("#tableCategories").DataTable().destroy();
                }
                $("#tableCategories").DataTable();
            }
        });
    }

    function openModal() {
        $("#formCategory")[0].reset();
        $("#id").val("");
        $("#modalTitle").text("Tambah Kategori");
        modal.show();
    }

    function editData(id) {
        $.ajax({
            url: "../../api/categories.php?id=" + id,
            type: "GET",
            success: function(data) {
                $("#id").val(data.id);
                $("#name").val(data.name);
                $("#description").val(data.description);
                $("#modalTitle").text("Edit Kategori");
                modal.show();
            }
        });
    }

    function saveData() {
        var id = $("#id").val();
        var url = "../../api/categories.php";
        var type = "POST";
        var data = $("#formCategory").serialize();

        if (id) {
            type = "PUT";
            // For PUT, serialize might not work directly with PHP $_POST, so we send JSON
            var formDataArray = $("#formCategory").serializeArray();
            var dataObj = {};
            $(formDataArray).each(function(i, field){
                dataObj[field.name] = field.value;
            });
            data = JSON.stringify(dataObj);
        }

        $.ajax({
            url: url,
            type: type,
            data: data,
            contentType: id ? "application/json" : "application/x-www-form-urlencoded",
            success: function(response) {
                // Parse if string
                if(typeof response === "string") response = JSON.parse(response);
                
                if (response.status == "success") {
                    Swal.fire({
                        icon: "success",
                        title: "Berhasil",
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    modal.hide();
                    loadData();
                } else {
                    Swal.fire("Error", response.message, "error");
                }
            },
            error: function(xhr, status, error) {
                Swal.fire("Error", "Terjadi kesalahan sistem", "error");
            }
        });
    }

    function deleteData(id) {
        Swal.fire({
            title: "Yakin ingin menghapus?",
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "../../api/categories.php",
                    type: "DELETE",
                    data: JSON.stringify({id: id}),
                    contentType: "application/json",
                    success: function(response) {
                        if(typeof response === "string") response = JSON.parse(response);
                        
                        if (response.status == "success") {
                            Swal.fire("Terhapus!", response.message, "success");
                            loadData();
                        } else {
                            Swal.fire("Gagal", response.message, "error");
                        }
                    }
                });
            }
        });
    }
</script>
';

include '../../includes/footer.php';
?>