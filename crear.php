<?php
require_once 'vendor/autoload.php'; // Carga TCPDF

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Si envían datos por POST, generamos el PDF

    $titulo = $_POST['titulo'] ?? 'Título por defecto';
    $contenido = $_POST['contenido'] ?? 'Contenido por defecto';


    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 15, $titulo, 0, 1, 'C');
    $pdf->SetFont('helvetica', '', 12);
    $pdf->Write(0, $contenido);
    $pdf->Output('documento.pdf', 'I');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Nuevo PDF</title>
</head>
<body>

<h2>Crear Nuevo PDF</h2>

<form method="post" action="crear.php">
    <label for="titulo">Título:</label><br>
    <input type="text" id="titulo" name="titulo" required><br><br>

    <label for="contenido">Contenido:</label><br>
    <textarea id="contenido" name="contenido" rows="6" cols="50" required></textarea><br><br>

    <button type="submit">Crear PDF</button>
</form>

</body>
</html>
