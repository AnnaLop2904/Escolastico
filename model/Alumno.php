<?php
require_once __DIR__ . '/../config/Database.php';

class Alumno {

    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function crear ($data){
        $sql = "INSERT INTO alumnos (id_alumno,nombres,apellidos,correo,telefono,estado) 
        values (?,?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['id_alumno'],
            $data['nombres'],
            $data['apellidos'],
            $data['correo'],
            $data['telefono'],
            $data['estado']
        ]);
    }

    public function obtenerTodos(){
        $sql= "SELECT * FROM alumnos ORDER BY id_alumno DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id){
        $sql = "SELECT * FROM alumnos WHERE id_alumno = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar ($data){
        $sql = "UPDATE alumnos 
                SET nombres= ?, 
                apellidos= ?, 
                correo= ?, 
                telefono= ?, 
                estado= ? 
                WHERE id_alumno = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombres'],
            $data['apellidos'],
            $data['correo'],
            $data['telefono'],
            $data['estado'],
            $data['id_alumno']
        ]);
    }

    public function eliminar ($id){
        $sql = "DELETE FROM alumnos WHERE id_alumno = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

}

?>