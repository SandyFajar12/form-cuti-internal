<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Zetka Inc Group</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- favicon
        ============================================ -->
    <link rel="shortcut icon" type="image/x-icon" href="img/cuti.png">
    <!-- Google Fonts
        ============================================ -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,700,900" rel="stylesheet">
    <!-- Bootstrap CSS
        ============================================ -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- font awesome CSS
        ============================================ -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <!-- owl.carousel CSS
        ============================================ -->
    <link rel="stylesheet" href="css/owl.carousel.css">
    <link rel="stylesheet" href="css/owl.theme.css">
    <link rel="stylesheet" href="css/owl.transitions.css">
    <!-- meanmenu CSS
        ============================================ -->
    <link rel="stylesheet" href="css/meanmenu/meanmenu.min.css">
    <!-- animate CSS
        ============================================ -->
    <link rel="stylesheet" href="css/animate.css">
    <!-- summernote CSS
        ============================================ -->
    <link rel="stylesheet" href="css/summernote/summernote.css">
    <!-- Range Slider CSS
        ============================================ -->
    <link rel="stylesheet" href="css/themesaller-forms.css">
    <!-- normalize CSS
        ============================================ -->
    <link rel="stylesheet" href="css/normalize.css">
    <!-- mCustomScrollbar CSS
        ============================================ -->
    <link rel="stylesheet" href="css/scrollbar/jquery.mCustomScrollbar.min.css">
    <!-- Notika icon CSS
        ============================================ -->
    <link rel="stylesheet" href="css/notika-custom-icon.css">
    <!-- bootstrap select CSS
        ============================================ -->
    <link rel="stylesheet" href="css/bootstrap-select/bootstrap-select.css">
    <!-- datapicker CSS
        ============================================ -->
    <link rel="stylesheet" href="css/datapicker/datepicker3.css">
    <!-- Color Picker CSS
        ============================================ -->
    <link rel="stylesheet" href="css/color-picker/farbtastic.css">
    <!-- main CSS
        ============================================ -->
    <link rel="stylesheet" href="css/chosen/chosen.css">
    <!-- notification CSS
        ============================================ -->
    <link rel="stylesheet" href="css/notification/notification.css">
    <!-- dropzone CSS
        ============================================ -->
    <link rel="stylesheet" href="css/dropzone/dropzone.css">
    <!-- wave CSS
        ============================================ -->
    <link rel="stylesheet" href="css/wave/waves.min.css">
    <!-- main CSS
        ============================================ -->
    <link rel="stylesheet" href="css/main.css">
    <!-- style CSS
        ============================================ -->
    <link rel="stylesheet" href="style.css">
    <!-- responsive CSS
        ============================================ -->
    <link rel="stylesheet" href="css/responsive.css">
    <!-- modernizr JS
        ============================================ -->
    <script src="js/vendor/modernizr-2.8.3.min.js"></script>
</head>

<body>
    <!--[if lt IE 8]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
        <![endif]-->
    <!-- Start Header Top Area -->
  <?php

    //Include file koneksi, untuk koneksikan ke database
    include "koneksi.php";

    //Fungsi untuk mencegah inputan karakter yang tidak sesuai
    function input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    //Cek apakah ada nilai yang dikirim menggunakan methos GET dengan nama id_anggota
    if (isset($_GET['id_cuti'])) {
        $id_cuti=input($_GET["id_cuti"]);

        $sql="select * from form_cuti_padang where id_cuti=$id_cuti";
        $hasil=mysqli_query($kon,$sql);
        $data = mysqli_fetch_assoc($hasil);


    }

    //Cek apakah ada kiriman form dari method post
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $id_cuti=htmlspecialchars($_POST["id_cuti"]);
        $nama=input($_POST["nama"]);
        $email=input($_POST["email"]);
        $jabatan=input($_POST["jabatan"]);
        $department=input($_POST["department"]);
        $cuti=input($_POST["cuti"]);
        $alasan=input($_POST["alasan"]);
        $tgl_cuti=input($_POST["tgl_cuti"]);
        $tgl_msk=input($_POST["tgl_msk"]);
        $alamat=input($_POST["alamat"]);
        $notelp=input($_POST["notelp"]);
        $acc_head=input($_POST["acc_head"]);
        $acc_hrd=input($_POST["acc_hrd"]);
        $catatan=input($_POST["catatan"]);

        //Query update data pada tabel anggota
      $sql="update form_cuti_padang set
      nama='$nama',
      email='$email',
      jabatan='$jabatan',
      department='$department',
      cuti='$cuti',
      alasan='$alasan',
      tgl_cuti='$tgl_cuti',
      tgl_msk='$tgl_msk',
      alamat='$alamat',
      notelp='$notelp',
      acc_head='$acc_head',
      acc_hrd='$acc_hrd',
      catatan='$catatan'
      where id_cuti=$id_cuti";

        //Mengeksekusi atau menjalankan query diatas
        $hasil=mysqli_query($kon,$sql);

        //Kondisi apakah berhasil atau tidak dalam mengeksekusi query diatas
        if ($hasil) {
            header("Location:list-cuti-padang.php");
        }
        else {
            echo "<div class='alert alert-danger'> Data Gagal disimpan.</div>";

        }

    }

    ?>
    <div class="header-top-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                    <div class="logo-area">
                        <a href="list-cuti-padang.php"><img src="img/logoy.png" alt="" /></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Header Top Area -->
    <!-- Mobile Menu start -->
    <!-- Mobile Menu end -->
    <!-- Main Menu area start-->
    <!-- Main Menu area End-->
    <!-- Breadcomb area Start-->
    <br>
    <div class="breadcomb-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="breadcomb-list">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="breadcomb-wp">
                                    <div class="breadcomb-icon">
                                        <i class="notika-icon notika-form"></i>
                                    </div>
                                    <div class="breadcomb-ctn">
                                        <h2>Zetka Inc Group</h2>
                                        <p>Form Cuti Karyawan</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-3">
                                <div class="breadcomb-report">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcomb area End-->
    <!-- Form Element area Start-->
    <!-- Form Element area End-->
    <!-- Datepicker area Start-->
    <!-- Datepicker area End-->
    <!-- Color Picker area Start-->
    <!-- Color Picker area End-->
    <!-- Summernote area Start-->
    <!-- Summernote area End-->
    <!-- Dropzone area Start-->
    <!-- Dropzone area End-->
    <div class="dropzone-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="dropdone-nk mg-t-30">
                        <div class="cmp-tb-hd">
                            <h2>Form Cuti</h2>
                        </div>
                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
                        <div class="form-example-int">
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <div class="nk-int-st">
                                    <input type="hidden" name="id_cuti" value="<?php echo $data['id_cuti']; ?>" />
                                    <input type="text" class="form-control input-sm" placeholder="Nama" name="nama" 
                                    value="<?php echo $data['nama']; ?>" required />
                                </div>
                            </div>
                        </div>
                        <div class="form-example-int mg-t-15">
                            <div class="form-group">
                                <label>Alamat Email</label>
                                <div class="nk-int-st">
                                    <input type="text" class="form-control input-sm" placeholder="Email" name="email" 
                                    value="<?php echo $data['email']; ?>" required />
                                </div>
                            </div>
                        </div>
                        <div class="form-example-int mg-t-15">
                            <div class="form-group">
                                <label>Jabatan</label>
                                <div class="nk-int-st">
                                    <input type="text" class="form-control input-sm" placeholder="Jabatan" name="jabatan" 
                                    value="<?php echo $data['jabatan']; ?>" required />
                                </div>
                            </div>
                        </div>
                        <div class="form-example-int mg-t-15">
                            <div class="form-group">
                                <label>Department</label>
                                <div class="nk-int-st">
                                    <input type="text" class="form-control input-sm" placeholder="Department" name="department" 
                                    value="<?php echo $data['department']; ?>" required />
                                </div>
                            </div>
                        </div>
                        <div class="form-example-int mg-t-15">
                                <div class="nk-int-st">
                                    <label>Jenis Cuti / Izin</label>
                                </div>
                                <div class="bootstrap-select fm-cmp-mg">
                                    <select class="selectpicker" name="cuti">
                                            <option value="<?php echo $data['cuti']; ?>"><?php echo $data['cuti']; ?></option>
                                    </select>
                                </div>
                        </div><br>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="floating-numner form-rlt-mg">
                                    <p>Alasan</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-group">
                                    <div class="nk-int-st">
                                        <textarea class="form-control" rows="5" placeholder="Masukan alasan cuti anda.." name="alasan"><?php echo $data['alasan']; ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-example-int mg-t-15">
                            <div class="form-group nk-datapk-ctm form-elet-mg" id="data_1">
                                <label>Tanggal Cuti / Izin</label>
                                <div class="input-group date nk-int-st">
                                    <span class="input-group-addon"></span>
                                    <input type="text" class="form-control input-sm" placeholder="dd/mm/yyyy" name="tgl_cuti" 
                                    value="<?php echo $data['tgl_cuti']; ?>" required />
                                </div>
                            </div>
                        </div>
                        <div class="form-example-int mg-t-15">
                                <div class="form-group nk-datapk-ctm form-elet-mg" id="data_1">
                                    <label>Tanggal Masuk Kembali</label>
                                    <div class="input-group date nk-int-st">
                                        <span class="input-group-addon"></span>
                                        <input type="text" class="form-control input-sm" placeholder="dd/mm/yyyy" name="tgl_msk" 
                                        value="<?php echo $data['tgl_msk']; ?>" required />
                                    </div>
                                </div>
                        </div>
                        <div class="cmp-tb-hd">
                            <br><h5>Selama masa Cuti / Izin karyawan dapat dihubungi di :</h5>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="floating-numner form-rlt-mg">
                                    <p>Alamat</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-group">
                                    <div class="nk-int-st">
                                        <textarea class="form-control" rows="5" placeholder="Masukan alamat cuti anda.." name="alamat" 
                                        required /><?php echo $data['alamat']; ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                         <div class="form-example-int mg-t-15">
                            <div class="form-group">
                                <label>No Telp / HP</label>
                                <div class="nk-int-st">
                                    <input type="text" class="form-control input-sm" placeholder="No Telp" name="notelp" 
                                    value="<?php echo $data['notelp']; ?>" required />
                                </div>
                            </div>
                        </div>
                        <div class="form-example-int mg-t-15">
                                <div class="nk-int-st">
                                    <label>Acc Atasan</label>
                                </div>
                                <div class="bootstrap-select fm-cmp-mg">
                                    <select class="selectpicker" name="acc_head">
                                            <option value="<?php echo $data['acc_head']; ?>"><?php echo $data['acc_head']; ?></option>
                                            <option value="Setuju" >Setuju</option>
                                            <option value="Tidak Setuju" >Tidak Setuju</option>
                                    </select>
                                </div>
                        </div><br>
                        <div class="form-example-int mg-t-15">
                                <div class="nk-int-st">
                                    <label>Acc Hrd</label>
                                </div>
                                <div class="bootstrap-select fm-cmp-mg">
                                    <select class="selectpicker" name="acc_hrd">
                                            <option value="<?php echo $data['acc_hrd']; ?>"><?php echo $data['acc_hrd']; ?></option>
                                            <option value="Setuju" >Setuju</option>
                                            <option value="Tidak Setuju" >Tidak Setuju</option>
                                    </select>
                                </div>
                        </div><br>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="floating-numner form-rlt-mg">
                                    <p>Catatan</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-group">
                                    <div class="nk-int-st">
                                        <textarea class="form-control" rows="5" placeholder="Masukan alamat cuti anda.." name="catatan" 
                                        required /><?php echo $data['catatan']; ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-example-int mg-t-15">
                            <button class="btn btn-success notika-btn-success" type="submit" name="submit">Submit</button>
                            <a href="list-cuti-padang.php" class="btn btn-default notika-btn-default">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
                        <?php
                          include "koneksi.php";
                          $sql="select * from form_cuti order by id_cuti desc";

                          $hasil=mysqli_query($kon,$sql);
                          $no=0;
                          while ($data = mysqli_fetch_array($hasil)) {
                          $no++;
                        ?>

                        <?php
                        }
                        ?>
    <!-- Start Footer area-->
    <div class="footer-copyright-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="footer-copy-right">
                        <p>Copyright © 2022 
. All rights reserved. Template by IT ZETKA.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Footer area-->
    <!-- jquery
        ============================================ -->
    <script src="js/vendor/jquery-1.12.4.min.js"></script>
    <!-- bootstrap JS
        ============================================ -->
    <script src="js/bootstrap.min.js"></script>
    <!-- wow JS
        ============================================ -->
    <script src="js/wow.min.js"></script>
    <!-- price-slider JS
        ============================================ -->
    <script src="js/jquery-price-slider.js"></script>
    <!-- owl.carousel JS
        ============================================ -->
    <script src="js/owl.carousel.min.js"></script>
    <!-- scrollUp JS
        ============================================ -->
    <script src="js/jquery.scrollUp.min.js"></script>
    <!-- meanmenu JS
        ============================================ -->
    <script src="js/meanmenu/jquery.meanmenu.js"></script>
    <!-- counterup JS
        ============================================ -->
    <script src="js/counterup/jquery.counterup.min.js"></script>
    <script src="js/counterup/waypoints.min.js"></script>
    <script src="js/counterup/counterup-active.js"></script>
    <!-- mCustomScrollbar JS
        ============================================ -->
    <script src="js/scrollbar/jquery.mCustomScrollbar.concat.min.js"></script>
    <!-- sparkline JS
        ============================================ -->
    <script src="js/sparkline/jquery.sparkline.min.js"></script>
    <script src="js/sparkline/sparkline-active.js"></script>
    <!-- flot JS
        ============================================ -->
    <script src="js/flot/jquery.flot.js"></script>
    <script src="js/flot/jquery.flot.resize.js"></script>
    <script src="js/flot/flot-active.js"></script>
    <!-- knob JS
        ============================================ -->
    <script src="js/knob/jquery.knob.js"></script>
    <script src="js/knob/jquery.appear.js"></script>
    <script src="js/knob/knob-active.js"></script>
    <!-- Input Mask JS
        ============================================ -->
    <script src="js/jasny-bootstrap.min.js"></script>
    <!-- icheck JS
        ============================================ -->
    <script src="js/icheck/icheck.min.js"></script>
    <script src="js/icheck/icheck-active.js"></script>
    <!-- rangle-slider JS
        ============================================ -->
    <script src="js/rangle-slider/jquery-ui-1.10.4.custom.min.js"></script>
    <script src="js/rangle-slider/jquery-ui-touch-punch.min.js"></script>
    <script src="js/rangle-slider/rangle-active.js"></script>
    <!-- datapicker JS
        ============================================ -->
    <script src="js/datapicker/bootstrap-datepicker.js"></script>
    <script src="js/datapicker/datepicker-active.js"></script>
    <!-- bootstrap select JS
        ============================================ -->
    <script src="js/bootstrap-select/bootstrap-select.js"></script>
    <!--  color-picker JS
        ============================================ -->
    <script src="js/color-picker/farbtastic.min.js"></script>
    <script src="js/color-picker/color-picker.js"></script>
    <!--  notification JS
        ============================================ -->
    <script src="js/notification/bootstrap-growl.min.js"></script>
    <script src="js/notification/notification-active.js"></script>
    <!--  summernote JS
        ============================================ -->
    <script src="js/summernote/summernote-updated.min.js"></script>
    <script src="js/summernote/summernote-active.js"></script>
    <!-- dropzone JS
        ============================================ -->
    <script src="js/dropzone/dropzone.js"></script>
    <!--  wave JS
        ============================================ -->
    <script src="js/wave/waves.min.js"></script>
    <script src="js/wave/wave-active.js"></script>
    <!--  chosen JS
        ============================================ -->
    <script src="js/chosen/chosen.jquery.js"></script>
    <!--  Chat JS
        ============================================ -->
    <script src="js/chat/jquery.chat.js"></script>
    <!--  todo JS
        ============================================ -->
    <script src="js/todo/jquery.todo.js"></script>
    <!-- plugins JS
        ============================================ -->
    <script src="js/plugins.js"></script>
    <!-- main JS
        ============================================ -->
    <script src="js/main.js"></script>
    <!-- tawk chat JS
        ============================================ -->
</body>

</html>