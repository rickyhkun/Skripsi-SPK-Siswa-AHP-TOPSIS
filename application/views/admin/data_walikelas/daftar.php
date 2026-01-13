<!-- ============================================================== -->
<!-- Page wrapper  -->
<!-- ============================================================== -->
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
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
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h4 class="m-0 font-weight-bold text-primary text-uppercase">Data Walikelas</h4>
                    </div>
                    <div class="card-body">
                        <div class="text-right mb-1">
                            <!-- <a href="<?= base_url('data_walikelas/tambah_walikelas'); ?>" class="btn btn-info btn-sm"><i class="fas fa-user-plus "></i> Tambah Walikelas
                            </a> -->
                            <a data-toggle="modal" data-target="#modal-walikelas" class="btn btn-info btn-sm">
                                <font color="white"><i class="fas fa-user-plus"></i> Tambah Walikelas</font>
                            </a>
                            <!-- <a href="<?= base_url('data_guru/import'); ?>" class="btn btn-success btn-sm"><i class="fas fa-download "></i> Import Data
                            </a> -->
                        </div>
                        <?= $this->session->flashdata('message'); ?>
                        <div class="table-responsive">
                            <table id="zero_config" class="table table-bordered table-striped">
                                <thead>
                                    <tr style="text-align: center;">
                                        <th class="font-weight-bold" width="20px">No</th>
                                        <th class="font-weight-bold">Foto</th>
                                        <th class="font-weight-bold">NIP</th>
                                        <th class="font-weight-bold">Nama Guru</th>
                                        <th class="font-weight-bold">Walikelas</th>
                                        <th class="font-weight-bold">Periode</th>
                                        <th class="font-weight-bold">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    foreach ($datawalikelas as $key => $data) : ?>
                                        <tr style="text-align: center;">
                                            <td width="40px"><?= $no++ ?>.</td>
                                            <td>
                                                <img src="<?= base_url("assets/uploads/profil/") . $data->image ?>" class="rounded-circle" width="31" height="31">
                                            </td>
                                            <td width="150px"><?= $data->nip ?></td>
                                            <td><?= $data->nama_guru ?></td>
                                            <td><?= $data->kelas ?></td>
                                            <td><?= $data->tahun_akademik ?> - <?= $data->semester ?></td>
                                            <td width="200px">
                                                <a href="<?= base_url('data_walikelas/detail_walikelas/' . $data->id_walikelas); ?>" class="btn btn-info btn-sm" title="Detail">
                                                    <i class="far fa-user"></i>
                                                </a>
                                                <a href="<?= base_url('data_walikelas/edit_walikelas/' . $data->id_walikelas); ?>" class="btn btn-success btn-sm" title="Edit">
                                                    <i class="far fa-edit"></i>
                                                </a>
                                                <a href="<?php echo site_url('data_walikelas/hapus_walikelas'); ?>/<?= $data->id_walikelas; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Apakah Anda yakin data <?= $data->nama_guru ?> ingin di hapus?')">
                                                    <i class="far fa-trash-alt"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Row -->
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
    <!-- ============================================================== -->

    <!-- Modal -->
    <div class="modal fade text-left" id="modal-walikelas" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="myModalLabel16" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h6 class="modal-title">
                        <font color='white'><i class="fa fa-edit"></i> Tambah Walikelas</font>
                    </h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form id="form_walikelas" action="<?php echo site_url('data_walikelas/tambah_walikelas'); ?>" method="post">
                    <div class="modal-body">
                        <fieldset class="form-group floating-label-form-group mt-3">
                            <div class="form-group row">
                                <h4 for="id_guru" class="col-sm-4 text-center col-form-label">Nama Guru</h4>
                                <div class="col-sm-7">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <button class="btn btn-success" type="button">
                                                <i class="fas fa-user"></i>
                                            </button>
                                        </div>
                                        <select name="id_guru" id="id_guru" class="form-control" data-style="btn-default btn-outline">
                                            <option value="" disabled selected>-- Pilih Guru --</option>
                                            <?php $no = 1;
                                            foreach ($guru as $key => $data) : ?>
                                                <option value="<?= $data['id_guru']; ?>">
                                                    <?= $no++ ?>. <?= $data['nama_guru']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <h4 for="id_kelas" class="col-sm-4 text-center col-form-label">Kelas</h4>
                                <div class="col-sm-7">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <button class="btn btn-success" type="button">
                                                <i class="fas fa-home"></i>
                                            </button>
                                        </div>
                                        <select name="id_kelas" id="id_kelas" class="form-control" data-style="btn-default btn-outline">
                                            <option value="" disabled selected>-- Pilih Kelas --</option>
                                            <?php $no = 1;
                                            foreach ($kelas as $key => $data) : ?>
                                                <option value="<?= $data['id_kelas']; ?>">
                                                    <?= $no++ ?>. <?= $data['kelas']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <h4 for="id_periode" class="col-sm-4 text-center col-form-label">Periode</h4>
                                <div class="col-sm-7">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <button class="btn btn-success" type="button">
                                                <i class="far fa-calendar-alt"></i>
                                            </button>
                                        </div>
                                        <select name="id_periode" id="id_periode" class="form-control" data-style="btn-default btn-outline">
                                            <option value="" disabled selected>-- Pilih Periode --</option>
                                            <?php $no = 1;
                                            foreach ($periode as $key => $data) : ?>
                                                <option value="<?= $data['id_periode']; ?>">
                                                    <?= $no++ ?>. <?= $data['tahun_akademik']; ?> - <?= $data['semester']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </fieldset>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary mr-1" data-dismiss="modal" value="close">
                            <i class="fas fa-times"></i>&nbsp;Keluar
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i>&nbsp;Save
                        </button>

                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $("#form_walikelas").submit(function(e) {
            var id_guru = $("#id_guru").val();
            var id_kelas = $("#id_kelas").val();
            var id_periode = $("#id_periode").val();

            if (id_guru == null || id_kelas == null || id_periode == null) {
                swal({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: "Lengkapi Form inputan",
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Oke'
                });
                e.preventDefault();

            }

        })
    </script>