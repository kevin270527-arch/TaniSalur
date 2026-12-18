
<?php

$id = $_GET['id'];

if (!empty($id)) {
    $data = $db->get("petani", [
        'id_petani' => $id
    ]);
}

if (isset($_POST['csimpan'])) {
    $tnama = $_POST['tnama'];
    $talamat = $_POST['talamat'];
    $tno_hp = $_POST['tno_hp'];

    $db->save("petani", [
        'nama' => $tnama,
        'alamat' => $talamat,
        'no_hp' => $tno_hp
    ], [
        'id_petani' => $id
    ]);

    header("Location: ./?page=petani");
    exit;
}

?>



<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Edit Data Petani</h1>
              </div>
              
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Data Petani</li>
                  </ol>
                </nav>
              </div>
            </div>
            
            <!--end::Row-->
          </div>
          
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-12">
                <!--begin::Card-->
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Edit Data Petani</h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <form id="form-petani-edit" method="post" enctype="multipart/form-data">
                      <p class="text-secondary mb-4">Perbarui informasi petani, lalu simpan perubahan.</p>
                      <div class="row g-3">
                        <div class="col-md-6">
                          <label for="tnama" class="form-label fw-semibold">Nama Petani </label>
                          <input type="text" id="tnama" name="tnama" class="form-control" value="<?=$data['nama'];?>" placeholder="Masukkan nama petani" required>
                        </div>
                        <div class="col-md-6">
                          <label for="tno_hp" class="form-label fw-semibold">Nomor HP</label>
                          <input type="tel" id="tno_hp" name="tno_hp" class="form-control" value="<?=$data['no_hp'];?>" placeholder="Contoh: 081234567890">
                        </div>
                        <div class="col-12">
                          <label for="talamat" class="form-label fw-semibold">Alamat</label>
                          <textarea id="talamat" name="talamat" class="form-control" rows="3" placeholder="Masukkan alamat petani"><?=$data['alamat'];?></textarea>
                        </div>
                      </div>
                    </form>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer d-flex justify-content-end gap-2 bg-body-tertiary">
                    <a href="./?page=petani" class="btn btn-secondary">Batal</a>
                    <button type="submit" form="form-petani-edit" name="csimpan" class="btn btn-success">Simpan Perubahan</button>
                  </div>
                  <!-- /.card-footer -->
                </div>
                <!--end::Card-->
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
</main>