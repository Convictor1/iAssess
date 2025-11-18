<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

class AppointmentModel extends Model
{
    protected $table = 'appointments';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'user_id',
        'property_id',
        'transaction_id',
        'appointment_type',
        'appointment_date',
        'appointment_time',
        'duration_minutes',
        'title',
        'description',
        'location',
        'assigned_to',
        'status',
        'priority',
        'reminder_sent',
        'notes',
        'cancellation_reason',
        'rescheduled_from'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'user_id' => 'required|integer',
        'appointment_type' => 'required|in_list[consultation,document_submission,property_inspection,meeting,other]',
        'appointment_date' => 'required|valid_date',
        'appointment_time' => 'required',
        'title' => 'required|max_length[255]',
        'status' => 'permit_empty|in_list[pending,confirmed,rescheduled,completed,cancelled,no_show]',
        'priority' => 'permit_empty|in_list[low,normal,high,urgent]',
        'assigned_to' => 'permit_empty|integer'
    ];

    protected $validationMessages = [
        'user_id' => [
            'required' => 'User ID is required',
            'integer' => 'User ID must be a valid integer'
        ],
        'appointment_date' => [
            'required' => 'Appointment date is required',
            'valid_date' => 'Please provide a valid date'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    protected $allowCallbacks = true;
    protected $beforeInsert = ['beforeInsert'];
    protected $afterInsert = ['afterInsert'];
    protected $beforeUpdate = ['beforeUpdate'];
    protected $afterUpdate = ['afterUpdate'];

    /**
     * Get user appointments
     */
    public function getUserAppointments(int $userId, string $status = null, int $limit = null): array
    {
        $builder = $this->where('user_id', $userId);

        if ($status) {
            $builder->where('status', $status);
        }

        $builder->orderBy('appointment_date', 'ASC')
            ->orderBy('appointment_time', 'ASC');

        if ($limit) {
            $builder->limit($limit);
        }

        return $builder->findAll();
    }

    /**
     * Get upcoming appointments
     */
    public function getUpcomingAppointments(int $userId = null, int $limit = 10): array
    {
        $builder = $this->where('appointment_date >=', date('Y-m-d'))
            ->whereIn('status', ['pending', 'confirmed']);

        if ($userId) {
            $builder->where('user_id', $userId);
        }

        return $builder->orderBy('appointment_date', 'ASC')
            ->orderBy('appointment_time', 'ASC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get appointments by date range
     */
    public function getAppointmentsByDateRange(string $startDate, string $endDate, int $userId = null): array
    {
        $builder = $this->where('appointment_date >=', $startDate)
            ->where('appointment_date <=', $endDate);

        if ($userId) {
            $builder->where('user_id', $userId);
        }

        return $builder->orderBy('appointment_date', 'ASC')
            ->orderBy('appointment_time', 'ASC')
            ->findAll();
    }

    /**
     * Check appointment availability
     */
    public function checkAvailability(string $date, string $time, int $duration = 30, int $excludeId = null): bool
    {
        // Enforce blackout rules first
        $blackoutReason = $this->getDayBlackoutReason($date);
        if ($blackoutReason !== null) {
            return false;
        }

        // Respect same-day buffer
        $schedule = config('Schedule');
        $now = Time::now($schedule->timezone ?? 'Asia/Manila');
        $isToday = ($date === $now->toDateString());
        if ($isToday) {
            $bufferTime = $now->addHours($schedule->sameDayBufferHours ?? 4)->format('H:i');
            if ($time <= $bufferTime) {
                return false;
            }
        }

        // Only within working hours
        if (!in_array($time, $schedule->workingHours ?? [])) {
            return false;
        }

        $builder = $this->where('appointment_date', $date)
            ->whereIn('status', ['confirmed', 'pending'])
            ->where('appointment_time', $time);

        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() === 0;
    }

    /**
     * Reschedule appointment
     */
    public function rescheduleAppointment(int $id, string $newDate, string $newTime, string $reason = null): bool
    {
        // Get original appointment
        $originalAppointment = $this->find($id);
        if (!$originalAppointment || !is_array($originalAppointment)) {
            return false;
        }

        // For now, skip availability check to test functionality
        // TODO: Re-enable availability check once working properly
        // if (!$this->checkAvailability($newDate, $newTime, $originalAppointment['duration_minutes'], $id)) {
        //     return false;
        // }

        // Update appointment
        $data = [
            'appointment_date' => $newDate,
            'appointment_time' => $newTime,
            'status' => 'rescheduled',
            'cancellation_reason' => $reason
        ];

        return $this->update($id, $data);
    }

    /**
     * Cancel appointment
     */
    public function cancelAppointment(int $id, string $reason): bool
    {
        return $this->update($id, [
            'status' => 'cancelled',
            'cancellation_reason' => $reason
        ]);
    }

    /**
     * Mark appointment as completed
     */
    public function completeAppointment(int $id, string $notes = null): bool
    {
        $data = ['status' => 'completed'];
        if ($notes) {
            $data['notes'] = $notes;
        }

        return $this->update($id, $data);
    }

    /**
     * Get available time slots for a specific date
     */
    public function getAvailableTimeSlots(string $date, int $duration = 60): array
    {
        $schedule = config('Schedule');
        $workingHours = $schedule->workingHours ?? [];

        // Get current date and time using CodeIgniter Time class with proper timezone
        $now = Time::now($schedule->timezone ?? 'Asia/Manila');
        $currentDate = $now->toDateString();
        $isToday = ($date === $currentDate);

        // Same-day buffer
        $bufferTime = $now->addHours($schedule->sameDayBufferHours ?? 4)->format('H:i');

        // Blackout check (weekends/holidays/municipal off days)
        $dayBlackoutReason = $this->getDayBlackoutReason($date);

        // Existing appointments
        $existingAppointments = $this->select('appointment_time, duration_minutes')
            ->where('appointment_date', $date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->findAll();

        $bookedSlots = [];
        foreach ($existingAppointments as $appointment) {
            $bookedSlots[] = substr($appointment['appointment_time'], 0, 5); // Extract HH:MM
        }

        $availableSlots = [];
        foreach ($workingHours as $time) {
            $isBooked = in_array($time, $bookedSlots);

            $isPastTime = false;
            if ($isToday) {
                $isPastTime = ($time <= $bufferTime);
            }

            $available = !$isBooked && !$isPastTime && ($dayBlackoutReason === null);

            $reason = 'available';
            if ($dayBlackoutReason !== null) {
                $reason = $dayBlackoutReason; // weekend|holiday|municipal|blackout
            } elseif ($isBooked) {
                $reason = 'booked';
            } elseif ($isPastTime) {
                $reason = 'past_time';
            }

            $availableSlots[] = [
                'time' => $time,
                'formatted_time' => $this->formatTime($time),
                'available' => $available,
                'reason' => $reason,
            ];
        }

        // If entire day is unavailable, include a summary flag
        $allUnavailable = ($dayBlackoutReason !== null) || !array_reduce($availableSlots, fn($carry, $slot) => $carry || $slot['available'], false);
        return [
            'date' => $date,
            'day_unavailable' => $dayBlackoutReason !== null,
            'day_reason' => $dayBlackoutReason,
            'slots' => $availableSlots,
            'all_unavailable' => $allUnavailable,
        ];
    }

    /**
     * Returns null if date is allowed, or a string reason if blacked out: weekend|holiday|municipal|blackout
     */
    private function getDayBlackoutReason(string $date): ?string
    {
        $schedule = config('Schedule');
        $tz = $schedule->timezone ?? 'Asia/Manila';
        $day = Time::parse($date, $tz);
        if (!$day) {
            return 'blackout'; // invalid date treated as blocked
        }

        // Weekday check (1..7 Mon..Sun)
        $isoDow = (int) $day->format('N');
        if (in_array($isoDow, $schedule->disabledWeekdays ?? [])) {
            return 'weekend';
        }

        // Recurring MD check
        $md = $day->format('m-d');
        if (in_array($md, $schedule->recurringBlackoutMd ?? [])) {
            // Special-case Tinagba comment or local festival label
            if ($md === '02-11') {
                return 'municipal';
            }
            return 'holiday';
        }

        // One-off Y-m-d proclamations
        $ymd = $day->toDateString();
        if (in_array($ymd, $schedule->oneOffBlackoutYmd ?? [])) {
            return 'holiday';
        }

        return null;
    }

    /**
     * Get appointment statistics for a user
     */
    public function getAppointmentStats(int $userId): array
    {
        $stats = [];

        // Total appointments
        $stats['total'] = $this->where('user_id', $userId)->countAllResults();

        // Pending appointments
        $stats['pending'] = $this->where('user_id', $userId)
            ->where('status', 'pending')
            ->countAllResults();

        // Confirmed appointments
        $stats['confirmed'] = $this->where('user_id', $userId)
            ->where('status', 'confirmed')
            ->countAllResults();

        // Completed appointments
        $stats['completed'] = $this->where('user_id', $userId)
            ->where('status', 'completed')
            ->countAllResults();

        // Upcoming appointments (next 30 days)
        $stats['upcoming'] = $this->where('user_id', $userId)
            ->where('appointment_date >=', date('Y-m-d'))
            ->where('appointment_date <=', date('Y-m-d', strtotime('+30 days')))
            ->whereIn('status', ['pending', 'confirmed'])
            ->countAllResults();

        return $stats;
    }

    /**
     * Format time for display
     */
    private function formatTime(string $time): string
    {
        return date('g:i A', strtotime($time));
    }

    /**
     * Get detailed appointment with related data
     */
    public function getAppointmentWithDetails(int $id): ?array
    {
        return $this->select('appointments.*, 
                             client.firstname as client_firstname, 
                             client.lastname as client_lastname,
                             client.email as client_email,
                             client.phone as client_phone,
                             assessor.firstname as assessor_firstname, 
                             assessor.lastname as assessor_lastname,
                             transactions.transaction_code')
            ->join('users as client', 'client.user_id = appointments.user_id', 'left')
            ->join('users as assessor', 'assessor.user_id = appointments.assigned_to', 'left')
            ->join('transactions', 'transactions.id = appointments.transaction_id', 'left')
            ->where('appointments.id', $id)
            ->first();
    }
    /**
     * Get appointments assigned to a specific assessor
     */
    public function getAssignedAppointments(int $assessorId, string $status = null, int $limit = null): array
    {
        $builder = $this->where('assigned_to', $assessorId);

        if ($status) {
            $builder->where('status', $status);
        }

        if ($limit) {
            $builder->limit($limit);
        }

        return $builder->orderBy('appointment_date', 'ASC')
            ->orderBy('appointment_time', 'ASC')
            ->findAll();
    }

    /**
     * Get today's appointments for an assessor
     */
    public function getTodayAppointments(int $assessorId): array
    {
        return $this->where('assigned_to', $assessorId)
            ->where('appointment_date', date('Y-m-d'))
            ->whereIn('status', ['confirmed', 'pending'])
            ->orderBy('appointment_time', 'ASC')
            ->findAll();
    }

    /**
     * Get upcoming appointments for an assessor
     */
    public function getUpcomingAssessorAppointments(int $assessorId, int $days = 7, int $limit = null): array
    {
        $startDate = date('Y-m-d');
        $endDate = date('Y-m-d', strtotime("+{$days} days"));

        $builder = $this->where('assigned_to', $assessorId)
            ->where('appointment_date >=', $startDate)
            ->where('appointment_date <=', $endDate)
            ->whereIn('status', ['confirmed', 'pending']);

        if ($limit) {
            $builder->limit($limit);
        }

        return $builder->orderBy('appointment_date', 'ASC')
            ->orderBy('appointment_time', 'ASC')
            ->findAll();
    }

    /**
     * Assign appointment to an assessor
     */
    public function assignToAssessor(int $appointmentId, int $assessorId): bool
    {
        return $this->update($appointmentId, [
            'assigned_to' => $assessorId,
            'status' => 'confirmed'
        ]);
    }

    /**
     * Update appointment status
     */
    public function updateAppointmentStatus(int $appointmentId, string $status, string $notes = null): bool
    {
        $data = ['status' => $status];

        if ($notes) {
            $data['notes'] = $notes;
        }

        return $this->update($appointmentId, $data);
    }

    /**
     * Get assessor appointment statistics
     */
    public function getAssessorAppointmentStats(int $assessorId): array
    {
        $today = date('Y-m-d');
        $startOfWeek = date('Y-m-d', strtotime('monday this week'));
        $endOfWeek = date('Y-m-d', strtotime('sunday this week'));

        return [
            'total_assigned' => $this->where('assigned_to', $assessorId)->countAllResults(false),
            'today' => $this->where('assigned_to', $assessorId)
                ->where('appointment_date', $today)
                ->whereIn('status', ['confirmed', 'pending'])
                ->countAllResults(false),
            'this_week' => $this->where('assigned_to', $assessorId)
                ->where('appointment_date >=', $startOfWeek)
                ->where('appointment_date <=', $endOfWeek)
                ->whereIn('status', ['confirmed', 'pending'])
                ->countAllResults(false),
            'completed_this_month' => $this->where('assigned_to', $assessorId)
                ->where('status', 'completed')
                ->where('MONTH(appointment_date)', date('n'))
                ->where('YEAR(appointment_date)', date('Y'))
                ->countAllResults(false)
        ];
    }

    protected function beforeInsert(array $data): array
    {
        return $data;
    }

    protected function afterInsert(array $data): array
    {
        // Business rule: Do not notify owners for self-initiated creation events.
        // Notification on creation has been disabled. Assessor-driven updates will notify instead.
        return $data;
    }

    protected function beforeUpdate(array $data): array
    {
        return $data;
    }

    protected function afterUpdate(array $data): array
    {
        // TODO: Fix notification creation for updates
        // The $data['id'] structure is different in afterUpdate vs afterInsert
        // Temporarily disabled to prevent type errors

        /*
        // Create notification for appointment updates
        if (isset($data['id'])) {
            $this->createAppointmentNotification($data['id'], 'appointment_updated');
        }
        */

        return $data;
    }

    private function createAppointmentNotification(int $appointmentId, string $type): void
    {
        $appointment = $this->find($appointmentId);
        if (!$appointment || !is_array($appointment))
            return;

        try {
            $notificationModel = new \App\Models\NotificationModel();
            $notificationModel->insert([
                'user_id' => $appointment['user_id'],
                'type' => 'appointment_reminder',
                'title' => ucfirst(str_replace('_', ' ', $type)),
                'message' => "Your appointment '{$appointment['title']}' has been " . str_replace('_', ' ', $type) . ".",
                'related_id' => $appointmentId,
                'related_type' => 'appointment'
            ]);
        } catch (\Exception $e) {
            // Log error but don't fail the appointment operation
            log_message('error', 'Failed to create appointment notification: ' . $e->getMessage());
        }
    }
}
