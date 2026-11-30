<?php
// Partial: _alertas.php
// Variables esperadas: $errores (array), $_GET['msg'] (string opcional)
?>
<?php if (!empty($errores)): ?>
<div class="alert alert-danger">
    <ul class="mb-0">
        <?php foreach ($errores as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>
<?php if (!empty($_GET['msg'])): ?>
<div class="alert alert-success">
    <?php
    $msgs = ['creado' => 'Registro creado correctamente.', 'actualizado' => 'Registro actualizado correctamente.', 'borrado' => 'Registro eliminado.'];
    echo htmlspecialchars($msgs[$_GET['msg']] ?? 'Operación realizada.');
    ?>
</div>
<?php endif; ?>

<script>
// Sobreescribe mensajes de validación del navegador al español
document.addEventListener('DOMContentLoaded', function () {
    var inputs = document.querySelectorAll('input, textarea, select');

    inputs.forEach(function (input) {
        input.addEventListener('invalid', function (e) {
            e.preventDefault();
            input.setCustomValidity('');  // resetea primero

            if (input.validity.valueMissing) {
                input.setCustomValidity('Este campo es obligatorio.');
            } else if (input.validity.typeMismatch) {
                if (input.type === 'email') {
                    input.setCustomValidity('Ingresa un correo electrónico válido. Ejemplo: nombre@correo.com');
                } else if (input.type === 'url') {
                    input.setCustomValidity('Ingresa una URL válida. Debe iniciar con https://');
                } else {
                    input.setCustomValidity('El valor no tiene el formato correcto.');
                }
            } else if (input.validity.tooLong) {
                input.setCustomValidity('Máximo ' + input.maxLength + ' caracteres permitidos.');
            } else if (input.validity.tooShort) {
                input.setCustomValidity('Mínimo ' + input.minLength + ' caracteres requeridos.');
            } else if (input.validity.rangeUnderflow) {
                input.setCustomValidity('El valor mínimo permitido es ' + input.min + '.');
            } else if (input.validity.rangeOverflow) {
                input.setCustomValidity('El valor máximo permitido es ' + input.max + '.');
            } else if (input.validity.patternMismatch) {
                input.setCustomValidity('El formato ingresado no es válido.');
            } else {
                input.setCustomValidity('Valor no válido.');
            }

            input.reportValidity();
        });

        // Limpia el mensaje personalizado cuando el usuario empieza a corregir
        input.addEventListener('input', function () {
            input.setCustomValidity('');
        });
    });
});
</script>
