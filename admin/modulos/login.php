<div id="background-login"></div>

<div class="login-box">

<div class="login-logo">
    <img src="images/plantilla/logo_panel.png" class="img-fluid circular-logo">
</div>

    <div class="card">

        <div class="card-body login-card-body">

            <p class="login-box-msg">
                Ingresar al sistema
            </p>

            <form method="post" role="login">

                <div class="input-group mb-3">

                    <input type="email" class="form-control" name="usr_email" id="usr_email" placeholder="Correo electrónico" required>

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>

                </div>

                <div class="input-group mb-3">
                    <input type="password" class="form-control" name="usr_pass" id="usr_pass" placeholder="Contraseña" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block">Ingresar</button>
                    </div>
                </div>

                <?php 
                    $login = new UsuariosController();
                    $login->ctrIngresoUsuario();
                ?>
            </form>
        </div>
    </div>
</div>