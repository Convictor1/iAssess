-- Updated Transaction System to Match Application.php Structure
-- This SQL script updates the existing transactions table and adds new functionality

-- 1. Update the existing transactions table to match application.php structure
ALTER TABLE `transactions` 
ADD COLUMN `cert_types` VARCHAR(500) NULL AFTER `barangay`,
ADD COLUMN `cert_copies` JSON NULL AFTER `cert_types`,
ADD COLUMN `traceback_year` VARCHAR(50) NULL AFTER `cert_copies`,
ADD COLUMN `processing_fee` DECIMAL(10,2) DEFAULT 0.00 AFTER `traceback_year`,
ADD COLUMN `estimated_processing_time` VARCHAR(100) NULL AFTER `processing_fee`,
MODIFY COLUMN `transaction_type` ENUM('assessment', 'certification', 'certificate_of_no_property') NOT NULL,
MODIFY COLUMN `sub_transaction` ENUM(
    'new_house', 'new_machinery', 'transfer', 'consolidation', 'segregation', 
    'reassessment', 'cancel', 'correction', 'untagging', 'undeclared',
    'tax_copy', 'no_improvement', 'land_holdings', 'taxmap', 'traceback', 'others'
) NULL;

-- 2. Create enhanced transaction types table with all Iriga City services
DROP TABLE IF EXISTS `transaction_types`;
CREATE TABLE `transaction_types` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `service_code` VARCHAR(20) NOT NULL,
  `service_name` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `transaction_category` ENUM('assessment', 'certification', 'certificate_of_no_property') NOT NULL,
  `sub_category` VARCHAR(100) NULL,
  `processing_fee` DECIMAL(10,2) DEFAULT 0.00,
  `estimated_processing_time` VARCHAR(100) NULL,
  `requirements` JSON NULL,
  `responsible_departments` JSON NULL,
  `client_steps` JSON NULL,
  `agency_actions` JSON NULL,
  `is_external_service` BOOLEAN DEFAULT FALSE,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_code` (`service_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 3. Insert all Iriga City Assessor external services
INSERT INTO `transaction_types` (
    `service_code`, `service_name`, `description`, `transaction_category`, `sub_category`,
    `processing_fee`, `estimated_processing_time`, `requirements`, `responsible_departments`, 
    `client_steps`, `agency_actions`, `is_external_service`
) VALUES 
-- Transfer of Ownership
('TO-001', 'Transfer of Ownership of Real Property', 
'The transfer or change of ownership to the new property owner and update the records of the office.',
'assessment', 'transfer', 100.00, '2 Hours, 50 Minutes',
JSON_ARRAY(
    'Duly accomplished request form',
    '1 copy of Deed of Conveyance duly registered with the Register of Deeds',
    '1 Electronic copy of the Title',
    'Transfer tax fee',
    'Processing Fee',
    '1 copy of sketch/subdivision Plan (if necessary)',
    'Latest Tax Declaration',
    '1 copy of Special Power of Attorney (if necessary)',
    '1 copy of Certificate Authorizing Registration'
),
JSON_ARRAY('Assessment & Appraisal Division Land'),
JSON_ARRAY(
    'Sign in the Client Monitoring Sheet in the office lobby and fills up request form',
    'Pay the processing fee at the City Treasurer\'s Office',
    'Receives the New Tax Declaration'
),
JSON_ARRAY(
    'Give the monitoring sheet to the client',
    'Received the required documents and check for completeness',
    'Issue Order of Payment',
    'Accept the payment',
    'Check the Official Receipt',
    'Computes the Property assessment',
    'Pinning, land sketch and boundaries',
    'Numbering and encoding',
    'Recommending Approval and Final Approval',
    'Records and releases the New Tax Declaration'
),
TRUE),

-- Assessment of Building and Machinery
('ABM-003', 'Assessment of Building and Machinery',
'This pertains to the assessment of newly constructed buildings and newly installed machineries.',
'assessment', 'new_house', 300.00, '8 Hours',
JSON_ARRAY(
    'Duly accomplished request form',
    '1 copy Building Permit/Occupancy Permit',
    '1 copy Sworn Statement of the Owner of the Building/Machinery',
    '1 copy Latest Tax Declaration of the Lot where the building is constructed or machinery is installed',
    'Processing Fee'
),
JSON_ARRAY('Assessment & Appraisal Division - Building'),
JSON_ARRAY(
    'Sign in the Client Monitoring Sheet and fills up request form for inspection of building/machinery',
    'Pay the processing fee at the City Treasurer\'s Office',
    'Receives the New Tax Declaration'
),
JSON_ARRAY(
    'Give the monitoring sheet to the client',
    'Received the required documents and check for completeness',
    'Issue Order of Payment',
    'Accept the payment',
    'Check the Official Receipt',
    'Conducts ocular inspection and prepares report',
    'Computes the Property assessment',
    'Pinning',
    'Numbering and encoding',
    'Recommending Approval and Final Approval',
    'Records and releases the New Tax Declaration'
),
TRUE),

-- Certificate of Landholding
('CLH-006', 'Certificate of Landholding',
'This certificate provides information that a particular person is the declared owner of aggregate real properties.',
'certification', 'land_holdings', 200.00, '15 Minutes',
JSON_ARRAY(
    'Duly accomplished request form',
    '1 copy of Authorization from property owner',
    '1 valid identification card',
    'Processing Fee'
),
JSON_ARRAY('Records & Documentation'),
JSON_ARRAY(
    'Sign in the Client Log Book and fills up request form',
    'Pay the required fee at the City Treasurer\'s Office',
    'Receives the Certificate of Land Holding'
),
JSON_ARRAY(
    'Give the logbook to the client',
    'Received the required authorization and check the identification card',
    'Check status of the property in computers',
    'Issue Order of Payment',
    'Accept the payment',
    'Check the Official Receipt',
    'Issue the Certificate of Land Holding',
    'Records and releases the Certificate of Land Holding'
),
TRUE),

-- Certificate of No Improvement
('CNI-009', 'Certificate of No Improvement',
'This certification shows that there is no building or any improvements erected on the lot covered by a certain tax declaration.',
'certification', 'no_improvement', 200.00, '15 Minutes',
JSON_ARRAY(
    'Duly accomplished request form',
    '1 copy of Authorization from property owner',
    '1 valid identification card',
    'Processing Fee'
),
JSON_ARRAY('Records & Documentation'),
JSON_ARRAY(
    'Sign in the Client Log Book and fills up request form',
    'Pay the required fee at the City Treasurer\'s Office',
    'Receives the Certificate of No improvement'
),
JSON_ARRAY(
    'Give the logbook to the client',
    'Received the required authorization and check the identification card',
    'Check status of the property in computers',
    'Issue Order of Payment',
    'Accept the payment',
    'Check the Official Receipt',
    'Issue the Certificate of No Improvement',
    'Records and releases the Certificate of No Improvement'
),
TRUE),

-- Certified True Copy of Tax Declaration
('CTCTD-010', 'Certified True Copy of Tax Declaration of Real Property',
'Tax declaration is a secondary proof of ownership which is issued for taxation purposes.',
'certification', 'tax_copy', 200.00, '15 Minutes',
JSON_ARRAY(
    'Duly accomplished request form',
    '1 copy of Authorization from property owner',
    '1 valid identification card',
    'Processing Fee'
),
JSON_ARRAY('Tax Declaration Services'),
JSON_ARRAY(
    'Sign in the Client Monitoring Sheet and fills up request form',
    'Pay the required fee at the City Treasurer\'s Office',
    'Receives the Certified True Copy of Tax Declaration'
),
JSON_ARRAY(
    'Give the Monitoring sheet to the client',
    'Received the required authorization and check the identification card',
    'Check status of the property in computers',
    'Issue Order of Payment',
    'Accept the payment',
    'Check the Official Receipt',
    'Issue the Certified True Copy of Tax Declaration',
    'Records and releases the Certified True Copy of Tax Declaration'
),
TRUE),

-- Certificate of No Real Property
('CNRP-011', 'Certificate of No Real Property',
'This certification provides information that as to date of its issuance no real property is declared in the name of the particular person within Iriga City.',
'certificate_of_no_property', NULL, 200.00, '15 Minutes',
JSON_ARRAY(
    'Duly accomplished request form',
    '1 copy of Authorization from property owner',
    '1 valid identification card',
    'Processing Fee'
),
JSON_ARRAY('Records & Documentation'),
JSON_ARRAY(
    'Sign in the Client Monitoring Sheet and fills up request form',
    'Pay the required fee at the City Treasurer\'s Office',
    'Receives the Certificate of No Real Property'
),
JSON_ARRAY(
    'Give the Monitoring sheet to the client',
    'Received the required authorization and check the identification card',
    'Check status of the property in computers',
    'Issue Order of Payment',
    'Accept the payment',
    'Check the Official Receipt',
    'Issue the Certificate of No Real Property',
    'Records and releases the Certificate of No Real Property'
),
TRUE),

-- History Trace Tax Declaration
('HTTD-012', 'History Trace Tax Declaration',
'It provides the chronological order of the tax declaration of a certain real property from its first assessment up to the present.',
'certification', 'traceback', 200.00, '5 Days',
JSON_ARRAY(
    'Duly accomplished request form',
    '1 copy of Authorization from property owner',
    '1 valid identification card',
    'Processing Fee'
),
JSON_ARRAY('Tax Declaration Services'),
JSON_ARRAY(
    'Sign in the Client Monitoring sheet and fills up request form',
    'Pay the required fee at the City Treasurer\'s Office',
    'Receives the Certificate of History Trace of Tax Declaration'
),
JSON_ARRAY(
    'Give the monitoring sheet to the client',
    'Received the required authorization and check the identification card',
    'Check status of the property in computers',
    'Issue Order of Payment',
    'Accept the payment',
    'Check the Official Receipt',
    'Issue the History Trace of Tax Declaration',
    'Records and releases the Certificate of History Trace of Tax Declaration'
),
TRUE);

-- 4. Create certification details table for tracking individual certificates
CREATE TABLE `transaction_certifications` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `transaction_id` INT(11) NOT NULL,
  `certificate_type` VARCHAR(100) NOT NULL,
  `certificate_name` VARCHAR(255) NOT NULL,
  `copies_requested` INT(11) DEFAULT 1,
  `fee_per_copy` DECIMAL(10,2) DEFAULT 0.00,
  `total_fee` DECIMAL(10,2) DEFAULT 0.00,
  `traceback_year` VARCHAR(50) NULL,
  `custom_description` VARCHAR(255) NULL,
  `status` ENUM('pending', 'processing', 'ready', 'released') DEFAULT 'pending',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 5. Create transaction status tracking table
CREATE TABLE `transaction_status_history` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `transaction_id` INT(11) NOT NULL,
  `previous_status` VARCHAR(50) NULL,
  `new_status` VARCHAR(50) NOT NULL,
  `changed_by` INT(11) NULL,
  `comments` TEXT NULL,
  `changed_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`changed_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 6. Update applications table to match transactions structure (for consistency)
ALTER TABLE `applications` 
ADD COLUMN `cert_types` VARCHAR(500) NULL AFTER `barangay`,
ADD COLUMN `cert_copies` JSON NULL AFTER `cert_types`,
ADD COLUMN `traceback_year` VARCHAR(50) NULL AFTER `cert_copies`,
ADD COLUMN `processing_fee` DECIMAL(10,2) DEFAULT 0.00 AFTER `traceback_year`,
MODIFY COLUMN `transaction_type` ENUM('assessment', 'certification', 'certificate_of_no_property') NOT NULL,
MODIFY COLUMN `sub_transaction` ENUM(
    'new_house', 'new_machinery', 'transfer', 'consolidation', 'segregation', 
    'reassessment', 'cancel', 'correction', 'untagging', 'undeclared',
    'tax_copy', 'no_improvement', 'land_holdings', 'taxmap', 'traceback', 'others'
) NULL;

-- 7. Create indexes for better performance
CREATE INDEX `idx_transactions_type_status` ON `transactions` (`transaction_type`, `status`);
CREATE INDEX `idx_transactions_created_status` ON `transactions` (`created_at`, `status`);
CREATE INDEX `idx_transaction_certifications_type` ON `transaction_certifications` (`certificate_type`);
CREATE INDEX `idx_transaction_status_history_date` ON `transaction_status_history` (`changed_at`);

-- 8. Insert sample data for testing
INSERT INTO `transactions` (
    `user_id`, `transaction_code`, `transaction_type`, `sub_transaction`, 
    `owner_name`, `tax_declaration_nos`, `title_number`, `unit_no`, `lot_no`, `block_no`, 
    `street`, `location`, `barangay`, `cert_types`, `cert_copies`, `traceback_year`,
    `requestor_name`, `requestor_address`, `contact_number`, `email_address`, `purpose`,
    `processing_fee`, `status`, `priority`, `created_at`
) VALUES 
(1, 'TXN202501001', 'assessment', 'transfer', 
'Juan Dela Cruz', 'TD-2024-001', 'TCT-12345', '101', '1', 'A', 
'Rizal Street', 'Downtown Area', 'SAN AGUSTIN', NULL, NULL, NULL,
'Maria Santos', '123 Main St, Iriga City', '09123456789', 'maria@email.com', 'Property transfer for inheritance',
100.00, 'pending', 'normal', NOW()),

(1, 'TXN202501002', 'certification', 'tax_copy', 
'Pedro Martinez', 'TD-2024-002', 'TCT-67890', NULL, '5', 'B', 
'Bonifacio Avenue', 'Commercial District', 'SAN MIGUEL', 'tax_copy,no_improvement', 
JSON_OBJECT('tax_copy', 2, 'no_improvement', 1), NULL,
'Ana Rodriguez', '456 Church St, Iriga City', '09987654321', 'ana@email.com', 'Bank loan requirement',
600.00, 'pending', 'normal', NOW()),

(1, 'TXN202501003', 'certificate_of_no_property', NULL, 
NULL, NULL, NULL, NULL, NULL, NULL, 
NULL, NULL, NULL, NULL, NULL, NULL,
'Carlos Reyes', '789 Market St, Iriga City', '09555123456', 'carlos@email.com', 'Employment requirement abroad',
200.00, 'pending', 'normal', NOW());

-- 9. Insert corresponding certification details
INSERT INTO `transaction_certifications` (
    `transaction_id`, `certificate_type`, `certificate_name`, `copies_requested`, 
    `fee_per_copy`, `total_fee`, `status`
) VALUES 
(2, 'tax_copy', 'Certified True Copy of Tax Declaration', 2, 200.00, 400.00, 'pending'),
(2, 'no_improvement', 'Certificate of No Improvement', 1, 200.00, 200.00, 'pending');

-- 10. Add initial status history
INSERT INTO `transaction_status_history` (
    `transaction_id`, `previous_status`, `new_status`, `comments`
) VALUES 
(1, NULL, 'pending', 'Transaction created by property owner'),
(2, NULL, 'pending', 'Certification request submitted'),
(3, NULL, 'pending', 'Certificate of No Property application received');

-- 11. Update existing data (if any) to match new structure
UPDATE `transactions` SET 
    `transaction_type` = CASE 
        WHEN `transaction_type` = 'Assessment' THEN 'assessment'
        WHEN `transaction_type` = 'Certification' THEN 'certification' 
        WHEN `transaction_type` = 'Certificate of No Property' THEN 'certificate_of_no_property'
        ELSE 'assessment'
    END,
    `sub_transaction` = CASE 
        WHEN `sub_transaction` = 'new_house' THEN 'new_house'
        WHEN `sub_transaction` = 'transfer' THEN 'transfer'
        ELSE `sub_transaction`
    END
WHERE `id` > 0;

-- 12. Add triggers for automatic status tracking
DELIMITER $$

CREATE TRIGGER `tr_transaction_status_update`
AFTER UPDATE ON `transactions`
FOR EACH ROW
BEGIN
    IF OLD.status != NEW.status THEN
        INSERT INTO `transaction_status_history` (
            `transaction_id`, `previous_status`, `new_status`, `comments`
        ) VALUES (
            NEW.id, OLD.status, NEW.status, 
            CONCAT('Status changed from ', OLD.status, ' to ', NEW.status)
        );
    END IF;
END$$

DELIMITER ;

-- 13. Create view for easy transaction reporting
CREATE VIEW `v_transaction_summary` AS
SELECT 
    t.id,
    t.transaction_code,
    t.transaction_type,
    t.sub_transaction,
    t.owner_name,
    t.requestor_name,
    t.processing_fee,
    t.status,
    t.priority,
    t.created_at,
    u.firstname AS user_firstname,
    u.lastname AS user_lastname,
    COUNT(tc.id) AS certification_count,
    SUM(tc.total_fee) AS total_certification_fees
FROM transactions t
LEFT JOIN users u ON t.user_id = u.user_id
LEFT JOIN transaction_certifications tc ON t.id = tc.transaction_id
GROUP BY t.id;

-- End of SQL script 