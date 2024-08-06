<!-- <div class="row">
    <div class="col-lg-12">
        <h2>SELAMAT DATANG !</h2>
        <h2><?php //echo $_SESSION['role']; 
            ?></h2>
        <h3>Aplikasi Monitoring Proyek DPUPR Kota Kediri</h3>
    </div>
</div> -->

<div class="row">
    <div class="col-lg-4">
        <section class="card card-featured-left card-featured-primary mb-4">
            <div class="card-body">
                <div class="widget-summary">
                    <div class="widget-summary-col widget-summary-col-icon">
                        <div class="summary-icon bg-primary">
                            <i class="fas fa-list-check"></i>
                        </div>
                    </div>
                    <div class="widget-summary-col">
                        <div class="summary">
                            <h4 class="title">TOTAL PROYEK</h4>
                            <div class="info">
                                <strong class="amount">30</strong>
                                <!-- <span class="text-primary">(14 unread)</span> -->
                            </div>
                        </div>
                        <div class="summary-footer">
                            <!-- <a class="text-muted text-uppercase">(view all)</a> -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="col-lg-4">
        <section class="card card-featured-left card-featured-tertiary mb-4">
            <div class="card-body">
                <div class="widget-summary">
                    <div class="widget-summary-col widget-summary-col-icon">
                        <div class="summary-icon bg-tertiary">
                            <i class="fas fa-check-to-slot"></i>
                        </div>
                    </div>
                    <div class="widget-summary-col">
                        <div class="summary">
                            <h4 class="title">TOTAL PROYEK SELESAI</h4>
                            <div class="info">
                                <strong class="amount">20</strong>
                            </div>
                        </div>
                        <div class="summary-footer">
                            <!-- <a class="text-muted text-uppercase">(statement)</a> -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="col-lg-4">
        <section class="card card-featured-left card-featured-secondary mb-4">
            <div class="card-body">
                <div class="widget-summary">
                    <div class="widget-summary-col widget-summary-col-icon">
                        <div class="summary-icon bg-secondary">
                            <i class="fas fa-spinner"></i>
                        </div>
                    </div>
                    <div class="widget-summary-col">
                        <div class="summary">
                            <h4 class="title">TOTAL PROYEK BELUM SELESAI</h4>
                            <div class="info">
                                <strong class="amount">10</strong>
                            </div>
                        </div>
                        <div class="summary-footer">
                            <!-- <a class="text-muted text-uppercase">(withdraw all)</a> -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>


<!-- DATA PROYEK -->

<div class="row">
    <div class="col-lg-12">

        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">List Proyek</h2>
            </header>
            <div class="card-body">

                <table class="table table-bordered table-striped mb-0" id="datatable-default">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Proyek</th>
                            <th>Bidang</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        //foreach ($anggota as $key) :
                        ?>
                        <tr>
                            <td><?= $no++
                                ?></td>
                            <td><?= '' //$key->nomor_anggota
                                ?></td>
                            <td><?= '' //$key->nama
                                ?></td>
                            <td><?= '' //$key->alamat
                                ?></td>
                            <td>
                                <button href="#DETAIL<?= '' //$key->id_siswa 
                                                        ?>" class="mb-1 mt-1 me-1 modal-basic btn btn-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Detail"><i class=" fas fa-eye"></i> Detail</button>
                            </td>
                        </tr>
                        <?php //endforeach
                        ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>