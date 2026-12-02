<?php
if (!empty($toastMensaje)):
    $esError = (isset($toastTipo) && $toastTipo === 'danger');
    $claseToast = $esError ? 'gym-toast--danger' : 'gym-toast--success';
?>
<div class="gym-toast-wrap" aria-live="polite" aria-atomic="true">
    <div id="gymToast" class="gym-toast <?php echo $claseToast; ?>" role="status">
        <span class="gym-toast-icon" aria-hidden="true">
            <?php if ($esError): ?>
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            <?php else: ?>
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            <?php endif; ?>
        </span>
        <span class="gym-toast-text"><?php echo htmlspecialchars($toastMensaje); ?></span>
        <button type="button" class="gym-toast-close" id="gymToastClose" aria-label="Cerrar notificación">&times;</button>
    </div>
</div>
<script>
    (function () {
        const toast = document.getElementById('gymToast');
        const btn = document.getElementById('gymToastClose');
        if (!toast) return;
        const ocultar = function () {
            toast.classList.add('gym-toast--hiding');
            setTimeout(function () {
                if (toast.parentNode) toast.parentNode.remove();
            }, 280);
        };
        if (btn) btn.addEventListener('click', ocultar);
        setTimeout(ocultar, 3500);
    })();
</script>
<?php endif; ?>
