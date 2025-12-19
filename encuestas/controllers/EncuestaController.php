<?php
require_once '../models/Encuesta.php';

$accion = $_GET['accion'] ?? 'listar';

switch ($accion) {

    case 'crear':
        if ($_POST) {
            Encuesta::crear([
                'titulo' => $_POST['titulo'],
                'descripcion' => $_POST['descripcion'],
                'fecha' => $_POST['fecha'],
                'activa' => isset($_POST['activa']) ? 1 : 0
            ]);
            header("Location: index.php");
        }
        include '../views/encuestas/create.php';
        break;

    case 'editar':
        $encuesta = Encuesta::obtener($_GET['id']);
        if ($_POST) {
            Encuesta::actualizar([
                'encuesta_id' => $_GET['id'],
                'titulo' => $_POST['titulo'],
                'descripcion' => $_POST['descripcion'],
                'fecha' => $_POST['fecha'],
                'activa' => isset($_POST['activa']) ? 1 : 0
            ]);
            header("Location: index.php");
        }
        include '../views/encuestas/edit.php';
        break;

    case 'eliminar':
        Encuesta::eliminar($_GET['id']);
        header("Location: index.php");
        break;

    default:
        $encuestas = Encuesta::listar();
        include '../views/encuestas/index.php';
}
