<script>
    $(document).ready(function() {
        bsCustomFileInput.init();
        $('.timepicker').timepicker({
            timeFormat: 'HH:mm',
            interval: 60,
            minTime: '8',
            maxTime: '10:00pm',
            defaultTime: '8',
            startTime: '08:00',
            dynamic: false,
            dropdown: true,
            scrollbar: true
        });
        $('.select2').select2({
            theme: 'bootstrap4',
        });
        $('.select2bs4').select2({})

        $('#tanggal_berkas').daterangepicker({
            singleDatePicker: true,
            "opens": "center",
            locale: {
                format: 'DD/MM/YYYY'
            },
        })


        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": true,
            "progressBar": true,
            "positionClass": "toast-bottom-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };

        if (window.matchMedia("(max-width: 900px)").matches) {
            var bool = true;
        } else {
            var bool = false;
        }

        $('.select2').select2({
            theme: 'bootstrap4'
        });

        $('.select2bs4').select2({})

        $("form[data-form-validate='true']").each(function() {
            $(this).validate({
                rules: {
                    judul: {
                        required: true
                    },
                    menu: {
                        required: true
                    },
                    tanggal_berkas: {
                        required: true
                    },
                    ketinformasi: {
                        required: true
                    },
                    gambar: {
                        required: true
                    },
                },
                messages: {
                    menu: {
                        required: "Menu Harap Diisi.",
                    },
                    judul: {
                        required: "Judul Harap Diisi.",
                    },
                    tanggal_berkas: {
                        required: "Tanggal Harap Diisi.",
                    },
                    ketinformasi: {
                        required: "Keterangan Harap Diisi.",
                    },
                    gambar: {
                        required: "Gambar Harap Diisi.",
                    },
                    dimulai: {
                        required: "Waktu Dimulai Harap Diisi.",
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-group').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-valid');
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                    $(element).addClass('is-valid');
                }
            });
        });

        $.fn.dataTableExt.oApi.fnPagingInfo = function(oSettings) {
            return {
                "iStart": oSettings._iDisplayStart,
                "iEnd": oSettings.fnDisplayEnd(),
                "iLength": oSettings._iDisplayLength,
                "iTotal": oSettings.fnRecordsTotal(),
                "iFilteredTotal": oSettings.fnRecordsDisplay(),
                "iPage": Math.ceil(oSettings._iDisplayStart / oSettings._iDisplayLength),
                "iTotalPages": Math.ceil(oSettings.fnRecordsDisplay() / oSettings._iDisplayLength)
            };
        };

        $("#mytable").dataTable({
            // "paging": false,
            // "searching": false,
            // "bLengthChange": false,
            responsive: true,
            "scrollX": bool,
            "ajax": {
                "url": "<?php echo base_url() . 'dashboard/get_informasi_table' ?>",
                "type": "POST"
            },
            "columns": [{
                    "width": "1%",
                    "data": "id_informasi",
                    'className': 'dt-body-center'
                },
                {
                    "data": "judul",
                },
                // {
                //     "data": "tanggal",
                //     'className': 'dt-body-center',
                //     "render": function(data, type, row, meta) {
                //         var date_test = new Date(data.replace(/-/g, "/"));
                //         const options = {
                //             // weekday: 'long',
                //             year: 'numeric',
                //             day: 'numeric',
                //             month: 'long',
                //         };
                //         return date_test.toLocaleDateString("id", options);
                //     },
                // },
                {
                    "data": "keterangan",
                },
                {
                    "data": "menu",
                    'className': 'dt-body-center'
                },
                // {
                //     "data": "unit_kerja",
                //     'className': 'dt-body-center'
                // },
                {
                    "width": "1%",
                    "data": "gambar",
                    'className': 'dt-body-center'
                },
                {
                    "width": "1%",
                    "data": "view",
                    'className': 'dt-body-center'
                },
            ],
            "fnDrawCallback": function(oSettings) {
                $('[data-toggle="tooltip"]').tooltip();
            },
            rowCallback: function(row, data, iDisplayIndex) {
                var info = this.fnPagingInfo();
                var page = info.iPage;
                var length = info.iLength;
                var index = page * length + (iDisplayIndex + 1);
                $('td:eq(0)', row).html(index);
            }
        });

        $("#mytable2").dataTable({
            "paging": false,
            // "searching": false,
            // "bLengthChange": false,
            responsive: true,
            "scrollX": bool,
            "ajax": {
                "url": "<?php echo base_url() . 'dashboard/get_menu_table' ?>",
                "type": "POST"
            },
            "columns": [{
                    "data": "menu",
                },
                {
                    "data": "jenis",
                },
                {
                    "width": "1%",
                    "data": "view",
                    'className': 'dt-body-center'
                },
            ],
            "fnDrawCallback": function(oSettings) {
                $('[data-toggle="tooltip"]').tooltip();
            },
        });

        $('#tambahinformasi').submit(function(e) {
            e.preventDefault();
            if ($('#tambahinformasi').valid()) {
                $('#gambar').attr('name', 'gambar');
                if ($('#judulinformasi').html() == 'Tambah Informasi') {
                    var url = "<?php echo base_url(); ?>dashboard/simpan_informasi";
                } else {
                    var url = "<?php echo base_url(); ?>dashboard/update_informasi";
                }

                $.ajax({
                    type: "POST",
                    url: url,
                    data: new FormData(this),
                    processData: false,
                    contentType: false,
                    cache: false,
                    async: false,
                    success: function(data) {
                        if (data) {
                            totalrefresh()
                            $('#mytable').DataTable().ajax.reload();
                            $('#tableinformasi').modal('hide');
                            toastr.success('Tabel Sudah Direfresh.', 'Informasi Sudah Diupdate.');
                        } else {
                            $('#mytableinformasi').DataTable().ajax.reload();
                            toastr.error('File Gagal Diupload.', 'Gambar Melebihi 5MB.');
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.status + ': ' + xhr.statusText;
                        toastr.error(errorMessage, 'Koneksi Bermasalah.');
                    }
                });
            }
            return false;
        });

        $('#tambahmenu').submit(function(e) {
            e.preventDefault();
            if ($('#tambahmenu').valid()) {
                if ($('#judulmenu').html() == 'Tambah Menu') {
                    var url = "<?php echo base_url(); ?>dashboard/simpan_menu";
                } else {
                    var url = "<?php echo base_url(); ?>dashboard/update_menu";
                }
                $.ajax({
                    type: "POST",
                    url: url,
                    data: new FormData(this),
                    processData: false,
                    contentType: false,
                    cache: false,
                    async: false,
                    success: function(data) {
                        $('#mytable2').DataTable().ajax.reload();
                        $('#tablemenu').modal('hide');
                        toastr.success('Tabel Sudah Direfresh.', 'Menu Sudah Diupdate.');
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.status + ': ' + xhr.statusText;
                        toastr.error(errorMessage, 'Koneksi Bermasalah.');
                    }
                });
            }
            return false;
        });

        function menurefresh() {
            $.ajax({
                type: 'POST',
                url: "<?php echo base_url(); ?>dashboard/list_menu",
                dataType: 'json',
                success: function(data) {
                    var $menu = $('#namainformasi');
                    $menu.empty();
                    for (var i = 0; i < data.length; i++) {
                        $menu.append('<option value=' + data[i]['id_menu'] + '>' + data[i]['menu'] + '</option>');
                    }
                    $menu.change();
                },
                error: function(xhr, status, error) {
                    var errorMessage = xhr.status + ': ' + xhr.statusText;
                    toastr.error(errorMessage, 'Koneksi Bermasalah.');
                }
            });
        }

        function totalrefresh() {
            $.ajax({
                type: 'POST',
                url: "<?php echo base_url(); ?>dashboard/total_berkas",
                dataType: 'json',
                success: function(data) {
                    // alert(data['ppid'])
                    $('#ppid').html(data['ppid'])
                    $('#serta').html(data['serta'])
                    $('#berkala').html(data['berkala'])
                    $('#setiap').html(data['setiap'])
                },
                error: function(xhr, status, error) {
                    var errorMessage = xhr.status + ': ' + xhr.statusText;
                    toastr.error(errorMessage, 'Koneksi Bermasalah.');
                }
            });
        }
        totalrefresh()
        $('.modal').on('hidden.bs.modal', function(e) {
            $('#menu').val('');
            $('#judulinformasi').html('Tambah Informasi');
            $('#judul').val('');
            $('#ketinformasi').val('');
            $('#gambar').val('');
            $('#gambar').attr('name', 'gambar');
            $('#gambar').next('label').html('Pilih File');
            $('.is-valid').removeClass('is-valid');
            $('.is-invalid').removeClass('is-invalid');
            $('#tambahinformasi').validate().resetForm();
            $('#tambahmenu').validate().resetForm();
        });

        $('#mytable').on('click', '.edit_record', function(event) {
            // var tabel = $(this).closest('table').attr("id");
            var id = $(this).data('satu');
            var jenis = $(this).data('dua');
            var judul = $(this).data('tiga');
            var tanggal = $(this).data('empat');
            var ket = $(this).data('lima');
            var unit = $(this).data('enam');
            var gambar = $(this).data('tujuh');
            var date = new Date(tanggal);
            var day = date.getDate().toString();
            var month = (date.getMonth() + 1).toString();
            tanggal = (day[1] ? day : '0' + day[0]) + '/' + (month[1] ? month : '0' + month[0]) +
                '/' +
                date.getFullYear();
            $('#idinformasi').val(id);
            $('#namainformasi').val(jenis).change();
            $('#judul').val(judul);
            $('#tanggal').val(tanggal);
            $('#unit_kerja').val(unit).change();
            $('#ketinformasi').val(ket);
            $('#gambar').next('label').html(gambar);
            $('#gambar').attr('name', '');
            $('#judulinformasi').html('Edit Informasi');
            $('#tableinformasi').modal('show');
        });

        $('.table').on('click', '.hapus_record', function() {
            // alert('#'+$(this).closest('table').attr("id"));
            var id = $(this).data('satu');
            var tipehapus = $(this).data('dua');
            $('#ModalHapus').modal('show');
            $('#id').val(id);
            $('#tipehapus').val(tipehapus);
        });

        $('#btn_hapus').on('click', function() {
            var id = $('#id').val();
            var tipehapus = $('#tipehapus').val();
            if (tipehapus == 'menu') {
                url = "<?php echo base_url(); ?>dashboard/hapus_menu";
                alrt = "Menu";
            } else {
                url = "<?php echo base_url(); ?>dashboard/hapus_informasi";
                alrt = "Informasi";
            }
            $.ajax({
                type: "POST",
                url: url,
                dataType: "JSON",
                data: {
                    id: id
                },
                success: function(data) {
                    $('#mytable').DataTable().ajax.reload();
                    $('#mytable2').DataTable().ajax.reload();
                    $('#ModalHapus').modal('hide');
                    toastr.success('Table Sudah Direfresh.', alrt + ' Sudah Dihapus.');
                },
                error: function(xhr, status, error) {
                    var errorMessage = xhr.status + ': ' + xhr.statusText;
                    toastr.error(errorMessage, 'Koneksi Bermasalah.');
                }
            });
            return false;
        });


        menurefresh();

    })
</script>