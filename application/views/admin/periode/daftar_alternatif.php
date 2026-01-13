<!--============================================================== -->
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
                <h3 class="text-themecolor text-uppercase mb-0">Daftar Alternatif</h3>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('admin') ?>">Home</a>
                    </li>
                    <li class="breadcrumb-item">Data Master</li>
                    <li class="breadcrumb-item">Periode</li>
                    <li class="breadcrumb-item active">Daftar Alternatif</li>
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
                        <h4 class="m-0 font-weight-bold text-primary text-uppercase"><i class="fas fa-edit"></i> Daftar Alternatif</h4>
                    </div>
                    <div class="card-body">
                        <div class="text-right mb-1">
                            <!-- <a data-toggle="modal" data-target="#modal-pilih" class="btn btn-dark btn-sm waves-effect waves-light">
                                <font color="white"><i class="fas fa-user-plus"></i> Tambah Alternatif</font>
                            </a> -->
                            <a href="<?= base_url('periode'); ?>" class="btn btn-danger btn-sm"><i class="fa fa-undo "></i> Kembali
                            </a>
                        </div>
                        <?= $this->session->flashdata('message'); ?>
                        <div class="table-responsive">
                            <table id="zero_config" class="table table-striped table-bordered">
                                <thead>
                                    <tr style="text-align: center;">
                                        <th class="font-weight-bold" width="10px">No</th>
                                        <th class="font-weight-bold">Periode</th>
                                        <th class="font-weight-bold">Nama Siswa</th>
                                        <th class="font-weight-bold">Kelas</th>
                                        <th class="font-weight-bold">Nama Walikelas</th>
                                        <th class="font-weight-bold">Nilai C1</th>
                                        <th class="font-weight-bold">Nilai C2</th>
                                        <th class="font-weight-bold">Nilai C3</th>
                                        <th class="font-weight-bold">Nilai C4</th>
                                        <th class="font-weight-bold">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    foreach ($alternatif as $key => $data) : ?>
                                        <tr style="text-align: center;">
                                            <td width="40px"><?= $no++ ?>.</td>
                                            <td><?= $data->tahun_akademik ?> - <?= $data->semester ?></td>
                                            <td><?= $data->nama_siswa ?></td>
                                            <td><?= $data->kelas ?></td>
                                            <td><?= $data->nama_guru ?></td>
                                            <td><?= $data->nilai_c1 ?></td>
                                            <td><?= $data->nilai_c2 ?></td>
                                            <td><?= $data->nilai_c3 ?></td>
                                            <td><?= $data->nilai_c4 ?></td>
                                            <td width="100px">
                                                <a href="<?php echo site_url('periode/hapus_alternatif/' . $data->id_periode . '/' . $data->id_alternatif); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin di hapus ?')">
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

    <!-- Modal -->
    <div class="modal fade text-left" id="modal-pilih" tabindex="-1" role="dialog" aria-labelledby="myModalLabel16" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h6 class="modal-title">
                        <font color='white'>Pilih Mahasiswa yang Dinilai : </font>
                    </h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="<?php echo site_url('periode/tambah_alternatif'); ?>" method="post">
                    <div class="modal-body">

                        <fieldset class="form-group floating-label-form-group">
                            <label for="email">Periode Penilaian</label>
                            <select name="id_periode" id="select" required readonly class="custom-select">

                                <?php foreach ($periode as $p) : ?>
                                    <option value="<?php echo $p->id_periode ?>"><?php echo $p->tahun_akademik ?> - <?php echo $p->semester ?></option>
                                <?php endforeach; ?>

                            </select>
                        </fieldset>

                        <fieldset class="form-group floating-label-form-group">
                            <label for="email">Pilih Siswa yang Dinilai :</label><br>
                            <table class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                    <tr>
                                        <th width="30"><b></b></th>
                                        <th><b>Pilih Siswa</b></th>
                                        <th><b>Kelas</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    $no2 = 1;
                                    foreach ($alt as $alter) : ?>

                                        <tr>
                                            <td width="30" align="center"></td>
                                            <td>
                                                <input type="checkbox" id="vehicle<?php echo $no2++; ?>" name="pilihanku[]" value="<?php echo $alter->id_siswa ?>">
                                                <label for="vehicle<?php echo $no++; ?>"><?php echo $alter->nama_siswa ?></label>
                                            </td>
                                            <td><?php echo $alter->kelas ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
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