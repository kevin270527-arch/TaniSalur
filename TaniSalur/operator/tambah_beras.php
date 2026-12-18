<?php
$id = $_GET['id_beras'];
$data = [];

if (!empty($id)) {
    $data = $db->get("panen_beras", [
        'id_beras' => $id
    ]);
}

$daftarPetani = $db->show("petani");

if (isset($_POST['csimpan'])) {
    $tid_petani    = $_POST['tid_petani'] ;
    $tjenis_beras  = $_POST['tjenis_beras'];
    $tvarietas     = $_POST['tvarietas'];
    $ttanggal_masuk = $_POST['ttanggal_masuk'];
    $tberat_masuk  = $_POST['tberat_masuk'];
    $tstok_tersedia = $_POST['tstok_tersedia'];
    $tstatus       = $_POST['tstatus'];

    if (empty($id)) {
        $db->insert("panen_beras", [
            'id_petani'      => $tid_petani,
            'jenis_beras'    => $tjenis_beras,
            'varietas'       => $tvarietas,
            'tanggal_masuk'  => $ttanggal_masuk,
            'berat_masuk'    => $tberat_masuk,
            'stok_tersedia'  => $tstok_tersedia,
            'status'         => $tstatus
        ]);
    } else {
        $db->save("panen_beras", [
            'id_petani'      => $tid_petani,
            'jenis_beras'    => $tjenis_beras,
            'varietas'       => $tvarietas,
            'tanggal_masuk'  => $ttanggal_masuk,
            'berat_masuk'    => $tberat_masuk,
            'stok_tersedia'  => $tstok_tersedia,
            'status'         => $tstatus
        ], [
            'id_beras' => $id
        ]);
    }

    header("location:./?page=stok_beras");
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
                <h1 class="mb-0 fs-3">Tambah Data Stok Beras</h1>
              </div>
              
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah Data Stok Beras</li>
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
                    <h3 class="card-title">Masukkan Data Stok Beras</h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <form id="form-beras" method="post" enctype="multipart/form-data">
                      <p class="text-secondary mb-4">Lengkapi informasi panen dan stok beras.</p>
                      <div class="row g-3">
                        <div class="col-md-6">
                          <label for="tid_petani" class="form-label fw-semibold">Petani</label>
                          <select id="tid_petani" name="tid_petani" class="form-select" required>
                            <option value="">Pilih petani</option>
                            <?php foreach ($daftarPetani as $petani) { ?>
                              <option value="<?=$petani['id_petani'];?>"
                                <?=$petani['id_petani'] == $data['id_petani'] ? 'selected' : '';?>>
                                <?=$petani['nama'];?>
                              </option>
                            <?php } ?>
                          </select>
                        </div>
                        <div class="col-md-6">
                          <label for="tjenis_beras" class="form-label fw-semibold">Jenis Beras</label>
                          <input type="text" id="tjenis_beras" name="tjenis_beras" class="form-control" value="<?=$data['jenis_beras'];?>" placeholder="Contoh: Beras kering panen" required>
                        </div>
                        <div class="col-md-6">
                          <label for="tvarietas" class="form-label fw-semibold">Varietas </label>
                          <input type="text" id="tvarietas" name="tvarietas" class="form-control" value="<?=$data['varietas'];?>" placeholder="Contoh: Ciherang" required>
                        </div>
                        <div class="col-md-6">
                          <label for="ttanggal_masuk" class="form-label fw-semibold">Tanggal Masuk </label>
                          <input type="date" id="ttanggal_masuk" name="ttanggal_masuk" class="form-control" value="<?=$data['tanggal_masuk'];?>" required>
                        </div>
                        <div class="col-md-4">
                          <label for="tberat_masuk" class="form-label fw-semibold">Berat Masuk (kg)</label>
                          <input type="number" id="tberat_masuk" name="tberat_masuk" class="form-control" min="0" step="any" value="<?=$data['berat_masuk'];?>" placeholder="0" required>
                        </div>
                        <div class="col-md-4">
                          <label for="tstok_tersedia" class="form-label fw-semibold">Stok Tersedia (kg) </label>
                          <input type="number" id="tstok_tersedia" name="tstok_tersedia" class="form-control" min="0" step="any" value="<?=$data['stok_tersedia'];?>" placeholder="0" required>
                        </div>
                        <div class="col-md-4">
                          <label for="tstatus" class="form-label fw-semibold">Status </label>
                          <input type="text" id="tstatus" name="tstatus" class="form-control" value="<?=$data['status'];?>" placeholder="Masukkan status beras" required>
                        </div>
                      </div>
                    </form>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer d-flex justify-content-end gap-2 bg-body-tertiary">
                    <a href="./?page=stok_beras" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" form="form-beras" name="csimpan" class="btn btn-success">Simpan Data</button>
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