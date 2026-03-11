<?php

namespace App\Model;

use PDO;

class Movimiento {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getAll() {
        $query = "SELECT m.*, p.sku, u_orig.codigo_ubicacion as origen, u_dest.codigo_ubicacion as destino, us.nombre_completo as usuario
                  FROM movimientos m
                  JOIN productos p ON m.producto_id = p.id
                  LEFT JOIN ubicaciones u_orig ON m.origen_id = u_orig.id
                  LEFT JOIN ubicaciones u_dest ON m.destino_id = u_dest.id
                  JOIN usuarios us ON m.usuario_id = us.id
                  ORDER BY m.fecha_hora DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function register($data) {
        $stmt = $this->db->prepare("INSERT INTO movimientos (tipo_movimiento, producto_id, cantidad, origen_id, destino_id, usuario_id, manifiesto_id, observaciones) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['tipo'],
            $data['producto_id'],
            $data['cantidad'],
            $data['origen_id'] ?? null,
            $data['destino_id'] ?? null,
            $_SESSION['user_id'],
            $data['manifiesto_id'],
            $data['observaciones'] ?? ''
        ]);
    }
}
