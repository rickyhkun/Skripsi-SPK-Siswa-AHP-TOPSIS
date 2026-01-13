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
        <div class="row el-element-overlay">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h4 class="m-0 font-weight-bold text-primary text-uppercase"><i class="fa fa-edit"></i> Form Edit Walikelas</h4>
                    </div>
                    <div class="card-body">
                        <form method="post" action="<?= base_url('data_walikelas/edit_walikelas/' . $datawalikelas->id_walikelas); ?>">
                            <input type="hidden" id="id" name="id" value="<?= $datawalikelas->id_walikelas; ?>">

                            <div class="form-group row mb-3">
                                <h4 for="id_guru" class="col-sm-4 text-center col-form-label">Guru</h4>
                                <div class="col-sm-7">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="btn btn-success" id="basic-addon1">
                                                <i class="fas fa-user"></i>
                                            </span>
                                        </div>
                                        <select name="id_guru" id="id_guru" class="form-control" data-style="btn-default btn-outline">
                                            <option disabled selected>-- Pilih Guru --</option>
                                            <?php $no = 1;
                                            foreach ($guru as $key => $data) :
                                                if ($datawalikelas->id_guru == $data['id_guru']) {
                                                    $selected = "selected";
                                                } else {
                                                    $selected = "";
                                                }
                                            ?>
                                                <option <?= $selected; ?> value="<?= $data['id_guru']; ?>">
                                                    <?= $no++ ?>. <?= $data['nama_guru']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <?= form_error('id_guru', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <h4 for="id_kelas" class="col-sm-4 text-center col-form-label">Kelas</h4>
                                <div class="col-sm-7">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="btn btn-success" id="basic-addon1">
                                                <i class="fas fa-home"></i>
                                            </span>
                                        </div>
                                        <select name="id_kelas" id="id_kelas" class="form-control" data-style="btn-default btn-outline">
                                            <option disabled selected>-- Pilih Kelas --</option>
                                            <?php $no = 1;
                                            foreach ($kelas as $key => $data) :
                                                if ($datawalikelas->id_kelas == $data['id_kelas']) {
                                                    $selected = "selected";
                                                } else {
                                                    $selected = "";
                                                }
                                            ?>
                                                <option <?= $selected; ?> value="<?= $data['id_kelas']; ?>">
                                                    <?= $no++ ?>. <?= $data['kelas']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <?= form_error('id_kelas', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <h4 for="id_periode" class="col-sm-4 text-center col-form-label">Periode</h4>
                                <div class="col-sm-7">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="btn btn-success" id="basic-addon1">
                                                <i class="fas fa-home"></i>
                                            </span>
                                        </div>
                                        <select name="id_periode" id="id_periode" class="form-control" data-style="btn-default btn-outline">
                                            <option disabled selected>-- Pilih Periode --</option>
                                            <?php $no = 1;
                                            foreach ($periode as $key => $data) :
                                                if ($datawalikelas->id_periode == $data['id_periode']) {
                                                    $selected = "selected";
                                                } else {
                                                    $selected = "";
                                                }
                                            ?>
                                                <option <?= $selected; ?> value="<?= $data['id_periode']; ?>">
                                                    <?= $no++ ?>) <?= $data['tahun_akademik']; ?> - <?= $data['semester']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <?= form_error('id_periode', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-md-4 ml-md-auto">
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fa fa-save"></i> Update</button>
                                    <a href="<?= base_url('data_walikelas'); ?>" class="btn btn-danger btn-sm">
                                        <i class="fa fa-undo"></i> Kembali
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
    <!-- ============================================================== -->