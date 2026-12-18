<?php

$id = $_GET['id'];
$data = [];

if (!empty($id)) {
    $data = $db->get("panen_gabah", [
        'id_panen' => $id
    ]);
}

$daftarPetani = $db->show("petani");

if (isset($_POST['csimpan'])) {
    $tid_petani     = $_POST['tid_petani'];
    $tjenis_gabah   = $_POST['tjenis_gabah'];
    $tvarietas      = $_POST['tvarietas'];
    $ttanggal_panen = $_POST['ttanggal_panen'];
    $tberat_panen   = $_POST['tberat_panen'];
    $tstok_tersedia = $_POST['tstok_tersedia'];
    $tstatus        = $_POST['tstatus'];

    $db->save("panen_gabah", [
        'id_petani'     => $tid_petani,
        'jenis_gabah'   => $tjenis_gabah,
        'varietas'      => $tvarietas,
        'tanggal_panen' => $ttanggal_panen,
        'berat_panen'   => $tberat_panen,
        'stok_tersedia' => $tstok_tersedia,
        'status'        => $tstatus
    ], [
        'id_panen' => $id
    ]);

    header("Location: ./?page=stok_gabah");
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
                <h1 class="mb-0 fs-3">Edit Data Gabah</h1>
              </div>
              
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Data Gabah</li>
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
                    <h3 class="card-title">Edit Data Gabah</h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <form id="form-gabah-edit" method="post" enctype="multipart/form-data">
                      <p class="text-secondary mb-4">Perbarui informasi data panen gabah.</p>
                      <div class="row g-3">
                        <div class="col-md-6">
                          <label for="tid_petani" class="form-label fw-semibold">Petani</label>
                          <select id="tid_petani" name="tid_petani" class="form-select" required>
                            <option value="">-- Pilih Petani --</option>
                            <?php foreach ($daftarPetani as $pt) : ?>
                              <?php $selected = (($data['id_petani'] ?? '') == $pt['id_petani']) ? 'selected' : ''; ?>
                              <option value="<?=$pt['id_petani'] ?>" <?= $selected ?>>
                                <?=$pt['nama'] ?>
                              </option>
                            <?php endforeach; ?>
                          </select>
                        </div>
                        <div class="col-md-6">
                          <label for="tjenis_gabah" class="form-label fw-semibold">Jenis Gabah</label>
                          <input type="text" id="tjenis_gabah" name="tjenis_gabah" class="form-control" value="<?=$data['jenis_gabah']?>" placeholder="Contoh: Gabah Kering" required>
                        </div>
                        <div class="col-md-6">
                          <label for="tvarietas" class="form-label fw-semibold">Varietas </label>
                          <input type="text" id="tvarietas" name="tvarietas" class="form-control" value="<?=$data['varietas']?>" placeholder="Contoh: Ciherang" required>
                        </div>
                        <div class="col-md-6">
                          <label for="ttanggal_panen" class="form-label fw-semibold">Tanggal Panen </label>
                          <input type="date" id="ttanggal_panen" name="ttanggal_panen" class="form-control" value="<?=$data['tanggal_panen']?>" required>
                        </div>
                        <div class="col-md-4">
                          <label for="tberat_panen" class="form-label fw-semibold">Berat Panen (kg) </label>
                          <input type="number" step="0.01" id="tberat_panen" name="tberat_panen" class="form-control" value="<?=$data['berat_panen']?>" placeholder="Contoh: 600.00" required>
                        </div>
                        <div class="col-md-4">
                          <label for="tstok_tersedia" class="form-label fw-semibold">Stok Tersedia (kg) </label>
                          <input type="number" step="0.01" id="tstok_tersedia" name="tstok_tersedia" class="form-control" value="<?=$data['stok_tersedia']?>" placeholder="Contoh: 600.00" required>
                        </div>
                        <div class="col-md-4">
                          <label for="tstatus" class="form-label fw-semibold">Status </label>
                            <input type="text" id="tstatus" name="tstatus" class="form-control" value="<?=$data['status']?>" placeholder="Contoh: Tersedia" required>
                        </div>
                      </div>
                    </form>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer d-flex justify-content-end gap-2 bg-body-tertiary">
                    <a href="./?page=stok_gabah" class="btn btn-secondary">Batal</a>
                    <button type="submit" form="form-gabah-edit" name="csimpan" class="btn btn-success">Simpan Perubahan</button>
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