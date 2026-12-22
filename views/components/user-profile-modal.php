<div class="modal fade user-profile-modal" id="userProfileModal" tabindex="-1" role="dialog" aria-labelledby="userProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header user-profile-modal__header">
                <div>
                    <span class="user-profile-modal__eyebrow"><i class="fas fa-user-cog mr-1"></i> CUENTA PERSONAL</span>
                    <h5 class="modal-title" id="userProfileModalLabel">Mi perfil</h5>
                </div>
                <button class="close text-white" type="button" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body p-0">
                <div class="user-profile-modal__summary">
                    <img class="user-profile-modal__avatar js-user-profile-image" src="<?=htmlspecialchars($profile_photo_url,ENT_QUOTES,'UTF-8')?>" alt="Foto de perfil" onerror="this.onerror=null;this.src='img/undraw_profile.svg';">
                    <div>
                        <strong class="js-current-user-name"><?=htmlspecialchars($user_name,ENT_QUOTES,'UTF-8')?></strong>
                        <span><?=htmlspecialchars($user_email,ENT_QUOTES,'UTF-8')?></span>
                        <small><?=htmlspecialchars($user_is_super_admin?'Superadministrador':ucfirst($user_role),ENT_QUOTES,'UTF-8')?></small>
                    </div>
                </div>

                <div class="px-4 pt-3"><div class="alert d-none user-profile-modal__feedback" role="alert"></div></div>

                <ul class="nav nav-tabs user-profile-modal__tabs px-4" role="tablist">
                    <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#userProfileDetails" role="tab"><i class="fas fa-id-card mr-2"></i>Perfil</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#userProfileSecurity" role="tab"><i class="fas fa-lock mr-2"></i>Seguridad</a></li>
                </ul>

                <div class="tab-content p-4">
                    <div class="tab-pane fade show active" id="userProfileDetails" role="tabpanel">
                        <form class="js-user-profile-form" action="<?=htmlspecialchars($profile_update_url,ENT_QUOTES,'UTF-8')?>" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($profile_csrf,ENT_QUOTES,'UTF-8')?>">
                            <input type="hidden" name="accion" value="perfil">
                            <div class="row">
                                <div class="col-md-5">
                                    <label class="font-weight-bold text-gray-800">Foto de perfil</label>
                                    <label class="user-profile-modal__upload" for="userProfilePhoto">
                                        <i class="fas fa-camera"></i><span>Seleccionar imagen</span>
                                    </label>
                                    <input class="sr-only js-user-profile-photo-input" id="userProfilePhoto" type="file" name="foto" accept="image/jpeg,image/png,image/webp">
                                    <small class="form-text text-muted mt-2">JPG, PNG o WebP. Máximo 2 MB.</small>
                                    <button class="btn btn-link btn-sm px-0 mt-2 js-user-profile-remove-photo" type="button"><i class="fas fa-trash-alt mr-1"></i>Quitar foto actual</button>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="userProfileName">Nombre visible</label>
                                        <input class="form-control" id="userProfileName" readonly value="<?=htmlspecialchars($user_name,ENT_QUOTES,'UTF-8')?>">
                                        <small class="form-text text-muted mt-2">Los datos de identidad solo puede modificarlos un administrador.</small>
                                    </div>
                                    <div class="form-group mb-0">
                                        <label for="userProfileEmail">Correo electrónico</label>
                                        <input class="form-control" id="userProfileEmail" type="email" readonly value="<?=htmlspecialchars($user_email,ENT_QUOTES,'UTF-8')?>">
                                        <small class="form-text text-muted mt-2">El correo de acceso solo puede modificarlo un administrador.</small>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right mt-4"><button class="btn btn-primary px-4" type="submit"><i class="fas fa-save mr-2"></i>Guardar foto</button></div>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="userProfileSecurity" role="tabpanel">
                        <form class="js-user-password-form" action="<?=htmlspecialchars($profile_update_url,ENT_QUOTES,'UTF-8')?>" method="post">
                            <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($profile_csrf,ENT_QUOTES,'UTF-8')?>">
                            <input type="hidden" name="accion" value="password">
                            <div class="form-group"><label for="userCurrentPassword">Contraseña actual</label><input class="form-control" id="userCurrentPassword" type="password" name="password_actual" autocomplete="current-password" required></div>
                            <div class="row">
                                <div class="col-md-6"><div class="form-group"><label for="userNewPassword">Nueva contraseña</label><input class="form-control" id="userNewPassword" type="password" name="password_nueva" autocomplete="new-password" minlength="10" required></div></div>
                                <div class="col-md-6"><div class="form-group"><label for="userConfirmPassword">Confirmar contraseña</label><input class="form-control" id="userConfirmPassword" type="password" name="password_confirmacion" autocomplete="new-password" minlength="10" required></div></div>
                            </div>
                            <small class="form-text text-muted">Usá al menos 10 caracteres, una mayúscula, una minúscula y un número.</small>
                            <div class="text-right mt-4"><button class="btn btn-primary px-4" type="submit"><i class="fas fa-key mr-2"></i>Cambiar contraseña</button></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
