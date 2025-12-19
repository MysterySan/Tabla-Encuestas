<?php

class Encuesta {

    public static function listar() {
        $db = Database::connect();
        return $db->query("SELECT * FROM encuestas")
                  ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtener($id) {
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM encuestas WHERE encuesta_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function crear($data) {
        $db = Database::connect();
        $sql = "INSERT INTO encuestas (titulo, descripcion, fecha, activa)
                VALUES (:titulo, :descripcion, :fecha, :activa)";
        return $db->prepare($sql)->execute($data);
    }

    public static function actualizar($data) {
        $db = Database::connect();
        $sql = "UPDATE encuestas SET
                    titulo = :titulo,
                    descripcion = :descripcion,
                    fecha = :fecha,
                    activa = :activa
                WHERE encuesta_id = :encuesta_id";
        return $db->prepare($sql)->execute($data);
    }

    public static function eliminar($id) {
        $db = Database::connect();
        return $db->prepare(
            "DELETE FROM encuestas WHERE encuesta_id = ?"
        )->execute([$id]);
    }
}

