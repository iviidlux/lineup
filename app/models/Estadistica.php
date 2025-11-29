<?php
namespace App\Models;
use Core\Model;

class Estadistica extends Model {
    
    /**
     * Obtener estadísticas generales del sistema (para SUPER_ADMIN)
     */
    public function getEstadisticasGenerales() {
        return [
            'resumen' => $this->getResumenGeneral(),
            'ingresos_mensuales' => $this->getIngresosMensuales(),
            'citas_por_mes' => $this->getCitasPorMes(),
            'servicios_populares' => $this->getServiciosPopulares(),
            'barberias_ranking' => $this->getBarberiasRanking(),
            'barberos_ranking' => $this->getBarberosRankingGlobal(),
            'citas_por_estado' => $this->getCitasPorEstado(),
            'ingresos_por_barberia' => $this->getIngresosPorBarberia(),
            'actividad_semanal' => $this->getActividadSemanal()
        ];
    }
    
    /**
     * Obtener estadísticas de una barbería específica (para BARBER_ADMIN)
     */
    public function getEstadisticasBarberia($id_barberia) {
        return [
            'resumen' => $this->getResumenBarberia($id_barberia),
            'ingresos_mensuales' => $this->getIngresosMensualesBarberia($id_barberia),
            'citas_por_mes' => $this->getCitasPorMesBarberia($id_barberia),
            'servicios_populares' => $this->getServiciosPopularesBarberia($id_barberia),
            'barberos_ranking' => $this->getBarberosRanking($id_barberia),
            'citas_por_estado' => $this->getCitasPorEstadoBarberia($id_barberia),
            'actividad_semanal' => $this->getActividadSemanalBarberia($id_barberia),
            'clientes_frecuentes' => $this->getClientesFrecuentes($id_barberia)
        ];
    }
    
    /**
     * Resumen general del sistema
     */
    private function getResumenGeneral() {
        $sql = "SELECT 
            (SELECT COUNT(*) FROM barberias WHERE estado_barberia = 'activa') as total_barberias,
            (SELECT COUNT(*) FROM barberos WHERE estatus = 'activo') as total_barberos,
            (SELECT COUNT(*) FROM clientes WHERE estado_cliente = 'activo') as total_clientes,
            (SELECT COUNT(*) FROM citas WHERE estatus = 'completada') as citas_completadas,
            (SELECT COALESCE(SUM(precio_final), 0) FROM citas WHERE estatus = 'completada') as ingresos_totales,
            (SELECT COALESCE(SUM(precio_final), 0) FROM citas WHERE estatus = 'completada' AND MONTH(fecha_cita) = MONTH(CURRENT_DATE()) AND YEAR(fecha_cita) = YEAR(CURRENT_DATE())) as ingresos_mes,
            (SELECT COUNT(*) FROM citas WHERE fecha_cita = CURRENT_DATE()) as citas_hoy,
            (SELECT COUNT(*) FROM citas WHERE WEEK(fecha_cita) = WEEK(CURRENT_DATE()) AND YEAR(fecha_cita) = YEAR(CURRENT_DATE())) as citas_semana";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Resumen de una barbería específica
     */
    private function getResumenBarberia($id_barberia) {
        $sql = "SELECT 
            (SELECT COUNT(*) FROM barberos WHERE id_barberia = :id1 AND estatus = 'activo') as total_barberos,
            (SELECT COUNT(DISTINCT id_cliente) FROM citas WHERE id_barberia = :id2) as total_clientes,
            (SELECT COUNT(*) FROM citas WHERE id_barberia = :id3 AND estatus = 'completada') as citas_completadas,
            (SELECT COALESCE(SUM(precio_final), 0) FROM citas WHERE id_barberia = :id4 AND estatus = 'completada') as ingresos_totales,
            (SELECT COALESCE(SUM(precio_final), 0) FROM citas WHERE id_barberia = :id5 AND estatus = 'completada' AND MONTH(fecha_cita) = MONTH(CURRENT_DATE()) AND YEAR(fecha_cita) = YEAR(CURRENT_DATE())) as ingresos_mes,
            (SELECT COUNT(*) FROM citas WHERE id_barberia = :id6 AND fecha_cita = CURRENT_DATE()) as citas_hoy,
            (SELECT COUNT(*) FROM citas WHERE id_barberia = :id7 AND WEEK(fecha_cita) = WEEK(CURRENT_DATE()) AND YEAR(fecha_cita) = YEAR(CURRENT_DATE())) as citas_semana,
            (SELECT COALESCE(AVG(precio_final), 0) FROM citas WHERE id_barberia = :id8 AND estatus = 'completada') as ticket_promedio";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id1' => $id_barberia, ':id2' => $id_barberia, ':id3' => $id_barberia, ':id4' => $id_barberia,
            ':id5' => $id_barberia, ':id6' => $id_barberia, ':id7' => $id_barberia, ':id8' => $id_barberia
        ]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Ingresos por mes (últimos 12 meses)
     */
    private function getIngresosMensuales() {
        $sql = "SELECT 
            DATE_FORMAT(fecha_cita, '%Y-%m') as mes,
            DATE_FORMAT(fecha_cita, '%b %Y') as mes_nombre,
            COALESCE(SUM(precio_final), 0) as ingresos,
            COUNT(*) as total_citas
        FROM citas 
        WHERE estatus = 'completada'
            AND fecha_cita >= DATE_SUB(CURRENT_DATE(), INTERVAL 12 MONTH)
        GROUP BY DATE_FORMAT(fecha_cita, '%Y-%m')
        ORDER BY mes ASC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Ingresos por mes de una barbería
     */
    private function getIngresosMensualesBarberia($id_barberia) {
        $sql = "SELECT 
            DATE_FORMAT(fecha_cita, '%Y-%m') as mes,
            DATE_FORMAT(fecha_cita, '%b %Y') as mes_nombre,
            COALESCE(SUM(precio_final), 0) as ingresos,
            COUNT(*) as total_citas
        FROM citas 
        WHERE id_barberia = :id_barberia 
            AND estatus = 'completada'
            AND fecha_cita >= DATE_SUB(CURRENT_DATE(), INTERVAL 12 MONTH)
        GROUP BY DATE_FORMAT(fecha_cita, '%Y-%m')
        ORDER BY mes ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_barberia' => $id_barberia]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Citas por mes (últimos 12 meses)
     */
    private function getCitasPorMes() {
        $sql = "SELECT 
            DATE_FORMAT(fecha_cita, '%Y-%m') as mes,
            DATE_FORMAT(fecha_cita, '%b %Y') as mes_nombre,
            COUNT(*) as total,
            SUM(CASE WHEN estatus = 'completada' THEN 1 ELSE 0 END) as completadas,
            SUM(CASE WHEN estatus = 'cancelada' THEN 1 ELSE 0 END) as canceladas
        FROM citas 
        WHERE fecha_cita >= DATE_SUB(CURRENT_DATE(), INTERVAL 12 MONTH)
        GROUP BY DATE_FORMAT(fecha_cita, '%Y-%m')
        ORDER BY mes ASC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Citas por mes de una barbería
     */
    private function getCitasPorMesBarberia($id_barberia) {
        $sql = "SELECT 
            DATE_FORMAT(fecha_cita, '%Y-%m') as mes,
            DATE_FORMAT(fecha_cita, '%b %Y') as mes_nombre,
            COUNT(*) as total,
            SUM(CASE WHEN estatus = 'completada' THEN 1 ELSE 0 END) as completadas,
            SUM(CASE WHEN estatus = 'cancelada' THEN 1 ELSE 0 END) as canceladas
        FROM citas 
        WHERE id_barberia = :id_barberia
            AND fecha_cita >= DATE_SUB(CURRENT_DATE(), INTERVAL 12 MONTH)
        GROUP BY DATE_FORMAT(fecha_cita, '%Y-%m')
        ORDER BY mes ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_barberia' => $id_barberia]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Servicios más solicitados (global)
     */
    private function getServiciosPopulares() {
        $sql = "SELECT 
            s.nombre,
            COUNT(c.id_cita) as total_citas,
            COALESCE(SUM(c.precio_final), 0) as ingresos
        FROM servicios s
        INNER JOIN citas c ON s.id_servicio = c.id_servicio
        WHERE c.estatus = 'completada'
        GROUP BY s.id_servicio
        ORDER BY total_citas DESC
        LIMIT 10";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Servicios más solicitados de una barbería
     */
    private function getServiciosPopularesBarberia($id_barberia) {
        $sql = "SELECT 
            s.nombre,
            COUNT(c.id_cita) as total_citas,
            COALESCE(SUM(c.precio_final), 0) as ingresos
        FROM servicios s
        INNER JOIN citas c ON s.id_servicio = c.id_servicio
        WHERE c.id_barberia = :id_barberia AND c.estatus = 'completada'
        GROUP BY s.id_servicio
        ORDER BY total_citas DESC
        LIMIT 10";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_barberia' => $id_barberia]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Ranking de barberías por ingresos
     */
    private function getBarberiasRanking() {
        $sql = "SELECT 
            b.id_barberia,
            b.nombre,
            COUNT(c.id_cita) as total_citas,
            COALESCE(SUM(c.precio_final), 0) as ingresos,
            COALESCE(AVG(c.precio_final), 0) as ticket_promedio
        FROM barberias b
        LEFT JOIN citas c ON b.id_barberia = c.id_barberia AND c.estatus = 'completada'
        WHERE b.estado_barberia = 'activa'
        GROUP BY b.id_barberia
        ORDER BY ingresos DESC
        LIMIT 10";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Ranking global de barberos (para SUPER_ADMIN)
     */
    private function getBarberosRankingGlobal() {
        $sql = "SELECT 
            br.id_barbero,
            u.nombre,
            u.apellido,
            b.nombre as barberia,
            COUNT(c.id_cita) as total_citas,
            COALESCE(SUM(c.precio_final), 0) as ingresos,
            COALESCE(AVG(c.precio_final), 0) as ticket_promedio
        FROM barberos br
        INNER JOIN usuarios u ON br.id_usuario = u.id_usuario
        INNER JOIN barberias b ON br.id_barberia = b.id_barberia
        LEFT JOIN citas c ON br.id_barbero = c.id_barbero AND c.estatus = 'completada'
        WHERE br.estatus = 'activo'
        GROUP BY br.id_barbero
        ORDER BY total_citas DESC
        LIMIT 10";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Ranking de barberos de una barbería
     */
    private function getBarberosRanking($id_barberia) {
        $sql = "SELECT 
            br.id_barbero,
            u.nombre,
            u.apellido,
            COUNT(c.id_cita) as total_citas,
            COALESCE(SUM(c.precio_final), 0) as ingresos,
            COALESCE(AVG(c.precio_final), 0) as ticket_promedio
        FROM barberos br
        INNER JOIN usuarios u ON br.id_usuario = u.id_usuario
        LEFT JOIN citas c ON br.id_barbero = c.id_barbero AND c.estatus = 'completada'
        WHERE br.id_barberia = :id_barberia AND br.estatus = 'activo'
        GROUP BY br.id_barbero
        ORDER BY ingresos DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_barberia' => $id_barberia]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Distribución de citas por estado (global)
     */
    private function getCitasPorEstado() {
        $sql = "SELECT 
            estatus,
            COUNT(*) as total
        FROM citas 
        GROUP BY estatus";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Distribución de citas por estado de una barbería
     */
    private function getCitasPorEstadoBarberia($id_barberia) {
        $sql = "SELECT 
            estatus,
            COUNT(*) as total
        FROM citas 
        WHERE id_barberia = :id_barberia
        GROUP BY estatus";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_barberia' => $id_barberia]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Ingresos por barbería
     */
    private function getIngresosPorBarberia() {
        $sql = "SELECT 
            b.nombre,
            COALESCE(SUM(c.precio_final), 0) as ingresos
        FROM barberias b
        LEFT JOIN citas c ON b.id_barberia = c.id_barberia AND c.estatus = 'completada'
        WHERE b.estado_barberia = 'activa'
        GROUP BY b.id_barberia
        ORDER BY ingresos DESC
        LIMIT 10";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Actividad por día de la semana (global)
     */
    private function getActividadSemanal() {
        $sql = "SELECT 
            DAYNAME(fecha_cita) as dia,
            DAYOFWEEK(fecha_cita) as dia_num,
            COUNT(*) as total
        FROM citas 
        WHERE estatus = 'completada'
            AND fecha_cita >= DATE_SUB(CURRENT_DATE(), INTERVAL 3 MONTH)
        GROUP BY DAYOFWEEK(fecha_cita)
        ORDER BY dia_num";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Actividad por día de la semana de una barbería
     */
    private function getActividadSemanalBarberia($id_barberia) {
        $sql = "SELECT 
            DAYNAME(fecha_cita) as dia,
            DAYOFWEEK(fecha_cita) as dia_num,
            COUNT(*) as total
        FROM citas 
        WHERE id_barberia = :id_barberia 
            AND estatus = 'completada'
            AND fecha_cita >= DATE_SUB(CURRENT_DATE(), INTERVAL 3 MONTH)
        GROUP BY DAYOFWEEK(fecha_cita)
        ORDER BY dia_num";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_barberia' => $id_barberia]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Clientes frecuentes de una barbería
     */
    private function getClientesFrecuentes($id_barberia) {
        $sql = "SELECT 
            u.nombre,
            u.apellido,
            u.email,
            COUNT(c.id_cita) as total_visitas,
            COALESCE(SUM(c.precio_final), 0) as total_gastado,
            MAX(c.fecha_cita) as ultima_visita
        FROM clientes cl
        INNER JOIN usuarios u ON cl.id_usuario = u.id_usuario
        INNER JOIN citas c ON cl.id_cliente = c.id_cliente
        WHERE c.id_barberia = :id_barberia AND c.estatus = 'completada'
        GROUP BY cl.id_cliente
        ORDER BY total_visitas DESC
        LIMIT 10";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_barberia' => $id_barberia]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Tendencia de ingresos (comparativa mes actual vs anterior)
     */
    public function getTendenciaIngresos($id_barberia = null) {
        $where = $id_barberia ? "AND id_barberia = :id_barberia" : "";
        
        $sql = "SELECT 
            COALESCE(SUM(CASE WHEN MONTH(fecha_cita) = MONTH(CURRENT_DATE()) AND YEAR(fecha_cita) = YEAR(CURRENT_DATE()) THEN precio_final ELSE 0 END), 0) as mes_actual,
            COALESCE(SUM(CASE WHEN MONTH(fecha_cita) = MONTH(DATE_SUB(CURRENT_DATE(), INTERVAL 1 MONTH)) AND YEAR(fecha_cita) = YEAR(DATE_SUB(CURRENT_DATE(), INTERVAL 1 MONTH)) THEN precio_final ELSE 0 END), 0) as mes_anterior
        FROM citas 
        WHERE estatus = 'completada' $where";
        
        $stmt = $this->db->prepare($sql);
        if ($id_barberia) {
            $stmt->execute([':id_barberia' => $id_barberia]);
        } else {
            $stmt->execute();
        }
        
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $tendencia = 0;
        if ($result['mes_anterior'] > 0) {
            $tendencia = (($result['mes_actual'] - $result['mes_anterior']) / $result['mes_anterior']) * 100;
        }
        
        return [
            'mes_actual' => $result['mes_actual'],
            'mes_anterior' => $result['mes_anterior'],
            'tendencia' => round($tendencia, 1)
        ];
    }
    
    /**
     * Horas más demandadas
     */
    public function getHorasPico($id_barberia = null) {
        $where = $id_barberia ? "AND id_barberia = :id_barberia" : "";
        
        $sql = "SELECT 
            HOUR(hora_inicio) as hora,
            COUNT(*) as total
        FROM citas 
        WHERE estatus IN ('completada', 'confirmada', 'pendiente') $where
        GROUP BY HOUR(hora_inicio)
        ORDER BY total DESC";
        
        $stmt = $this->db->prepare($sql);
        if ($id_barberia) {
            $stmt->execute([':id_barberia' => $id_barberia]);
        } else {
            $stmt->execute();
        }
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
