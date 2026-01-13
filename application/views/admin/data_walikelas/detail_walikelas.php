<!-- ============================================================== -->
<!-- Page wrapper  -->
<!-- ============================================================== -->
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-md-5 col-12 align-self-center">
                <h3 class="text-themecolor text-uppercase mb-0">Data Walikelas</h3>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('admin') ?>">Home</a>
                    </li>
                    <li class="breadcrumb-item">Data Master</li>
                    <li class="breadcrumb-item active">Data Walikelas</li>
                </ol>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- End Bread crumb and right sidebar toggle -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Container fluid  -->
        <!-- ============================================================== -->
        <!-- Row -->
        <div class="row">
            <!-- Column -->
            <div class="col-lg-4 col-xlg-3 col-md-5">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h4 class="m-0 font-weight-bold text-primary text-uppercase"><i class="fas fa-image"></i> Images</h4>
                    </div>
                    <div class="card-body">
                        <div class="text-center">
                            <img src="<?= base_url('assets/uploads/profil/') . $datawalikelas->image ?>" alt="" class="rounded-circle" width="250" height="250" />
                            <h4 class="card-title mt-2"><?= $datawalikelas->nama_guru ?></h4>
                            <h6 class="card-subtitle"><?= $datawalikelas->kelas ?></h6>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Column -->
            <div class="col-sm-7">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h4 class="m-0 font-weight-bold text-primary text-uppercase">Detail Guru</h4>
                    </div>
                    <div class="card-body">
                        <form class="form-horizontal">
                            <div class="form-group row mb-3">
                                <h4 for="nip" class="col-sm-4 col-form-label text-center">NIP</h4>
                                <div class="col-sm-7">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <button class="btn btn-success" type="button">
                                                <i class="fas fa-link"></i>
                                            </button>
                                        </div>
                                        <input type="text" class="form-control" value="<?= $datawalikelas->nip; ?>" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <h4 for="nama_guru" class="col-sm-4 col-form-label text-center">Nama</h4>
                                <div class="col-sm-7">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <button class="btn btn-success" type="button"><i class="fas fa-address-card"></i></button>
                                        </div>
                                        <input type="text" class="form-control" value="<?= $datawalikelas->nama_guru; ?>" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <h4 for="status" class="col-sm-4 col-form-label text-center">Jenis Kelamin</h4>
                                <div class="col-sm-7">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <button class="btn btn-success" type="button">
                                                <i class="mdi mdi-gender-male-female"></i>
                                            </button>
                                        </div>
                                        <input type="text" class="form-control" value="<?= $datawalikelas->jk; ?>" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <h4 for="email" class="col-sm-4 col-form-label text-center">Walikelas</h4>
                                <div class="col-sm-7">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <button class="btn btn-success" type="button">
                                                <i class="fas fa-home"></i>
                                            </button>
                                        </div>
                                        <input type="text" class="form-control" value="<?= $datawalikelas->kelas; ?>" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <h4 for="status" class="col-sm-4 col-form-label text-center">Periode</h4>
                                <div class="col-sm-7">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <button class="btn btn-success" type="button">
                                                <i class="far fa-calendar-alt"></i>
                                            </button>
                                        </div>
                                        <input type="text" class="form-control" value="<?= $datawalikelas->tahun_akademik; ?> - <?= $datawalikelas->semester; ?>" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 ml-md-auto ">
                                <a href="<?= base_url('data_walikelas'); ?>" class="btn btn-danger btn-sm"><i class="fa fa-undo"></i> Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Row -->
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
    <!-- ============================================================== -->