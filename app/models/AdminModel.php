<?php
require_once __DIR__ . '/../core/DataBase.php';

class AdminModel {

    // Buscar usuario administrador por su columna 'usuario' (puede ser email o username)
    public static function buscarPorUsuario($usuario) {
        $sql = "SELECT * FROM usuarios_admin WHERE usuario = :usuario LIMIT 1";
        return DataBase::getRecord($sql, [':usuario' => $usuario]);
    }

    // Buscar si el email ingresado pertenece a la tabla socios
    public static function buscarSocioPorEmail($email) {
        $sql = "SELECT * FROM socios WHERE email = :email AND eliminado = 0 LIMIT 1";
        return DataBase::getRecord($sql, [':email' => $email]);
    }

    // Actualizar hash de contraseña si estaba en texto plano
    public static function actualizarPasswordHash($id_admin, $nuevoHash) {
        $sql = "UPDATE usuarios_admin SET password_hash = :hash WHERE id_admin = :id";
        return DataBase::execute($sql, [':hash' => $nuevoHash, ':id' => $id_admin]);
    }

    // Crear un usuario administrador por defecto si la tabla está vacía
    public static function crearAdminPorDefectoSiVacio() {
        $sqlCount = "SELECT COUNT(*) as total FROM usuarios_admin";
        $res = DataBase::getRecord($sqlCount);
        if ($res && isset($res->total) && intval($res->total) === 0) {
            $sqlInsert = "INSERT INTO usuarios_admin (nombre, usuario, password_hash, rol) 
                          VALUES ('Administrador', 'admin@gym.com', :pass, 'admin')";
            DataBase::execute($sqlInsert, [
                ':pass' => password_hash('admin123', PASSWORD_DEFAULT)
            ]);
            return true;
        }
        return false;
    }

    // Obtener pagos recientes con datos del socio y plan
    public static function obtenerPagosRecientes($limite = 60) {
        try {
            $limite = (int)$limite;
            $sql = "SELECT p.*, s.dni, s.nombre, s.apellido, pl.nombre_plan
                    FROM pagos p
                    INNER JOIN socios s ON s.id_socio = p.id_socio
                    LEFT JOIN planes pl ON pl.id_plan = p.id_plan
                    WHERE s.eliminado = 0
                    ORDER BY p.fecha_pago DESC, p.id_pago DESC
                    LIMIT {$limite}";
            $res = DataBase::getRecords($sql);
            return $res['status'] ? $res['resultado'] : [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    // Registrar un pago y renovar la fecha de vencimiento del socio
    public static function renovarCuota($id_socio, $id_plan, $monto, $metodo_pago, $fecha_pago, $nuevo_vencimiento) {
        try {
            $adminId = $_SESSION['admin_id'] ?? null;
            $sqlSocio = "UPDATE socios SET fecha_vencimiento = :venc, estado = 'activo' WHERE id_socio = :id_socio";
            DataBase::execute($sqlSocio, [
                ':venc' => $nuevo_vencimiento,
                ':id_socio' => $id_socio
            ]);

            $sqlPago = "INSERT INTO pagos (id_socio, id_plan, id_admin, fecha_pago, monto, metodo_pago, nuevo_vencimiento)
                        VALUES (:id_socio, :id_plan, :id_admin, :fecha_pago, :monto, :metodo_pago, :nuevo_vencimiento)";
            return DataBase::execute($sqlPago, [
                ':id_socio' => $id_socio,
                ':id_plan' => !empty($id_plan) ? $id_plan : null,
                ':id_admin' => $adminId,
                ':fecha_pago' => $fecha_pago,
                ':monto' => $monto,
                ':metodo_pago' => $metodo_pago,
                ':nuevo_vencimiento' => $nuevo_vencimiento
            ]);
        } catch (\Throwable $e) {
            return false;
        }
    }

    // Obtener asistencias recientes del tótem
    public static function obtenerAsistenciasRecientes($limite = 80) {
        try {
            $limite = (int)$limite;
            $sql = "SELECT a.*, s.dni, s.nombre, s.apellido
                    FROM asistencias a
                    INNER JOIN socios s ON s.id_socio = a.id_socio
                    WHERE s.eliminado = 0
                    ORDER BY a.fecha_hora DESC, a.id_asistencia DESC
                    LIMIT {$limite}";
            $res = DataBase::getRecords($sql);
            return $res['status'] ? $res['resultado'] : [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    // Obtener todos los planes
    public static function obtenerPlanes() {
        try {
            $sql = "SELECT * FROM planes ORDER BY activo DESC, duracion_dias ASC";
            $res = DataBase::getRecords($sql);
            return $res['status'] ? $res['resultado'] : [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    // Crear un plan nuevo
    public static function crearPlan($nombre_plan, $duracion_dias, $precio) {
        try {
            $sql = "INSERT INTO planes (nombre_plan, duracion_dias, precio, activo) VALUES (:nombre, :dias, :precio, 1)";
            return DataBase::execute($sql, [
                ':nombre' => $nombre_plan,
                ':dias' => (int)$duracion_dias,
                ':precio' => (float)$precio
            ]);
        } catch (\Throwable $e) {
            return false;
        }
    }

    // Activar o desactivar un plan
    public static function togglePlan($id_plan) {
        try {
            $sql = "UPDATE planes SET activo = IF(activo = 1, 0, 1) WHERE id_plan = :id_plan";
            return DataBase::execute($sql, [':id_plan' => (int)$id_plan]);
        } catch (\Throwable $e) {
            return false;
        }
    }

    // Obtener rutinas registradas de socios
    public static function obtenerRutinas() {
        try {
            $sql = "SELECT r.*, s.dni, s.nombre, s.apellido
                    FROM rutinas r
                    INNER JOIN socios s ON s.id_socio = r.id_socio
                    WHERE s.eliminado = 0
                    ORDER BY s.nombre ASC, s.apellido ASC";
            $res = DataBase::getRecords($sql);
            return $res['status'] ? $res['resultado'] : [];
        } catch (\Throwable $e) {
            return [];
        }
    }
}
