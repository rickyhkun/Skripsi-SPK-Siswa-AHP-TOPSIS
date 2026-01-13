<div class="container-fluid">
    <div class="row mb-0">
        <div class="col-sm-3 mt-5">
            <img src="<?= base_url('assets/images/logo-smk.png') ?>" style="float:right" class="ml-4" width="183px" alt="Logo Sekolah">
        </div>
        <div class="col-sm-8">
            <div align="center" class="mt-5" style="float:center">
                <div class="mb-0" style="font-family:'Times New Roman'">
                    <h3 style="font-family:'Times New Roman'" class="mb-0">PEMERINTAH KABUPATEN CIREBON</h3>
                    <h2 style="font-family:'Times New Roman'" class="mb-0 font-weight-bold">DINAS PENDIDIKAN</h2>
                    <h1 style="font-family:'Times New Roman'" class="mb-0 font-weight-bold">SMK NEGERI 1 KEDAWUNG</h1>
                    <p class="mb-0">Jl. Tuparev No. 12 Telp. (0231) 233020 Fax. (0231) 203795, 20653</p>
                    <p class="mb-0 font-weight-bold">KABUPATEN CIREBON 45153</p>
                    <p>https://smkn1-kedawung.sch.id/ - Email : kampus@smkn1-kedawung.sch.id</p>
                </div>
            </div>
        </div>
        <div class="div col-sm-12">
            <hr class="mb-3" style="border-width: 5px; color:black;">
        </div>
    </div>

    <div class="col-sm-12 text-center mb-3">
        <h3 style="font-family:'Times New Roman'">Laporan Data Siswa Bermasalah</h3>
        <h4 style="font-family:'Times New Roman'">Periode : <?= $periode->tahun_akademik ?> - <?= $periode->semester ?></h4>
    </div>

    <div class="table-responsive">
        <table id="zero_config" class="table table-striped table-bordered">
            <thead>
                <tr style="text-align: center; font-family:'Times New Roman'">
                    <th class="font-weight-bold" width="10px">No</th>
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
                    <tr style="text-align: center; font-family:'Times New Roman'">
                        <td width="40px"><?= $no++ ?>.</td>
                        <td><?= $data->nis ?></td>
                        <td><?= $data->nama_siswa ?></td>
                        <td><?= $data->kelas ?></td>
                        <td><?= $data->nama_guru ?></td>
                        <td><?= $data->nilai_preferensi ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <script>
            window.print();
        </script>
    </div>
</div>