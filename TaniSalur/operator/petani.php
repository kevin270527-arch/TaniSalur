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
                <h1 class="mb-0 fs-3">Data Petani</h1>
              </div>
              
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Data Petani</li>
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
                    <h3 class="card-title">Data Petani</h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <table>
                      <tr>
                        <td>
                            <a href="./?page=tambah" class="btn btn-primary">Tambah</a>
                        </td>
                        <td>
                        <form method="post" action="#">
                          <input type="text" name="tcari" class="form-control" style="width: 200px" placeholder="cari Petani" value="<?=$tcari?>"></td>
                          <td>
                          <input type="submit" name="ccari" value="Cari">
                        </form>
                        </td>
                      </tr>
                    </table>
                    <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>No. hp</th>
                            <th>opsi</th>
                        </tr>
                        </thead>
                        <tbody>
<?php
if(!empty($tcari)){
  $data=$db->sql("select * from petani where nama like '%$tcari%' or alamat like '%$tcari%'");
}else{
  $data=$db->show("petani");
}
 if (empty($data)) {
            echo "<tr>
                    <td colspan='5' class='text-center'>
                        Data petani belum tersedia.
                    </td>
                  </tr>";
        } else {
          $n=0;
            foreach ($data as $p) {
              $n++;
?>
                    <tr>
                            <td><?=$n?></td>
                            <td><?=$p['nama']?></td>
                            <td><?=$p['alamat']?></td>
                            <td><?=$p['no_hp']?></td>
                            <td>
                                <a href='./?page=edit&id=<?=$p['id_petani']?>' class='btn btn-warning'>Edit</a>
                                <a href='./?page=hapus&id=<?=$p['id_petani']?>' class='btn btn-danger' onclick="return confirm('Yakin ingin menghapus data ini???')">Hapus</a>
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