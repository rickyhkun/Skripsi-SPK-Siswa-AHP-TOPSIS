<!--============================================================== -->
<!-- Page wrapper  -->
<!-- ============================================================== -->
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-md-5 col-12 align-self-center">
                <h3 class="text-themecolor text-uppercase mb-0">Detail Perankingan</h3>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('admin') ?>">Home</a>
                    </li>
                    <li class="breadcrumb-item">Data SPK</li>
                    <li class="breadcrumb-item">Laporan</li>
                    <li class="breadcrumb-item active">Detail Perankingan</li>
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
                        <h4 class="m-0 font-weight-bold text-primary text-uppercase"><i class="fas fa-edit"></i> Detail Perankingan</h4>
                    </div>
                    <div class="card-body">

                        <form action="<?= site_url('guru_bk/detail_ranking/' . $id_periode); ?>" method="post" class="form-horizontal">
                            <div class="form-group row">
                                <div class="col-md-3">
                                    <select name="id_kelas" class="form-control">
                                        <option hidden="">-- Pilih Kelas --</option>
                                        <?php
                                        foreach ($kelas as $kls) :
                                        ?>
                                            <option value="<?= $kls->id_kelas ?>"><?= $kls->kelas ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3 col-sm-4">
                                    <button type="submit" class="btn btn-primary col-sm-4"><i class="fa fa-search"></i> Cari</button>
                                </div>
                            </div>
                        </form>

                        <div class="text-right mb-1">
                            <a href="<?= base_url('guru_bk/print/' . $id_periode . '/' . $id_kelas); ?>" class="btn btn-info btn-sm"><i class="fa fa-print"></i> Print
                            </a>
                            <!-- <a href="#" class="btn btn-success btn-sm"><i class="far fa-file-excel"></i> XML
                            </a> -->
                            <a href="<?= base_url('guru_bk/laporan'); ?>" class="btn btn-danger btn-sm"><i class="fa fa-undo"></i> Kembali
                            </a>
                        </div>

                        <div class="table-responsive">
                            <table id="zero_config" class="table table-striped table-bordered">
                                <thead>
                                    <tr style="text-align: center;">
                                        <th class="font-weight-bold" width="10px">No</th>
                                        <th class="font-weight-bold">Periode</th>
                                        <th class="font-weight-bold">NIS</th>
                                        <th class="font-weight-bold">Nama Siswa</th>
                                        <th class="font-weight-bold">Kelas</th>
                                        <th class="font-weight-bold">Nama Walikelas</th>
                                        <th class="font-weight-bold">Nilai Preferensi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    foreach ($alternatif as $key => $data) : ?>
                                        <tr style="text-align: center;">
                                            <td width="40px"><?= $no++ ?>.</td>
                                            <td><?= $data->tahun_akademik ?> - <?= $data->semester ?></td>
                                            <td><?= $data->nis ?></td>
                                            <td><?= $data->nama_siswa ?></td>
                                            <td><?= $data->kelas ?></td>
                                            <td><?= $data->nama_guru ?></td>
                                            <td><?= $data->nilai_preferensi ?></td>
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