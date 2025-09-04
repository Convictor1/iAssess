<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\AppointmentModel;
use App\Models\NotificationModel;

class AppointmentReminders extends BaseCommand
{
    protected $group       = 'Reminders';
    protected $name        = 'reminders:appointments';
    protected $description = 'Send scheduled appointment reminders (e.g., 24 hours before).';

    public function run(array $params)
    {
        $windowMinutes = (int)($params[0] ?? 10); // Window size to catch reminders, default 10 minutes
        $now = new \DateTime('now');
        $start = clone $now;
        $start->modify('+24 hours');
        $end = clone $start;
        $end->modify("+{$windowMinutes} minutes");

        $startStr = $start->format('Y-m-d H:i:s');
        $endStr = $end->format('Y-m-d H:i:s');

        $appointments = new AppointmentModel();
        $notifications = new NotificationModel();

        // Find appointments in the reminder window
        $builder = $appointments
            ->whereIn('status', ['confirmed', 'pending'])
            ->where("CONCAT(appointment_date, ' ', appointment_time) >=", $startStr)
            ->where("CONCAT(appointment_date, ' ', appointment_time) <", $endStr);

        $rows = $builder->findAll();

        if (empty($rows)) {
            CLI::write('No appointments due for reminders in this window.', 'yellow');
            return;
        }

        $sent = 0;
        $skipped = 0;
        foreach ($rows as $appt) {
            if (empty($appt['id']) || empty($appt['user_id'])) {
                $skipped++;
                continue;
            }

            // Prevent duplicate 24h reminders using metadata flag
            $exists = $notifications
                ->where('type', 'appointment_reminder')
                ->where('related_type', 'appointment')
                ->where('related_id', (int)$appt['id'])
                ->like('metadata', '"reminder":"24h"', 'both')
                ->countAllResults();

            if ($exists) {
                $skipped++;
                continue;
            }

            $dateStr = !empty($appt['appointment_date']) ? date('M d, Y', strtotime($appt['appointment_date'])) : '';
            $timeStr = !empty($appt['appointment_time']) ? date('h:i A', strtotime($appt['appointment_time'])) : '';
            $when = trim($dateStr . ($timeStr ? ' at ' . $timeStr : ''));
            $title = 'Appointment Reminder (24h)';
            $message = "You have an appointment tomorrow" . ($when ? " on {$when}" : '') . ".";

            $data = [
                'user_id' => (int)$appt['user_id'],
                'type' => 'appointment_reminder',
                'title' => $title,
                'message' => $message,
                'related_id' => (int)$appt['id'],
                'related_type' => 'appointment',
                'metadata' => json_encode(['reminder' => '24h']),
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ];

            try {
                $notifications->insert($data);
                $sent++;
            } catch (\Throwable $e) {
                CLI::error('Failed to create reminder for appointment ID ' . $appt['id'] . ': ' . $e->getMessage());
            }
        }

        CLI::write("Reminders sent: {$sent}; Skipped: {$skipped}.", 'green');
    }
}
