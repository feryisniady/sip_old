<body class="hold-transition login-page">
  <div class="login-box">
      <img style=" display: block;margin-left: auto;margin-right: auto;width: 50%;" src='<?php echo base_url(); ?>assets/logo-kominfo-big.png'>
    <div class="login-logo">
      <b>E-PPID</b>
    </div>
    <!-- /.login-logo -->
    <div class="card">
      <div class="card-body login-card-body">
        <p class="login-box-msg">Sign in to start your session</p>

        <form method="post" id="login">
          <div class="alert alert-danger alert-dismissible invisible" id="salah" style="display: none;">
            <small><i class="icon fas fa-ban"></i>Username atau Password Anda Salah.</small>
          </div>
          <div class="alert alert-success alert-dismissible invisible" id="benar" style="display: none;">
            <small><i class="icon fas fa-check "></i> Login Berhasil.</small>
          </div>
          <div class="input-group mb-3">
            <input type="text" class="form-control" placeholder="Username" name="username" id="username">
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-envelope"></span>
              </div>
            </div>
          </div>
          <div class="input-group mb-3">
            <input type="password" class="form-control" placeholder="Password" name="password" id="password">
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
          </div>
          <br>
          <button class="btn btn-primary btn-block" id="btn_login">Sign In</button>

        </form>
      </div>
      <!-- /.login-card-body -->
    </div>
  </div>
  <!-- /.login-box -->