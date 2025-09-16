<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ApplicationModel;
use CodeIgniter\HTTP\ResponseInterface;

class Application extends BaseController
{
    protected $applicationModel;

    public function __construct()
    {
        $this->applicationModel = new ApplicationModel();
    }
    public function index()
    {
        // Set page data
        $data = [
            'title' => 'Iriga City iAssess - Online Application',
            'page' => 'application'
        ];

        // Load the application form view
        return view('forms/application', $data);
    }
    /**
     * Enhanced submit method following the flow diagram exactly
     * Handles: Assessment Transaction, Certification
     */
    public function submit()
    {
        try {
            // Step 1: Validate and extract request data
            $requestData = $this->validateRequest();

            // Step 2: Process data based on transaction type from flow diagram
            $applicationData = $this->processApplicationData($requestData);

            // Step 3: Validate processed data
            $this->validateApplicationData($applicationData);

            // Step 4: Save to database with retry logic
            $applicationId = $this->saveApplicationWithRetry($applicationData);

            // Step 5: Send email notification (non-blocking)
            $this->handleEmailNotification($applicationData);

            // Step 6: Return success response
            return $this->respondSuccess($applicationData);
        } catch (\InvalidArgumentException $e) {
            log_message('error', 'Validation error: ' . $e->getMessage());
            return $this->respondError('Invalid data provided: ' . $e->getMessage());
        } catch (\Exception $e) {
            log_message('error', 'Application submission error: ' . $e->getMessage());
            return $this->respondError('An error occurred while processing your application. Please try again.');
        }
    }

    /**
     * Validate incoming request following flow diagram requirements
     */
    private function validateRequest(): array
    {
        // Validate request method
        if (!$this->request->isAJAX() && !$this->request->getMethod() === 'post') {
            throw new \InvalidArgumentException('Invalid request method');
        }

        // Extract request data
        $requestData = $this->request->getJSON(true) ?: $this->request->getPost();

        if (empty($requestData)) {
            throw new \InvalidArgumentException('No data received');
        }

        // Validate required transaction type from step 1 of flow
        if (empty($requestData['transaction_type'])) {
            throw new \InvalidArgumentException('Transaction type is required');
        }        // Validate transaction type matches flow diagram
        $validTypes = ['Assessment', 'Certification', 'Certificate of No Property'];
        if (!in_array($requestData['transaction_type'], $validTypes)) {
            throw new \InvalidArgumentException('Invalid transaction type');
        }

        log_message('debug', 'Request validated: ' . json_encode($requestData));
        return $requestData;
    }

    /**
     * Process application data following the exact flow from diagram
     */
    private function processApplicationData(array $requestData): array
    {
        // Generate unique transaction code
        $transactionCode = $this->generateTransactionCode();

        // Base application data (common to all flows)
        $applicationData = [
            'transaction_code' => $transactionCode,
            'transaction_type' => $requestData['transaction_type'],
            'status' => 'pending',
            'rating' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent()->getAgentString()
        ];        // Process based on transaction type following flow diagram
        switch ($requestData['transaction_type']) {
            case 'Assessment':
                return array_merge($applicationData, $this->processAssessmentFlow($requestData));
            case 'Certification':
                return array_merge($applicationData, $this->processCertificationFlow($requestData));
            case 'Certificate of No Property':
                return array_merge($applicationData, $this->processCertificateOfNoPropertyFlow($requestData));

            default:
                throw new \InvalidArgumentException('Unsupported transaction type');
        }
    }

    /**
     * Process Assessment Transaction flow (from flow diagram)
     */
    private function processAssessmentFlow(array $requestData): array
    {
        return [
            'sub_transaction' => $requestData['sub_transaction'] ?? $requestData['assessment_type'] ?? '',
            'owner_name' => $requestData['owner_name'] ?? '',
            'tax_declaration_nos' => $this->processTaxDeclarations($requestData),
            'title_number' => $requestData['title_number'] ?? '',
            'unit_no' => $requestData['unit_no'] ?? '',
            'lot_no' => $requestData['lot_no'] ?? '',
            'block_no' => $requestData['block_no'] ?? '',
            'street' => $requestData['street'] ?? '',
            'location' => $requestData['location'] ?? '',
            'barangay' => $requestData['barangay'] ?? '',
            'requestor_name' => $requestData['requestor_name'] ?? '',
            'requestor_address' => $requestData['requestor_address'] ?? '',
            'contact_number' => $requestData['contact_number'] ?? '',
            'email_address' => $requestData['email_address'] ?? '',
            'purpose' => $requestData['purpose'] ?? '',
            'requirements' => $requestData['requirements'] ?? ''
        ];
    }

    /**
     * Process Certification flow (from flow diagram)
     */
    private function processCertificationFlow(array $requestData): array
    {
        return [
            'owner_name' => $requestData['owner_name'] ?? '',
            'tax_declaration_nos' => $this->processTaxDeclarations($requestData),
            'title_number' => $requestData['title_number'] ?? '',
            'unit_no' => $requestData['unit_no'] ?? '',
            'lot_no' => $requestData['lot_no'] ?? '',
            'block_no' => $requestData['block_no'] ?? '',
            'street' => $requestData['street'] ?? '',
            'location' => $requestData['location'] ?? '',
            'barangay' => $requestData['barangay'] ?? '',
            'cert_types' => $this->processCertificateTypes($requestData),
            'cert_copies' => $this->processCertificateCopies($requestData),
            'traceback_year' => $requestData['traceback_year'] ?? '',
            'requestor_name' => $requestData['requestor_name'] ?? '',
            'requestor_address' => $requestData['requestor_address'] ?? '',
            'contact_number' => $requestData['contact_number'] ?? '',
            'email_address' => $requestData['email_address'] ?? '',
            'purpose' => $requestData['purpose'] ?? '',
            'requirements' => $requestData['requirements'] ?? ''
        ];
    }

    /**
     * Process Certificate of No Property flow
     */
    private function processCertificateOfNoPropertyFlow(array $requestData): array
    {
        return [
            'names_to_search' => $requestData['noPropertyNames'] ?? $requestData['names_to_search'] ?? '',
            'requestor_name' => $requestData['requestor_name'] ?? '',
            'requestor_address' => $requestData['requestor_address'] ?? '',
            'contact_number' => $requestData['contact_number'] ?? '',
            'email_address' => $requestData['email_address'] ?? '',
            'purpose' => $requestData['purpose'] ?? '',
            'requirements' => $requestData['requirements'] ?? ''
        ];
    }

    /**
     * Process tax declarations (handle array or string)
     */
    private function processTaxDeclarations(array $requestData): string
    {
        if (isset($requestData['taxDecList']) && is_array($requestData['taxDecList'])) {
            return implode(', ', $requestData['taxDecList']);
        }
        return $requestData['tax_declaration_nos'] ?? '';
    }

    /**
     * Process certificate types (handle JSON string or array)
     */
    private function processCertificateTypes(array $requestData): string
    {
        $certTypes = $requestData['cert_types'] ?? [];

        if (is_string($certTypes)) {
            $certTypes = json_decode($certTypes, true) ?? [$certTypes];
        }

        if (is_array($certTypes)) {
            $formatted = array_map(function ($cert) {
                return ucwords(str_replace('_', ' ', $cert));
            }, $certTypes);
            return implode(', ', $formatted);
        }

        return '';
    }

    /**
     * Process certificate copies (handle JSON string or array)
     */
    private function processCertificateCopies(array $requestData): string
    {
        $certCopies = $requestData['cert_copies'] ?? [];

        if (is_string($certCopies)) {
            return $certCopies;
        }

        if (is_array($certCopies)) {
            return json_encode($certCopies);
        }

        return '';
    }
    /**
     * Validate processed application data
     */    private function validateApplicationData(array $applicationData): void
    {
        // Validate required fields based on transaction type
        switch ($applicationData['transaction_type']) {
            case 'Assessment':
            case 'Certification':
                $this->validatePropertyTransactionData($applicationData);
                break;
            case 'Certificate of No Property':
                $this->validateCertificateOfNoPropertyData($applicationData);
                break;
        }

        // Common validation for all types
        $this->validateCommonData($applicationData);
    }

    /**
     * Validate property transaction data (Assessment & Certification)
     */
    private function validatePropertyTransactionData(array $data): void
    {
        $required = ['owner_name', 'location', 'barangay'];

        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \InvalidArgumentException("Field '{$field}' is required for property transactions");
            }
        }

        // Validate either tax declaration or title number exists
        if (empty($data['tax_declaration_nos']) && empty($data['title_number'])) {
            throw new \InvalidArgumentException('Either Tax Declaration Number or Title Number is required');
        }
    }

    /**
     * Validate Certificate of No Property data
     */
    private function validateCertificateOfNoPropertyData(array $data): void
    {
        $required = ['names_to_search'];

        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \InvalidArgumentException("Field '{$field}' is required for Certificate of No Property");
            }
        }

        // Validate names_to_search format (should not be too short)
        if (strlen(trim($data['names_to_search'])) < 3) {
            throw new \InvalidArgumentException('Names to search must be at least 3 characters long');
        }
    }

    /**
     * Validate common data for all transaction types
     */
    private function validateCommonData(array $data): void
    {
        $required = ['requestor_name', 'requestor_address', 'contact_number', 'email_address', 'purpose'];

        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \InvalidArgumentException("Field '{$field}' is required");
            }
        }

        // Validate email format
        if (!filter_var($data['email_address'], FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid email address format');
        }

        // Validate Philippine mobile number format
        if (!preg_match('/^09[0-9]{9}$/', $data['contact_number'])) {
            throw new \InvalidArgumentException('Invalid contact number format. Use 09XXXXXXXXX format');
        }
    }
    /**
     * Save application with retry logic
     */
    private function saveApplicationWithRetry(array $applicationData): int
    {
        $maxRetries = 3;
        $attempt = 0;

        while ($attempt < $maxRetries) {
            try {
                $applicationId = $this->applicationModel->insert($applicationData);

                if ($applicationId) {
                    log_message('info', "Application saved successfully. ID: {$applicationId}, Code: {$applicationData['transaction_code']}");
                    return $applicationId;
                }

                throw new \Exception('Database insert returned false');
            } catch (\Exception $e) {
                $attempt++;
                log_message('error', "Database save attempt {$attempt} failed: " . $e->getMessage());

                if ($attempt >= $maxRetries) {
                    throw new \Exception("Failed to save application after {$maxRetries} attempts: " . $e->getMessage());
                }

                // Wait before retry (exponential backoff)
                usleep(100000 * $attempt); // 0.1s, 0.2s, 0.3s
            }
        }

        // This should never be reached due to the exception thrown above, but added for safety
        throw new \Exception("Failed to save application after {$maxRetries} attempts");
    }

    /**
     * Handle email notification without blocking submission
     */
    private function handleEmailNotification(array $applicationData): void
    {
        try {
            $this->sendEmailNotification($applicationData);
            log_message('info', "Email notification sent successfully for: {$applicationData['transaction_code']}");
        } catch (\Exception $e) {
            // Email failure should not block submission
            log_message('error', "Email notification failed for {$applicationData['transaction_code']}: " . $e->getMessage());
        }
    }

    /**
     * Return success response
     */
    private function respondSuccess(array $applicationData): \CodeIgniter\HTTP\ResponseInterface
    {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Application submitted successfully!',
            'transaction_code' => $applicationData['transaction_code'],
            'data' => [
                'transaction_code' => $applicationData['transaction_code'],
                'transaction_type' => $applicationData['transaction_type'],
                'requestor_name' => $applicationData['requestor_name'] ?? '',
                'appointment_date' => $this->calculateAppointmentDate()
            ]
        ]);
    }

    /**
     * Return error response
     */
    private function respondError(string $message): \CodeIgniter\HTTP\ResponseInterface
    {
        return $this->response->setJSON([
            'success' => false,
            'message' => $message
        ]);
    }
    /**
     * Calculate appointment date (5 business days from now)
     * Office Hours: Monday to Friday, 8:00 AM - 4:00 PM
     * Excludes weekends and holidays
     */
    private function calculateAppointmentDate(): string
    {
        $date = new \DateTime();
        $businessDays = 0;

        while ($businessDays < 5) {
            $date->add(new \DateInterval('P1D'));

            // Skip weekends (Saturday = 6, Sunday = 7)
            $dayOfWeek = (int)$date->format('N');
            if ($dayOfWeek >= 6) {
                continue; // Skip Saturday and Sunday
            }

            // Skip holidays
            if ($this->isHoliday($date)) {
                continue; // Skip holidays
            }

            $businessDays++;
        }

        return $date->format('n/j/Y') . ' (Monday-Friday, 8:00 AM - 4:00 PM)';
    }

    /**
     * Check if a given date is a holiday in Iriga City
     */
    private function isHoliday(\DateTime $date): bool
    {
        $year = (int)$date->format('Y');
        $monthDay = $date->format('m-d');

        // Fixed holidays in the Philippines
        $fixedHolidays = [
            '01-01', // New Year's Day
            '04-09', // Araw ng Kagitingan (Day of Valor)
            '05-01', // Labor Day
            '06-12', // Independence Day
            '08-21', // Ninoy Aquino Day
            '08-30', // National Heroes Day (last Monday of August)
            '11-01', // All Saints' Day
            '11-30', // Bonifacio Day
            '12-25', // Christmas Day
            '12-30', // Rizal Day
            '12-31', // New Year's Eve
        ];

        // Check fixed holidays
        if (in_array($monthDay, $fixedHolidays)) {
            return true;
        }
        // Special holidays that may vary by year
        // Add Iriga City Charter Day and other local holidays
        // NOTE: Please verify and update the actual Iriga City Charter Day
        $irigaHolidays = [
            '02-17', // Iriga City Charter Day (February 17 - please verify this date)
            // Add other local holidays specific to Iriga City here
        ];

        if (in_array($monthDay, $irigaHolidays)) {
            return true;
        }

        // Check for moveable holidays (Easter-related)
        $easterDate = $this->getEasterDate($year);
        $holidayDate = $date->format('Y-m-d');

        // Maundy Thursday (1 day before Good Friday)
        $maundyThursday = clone $easterDate;
        $maundyThursday->sub(new \DateInterval('P3D'));

        // Good Friday (2 days before Easter)
        $goodFriday = clone $easterDate;
        $goodFriday->sub(new \DateInterval('P2D'));

        // Black Saturday (1 day before Easter)
        $blackSaturday = clone $easterDate;
        $blackSaturday->sub(new \DateInterval('P1D'));

        $easterHolidays = [
            $maundyThursday->format('Y-m-d'),
            $goodFriday->format('Y-m-d'),
            $blackSaturday->format('Y-m-d'),
            $easterDate->format('Y-m-d'), // Easter Sunday
        ];

        if (in_array($holidayDate, $easterHolidays)) {
            return true;
        }

        // Check for National Heroes Day (last Monday of August)
        if ($date->format('m') === '08') {
            $lastMonday = new \DateTime("last monday of august $year");
            if ($date->format('Y-m-d') === $lastMonday->format('Y-m-d')) {
                return true;
            }
        }

        return false;
    }
    /**
     * Calculate Easter date for a given year
     */
    private function getEasterDate(int $year): \DateTime
    {
        // Using the algorithm to calculate Easter date
        // Check if easter_date function exists, otherwise use manual calculation
        if (function_exists('easter_date')) {
            $easter = easter_date($year);
            return new \DateTime(date('Y-m-d', $easter));
        } else {
            // Manual Easter calculation (Gregorian calendar)
            $a = $year % 19;
            $b = intval($year / 100);
            $c = $year % 100;
            $d = intval($b / 4);
            $e = $b % 4;
            $f = intval(($b + 8) / 25);
            $g = intval(($b - $f + 1) / 3);
            $h = (19 * $a + $b - $d - $g + 15) % 30;
            $i = intval($c / 4);
            $k = $c % 4;
            $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
            $m = intval(($a + 11 * $h + 22 * $l) / 451);
            $month = intval(($h + $l - 7 * $m + 114) / 31);
            $day = (($h + $l - 7 * $m + 114) % 31) + 1;

            return new \DateTime(sprintf('%04d-%02d-%02d', $year, $month, $day));
        }
    }
    public function track()
    {
        $transactionCode = $this->request->getGet('code');

        if (!$transactionCode) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Transaction code is required.'
            ]);
        }

        try {
            // Query the database for the transaction
            $application = $this->applicationModel->getByTransactionCode($transactionCode);

            if ($application) {
                $trackingData = [
                    'transaction_code' => $application['transaction_code'],
                    'status' => ucfirst(str_replace('_', ' ', $application['status'])),
                    'submitted_date' => $application['created_at'],
                    'transaction_type' => $application['transaction_type'],
                    'sub_transaction' => $application['sub_transaction'],
                    'requestor_name' => $application['requestor_name'],
                    'processed_at' => $application['processed_at'],
                    'remarks' => $application['remarks']
                ];

                return $this->response->setJSON([
                    'success' => true,
                    'data' => $trackingData
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction code not found.'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Tracking failed: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while tracking your application.'
            ]);
        }
    }

    public function downloadForm($formType = 'sworn_statement')
    {
        $map = [
            'sworn_statement' => [
                'path' => FCPATH . 'public' . DIRECTORY_SEPARATOR . 'SWORN-STATEMENT.pdf',
                'filename' => 'Sworn-Statement.pdf',
            ],
            'untagging_form' => [
                'path' => FCPATH . 'public' . DIRECTORY_SEPARATOR . 'Untagging-of-Idle-Land.pdf',
                'filename' => 'Untagging-of-Idle-Land.pdf',
            ],
            // 'correction_form' has no static PDF; handled below.
        ];

        if (!array_key_exists($formType, ['sworn_statement' => 1, 'untagging_form' => 1, 'correction_form' => 1])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Form not found');
        }

        // If correction_form requested but no static file, return 404 for now.
        if ($formType === 'correction_form') {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Correction form download not available.');
        }

        $entry = $map[$formType] ?? null;
        if (!$entry) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Form not found');
        }

        $path = $entry['path'];
        $filename = $entry['filename'];

        if (!is_file($path) || !is_readable($path)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Form file not found');
        }

        return $this->response->download($path, null)->setFileName($filename);
    }
    public function searchApplication()
    {
        $searchCode = $this->request->getPost('search_code');

        if (!$searchCode) {
            return redirect()->to('/application')->with('error', 'Please enter a transaction code.');
        }

        try {
            // Search in database
            $application = $this->applicationModel->getByTransactionCode($searchCode);

            if ($application) {
                $data = [
                    'found' => true,
                    'transaction_code' => $application['transaction_code'],
                    'status' => ucfirst(str_replace('_', ' ', $application['status'])),
                    'submitted_date' => $application['created_at'],
                    'transaction_type' => $application['transaction_type'],
                    'requestor_name' => $application['requestor_name'],
                    'message' => 'Application found! Status: ' . ucfirst(str_replace('_', ' ', $application['status']))
                ];
            } else {
                $data = [
                    'found' => false,
                    'message' => 'Transaction code not found.'
                ];
            }
        } catch (\Exception $e) {
            log_message('error', 'Search failed: ' . $e->getMessage());
            $data = [
                'found' => false,
                'message' => 'An error occurred while searching. Please try again.'
            ];
        }

        return redirect()->to('/application')->with('search_result', $data);
    }
    /**
     * Generate unique transaction code with collision check
     */
    private function generateTransactionCode(): string
    {
        $maxAttempts = 10;
        $attempt = 0;

        do {
            $prefix = 'IRI';
            $date = date('Ymd');
            $random = str_pad(mt_rand(1000, 9999), 4, '0', STR_PAD_LEFT);
            $code = $prefix . $date . $random;

            // Check if code already exists
            $exists = $this->applicationModel->where('transaction_code', $code)->first();
            $attempt++;
        } while ($exists && $attempt < $maxAttempts);

        if ($exists) {
            throw new \Exception('Unable to generate unique transaction code');
        }

        return $code;
    }
    /**
     * Enhanced email notification with better formatting and error handling
     */
    private function sendEmailNotification($applicationData)
    {
        try {
            $email = \Config\Services::email();

            // Configure email settings
            $fromEmail = getenv('app.emailFromEmail') ?: 'noreply@irigacity.gov.ph';
            $fromName = getenv('app.emailFromName') ?: "Iriga City Assessor's Office";

            $email->setFrom($fromEmail, $fromName);
            $email->setTo($applicationData['email_address']);
            $email->setSubject('Application Received - ' . $applicationData['transaction_code']);

            // Calculate appointment date
            $appointmentDate = $this->calculateAppointmentDate();

            // Build message based on transaction type
            $message = $this->buildEmailMessage($applicationData, $appointmentDate);
            $email->setMessage($message);

            // Configure email settings (CodeIgniter 4 doesn't have setTimeout)
            // The timeout is handled by the server configuration

            if (!$email->send()) {
                throw new \Exception('Email send failed: ' . $email->printDebugger());
            }

            log_message('info', 'Email notification sent successfully to: ' . $applicationData['email_address']);
        } catch (\Exception $e) {
            log_message('error', 'Email notification failed: ' . $e->getMessage());
            throw $e;
        }
    }
    /**
     * Build email message based on transaction type and flow
     */
    private function buildEmailMessage(array $applicationData, string $appointmentDate): string
    {
        $transactionType = $applicationData['transaction_type'];
        $transactionCode = $applicationData['transaction_code'];
        $requestorName = $applicationData['requestor_name'];

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Application Received - Iriga City iAssess</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #4e73df; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background: #f8f9fc; padding: 30px; border: 1px solid #e3e6f0; }
                .footer { background: #5a5c69; color: white; padding: 15px; text-align: center; border-radius: 0 0 8px 8px; font-size: 12px; }
                .info-box { background: white; border: 1px solid #d1d3e2; border-radius: 6px; padding: 20px; margin: 20px 0; }
                .btn { display: inline-block; padding: 12px 24px; background: #4e73df; color: white; text-decoration: none; border-radius: 6px; margin: 10px 0; }
            </style>
        </head>
        <body>
            <div class="container">                <div class="header">
                    <h2>iAssess - Iriga City</h2>
                    <p>Application Confirmation</p>
                </div>
                
                <div class="content">
                    <h3>Dear ' . htmlspecialchars($requestorName) . ',</h3>
                    
                    <p>Thank you for submitting your application. We have successfully received your application with transaction number <strong>' . htmlspecialchars($transactionCode) . '</strong>.</p>
                    
                    <div class="info-box">
                        <h4>📋 Application Details</h4>
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr style="border-bottom: 1px solid #e3e6f0;">
                                <td style="padding: 8px 0; font-weight: bold;">Transaction Code:</td>
                                <td style="padding: 8px 0;">' . htmlspecialchars($transactionCode) . '</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #e3e6f0;">
                                <td style="padding: 8px 0; font-weight: bold;">Transaction Type:</td>
                                <td style="padding: 8px 0;">' . htmlspecialchars($transactionType) . '</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #e3e6f0;">
                                <td style="padding: 8px 0; font-weight: bold;">Date Submitted:</td>
                                <td style="padding: 8px 0;">' . date('F j, Y g:i A') . '</td>
                            </tr>';

        // Add transaction-specific details
        switch ($transactionType) {
            case 'Assessment':
                $html .= $this->buildAssessmentEmailDetails($applicationData);
                break;
            case 'Certification':
                $html .= $this->buildCertificationEmailDetails($applicationData);
                break;
            case 'Certificate of No Property':
                $html .= $this->buildCertificateOfNoPropertyEmailDetails($applicationData);
                break;
        }

        $html .= '
                        </table>
                    </div>
                      <div class="info-box">
                        <h4>📅 Appointment Schedule</h4>
                        <p><strong>Please visit our office on:</strong> ' . htmlspecialchars($appointmentDate) . '</p>
                        <p>Office Hours: Monday to Friday, 8:00 AM - 4:00 PM</p>
                    </div>';

        // Add requirements section based on transaction type
        $html .= $this->buildRequirementsSection($applicationData);

        $html .= '
                    <div class="info-box">
                        <h4>📝 Next Steps</h4>
                        <ol>
                            <li>Keep this tracking number for reference</li>
                            <li>Prepare the required documents listed above</li>
                            <li>Visit our office on the scheduled appointment date</li>
                            <li>Bring a valid ID and this email confirmation</li>
                        </ol>
                    </div>
                    
                    <div style="text-align: center; margin: 30px 0;">
                        <a href="' . base_url() . '" class="btn">🌐 Visit iAssess Portal</a>
                    </div>
                      <p style="color: #5a5c69; font-size: 14px;">
                        📞 <strong>Need Help?</strong><br>
                        Contact us at: (054) 299-0000<br>
                        Email: assessor@irigacity.gov.ph<br>
                        Office Hours: Monday to Friday, 8:00 AM - 4:00 PM
                    </p>
                </div>
                
                <div class="footer">
                    <p>© ' . date('Y') . ' City Government of Iriga. All rights reserved.</p>
                    <p>This is an automated message. Please do not reply to this email.</p>
                </div>
            </div>
        </body>
        </html>';

        return $html;
    }
    /**
     * Build Assessment email details
     */
    private function buildAssessmentEmailDetails(array $data): string
    {
        $details = "";

        if (!empty($data['sub_transaction'])) {
            $assessmentType = ucwords(str_replace('_', ' ', $data['sub_transaction']));
            $details .= "
                            <tr style=\"border-bottom: 1px solid #e3e6f0;\">
                                <td style=\"padding: 8px 0; font-weight: bold;\">Assessment Type:</td>
                                <td style=\"padding: 8px 0;\">" . htmlspecialchars($assessmentType) . "</td>
                            </tr>";
        }

        if (!empty($data['owner_name'])) {
            $details .= "
                            <tr style=\"border-bottom: 1px solid #e3e6f0;\">
                                <td style=\"padding: 8px 0; font-weight: bold;\">Property Owner:</td>
                                <td style=\"padding: 8px 0;\">" . htmlspecialchars($data['owner_name']) . "</td>
                            </tr>";
        }

        if (!empty($data['location'])) {
            $details .= "
                            <tr style=\"border-bottom: 1px solid #e3e6f0;\">
                                <td style=\"padding: 8px 0; font-weight: bold;\">Property Location:</td>
                                <td style=\"padding: 8px 0;\">" . htmlspecialchars($data['location']) . "</td>
                            </tr>";
        }

        if (!empty($data['barangay'])) {
            $details .= "
                            <tr style=\"border-bottom: 1px solid #e3e6f0;\">
                                <td style=\"padding: 8px 0; font-weight: bold;\">Barangay:</td>
                                <td style=\"padding: 8px 0;\">" . htmlspecialchars($data['barangay']) . "</td>
                            </tr>";
        }

        return $details;
    }
    /**
     * Build Certification email details
     */
    private function buildCertificationEmailDetails(array $data): string
    {
        $details = "";

        if (!empty($data['cert_types'])) {
            $details .= "
                            <tr style=\"border-bottom: 1px solid #e3e6f0;\">
                                <td style=\"padding: 8px 0; font-weight: bold;\">Certificate Types:</td>
                                <td style=\"padding: 8px 0;\">" . htmlspecialchars($data['cert_types']) . "</td>
                            </tr>";
        }

        if (!empty($data['owner_name'])) {
            $details .= "
                            <tr style=\"border-bottom: 1px solid #e3e6f0;\">
                                <td style=\"padding: 8px 0; font-weight: bold;\">Property Owner:</td>
                                <td style=\"padding: 8px 0;\">" . htmlspecialchars($data['owner_name']) . "</td>
                            </tr>";
        }

        if (!empty($data['location'])) {
            $details .= "
                            <tr style=\"border-bottom: 1px solid #e3e6f0;\">
                                <td style=\"padding: 8px 0; font-weight: bold;\">Property Location:</td>
                                <td style=\"padding: 8px 0;\">" . htmlspecialchars($data['location']) . "</td>
                            </tr>";
        }

        if (!empty($data['traceback_year'])) {
            $details .= "
                            <tr style=\"border-bottom: 1px solid #e3e6f0;\">
                                <td style=\"padding: 8px 0; font-weight: bold;\">Traceback Year:</td>
                                <td style=\"padding: 8px 0;\">" . htmlspecialchars($data['traceback_year']) . "</td>
                            </tr>";
        }

        return $details;
    }
    /**
     * Build Certificate of No Property email details
     */
    private function buildCertificateOfNoPropertyEmailDetails(array $data): string
    {
        $details = "";

        if (!empty($data['names_to_search'])) {
            // Format the names nicely
            $namesList = explode(';', $data['names_to_search']);
            $formattedNames = array_map('trim', $namesList);
            $namesDisplay = implode('<br>• ', array_map('htmlspecialchars', $formattedNames));

            $details .= "
                            <tr style=\"border-bottom: 1px solid #e3e6f0;\">
                                <td style=\"padding: 8px 0; font-weight: bold;\">Names to Search:</td>
                                <td style=\"padding: 8px 0;\">• " . $namesDisplay . "</td>
                            </tr>";
        }

        return $details;
    }
    /**
     * Build comprehensive requirements section based on transaction type
     */
    private function buildRequirementsSection(array $data): string
    {
        $transactionType = $data['transaction_type'];

        $requirementsSection = "<div class='info-box'>
                        <h4>📋 Required Documents</h4>
                        <p>Please bring ALL of the following documents on your appointment date:</p>";

        switch ($transactionType) {
            case 'Assessment':
                $requirementsSection .= $this->getAssessmentRequirements($data);
                break;
            case 'Certification':
                $requirementsSection .= $this->getCertificationRequirements($data);
                break;
            case 'Certificate of No Property':
                $requirementsSection .= $this->getCertificateOfNoPropertyRequirements($data);
                break;
        }

        $requirementsSection .= "
                        <div style='background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; margin: 15px 0; border-radius: 6px;'>
                            <h5 style='color: #856404; margin: 0 0 10px 0;'>⚠️ Important Reminders</h5>
                            <ul>
                                <li>Bring ORIGINAL and PHOTOCOPIES of all documents</li>
                                <li>Incomplete documents will not be processed</li>
                                <li>If you are not the property owner, bring authorization letter with valid ID</li>
                                <li>Processing fees will be paid at the City Treasurer's Office</li>
                            </ul>
                        </div>
                    </div>";

        return $requirementsSection;
    }
    /**
     * Get Assessment transaction requirements
     */
    private function getAssessmentRequirements(array $data): string
    {
        $subTransaction = $data['sub_transaction'] ?? '';
        $requirements = "";

        switch ($subTransaction) {
            case 'new_house':
                $requirements = "
                        <div style='background: white; border: 1px solid #d1d3e2; border-radius: 6px; padding: 15px; margin: 10px 0;'>
                            <h5 style='color: #333; margin: 0 0 10px 0;'>🏠 New Declaration (House/Building)</h5>
                            <ul>
                                <li>Building Floor Plan (As-Built Plan)</li>
                                <li>Building Permit</li>
                                <li>Certificate of Occupancy</li>
                                <li>Certificate of Completion</li>
                                <li>Bill of Materials</li>
                                <li>Specifications</li>
                                <li>Picture of House or Building (Front, Sides, Rear, Interior View)</li>
                                <li>Authorization from the Owner (if requestor is not the owner)</li>
                                <li>ID of both Owner and Requestor</li>
                                <li>Notarized Sworn Statement of the Owner</li>
                            </ul>
                        </div>";
                break;

            case 'new_machinery':
                $requirements = "
                        <div style='background: white; border: 1px solid #d1d3e2; border-radius: 6px; padding: 15px; margin: 10px 0;'>
                            <h5 style='color: #333; margin: 0 0 10px 0;'>⚙️ New Declaration (Machineries)</h5>
                            <ul>
                                <li>Detailed Listings of Machineries (Duly Certified)</li>
                                <li>Original Acquisition Cost</li>
                                <li>Date of Acquisition</li>
                                <li>Date of Operation</li>
                                <li>Bill of Lading</li>
                                <li>Authority of Affiant</li>
                                <li>Picture of House or Building (Front, Sides, Rear, Interior View)</li>
                                <li>Authorization from the Owner (if requestor is not the owner)</li>
                                <li>Notarized Sworn Statement of the Owner</li>
                            </ul>
                        </div>";
                break;

            case 'transfer':
                $requirements = "
                        <div style='background: white; border: 1px solid #d1d3e2; border-radius: 6px; padding: 15px; margin: 10px 0;'>
                            <h5 style='color: #333; margin: 0 0 10px 0;'>🔄 Transfer of Ownership</h5>
                            <ul>
                                <li>Copy of Transfer/Condo. Cert. of Title (TCT/CCT)</li>
                                <li>Copy of O.R. from Registry of Deeds indicating date of release</li>
                                <li>Deed of Absolute Sale/Extra Judicial Partition/Deed of Donation/Cert. of Sale</li>
                                <li>Certificate Authorizing Registration (BIR)</li>
                                <li>Latest Realty Tax Receipt</li>
                                <li>Transfer Tax Receipt</li>
                                <li>Picture of Property / For Buildings (Front, Sides, Rear, Interior View)</li>
                                <li>Authorization from the Owner (if requestor is not the owner)</li>
                                <li>ID of both Owner and Requestor</li>
                                <li>Notarized Sworn Statement of the Owner</li>
                            </ul>
                        </div>";
                break;

            case 'consolidation':
                $requirements = "
                        <div style='background: white; border: 1px solid #d1d3e2; border-radius: 6px; padding: 15px; margin: 10px 0;'>
                            <h5 style='color: #333; margin: 0 0 10px 0;'>🔗 Consolidation</h5>
                            <ul>
                                <li>Approved Consolidation Plan</li>
                                <li>Copy of New Transfer Cert. of Title (New TCT)</li>
                                <li>Copy of Previous Transfer Cert. of Title (Previous TCT's)</li>
                                <li>Affidavit of Consolidation</li>
                                <li>Latest Realty Tax Receipt</li>
                                <li>If with House/Building, picture of front, sides and interior</li>
                                <li>Authorization from the Owner (if requestor is not the owner)</li>
                                <li>ID of both Owner and Requestor</li>
                                <li>Notarized Sworn Statement of the Owner</li>
                            </ul>
                        </div>";
                break;

            case 'segregation':
                $requirements = "
                        <div style='background: white; border: 1px solid #d1d3e2; border-radius: 6px; padding: 15px; margin: 10px 0;'>
                            <h5 style='color: #333; margin: 0 0 10px 0;'>📊 Segregation</h5>
                            <ul>
                                <li>Approved Subdivision Plan</li>
                                <li>Copy of New Transfer Cert. of Title (New TCT)</li>
                                <li>Copy of Previous Transfer Cert. of Title (Mother TCT)</li>
                                <li>Deed of Partition</li>
                                <li>Latest Realty Tax Receipt</li>
                                <li>If with House/Building, picture of front, sides and interior</li>
                                <li>Authorization from the Owner (if requestor is not the owner)</li>
                                <li>ID of both Owner and Requestor</li>
                                <li>Notarized Sworn Statement of the Owner</li>
                            </ul>
                        </div>";
                break;

            default:
                $requirements = "
                        <div style='background: white; border: 1px solid #d1d3e2; border-radius: 6px; padding: 15px; margin: 10px 0;'>
                            <h5 style='color: #333; margin: 0 0 10px 0;'>📋 General Assessment Requirements</h5>
                            <ul>
                                <li>Property documents and certificates</li>
                                <li>Valid identification documents</li>
                                <li>Authorization letter (if applicable)</li>
                                <li>Recent property photos</li>
                                <li>Notarized sworn statement</li>
                            </ul>
                        </div>";
                break;
        }
        return $requirements;
    }
    /**
     * Get Certification transaction requirements
     */
    private function getCertificationRequirements(array $data): string
    {
        $requirements = "
            <div style='background: white; border: 1px solid #d1d3e2; border-radius: 6px; padding: 15px; margin: 10px 0;'>
                <h5 style='color: #333; margin: 0 0 10px 0;'>📜 Certificates</h5>
                <p style='margin: 5px 0 10px 0; color: #666; font-size: 13px;'>Please bring the following upon release:</p>
                <ul>
                    <li>Photocopy of valid ID of the Owner</li>
                    <li>Authorization from the Owner (if requestor is not the owner)</li>
                    <li>Photocopy of valid ID of Requestor</li>
                    <li>Official Receipt for fees (to be paid at City Treasurer's Office)</li>
                </ul>";

        // Check if traceback is included in cert_types
        $certTypes = $data['cert_types'] ?? '';
        if (strpos(strtolower($certTypes), 'traceback') !== false) {
            $requirements .= "
                <div style='margin-top: 15px; padding: 10px; background: #e3f2fd; border: 1px solid #2196f3; border-radius: 6px;'>
                    <h6 style='color: #1976d2; margin: 0 0 8px 0; font-size: 13px;'>Additional Requirements for TRACEBACK:</h6>
                    <ul style='margin: 0;'>
                        <li>Formal Letter of request stating the purpose and relationship to the owner</li>
                        <li>Death Certificate of Owner (if for extrajudicial settlement of estate tax)</li>
                    </ul>
                </div>";
        }

        $requirements .= "
            </div>";

        return $requirements;
    }
    /**
     * Get Certificate of No Property transaction requirements
     */
    private function getCertificateOfNoPropertyRequirements(array $data): string
    {
        return "
            <div style='background: white; border: 1px solid #d1d3e2; border-radius: 6px; padding: 15px; margin: 10px 0;'>
                <h5 style='color: #333; margin: 0 0 10px 0;'>📄 Certificate of No Property</h5>
                <p style='margin: 5px 0 10px 0; color: #666; font-size: 13px;'>Please bring the following upon pick-up:</p>
                <ul>
                    <li>Valid ID of Requestor</li>
                    <li>For Bank or Company requests: Request letter from the company with photocopy of valid ID of signatory</li>
                    <li>Official Receipt for fees (to be paid at City Treasurer's Office)</li>
                </ul>
            </div>";
    }
}
