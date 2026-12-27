
<?php

// Importar la clase Prestamo
require_once "clases/Prestamo.php";

// Variables iniciales
$resultado = null;
$error = "";

// Verificar si se envio el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Obtener los datos del formulario
    $monto = $_POST["monto"] ?? "";
    $tasaInteres = $_POST["tasaInteres"] ?? "";
    $plazo = $_POST["plazo"] ?? "";

    // Validar campos obligatorios
    if ($monto === "" || $tasaInteres === "" || $plazo === "") {

        $error = "Todos los campos son obligatorios.";

    } elseif (
        !is_numeric($monto) ||
        !is_numeric($tasaInteres) ||
        !is_numeric($plazo)
    ) {

        $error = "Ingrese solamente valores numericos.";

    } elseif (
        !is_finite((float)$monto) ||
        !is_finite((float)$tasaInteres) ||
        !is_finite((float)$plazo)
    ) {

        $error = "Ingrese valores numericos validos.";

    } elseif (
        $monto <= 0 ||
        $tasaInteres <= 0 ||
        $plazo <= 0 ||
        (float)$plazo != (int)$plazo
    ) {

        $error = "Los valores deben ser positivos y el plazo debe ser un numero entero.";

    } else {

        // Crear el objeto de la clase Prestamo
        $prestamo = new Prestamo(
            (float)$monto,
            (float)$tasaInteres,
            (int)$plazo
        );

        // Obtener los resultados
        $resultado = $prestamo->obtenerResumen();
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Calculadora de Prestamos</title>

   <link rel="stylesheet" href="css/estilos.css">

</head>

<body>

    <div class="contenedor">

        <div class="encabezado">
            <h1>Calculadora de Prestamos</h1>

            <p>
                Calcula el interes, el total a pagar y la cuota
                mensual de tu prestamo de manera sencilla.
            </p>
        </div>

        <?php if ($error != ""): ?>

            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="" class="formulario">

            <div class="campo">
                <label for="monto">Monto del prestamo ($)</label>

                <input
                    type="number"
                    id="monto"
                    name="monto"
                    placeholder="Ejemplo: 1000"
                    min="0.01"
                    step="0.01"
                    value="<?php echo htmlspecialchars($_POST['monto'] ?? ''); ?>"
                    required
                >
            </div>

            <div class="campo">
                <label for="tasaInteres">Tasa de interes anual (%)</label>

                <input
                    type="number"
                    id="tasaInteres"
                    name="tasaInteres"
                    placeholder="Ejemplo: 16"
                    min="0.01"
                    step="0.01"
                    value="<?php echo htmlspecialchars($_POST['tasaInteres'] ?? ''); ?>"
                    required
                >
            </div>

            <div class="campo">
                <label for="plazo">Plazo del prestamo (meses)</label>

                <input
                    type="number"
                    id="plazo"
                    name="plazo"
                    placeholder="Ejemplo: 12"
                    min="1"
                    step="1"
                    value="<?php echo htmlspecialchars($_POST['plazo'] ?? ''); ?>"
                    required
                >
            </div>

            <button type="submit" class="boton">
                Calcular prestamo
            </button>

        </form>

        <?php if ($resultado !== null): ?>

            <div class="resultados">

                <h2>Resultados del prestamo</h2>

                <div class="resultado-item">
                    <span>Monto solicitado:</span>

                    <strong>
                        $<?php echo number_format($resultado['monto'], 2); ?>
                    </strong>
                </div>

                <div class="resultado-item">
                    <span>Interes generado:</span>

                    <strong>
                        $<?php echo number_format($resultado['interes'], 2); ?>
                    </strong>
                </div>

                <div class="resultado-item">
                    <span>Total a pagar:</span>

                    <strong>
                        $<?php echo number_format($resultado['total'], 2); ?>
                    </strong>
                </div>

                <div class="cuota">

                    <p>Cuota mensual aproximada</p>

                    <h3>
                        $<?php echo number_format($resultado['cuota'], 2); ?>
                    </h3>

                </div>

            </div>

        <?php endif; ?>

        <div class="pie">
            RUBEN VERDEZOTO
        </div>

    </div>

</body>
</html>
