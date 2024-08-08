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
                            <!-- <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value=".pdf"> -->
                            <a href="<?= base_url('assets/dokumen') ?>/contoh-file.pdf" target="_blank"><img src="<?= base_url('assets/img') ?>/icon-pdf.png" alt="HTML tutorial" style="height:30px;"></a> <!-- width:42px; -->
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Dokumen Fisik</b></label>
                        <div class="col-sm-6">
                            <a href="<?= base_url('assets/dokumen') ?>/contoh-file.pdf" target="_blank"><img src="<?= base_url('assets/img') ?>/icon-pdf.png" alt="HTML tutorial" style="height:30px;"></a>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Dokumen Pengawasan</b></label>
                        <div class="col-sm-6">
                            <a href="<?= base_url('assets/dokumen') ?>/contoh-file.pdf" target="_blank"><img src="<?= base_url('assets/img') ?>/icon-pdf.png" alt="HTML tutorial" style="height:30px;"></a>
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

<!-- PROGRESS -->

<div class="row">
    <div class="col">
        <!-- <section class="card card-featured card-featured-primary mb-4"> -->
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">Progres</h2>
            </header>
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
                        <div class="progress m-2"> <!-- light -->
                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 70%;">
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
                        <div class="progress  m-2"> <!-- light -->
                            <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 40%;">
                                40%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- TIMELINE -->

<div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">Foto Progres</h2>
            </header>
        </section>
    </div>
</div>

<div class="timeline">
    <div class="tm-body">
        <div class="tm-title">
            <h5 class="m-0 pt-2 pb-2 text-dark font-weight-semibold text-uppercase">November 2023</h5>
        </div>
        <ol class="tm-items">
            <li>
                <div class="tm-info">
                    <div class="tm-icon"><i class="fas fa-star"></i></div>
                    <time class="tm-datetime" datetime="2023-11-22 19:13">
                        <div class="tm-datetime-date">7 months ago</div>
                        <div class="tm-datetime-time">07:13 PM</div>
                    </time>
                </div>
                <div class="tm-box appear-animation" data-appear-animation="fadeInRight" data-appear-animation-delay="100">
                    <p>
                        It's awesome when we find a good solution for our projects, Porto Admin is <span class="text-primary">#awesome</span>
                    </p>
                    <div class="tm-meta">
                        <span>
                            <i class="bx bx-user-circle"></i> By <a href="#">John Doe</a>
                        </span>
                        <span>
                            <i class="fas fa-tag"></i> <a href="#">Porto</a>, <a href="#">Awesome</a>
                        </span>
                        <span>
                            <i class="fas fa-comments"></i> <a href="#">5652 Comments</a>
                        </span>
                    </div>
                </div>
            </li>
            <li>
                <div class="tm-info">
                    <div class="tm-icon"><i class="fas fa-thumbs-up"></i></div>
                    <time class="tm-datetime" datetime="2023-11-19 18:13">
                        <div class="tm-datetime-date">7 months ago</div>
                        <div class="tm-datetime-time">06:13 PM</div>
                    </time>
                </div>
                <div class="tm-box appear-animation" data-appear-animation="fadeInRight" data-appear-animation-delay="250">
                    <p>
                        What is your biggest developer pain point?
                    </p>
                </div>
            </li>
            <li>
                <div class="tm-info">
                    <div class="tm-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <time class="tm-datetime" datetime="2023-11-14 17:25">
                        <div class="tm-datetime-date">7 months ago</div>
                        <div class="tm-datetime-time">05:25 PM</div>
                    </time>
                </div>
                <div class="tm-box appear-animation" data-appear-animation="fadeInRight" data-appear-animation-delay="400">
                    <p>
                        <a href="#">John Doe</a> is reading a book at <span class="text-primary">New York Public Library</span>
                    </p>
                    <blockquote class="primary">
                        <p>Learn from yesterday, live for today, hope for tomorrow. The important thing is not to stop questioning.</p>
                        <small>A. Einstein,
                            <cite title="Brainyquote">Brainyquote</cite>
                        </small>
                    </blockquote>
                    <div id="gmap-checkin-example" class="mb-3" style="height: 250px; width: 100%;"></div>
                    <div class="tm-meta">
                        <span>
                            <i class="bx bx-user-circle"></i> By <a href="#">John Doe</a>
                        </span>
                        <span>
                            <i class="fas fa-comments"></i> <a href="#">9 Comments</a>
                        </span>
                    </div>
                </div>
            </li>
        </ol>
        <div class="tm-title">
            <h5 class="m-0 pt-2 pb-2 text-dark font-weight-semibold text-uppercase">September 2023</h5>
        </div>
        <ol class="tm-items">
            <li>
                <div class="tm-info">
                    <div class="tm-icon"><i class="fas fa-heart"></i></div>
                    <time class="tm-datetime" datetime="2023-09-08 16:13">
                        <div class="tm-datetime-date">9 months ago</div>
                        <div class="tm-datetime-time">04:13 PM</div>
                    </time>
                </div>
                <div class="tm-box appear-animation" data-appear-animation="fadeInRight">
                    <p>
                        Checkout! How cool is that!
                    </p>
                    <div class="thumbnail-gallery">
                        <a class="img-thumbnail" href="<?= base_url('assets/foto-progres') ?>/progresA-1.png">
                            <img width="215" src="<?= base_url('assets/foto-progres') ?>/progresA-1.png">
                            <span class="zoom">
                                <i class="bx bx-search"></i>
                            </span>
                        </a>
                        <a class="img-thumbnail" href="<?= base_url('assets/foto-progres') ?>/progresA-2.png">
                            <img width="215" src="<?= base_url('assets/foto-progres') ?>/progresA-2.png">
                            <span class="zoom">
                                <i class="bx bx-search"></i>
                            </span>
                        </a>
                        <a class="img-thumbnail" href="<?= base_url('assets/foto-progres') ?>/progresA-3.png">
                            <img width="215" src="<?= base_url('assets/foto-progres') ?>/progresA-3.png">
                            <span class="zoom">
                                <i class="bx bx-search"></i>
                            </span>
                        </a>
                    </div>
                    <div class="tm-meta">
                        <span>
                            <i class="bx bx-user-circle"></i> By <a href="#">John Doe</a>
                        </span>
                        <span>
                            <i class="fas fa-tag"></i> <a href="#">Duis</a>, <a href="#">News</a>
                        </span>
                        <span>
                            <i class="fas fa-comments"></i> <a href="#">12 Comments</a>
                        </span>
                    </div>
                </div>
            </li>
            <li>
                <div class="tm-info">
                    <div class="tm-icon"><i class="fas fa-video"></i></div>
                    <time class="tm-datetime" datetime="2023-09-08 11:26">
                        <div class="tm-datetime-date">9 months ago</div>
                        <div class="tm-datetime-time">11:26 AM</div>
                    </time>
                </div>
                <div class="tm-box appear-animation" data-appear-animation="fadeInRight">
                    <p>
                        Google Fonts gives you access to over 600 web fonts!
                    </p>
                    <div class="ratio ratio-16x9">
                        <iframe class="embed-responsive-item" src="//player.vimeo.com/video/67957799"></iframe>
                    </div>
                    <div class="tm-meta">
                        <span>
                            <i class="bx bx-user-circle"></i> By <a href="#">John Doe</a>
                        </span>
                        <span>
                            <i class="fas fa-thumbs-up"></i> 122 Likes
                        </span>
                        <span>
                            <i class="fas fa-comments"></i> <a href="#">3 Comments</a>
                        </span>
                    </div>
                </div>
            </li>
        </ol>
    </div>
</div>