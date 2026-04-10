<script>
  $(document).ready(function() {
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    });
    $('#salah').hide();
    $('#benar').hide();
    $('#login').validate({
      rules: {
        username: {
          required: true
        },
        password: {
          required: true
        },
      },
      messages: {
        username: {
          required: "Username Harap Diisi.",
        },
        password: {
          required: "Password Harap Diisi."
        }
      },
      errorElement: 'span',
      errorPlacement: function(error, element) {
        error.addClass('invalid-feedback');
        element.closest('.input-group').append(error);
      },
      highlight: function(element, errorClass, validClass) {
        $(element).addClass('is-invalid');
      },
      unhighlight: function(element, errorClass, validClass) {
        $(element).removeClass('is-invalid');
      }
    });

    $('#btn_login').on('click', function() {
      $('#salah').hide('fast');
      if ($('#login').valid()) {
        var username = $('#username').val();
        var password = $('#password').val();
        $.ajax({
          type: "POST",
          url: "<?php echo base_url(); ?>admin/login",
          dataType: "JSON",
          data: {
            username: username,
            password: password
          },
          success: function(data) {
            // alert(data);
            if (data) {
              $("div").removeClass("invisible");
              $('#benar').show('fast').delay(300);
              window.location.replace("<?= base_url(); ?>dashboard");
            } else {
              $("div").removeClass("invisible");
              $('#salah').show('fast');
            }
            // tampil_data_barang();
          }
        });
      }
      return false;
    });

  });
</script>