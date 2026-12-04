<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model AppointmentService - Quản lý CSDL bảng `appointment_services` (Snapshot chi tiết dịch vụ trong cuộc hẹn)
 */
class AppointmentService extends Model
{
    protected string $table = 'appointment_services';

    /**
     * Lấy danh sách dịch vụ thuộc một cuộc hẹn
     */
    public function getByAppointment(int $appointmentId): array
    {
        $sql = "SELECT aps.*, s.thumbnail, s.slug AS service_slug, sc.name AS category_name
                FROM {$this->table} aps
                LEFT JOIN services s ON aps.service_id = s.id
                LEFT JOIN service_categories sc ON s.category_id = sc.id
                WHERE aps.appointment_id = :appointment_id
                ORDER BY aps.execution_order ASC, aps.id ASC";

        return $this->fetchAll($sql, ['appointment_id' => $appointmentId]);
    }

    /**
     * Alias của getByAppointment
     */
    public function getByAppointmentId(int $appointmentId): array
    {
        return $this->getByAppointment($appointmentId);
    }

    /**
     * Thêm một dịch vụ vào cuộc hẹn kèm Snapshot
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (
                    appointment_id, service_id, service_name, duration_minutes, price, execution_order, created_at
                ) VALUES (
                    :appointment_id, :service_id, :service_name, :duration_minutes, :price, :execution_order, NOW()
                )";

        $this->execute($sql, [
            'appointment_id'   => (int) $data['appointment_id'],
            'service_id'       => (int) $data['service_id'],
            'service_name'     => trim($data['service_name']),
            'duration_minutes' => (int) $data['duration_minutes'],
            'price'            => (float) $data['price'],
            'execution_order'  => (int) ($data['execution_order'] ?? 1)
        ]);

        return (int) $this->lastInsertId();
    }

    /**
     * Thêm hàng loạt dịch vụ kèm Snapshot vào cuộc hẹn
     */
    public function createBatch(int $appointmentId, array $services): bool
    {
        $order = 1;
        foreach ($services as $srv) {
            $this->create([
                'appointment_id'   => $appointmentId,
                'service_id'       => (int) $srv['id'],
                'service_name'     => $srv['name'],
                'duration_minutes' => (int) $srv['duration_minutes'],
                'price'            => (float) $srv['price'],
                'execution_order'  => $order++
            ]);
        }
        return true;
    }
}
