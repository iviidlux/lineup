<?php $viewPath = __FILE__; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Galería de Imágenes</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('barberia/panel') ?>">Panel</a></li>
                    <li class="breadcrumb-item active">Imágenes</li>
                </ol>
            </nav>
        </div>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?= $_SESSION['mensaje_tipo'] ?? 'info' ?> alert-dismissible fade show" role="alert">
            <?= $_SESSION['mensaje'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['mensaje'], $_SESSION['mensaje_tipo']); ?>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Formulario de subida -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-cloud-upload me-2"></i>Subir Nueva Imagen
                    </h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('barberia/subir_imagen') ?>" method="POST" enctype="multipart/form-data" id="form-subir-imagen">
                        <div class="mb-3">
                            <label class="form-label">Seleccionar imagen de tu barbería</label>
                            <input type="file" 
                                   name="imagen" 
                                   class="form-control" 
                                   accept="image/jpeg,image/png,image/webp,image/avif"
                                   required
                                   id="input-imagen">
                            <div class="form-text">
                                Formatos permitidos: JPG, PNG, WEBP, AVIF. Tamaño máximo: 5MB
                            </div>
                        </div>

                        <!-- Vista previa -->
                        <div id="preview-container" class="mb-3" style="display: none;">
                            <label class="form-label">Vista previa:</label>
                            <img id="preview-imagen" src="" alt="Vista previa" class="img-fluid rounded" style="max-height: 300px;">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-upload me-2"></i>Subir Imagen
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header bg-info bg-opacity-10">
                    <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Información</h6>
                </div>
                <div class="card-body">
                    <ul class="mb-0 small">
                        <li>La imagen principal se mostrará en la página de inicio</li>
                        <li>Se recomienda usar imágenes horizontales (16:9)</li>
                        <li>El nombre del archivo incluirá el nombre de tu barbería</li>
                        <li>Puedes cambiar la imagen cuando quieras</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Imagen actual -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-image me-2"></i>Imagen Principal
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($barberia['imagen'])): ?>
                        <div class="text-center">
                            <img src="<?= asset_url($barberia['imagen']) ?>" 
                                 alt="<?= e($barberia['nombre']) ?>" 
                                 class="img-fluid rounded mb-3"
                                 style="max-height: 400px; object-fit: cover; width: 100%;">
                            
                            <div class="d-grid gap-2">
                                <a href="<?= base_url('barberia/eliminar_imagen') ?>" 
                                   class="btn btn-outline-danger"
                                   onclick="return confirm('¿Estás seguro de eliminar esta imagen?')">
                                    <i class="bi bi-trash me-2"></i>Eliminar Imagen
                                </a>
                            </div>

                            <div class="mt-3">
                                <small class="text-muted">
                                    <i class="bi bi-file-earmark me-1"></i>
                                    Archivo: <?= basename($barberia['imagen']) ?>
                                </small>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-image" style="font-size: 4rem; opacity: 0.3;"></i>
                            <p class="mt-3 mb-0">No hay imagen principal</p>
                            <small>Sube una imagen para que aparezca en tu perfil público</small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Vista previa de la imagen antes de subirla
document.getElementById('input-imagen').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-imagen').src = e.target.result;
            document.getElementById('preview-container').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});
</script>
