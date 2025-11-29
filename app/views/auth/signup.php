<?php $viewPath = __FILE__; ?>

<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <div class="tarjeta-fondo p-4 p-md-5">
          <h1 class="h4 text-center mb-4">Crea tu cuenta</h1>
          
          <?php if (!empty($success)): ?>
            <div class="alert alert-success">
              <?= e($success) ?>
              <a href="<?= base_url('auth/login') ?>" class="alert-link">Ir al login</a>
            </div>
          <?php endif; ?>
          
          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
              <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                  <li><?= e($error) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>
          
          <form method="POST" action="<?= base_url('auth/signup') ?>">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control" placeholder="Nombre" 
                       value="<?= isset($nombre) ? e($nombre) : '' ?>" required />
              </div>
              <div class="col-md-6">
                <label class="form-label">Apellido</label>
                <input type="text" name="apellido" class="form-control" placeholder="Apellido" 
                       value="<?= isset($apellido) ? e($apellido) : '' ?>" required />
              </div>
              <div class="col-12">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="tucorreo@ejemplo.com" 
                       value="<?= isset($email) ? e($email) : '' ?>" required />
              </div>
              <div class="col-12">
                <label class="form-label">Teléfono (opcional)</label>
                <input type="tel" name="telefono" class="form-control" placeholder="+52 999 123 4567" 
                       value="<?= isset($telefono) ? e($telefono) : '' ?>" />
              </div>
              <div class="col-12">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" placeholder="Mínimo 6 caracteres" required />
              </div>
              <div class="col-12">
                <label class="form-label">Confirmar contraseña</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Repítela" required />
              </div>
            </div>
            <button type="submit" class="btn btn-degradado w-100 mt-4">Crear cuenta</button>
          </form>
          <p class="text-center mt-4 mb-0">
            ¿Ya tienes cuenta? <a href="<?= base_url('auth/login') ?>">Inicia sesión</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>
