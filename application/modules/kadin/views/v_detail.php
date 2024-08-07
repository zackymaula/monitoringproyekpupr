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
----
progress bar<br>
1. Perencanaan<br>
2. realisasi
<br><br>
----
time line