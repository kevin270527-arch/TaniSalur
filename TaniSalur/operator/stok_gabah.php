<?php
$tcari = $_POST['tcari'];
?>


<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Stok Gabah</h1>
              </div>
              
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Stok Gabah</li>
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
                <div class="card mb-4">
                  <div class="card-header">
                    <h3 class="card-title">Data Stok Gabah</h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <table>
                      <tr>
                        <td>
                            <a href="./?page=tambah_gabah" class="btn btn-primary">Tambah</a>
                        </td>
                        <td>
                        <form method="post" action="#">
                          <input type="text" name="tcari" class="form-control" style="width: 200px" placeholder="Cari Stok Gabah" value="<?=$tcari?>"></td>
                          <td>
                          <input type="submit" name="ccari" value="Cari">
                        </form>
                        </td>
                      </tr>
                    </table>
                    <div class="table-scroll-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jenis Gabah</th>
                            <th>Varietas</th>
                            <th>Tanggal Panen</th>
                            <th>Berat</th>
                            <th>Stok</th>
                            <th>Opsi</th>
                        </tr>
                        </thead>
                        <tbody>
<?php
if(!empty($tcari)){
  $data=$db->sql("select * from panen_gabah where status like '%$tcari%' and varietas like '%$tcari% and jenis_gabah like '%$tcari%' and tanggal_panen like '%$tcari%'");
}else{
  $data=$db->show("panen_gabah");
}
 if (empty($data)) {
            echo "<tr>
                    <td colspan='5' class='text-center'>
                        Data panen belum tersedia.
                    </td>
                  </tr>";
        } else {
            foreach ($data as $p) {
                $petani = $db->get("petani", [
                    'id_petani' => $p['id_petani']
                ]);
            $n++;
            $petani = $db->get("petani", ["id_petani" => $p["id_petani"]]);
            $namaPetani = $petani["nama"] ?? "";
?>
                    <tr>
                            <td><?=$n?></td>
                            <td><?=$namaPetani?></td>
                            <td><?=$p['jenis_gabah']?></td>
                            <td><?=$p['varietas']?></td>
                            <td><?=$p['tanggal_panen']?></td>
                            <td><?=$p['berat_panen']?></td>
                            <td><?=$p['stok_tersedia']?></td>
                            <td><?=$p['status']?></td>
                            <td>
                                <a href='./?page=edit_gabah&id=<?=$p['id_panen']?>' class='btn btn-warning'>Edit</a>
                                <a href='./?page=hapus_gabah&id=<?=$p['id_panen']?>' class='btn btn-danger' onclick="return confirm('Yakin ingin menghapus data ini???')">Hapus</a>
                            </td>
                        </tr>
            <?php
            }
        }
?>
                    </tbody>
                    </table>
                    </div>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer"></div>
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