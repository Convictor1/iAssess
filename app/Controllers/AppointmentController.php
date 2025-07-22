<?php

namespace App\Controllers;

use App\Models\AppointmentModel;
use App\Models\UserModel;

class AppointmentController extends BaseController
{
    protected $appointmentModel;
    protected $userModel;

    public function __construct()
    {
        $this->appointmentModel = new AppointmentModel();
        $this->userModel = new UserModel();
    }

    /**
     * Get appointments with filtering and pagination
     */
    public function getAppointments()
    {
        // Check if user is logged in and is an assessor
        if (!session()->get('user_id') || session()->get('role') !== 'assessor') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ])->setStatusCode(401);
        }

        try {
            $page = $this->request->getGet('page') ?? 1;
            $limit = $this->request->getGet('limit') ?? 10;
            $status = $this->request->getGet('status');
            $date = $this->request->getGet('date');
            $purpose = $this->request->getGet('purpose');
            $search = $this->request->getGet('search');

            $assessorId = session()->get('user_id');

            // Get appointments with filters
            $appointments = $this->appointmentModel->getAppointmentsByAssessor(
                $assessorId,
                $page,
                $limit,
                [
                    'status' => $status,
                    'date' => $date,
                    'purpose' => $purpose,
                    'search' => $search
                ]
            );

            // Get appointment statistics
            $stats = $this->appointmentModel->getAppointmentStats($assessorId);

            return $this->response->setJSON([
                'success' => true,
                'data' => $appointments,
                'stats' => $stats,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => ceil($this->appointmentModel->getAppointmentCount($assessorId, [
                        'status' => $status,
                        'date' => $date,
                        'purpose' => $purpose,
                        'search' => $search
                    ]) / $limit),
                    'total_records' => $this->appointmentModel->getAppointmentCount($assessorId, [
                        'status' => $status,
                        'date' => $date,
                        'purpose' => $purpose,
                        'search' => $search
                    ])
                ]
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in getAppointments: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load appointments'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get appointment details by ID
     */
    public function getAppointment($id)
    {
        // Check if user is logged in and is an assessor
        if (!session()->get('user_id') || session()->get('role') !== 'assessor') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ])->setStatusCode(401);
        }

        try {
            $assessorId = session()->get('user_id');
            $appointment = $this->appointmentModel->getAppointmentById($id, $assessorId);

            if (!$appointment) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Appointment not found'
                ])->setStatusCode(404);
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'appointment' => $appointment
                ]
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in getAppointment: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load appointment details'
            ])->setStatusCode(500);
        }
    }

    /**
     * Create new appointment
     */
    public function createAppointment()
    {
        // Check if user is logged in and is an assessor
        if (!session()->get('user_id') || session()->get('role') !== 'assessor') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ])->setStatusCode(401);
        }

        try {
            $data = $this->request->getJSON(true);

            // Validate required fields
            $requiredFields = ['owner_name', 'appointment_date', 'appointment_time', 'purpose'];
            foreach ($requiredFields as $field) {
                if (empty($data[$field])) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => "Field '$field' is required"
                    ])->setStatusCode(400);
                }
            }

            $assessorId = session()->get('user_id');

            // Prepare appointment data
            $appointmentData = [
                'assessor_id' => $assessorId,
                'owner_name' => $data['owner_name'],
                'owner_phone' => $data['owner_phone'] ?? '',
                'owner_email' => $data['owner_email'] ?? '',
                'property_address' => $data['property_address'] ?? '',
                'appointment_date' => $data['appointment_date'],
                'appointment_time' => $data['appointment_time'],
                'purpose' => $data['purpose'],
                'status' => 'scheduled',
                'remarks' => $data['remarks'] ?? '',
                'created_at' => date('Y-m-d H:i:s')
            ];

            $appointmentId = $this->appointmentModel->createAppointment($appointmentData);

            if ($appointmentId) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Appointment scheduled successfully',
                    'data' => [
                        'appointment_id' => $appointmentId
                    ]
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create appointment'
                ])->setStatusCode(500);
            }

        } catch (\Exception $e) {
            log_message('error', 'Error in createAppointment: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create appointment'
            ])->setStatusCode(500);
        }
    }

    /**
     * Update appointment status
     */
    public function updateAppointmentStatus()
    {
        // Check if user is logged in and is an assessor
        if (!session()->get('user_id') || session()->get('role') !== 'assessor') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ])->setStatusCode(401);
        }

        try {
            $data = $this->request->getJSON(true);

            if (empty($data['appointment_id']) || empty($data['status'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Appointment ID and status are required'
                ])->setStatusCode(400);
            }

            $assessorId = session()->get('user_id');
            $appointmentId = $data['appointment_id'];
            $status = $data['status'];
            $remarks = $data['remarks'] ?? '';

            // Verify appointment belongs to assessor
            $appointment = $this->appointmentModel->getAppointmentById($appointmentId, $assessorId);
            if (!$appointment) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Appointment not found'
                ])->setStatusCode(404);
            }

            $updated = $this->appointmentModel->updateAppointmentStatus($appointmentId, $status, $remarks);

            if ($updated) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Appointment status updated successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update appointment status'
                ])->setStatusCode(500);
            }

        } catch (\Exception $e) {
            log_message('error', 'Error in updateAppointmentStatus: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update appointment status'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get appointment statistics
     */
    public function getAppointmentStats()
    {
        // Check if user is logged in and is an assessor
        if (!session()->get('user_id') || session()->get('role') !== 'assessor') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ])->setStatusCode(401);
        }

        try {
            $assessorId = session()->get('user_id');
            $stats = $this->appointmentModel->getAppointmentStats($assessorId);

            return $this->response->setJSON([
                'success' => true,
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in getAppointmentStats: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load appointment statistics'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get calendar appointments for a specific month
     */
    public function getCalendarAppointments()
    {
        // Check if user is logged in and is an assessor
        if (!session()->get('user_id') || session()->get('role') !== 'assessor') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ])->setStatusCode(401);
        }

        try {
            $month = $this->request->getGet('month') ?? date('Y-m');
            $assessorId = session()->get('user_id');

            $appointments = $this->appointmentModel->getCalendarAppointments($assessorId, $month);

            return $this->response->setJSON([
                'success' => true,
                'data' => $appointments
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in getCalendarAppointments: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load calendar appointments'
            ])->setStatusCode(500);
        }
    }
}