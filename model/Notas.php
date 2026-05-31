<?php
require_once __DIR__ . '/../config/database.php';

class Notas {

    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function crear($data)
    {
        $npromedio = $data['npromedio'] ?? '';
        if ($npromedio === '' || $npromedio === null) {
            $npromedio = ($data['nota1'] + $data['nota2'] + $data['nota3']) / 3;
        }

        $sql = "INSERT INTO notas 
        (materia, nota1, nota2, nota3, npromedio, id_alumno) 
        VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data['materia'],
            $data['nota1'],
            $data['nota2'],
            $data['nota3'],
            $npromedio,
            $data['id_alumno']
        ]);
    }

    public function obtenerTodos()
    {
        $sql = "SELECT
                    notas.id_nota,
                    alumnos.id_alumno,
                    alumnos.nombres,
                    alumnos.apellidos,
                    notas.materia,
                    notas.nota1,
                    notas.nota2,
                    notas.nota3,
                    notas.npromedio
                FROM notas
                INNER JOIN alumnos ON notas.id_alumno = alumnos.id_alumno
                ORDER BY notas.id_nota DESC";
        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT * FROM notas WHERE id_nota = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($data)
    {
        $npromedio = $data['npromedio'] ?? '';
        if ($npromedio === '' || $npromedio === null) {
            $npromedio = ($data['nota1'] + $data['nota2'] + $data['nota3']) / 3;
        }

        $sql = "UPDATE notas
                SET materia = ?,
                    nota1 = ?,
                    nota2 = ?,
                    nota3 = ?,
                    npromedio = ?,
                    id_alumno = ?
                WHERE id_nota = ?";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data['materia'],
            $data['nota1'],
            $data['nota2'],
            $data['nota3'],
            $npromedio,
            $data['id_alumno'],
            $data['id_nota']
        ]);
    }

    public function eliminar($id)
    {
        $sql = "DELETE FROM notas WHERE id_nota = ?";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$id]);
    }
}

?>
