<?php

namespace App\Model;

use PDO;

class Inventario {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getAll() {
        $query = "SELECT i.*, p.sku, p.nombre as producto_nombre, u.codigo_ubicacion, c.razon_social 
                  FROM inventario i
                  JOIN productos p ON i.producto_id = p.id
                  JOIN ubicaciones u ON i.ubicacion_id = u.id
                  JOIN manifiestos m ON i.manifiesto_id = m.id
                  JOIN clientes c ON m.cliente_id = c.id";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO inventario (producto_id, ubicacion_id, manifiesto_id, cantidad) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$data['producto_id'], $data['ubicacion_id'], $data['manifiesto_id'], $data['cantidad']]);
    }

    public function update($id, $cantidad) {
        $stmt = $this->db->prepare("UPDATE inventario SET cantidad = ? WHERE id = ?");
        return $stmt->execute([$cantidad, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM inventario WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
