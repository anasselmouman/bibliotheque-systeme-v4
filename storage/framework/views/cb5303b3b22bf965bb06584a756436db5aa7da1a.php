<?php $__env->startSection('content'); ?>
<div class="error-page">
    <div class="error-card">
        <div class="error-content">
            <div class="error-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <h1 class="error-title">404</h1>
            <h2 class="error-subtitle">Page introuvable</h2>
            <p class="error-message">
                Oups ! La page que vous cherchez n'existe pas ou a été déplacée.
            </p>
            <div class="error-actions">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-light">
                    <i class="bi bi-house"></i>
                    Retour à l'accueil
                </a>
                <a href="<?php echo e(url()->previous()); ?>" class="btn btn-primary">
                    <i class="bi bi-arrow-left"></i>
                    Retour en arrière
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .error-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        background: var(--light-bg);
    }

    .error-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        padding: 3rem;
        text-align: center;
        max-width: 600px;
        width: 100%;
    }

    .error-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1.5rem;
    }

    .error-icon {
        font-size: 4rem;
        color: var(--warning-color);
        margin-bottom: 1rem;
    }

    .error-icon i {
        display: block;
    }

    .error-title {
        font-size: 6rem;
        font-weight: 700;
        color: var(--text-color);
        line-height: 1;
        margin: 0;
    }

    .error-subtitle {
        font-size: 2rem;
        font-weight: 600;
        color: var(--text-color);
        margin: 0;
    }

    .error-message {
        font-size: 1.125rem;
        color: var(--text-muted);
        margin: 0;
        max-width: 400px;
    }

    .error-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .btn i {
        font-size: 1.25rem;
    }

    .btn-primary {
        background: var(--primary-color);
        color: white;
        border: none;
    }

    .btn-primary:hover {
        background: var(--primary-hover-color);
        transform: translateY(-2px);
    }

    .btn-light {
        background: #f8f9fa;
        color: #212529;
        border: 1px solid #dee2e6;
    }

    .btn-light:hover {
        background: #e9ecef;
        transform: translateY(-2px);
    }

    @media (max-width: 640px) {
        .error-card {
            padding: 2rem;
        }

        .error-title {
            font-size: 4rem;
        }

        .error-subtitle {
            font-size: 1.5rem;
        }

        .error-message {
            font-size: 1rem;
        }

        .error-actions {
            flex-direction: column;
            width: 100%;
        }

        .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme - Copy\resources\views/errors/404.blade.php ENDPATH**/ ?>