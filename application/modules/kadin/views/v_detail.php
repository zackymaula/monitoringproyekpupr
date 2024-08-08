<div class="row">
    <div class="col-lg-12">
        <form id="form" action="<?= base_url('angsuran/tambah_aksi') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-primary">
                <header class="card-header">
                    <h2 class="card-title"><?= $title ?></h2>
                </header>
                <div class="card-body">
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nama Proyek</b></label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="Proyek A">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Bidang</b></label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="Cipta Karya">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>PIC</b></label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="Anonim">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Dokumen Perencanaan</b></label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value=".pdf">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Dokumen Fisik</b></label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value=".pdf">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Dokumen Pengawasan</b></label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value=".pdf">
                        </div>
                    </div>

                </div>
                <footer class="card-footer text-end">
                </footer>
            </section>
        </form>
    </div>
</div>

<!-- <div class="row">
    <div class="col">
        <section class="card card-featured card-featured-primary mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <p class="text-center"><b>PROGRES PERENCANAAN</b></p>
                    </div>
                </div>
                <div class="row show-grid">
                    <div class="col-2">
                        <b>01 Januari 2024</b>
                    </div>
                    <div class="col-8">
                        <div class="progress light m-2">
                            <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 70%;">
                                70%
                            </div>
                        </div>
                        <div class="progress light m-2">
                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 40%;">
                                40%
                            </div>
                        </div>
                    </div>
                    <div class="col-2">
                        <b>31 Desember 2024</b>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <p class="text-center"><b>PROGRES REALISASI</b></p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div> -->

<div class="row">
    <div class="col">
        <section class="card card-featured card-featured-primary mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-2"></div>
                    <div class="col-4">
                        <p class="text-start"><b>01 Januari 2024</b></p>
                    </div>
                    <div class="col-2">-</div>
                    <div class="col-4">
                        <p class="text-end"><b>01 Desember 2024</b></p>
                    </div>
                </div>
                <div class="row"> <!-- show-grid -->
                    <div class="col-2">
                        <b>PROGRES PERENCANAAN</b>
                    </div>
                    <div class="col-10">
                        <div class="progress light m-2">
                            <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 70%;">
                                70%
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row"> <!-- show-grid -->
                    <div class="col-2">
                        <b>PROGRES REALISASI</b>
                    </div>
                    <div class="col-10">
                        <div class="progress light m-2">
                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 40%;">
                                40%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

----
progress bar<br>
1. Perencanaan<br>
2. realisasi
<br><br>
----
time line