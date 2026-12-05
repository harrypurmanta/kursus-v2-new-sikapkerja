<?php
$request = \Config\Services::request();
$materi_id = (int) $request->uri->getSegment(3);
$isNewLayout = in_array($materi_id, [9, 10]);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Bintang Timur Prestasi</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="<?= base_url() ?>/bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/bower_components/Ionicons/css/ionicons.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/dist/css/custom.css">
    <link rel="stylesheet" href="<?= base_url() ?>/dist/css/skins/_all-skins.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    <style>
    .d-none {
        display: none !important;
    }

    #loader-wrapper {
        display: flex;
        position: fixed;
        z-index: 1060;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        padding: 0.625em;
        overflow-x: hidden;
        transition: background-color 0.1s;
        background-color: rgb(253 253 253 / 58%);
        -webkit-overflow-scrolling: touch;
    }

    .loader {
        border: 10px solid #f3f3f3;
        border-radius: 50%;
        border-top: 10px solid #3af3f5;
        border-bottom: 10px solid #3abcec;
        width: 50px;
        height: 50px;
        -webkit-animation: spin 2s linear infinite;
        animation: spin 2s linear infinite;
        margin: 1.75rem auto;
    }



    @keyframes fadeIn {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    @-moz-keyframes fadeIn {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    @-webkit-keyframes fadeIn {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    @-o-keyframes fadeIn {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    @-ms-keyframes fadeIn {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    @-webkit-keyframes spin {
        0% {
            -webkit-transform: rotate(0deg);
        }

        100% {
            -webkit-transform: rotate(360deg);
        }
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    <?php if ($isNewLayout): ?>
    body.sk-modern-page,
    body.sk-modern-page .content-wrapper {
        background-color: #f3f5f9 !important;
    }

    .sk-exam-shell {
        max-width: 1080px;
        margin: 18px auto 0 auto;
        background: #ffffff;
        border: 1px solid #e5e9f2;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        min-height: 580px;
        overflow: hidden;
    }

    .sk-exam-header {
        text-align: center;
        padding: 20px 24px 14px 24px;
        border-bottom: 1px solid #f0f2f7;
    }

    .sk-exam-header #lb_kolom {
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .sk-exam-body {
        flex: 1;
        padding: 24px 32px 32px 32px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sk-modern-wrapper {
        width: 100%;
        text-align: center;
    }

    .sk-ref-box {
        background-color: #f8f9fc;
        border: 1px solid #edf0f7;
        border-radius: 10px;
        padding: 22px 24px 24px 24px;
        max-width: 780px;
        margin: 0 auto 30px auto;
    }

    .sk-subtitle {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 14px;
        font-weight: 400;
    }

    .sk-ref-items {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        gap: 32px;
        flex-wrap: wrap;
    }

    .sk-ref-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        min-width: 44px;
    }

    .sk-ref-char {
        font-size: 38px;
        font-weight: 700;
        color: #111827;
        line-height: 1.15;
    }

    .sk-ref-label {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        margin-top: 6px;
    }

    .sk-question-section {
        margin: 0 auto 30px auto;
    }

    .sk-question-chars {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 18px;
        padding: 4px 12px;
    }

    .sk-question-char {
        font-size: 40px;
        font-weight: 700;
        color: #111827;
        line-height: 1.15;
    }

    .sk-options-section {
        margin: 0 auto;
    }

    .sk-options-grid {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }

    .sk-option-card {
        width: 112px;
        height: 102px;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.15s ease;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        outline: none;
    }

    .sk-option-card:hover,
    .sk-option-card:focus {
        border-color: #2563eb;
        background-color: #f0f7ff;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.12);
    }

    .sk-option-card:active {
        transform: translateY(0);
    }

    .sk-option-char {
        font-size: 34px;
        font-weight: 700;
        color: #111827;
        line-height: 1.15;
    }

    .sk-option-label {
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        margin-top: 6px;
    }

    .sk-exam-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 24px;
        border-top: 1px solid #f0f2f7;
        background-color: #fafbfd;
    }

    .sk-badge-pill {
        display: inline-block;
        background-color: #1d72f3;
        color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        padding: 6px 18px;
        border-radius: 999px;
    }

    .sk-timer-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background-color: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        border-radius: 8px;
        padding: 6px 16px;
        font-weight: 700;
        font-size: 16px;
    }

    .sk-timer-pill #countdown {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #dc2626;
    }
    <?php endif; ?>
    </style>
</head>

<body class="hold-transition skin-blue layout-top-nav <?= $isNewLayout ? 'sk-modern-page' : '' ?>">
    <div class="wrapper">
        <header class="main-header">
            <?= $this->include('front/navbar') ?>
        </header>
        <div class="content-wrapper">
            <div class="container">
                <section class="content">
                    <?php if ($isNewLayout): ?>
                    <input type="hidden" id="inp_group_id">
                    <div class="sk-exam-shell">
                        <div class="sk-exam-header">
                            <label for="kolom" id="lb_kolom">Kolom 1</label>
                        </div>
                        <div class="sk-exam-body">
                            <div id="dv_soal" style="width:100%;"></div>
                        </div>
                        <div id="dv_button" style="display:none;"></div>
                        <div class="sk-exam-footer">
                            <div>
                                <span class="sk-badge-pill">Sikap Kerja</span>
                            </div>
                            <div class="sk-timer-pill">
                                <i class="fa fa-clock-o"></i>
                                <label id="countdown">01:05</label>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bg-gray col-md-8" style="border-radius:5px;">
                                <div class="col-md-12" style="margin-top:10px;">
                                    <label for="">Tahapan Ujian</label>
                                </div>
                                <input type="hidden" id="inp_group_id">
                                <?php foreach ($group as $key) {
                                    echo "<div class='col-lg-3' style='width: 20%;border-radius:10px;'>
                                                <div class='small-box ".($request->uri->getSegment(4) == $key->group_soal_id? 'bg-green':'')."' style='border-radius:10px;border:1px solid green;'>
                                                    <div class='inner text-center'>
                                                    " . $key->group_nm . "
                                                    </div>
                                                </div>
                                            </div>";
                                } ?>
                            </div>
                            <div class="bg-gray col-md-3 text-center"
                                style="border-radius:5px;margin-left:10px;height:85px;">
                                <span style="margin-top:15px;">Waktu</span><br>
                                <label style="font-size:30px;" id="countdown">00:00</label>
                            </div>
                        </div>
                    </div>
                    <div class="row" style="margin-top:10px;">
                        <div class="col-md-12">
                            <div class="bg-gray col-md-8" style="border-radius:5px;">
                                <div style="margin-top:10px;text-align:center;">
                                    <label style="font-size:20px;" for="kolom" id="lb_kolom">Kolom</label>
                                </div>
                                <div id="dv_soal" class="col-md-12" style="min-height:500px;border-radius:5px;">
                                    
                                </div>
                                <div class="row" style="margin-top:10px;margin-bottom:10px;">
                                    <div class="col-md-12" id="dv_button">

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <?php endif; ?>
                </section>
            </div>
        </div>
        <div class="d-none" id='loader-wrapper'>
            <div class="loader"></div>
        </div>
    </div>
    <script src="<?= base_url() ?>/bower_components/jquery/dist/jquery.min.js"></script>
    <script src="<?= base_url() ?>/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="<?= base_url() ?>/bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
    <script src="<?= base_url() ?>/bower_components/fastclick/lib/fastclick.js"></script>
    <script src="<?= base_url() ?>/dist/js/adminlte.min.js"></script>
    <script>
    var timers;
    var isSubmitting = false;
    var isNewLayout = <?= $isNewLayout ? 'true' : 'false' ?>;
    $(document).ready(function() {
        setTimeout(() => {
            startujian("start","","","",<?= $request->uri->getSegment(4) ?>,0,1,<?= $request->uri->getSegment(3) ?>);
        }, 1000);
    });


    function startujian(proc,pilihan_nm,jawaban_id,soal_id,group_id,no_soal,kolom_id,materi) {
        if (proc === "next") {
            if (isSubmitting) return;
            isSubmitting = true;
            $("#dv_soal button").prop("disabled", true);
        }
        $.ajax({
            url: "<?= base_url('tryout/sikapkerjaujian') ?>",
            type: "post",
            dataType: "json",
            data: {
                "proc": proc,
                "jawaban_id": jawaban_id,
                "soal_id": soal_id,
                "group_id": <?= $request->uri->getSegment(4) ?>,
                "no_soal": no_soal,
                "pilihan_nm": pilihan_nm,
                "kolom_id": kolom_id,
                "materi": <?= $request->uri->getSegment(3) ?>
            },
            beforeSend: function() {
                // $("#loader-wrapper").removeClass("d-none")
            },
            success: function(data) {
                if (data.no_soal == 1) {
                    window.clearInterval(timers);
                    $("#dv_soal").html(data.ret);
                    $("#lb_kolom").text("Kolom "+data.kolom);
                    if (isNewLayout) {
                        $("#countdown").text(convertSeconds(65));
                        countdown(65,kolom_id);
                    } else {
                        countdown(61,kolom_id);
                    }
                } else if (data.ret == "persiapan") {
                    window.clearInterval(timers);
                    $("#lb_kolom").text("Persiapan . . .");
                    $("#dv_soal").html("");
                    countdown(6,kolom_id,data.ret);
                } else if (data.ret == "selesai") {
                    window.location.href = "<?= base_url() ?>/tryout/hasiltryout/" + materi;
                } else if (data == "soal_tidak_ada") {
                    alert("Soal tidak ada");
                } else {
                    $("#dv_soal").html(data.ret);
                    $("#lb_kolom").text("Kolom "+data.kolom);
                }
                
                // $("#loader-wrapper").addClass("d-none");
            },
            error: function() {
                alert("Error system");
            },
            complete: function() {
                isSubmitting = false;
            }
        });
    }

    function convertSeconds(s) {
        var min = Math.floor(s / 60);
        var sec = s % 60;
        if (sec < 10) {
            sec = "0"+sec;
        }

        if (min < 10) {
            min = "0"+min;
        }
        return min + ":" + sec;
    }


    function countdown(detik,kolom_id,proc) {
        var seconds = detik;
        var group_id = <?= $request->uri->getSegment(4) ?>;
        var materi = <?= $request->uri->getSegment(3) ?>;
        timers = window.setInterval(function() {
            myFunction();
        }, 1000); // every second

        function myFunction() {
            seconds--;
            $("#countdown").text(convertSeconds(seconds));
            if (seconds === 0) {
                window.clearInterval(timers);
                if (proc == "persiapan") {
                    kolom_id = kolom_id + 1;
                    startujian("nextkolom","","","",group_id,0,kolom_id,materi);
                } else {
                    startujian("persiapan","","","",group_id,0,kolom_id,materi);
                }
            } else {
                //Do nothing
            }

        }
    }
    </script>
</body>

</html>