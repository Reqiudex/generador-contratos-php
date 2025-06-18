<?php
session_start();

// Funciones auxiliares
function numeroAPalabras($numero)
{
    $entero = (int)$numero;
    $decimal = round(($numero - $entero) * 100);

    if ($entero == 0) return 'Cero bolivianos';
    if ($entero == 1) $texto = 'un boliviano';
    else $texto = convertirNumero($entero) . ' bolivianos';

    if ($decimal > 0) {
        $texto .= ' con ' . convertirNumero($decimal) . ' centavos';
    }

    return ucfirst($texto);
}

function convertirNumero($n)
{
    $unidades = ['', 'uno', 'dos', 'tres', 'cuatro', 'cinco', 'seis', 'siete', 'ocho', 'nueve'];
    $decenas = ['', 'diez', 'veinte', 'treinta', 'cuarenta', 'cincuenta', 'sesenta', 'setenta', 'ochenta', 'noventa'];
    $especiales = ['once', 'doce', 'trece', 'catorce', 'quince', 'dieciséis', 'diecisiete', 'dieciocho', 'diecinueve'];
    $centenas = ['', 'ciento', 'doscientos', 'trescientos', 'cuatrocientos', 'quinientos', 'seiscientos', 'setecientos', 'ochocientos', 'novecientos'];

    if ($n < 10) return $unidades[$n];
    if ($n == 10) return 'diez';
    if ($n < 20) return $especiales[$n - 11];
    if ($n < 100) {
        $texto = $decenas[floor($n / 10)];
        if ($n % 10 > 0) $texto .= ' y ' . $unidades[$n % 10];
        return $texto;
    }
    if ($n < 1000) {
        if ($n == 100) return 'cien';
        $texto = $centenas[floor($n / 100)];
        if ($n % 100 > 0) $texto .= ' ' . convertirNumero($n % 100);
        return $texto;
    }
    if ($n < 1000000) {
        $miles = floor($n / 1000);
        $resto = $n % 1000;
        $texto = ($miles == 1 ? 'mil' : convertirNumero($miles) . ' mil');
        if ($resto > 0) $texto .= ' ' . convertirNumero($resto);
        return $texto;
    }
    return number_format($n, 0, ',', '.');
}

function calcularTiempo($inicio, $fin)
{
    $datetime1 = new DateTime($inicio);
    $datetime2 = new DateTime($fin);
    $interval = $datetime1->diff($datetime2);

    $tiempo = '';
    if ($interval->y > 0) $tiempo .= $interval->y . ' año' . ($interval->y > 1 ? 's' : '') . ' ';
    if ($interval->m > 0) $tiempo .= $interval->m . ' mes' . ($interval->m > 1 ? 'es' : '') . ' ';
    if ($interval->d > 0 && $interval->m == 0) $tiempo .= $interval->d . ' día' . ($interval->d > 1 ? 's' : '');

    return trim($tiempo);
}

// Procesar envío del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'NOMBRE_CLIENTE' => $_POST['nombre_cliente'],
        'FECHA_INICIO' => $_POST['fecha_inicio'],
        'FECHA_FIN' => $_POST['fecha_fin'],
        'GARANTIA' => $_POST['garantia'],
        'DIRECCION' => $_POST['direccion'],
        'CI' => $_POST['ci'],
        'MONTO' => number_format($_POST['monto'], 2),
        'MONTO_LETRAS' => numeroAPalabras($_POST['monto']),
        'TIEMPO' => calcularTiempo($_POST['fecha_inicio'], $_POST['fecha_fin'])
    ];

    // Leer la plantilla XML de Word 2003
    $archivo = 'contrato_base.xml';
    if (!file_exists($archivo)) {
        die("❌ Error: No se encontró el archivo '$archivo'.");
    }
    $plantilla = file_get_contents($archivo);

    // Reemplazar los marcadores
    foreach ($datos as $clave => $valor) {
        $plantilla = str_replace("{" . $clave . "}", $valor, $plantilla);
    }

    // Preparar archivo .doc para descargar
    $nombreArchivo = 'Contrato_' . preg_replace('/[^a-z0-9]/i', '_', $datos['NOMBRE_CLIENTE']) . '.doc';

    header("Content-type: application/msword");
    header("Content-Disposition: attachment; filename=\"$nombreArchivo\"");
    echo $plantilla;
    exit();
}
?>

<!-- Formulario HTML -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Generador de Contratos Word</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 2rem;
        }

        form input,
        form button {
            margin: 8px 0;
            display: block;
            width: 100%;
            padding: 0.5rem;
        }

        button {
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <h2>Generar Contrato de Alquiler</h2>
    <form method="POST">
        <input type="text" name="nombre_cliente" placeholder="Nombre del Cliente" required>
        <input type="text" name="ci" placeholder="CI/NIT" required>
        <input type="text" name="direccion" placeholder="Dirección" required>
        <input type="number" step="0.01" name="monto" placeholder="Monto Bs." required>
        <input type="text" name="garantia" placeholder="Garantía (Ej: 200 Bs)" required>
        <label>Fecha Inicio:</label>
        <input type="date" name="fecha_inicio" required>
        <label>Fecha Fin:</label>
        <input type="date" name="fecha_fin" required>
        <button type="submit">Generar contrato Word</button>
    </form>
</body>

</html>