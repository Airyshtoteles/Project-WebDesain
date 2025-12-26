<?php
require_once '../../includes/auth.php';
requireAdmin(); // Only admin can access this page
include '../../includes/header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Manajemen Barang</h3>
                <p class="text-subtitle text-muted">Kelola data stok barang</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Barang</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Daftar Barang</span>
                <button class="btn btn-primary" onclick="openModal()">
                    <i class="bi bi-plus-lg"></i> Tambah Barang
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="tableProducts">
                        <thead>
                            <tr>
                                <th>Gambar</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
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
<div class="modal fade" id="modalProduct" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formProduct" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="id" name="id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nama Barang</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label">Kategori</label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">Pilih Kategori</option>
                                <!-- Categories loaded via AJAX -->
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Harga</label>
                            <input type="number" class="form-control" id="price" name="price" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="stock" class="form-label">Stok Awal</label>
                            <input type="number" class="form-control" id="stock" name="stock" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="image" class="form-label">Gambar</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        </div>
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
        modal = new bootstrap.Modal(document.getElementById("modalProduct"));
        loadCategories();
        loadData();

        // Handle Form Submit
        $("#formProduct").on("submit", function(e) {
            e.preventDefault();
            saveData();
        });
    });

    function loadCategories() {
        $.ajax({
            url: "../../api/categories.php",
            type: "GET",
            success: function(response) {
                var options = "<option value=\'\'>Pilih Kategori</option>";
                $.each(response, function(i, item) {
                    options += `<option value="${item.id}">${item.name}</option>`;
                });
                $("#category_id").html(options);
            }
        });
    }

    function loadData() {
        $.ajax({
            url: "../../api/products.php",
            type: "GET",
            success: function(response) {
                var rows = "";
                $.each(response, function(i, item) {
                    var img = item.image ? `<img src="../../assets/images/${item.image}" width="50">` : "-";
                    rows += `
                        <tr>
                            <td>${img}</td>
                            <td>${item.name}</td>
                            <td>${item.category_name || "-"}</td>
                            <td>Rp ${parseInt(item.price).toLocaleString("id-ID")}</td>
                            <td>${item.stock}</td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="editData(${item.id})"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-sm btn-danger" onclick="deleteData(${item.id})"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    `;
                });
                $("#tableProducts tbody").html(rows);
                
                if ($.fn.DataTable.isDataTable("#tableProducts")) {
                    $("#tableProducts").DataTable().destroy();
                }
                $("#tableProducts").DataTable();
            }
        });
    }

    function openModal() {
        $("#formProduct")[0].reset();
        $("#id").val("");
        $("#modalTitle").text("Tambah Barang");
        modal.show();
    }

    function editData(id) {
        $.ajax({
            url: "../../api/products.php?id=" + id,
            type: "GET",
            success: function(data) {
                $("#id").val(data.id);
                $("#name").val(data.name);
                $("#category_id").val(data.category_id);
                $("#price").val(data.price);
                $("#stock").val(data.stock);
                $("#description").val(data.description);
                $("#modalTitle").text("Edit Barang");
                modal.show();
            }
        });
    }

    function saveData() {
        var formData = new FormData($("#formProduct")[0]);
        
        $.ajax({
            url: "../../api/products.php",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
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
            error: function() {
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
                    url: "../../api/products.php",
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
        </div>
    </section>
</div>

<!-- Modal Form -->
<div class="modal fade" id="modalProduct" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formProduct" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="id" name="id">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Barang</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Kategori</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">Pilih Kategori</option>
                                    <!-- Loaded via AJAX -->
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="price" class="form-label">Harga</label>
                                <input type="number" class="form-control" id="price" name="price" required>
                            </div>
                            <div class="mb-3">
                                <label for="stock" class="form-label">Stok Awal</label>
                                <input type="number" class="form-control" id="stock" name="stock" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label">Gambar</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                <div id="imagePreview" class="mt-2"></div>
                            </div>
                        </div>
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
        modal = new bootstrap.Modal(document.getElementById("modalProduct"));
        loadCategories();
        loadData();

        // Handle Form Submit
        $("#formProduct").on("submit", function(e) {
            e.preventDefault();
            saveData();
        });
    });

    function loadCategories() {
        $.ajax({
            url: "../../api/categories.php",
            type: "GET",
            success: function(response) {
                var options = "<option value=\'\'>Pilih Kategori</option>";
                $.each(response, function(i, item) {
                    options += `<option value="${item.id}">${item.name}</option>`;
                });
                $("#category_id").html(options);
            }
        });
    }

    function loadData() {
        $.ajax({
            url: "../../api/products.php",
            type: "GET",
            success: function(response) {
                var rows = "";
                $.each(response, function(i, item) {
                    var img = item.image ? `<img src="../../assets/images/${item.image}" width="50" class="rounded">` : "-";
                    var price = new Intl.NumberFormat("id-ID", { style: "currency", currency: "IDR" }).format(item.price);
                    
                    rows += `
                        <tr>
                            <td>${img}</td>
                            <td>${item.name}</td>
                            <td>${item.category_name}</td>
                            <td>${price}</td>
                            <td>${item.stock}</td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="editData(${item.id})"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-sm btn-danger" onclick="deleteData(${item.id})"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    `;
                });
                $("#tableProducts tbody").html(rows);
                
                if ($.fn.DataTable.isDataTable("#tableProducts")) {
                    $("#tableProducts").DataTable().destroy();
                }
                $("#tableProducts").DataTable();
            }
        });
    }

    function openModal() {
        $("#formProduct")[0].reset();
        $("#id").val("");
        $("#imagePreview").html("");
        $("#modalTitle").text("Tambah Barang");
        modal.show();
    }

    function editData(id) {
        $.ajax({
            url: "../../api/products.php?id=" + id,
            type: "GET",
            success: function(data) {
                $("#id").val(data.id);
                $("#name").val(data.name);
                $("#category_id").val(data.category_id);
                $("#price").val(data.price);
                $("#stock").val(data.stock);
                $("#description").val(data.description);
                
                if(data.image) {
                    $("#imagePreview").html(`<img src="../../assets/images/${data.image}" width="100" class="rounded">`);
                } else {
                    $("#imagePreview").html("");
                }
                
                $("#modalTitle").text("Edit Barang");
                modal.show();
            }
        });
    }

    function saveData() {
        var formData = new FormData($("#formProduct")[0]);
        
        $.ajax({
            url: "../../api/products.php",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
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
                    url: "../../api/products.php",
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