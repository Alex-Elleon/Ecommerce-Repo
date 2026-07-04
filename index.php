<?php

require_once 'dbcon.php';

try {
    
    $consulta = $pdo->query("SELECT * FROM categorias");
    $categorias = $consulta->fetchAll();
} catch (\PDOException $e) {
    echo "Error al consultar los datos: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Tienda Ecommerce</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .lista { background: #f4f4f4; padding: 20px; border-radius: 5px; }
    </style>
</head>
<body>

    <h1>Bienvenido a mi proyecto Ecommerce</h1>
    <p>Estos son los registros que vienen desde la base de datos de XAMPP:</p>

    <div class="lista">
        <h2>Categorías Disponibles:</h2>
        <ul>
            <?php 
            
            if (!empty($categorias)) {
                foreach ($categorias as $categoria) {

                    echo "<li>" . htmlspecialchars($categoria['nombre']) . "</li>";
                }
            } else {
                echo "<li>No hay categorías registradas aún.</li>";
            }
            ?>
        </ul>
    </div>

</body>
</html>