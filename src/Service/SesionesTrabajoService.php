<?php
require_once __DIR__ . '/../Model/SesionesTrabajos.php';

class SesionesTrabajoService {
    private $sesionesTrabajoModel;

    public function __construct($db) {
        $this->sesionesTrabajoModel = new SesionesTrabajos($db);
    }

    public function obtenerTodasLasSesiones() {
        return $this->sesionesTrabajoModel->findAll();
    }

    public function obtenerSesionesPorEmpleado($empleadoId) {
        return $this->sesionesTrabajoModel->findByEmpleado($empleadoId);
    }

    public function obtenerSesionPorId($id) {
        return $this->sesionesTrabajoModel->findById($id);
    }

    public function iniciarSesion($empleadoId) {
        // Verificar si ya tiene una sesión activa
        $sesionActiva = $this->sesionesTrabajoModel->findSesionActiva($empleadoId);
        if ($sesionActiva) {
            return false; // Ya tiene una sesión activa
        }

        $this->sesionesTrabajoModel->EmpleadoID = $empleadoId;
        $this->sesionesTrabajoModel->FechaEntrada = date('Y-m-d H:i:s');
        $this->sesionesTrabajoModel->Estado = 'activa';
        
        return $this->sesionesTrabajoModel->create();
    }

    public function finalizarSesion($empleadoId) {
        $sesionActiva = $this->sesionesTrabajoModel->findSesionActiva($empleadoId);
        if (!$sesionActiva) {
            return false; // No hay sesión activa
        }

        $fechaSalida = date('Y-m-d H:i:s');
        $fechaEntrada = new DateTime($sesionActiva['FechaEntrada']);
        $fechaSalidaObj = new DateTime($fechaSalida);
        
        // Calcular horas trabajadas
        $diferencia = $fechaSalidaObj->diff($fechaEntrada);
        $horasTrabajadas = $diferencia->h + ($diferencia->i / 60) + ($diferencia->s / 3600);
        
        // Si trabajó más de 24 horas, agregar los días
        if ($diferencia->d > 0) {
            $horasTrabajadas += $diferencia->d * 24;
        }

        $this->sesionesTrabajoModel->SesionID = $sesionActiva['SesionID'];
        $this->sesionesTrabajoModel->FechaSalida = $fechaSalida;
        $this->sesionesTrabajoModel->HorasTrabajadas = round($horasTrabajadas, 2);

        return $this->sesionesTrabajoModel->finalizarSesion();
    }

    public function obtenerSesionActiva($empleadoId) {
        return $this->sesionesTrabajoModel->findSesionActiva($empleadoId);
    }

    public function actualizarSesion($id, $empleadoId, $fechaEntrada, $fechaSalida, $estado) {
        // Si no hay ID, crear nueva sesión
        if (!$id) {
            $this->sesionesTrabajoModel->EmpleadoID = $empleadoId;
            $this->sesionesTrabajoModel->FechaEntrada = $fechaEntrada;
            $this->sesionesTrabajoModel->FechaSalida = $fechaSalida;
            $this->sesionesTrabajoModel->Estado = $estado;

            // Calcular horas trabajadas si hay fecha de salida
            if ($fechaSalida && $fechaEntrada) {
                $fechaEntradaObj = new DateTime($fechaEntrada);
                $fechaSalidaObj = new DateTime($fechaSalida);
                $diferencia = $fechaSalidaObj->diff($fechaEntradaObj);
                $horasTrabajadas = $diferencia->h + ($diferencia->i / 60) + ($diferencia->s / 3600);
                
                if ($diferencia->d > 0) {
                    $horasTrabajadas += $diferencia->d * 24;
                }
                
                $this->sesionesTrabajoModel->HorasTrabajadas = round($horasTrabajadas, 2);
            }

            return $this->sesionesTrabajoModel->create();
        } else {
            // Actualizar sesión existente
            $this->sesionesTrabajoModel->SesionID = $id;
            $this->sesionesTrabajoModel->EmpleadoID = $empleadoId;
            $this->sesionesTrabajoModel->FechaEntrada = $fechaEntrada;
            $this->sesionesTrabajoModel->FechaSalida = $fechaSalida;
            $this->sesionesTrabajoModel->Estado = $estado;

            // Calcular horas trabajadas si hay fecha de salida
            if ($fechaSalida && $fechaEntrada) {
                $fechaEntradaObj = new DateTime($fechaEntrada);
                $fechaSalidaObj = new DateTime($fechaSalida);
                $diferencia = $fechaSalidaObj->diff($fechaEntradaObj);
                $horasTrabajadas = $diferencia->h + ($diferencia->i / 60) + ($diferencia->s / 3600);
                
                if ($diferencia->d > 0) {
                    $horasTrabajadas += $diferencia->d * 24;
                }
                
                $this->sesionesTrabajoModel->HorasTrabajadas = round($horasTrabajadas, 2);
            }

            return $this->sesionesTrabajoModel->update();
        }
    }

    public function eliminarSesion($id) {
        $this->sesionesTrabajoModel->SesionID = $id;
        return $this->sesionesTrabajoModel->delete();
    }

    public function obtenerTotalHorasPorEmpleado($empleadoId, $fechaInicio = null, $fechaFin = null) {
        return $this->sesionesTrabajoModel->getTotalHorasPorEmpleado($empleadoId, $fechaInicio, $fechaFin);
    }

    public function obtenerResumenPorEmpleado($fechaInicio = null, $fechaFin = null) {
        $query = "SELECT e.EmpleadoID, e.Nombre, e.Apellido, 
                         COUNT(st.SesionID) as TotalSesiones,
                         SUM(CASE WHEN st.Estado = 'finalizada' THEN st.HorasTrabajadas ELSE 0 END) as TotalHoras,
                         COUNT(CASE WHEN st.Estado = 'activa' THEN 1 END) as SesionesActivas
                  FROM Empleado e 
                  LEFT JOIN SesionesTrabajos st ON e.EmpleadoID = st.EmpleadoID";
        
        if ($fechaInicio && $fechaFin) {
            $query .= " AND DATE(st.FechaEntrada) BETWEEN '$fechaInicio' AND '$fechaFin'";
        }
        
        $query .= " GROUP BY e.EmpleadoID, e.Nombre, e.Apellido ORDER BY e.Nombre, e.Apellido";

        $stmt = $this->sesionesTrabajoModel->getConnection()->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}