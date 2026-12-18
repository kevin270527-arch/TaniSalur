<?php

$id = $_GET['id'];
$data = [];

if (!empty($id)) {
    $data = $db->get("panen_beras", [
        'id_beras' => $id
    ]);
}

$daftarPetani = $db->show("petani");

if (isset($_POST['csimpan'])) {
    $tid_petani     = $_POST['tid_petani'];
    $tjenis_beras   = $_POST['tjenis_beras'];
    $tvarietas      = $_POST['tvarietas'];
    $ttanggal_masuk = $_POST['ttanggal_masuk'];
    $tberat_masuk   = $_POST['tberat_masuk'];
    $tstok_tersedia = $_POST['tstok_tersedia'];
    $tstatus        = $_POST['tstatus'];

    $db->save("panen_beras", [
        'id_petani'     => $tid_petani,
        'jenis_beras'   => $tjenis_beras,
        'varietas'      => $tvarietas,
        'tanggal_masuk' => $ttanggal_masuk,
        'berat_masuk'   => $tberat_masuk,
        'stok_tersedia' => $tstok_tersedia,
        'status'        => $tstatus
    ], [
        'id_beras' => $id
    ]);

    header("Location: ./?page=stok_beras");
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
                <h1 class="mb-0 fs-3">Edit Data Beras</h1>
              </div>
              
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Data Beras</li>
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
                    <h3 class="card-title">Edit Data Beras</h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <form id="form-beras-edit" method="post" enctype="multipart/form-data">
                      <p class="text-secondary mb-4">Perbarui informasi data panen beras.</p>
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
                          <label for="tjenis_beras" class="form-label fw-semibold">Jenis Beras</label>
                          <input type="text" id="tjenis_beras" name="tjenis_beras" class="form-control" value="<?=$data['jenis_beras']?>" placeholder="Contoh: Beras Kering" required>
                        </div>
                        <div class="col-md-6">
                          <label for="tvarietas" class="form-label fw-semibold">Varietas</label>
                          <input type="text" id="tvarietas" name="tvarietas" class="form-control" value="<?=$data['varietas']?>" placeholder="Contoh: Ciherang" required>
                        </div>
                        <div class="col-md-6">
                          <label for="ttanggal_masuk" class="form-label fw-semibold">Tanggal Masuk </label>
                          <input type="date" id="ttanggal_masuk" name="ttanggal_masuk" class="form-control" value="<?=$data['tanggal_masuk']?>" required>
                        </div>
                        <div class="col-md-4">
                          <label for="tberat_masuk" class="form-label fw-semibold">Berat Masuk (kg) </label>
                          <input type="number" step="0.01" id="tberat_masuk" name="tberat_masuk" class="form-control" value="<?=$data['berat_masuk']?>" placeholder="Contoh: 600.00" required>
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
                    <a href="./?page=stok_beras" class="btn btn-secondary">Batal</a>
                    <button type="submit" form="form-beras-edit" name="csimpan" class="btn btn-success">Simpan Perubahan</button>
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