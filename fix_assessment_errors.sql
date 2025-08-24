-- Fix Assessment Database Issues
-- This script will clean up duplicates and fix constraints

-- 1. First, let's see what we have
SELECT 'Current assessments for property 42:' as info;
SELECT id, assessment_type, status, created_at, market_value, assessed_value 
FROM assessments 
WHERE property_id = 42 
ORDER BY created_at DESC;

-- 2. Clean up duplicate assessments for property 42
-- Keep only the most recent assessment (ID 7) and delete the older duplicates
DELETE FROM assessments WHERE id IN (4, 5, 6);

-- 3. Add unique constraint to prevent future duplicates
-- This ensures only one assessment per property per transaction per type
ALTER TABLE assessments 
ADD UNIQUE KEY unique_property_transaction_type (property_id, transaction_id, assessment_type);

-- 4. Add indexes for better performance
CREATE INDEX idx_assessments_property_status ON assessments(property_id, status);
CREATE INDEX idx_assessments_transaction ON assessments(transaction_id);
CREATE INDEX idx_assessments_created_at ON assessments(created_at);

-- 5. Update remaining assessments to have proper assessment numbers
UPDATE assessments 
SET assessment_number = CONCAT('ASS-', YEAR(created_at), '-', LPAD(property_id, 6, '0'), '-', UNIX_TIMESTAMP(created_at))
WHERE assessment_number IS NULL;

-- 6. Verify the cleanup
SELECT 'After cleanup - assessments for property 42:' as info;
SELECT id, assessment_type, status, created_at, market_value, assessed_value 
FROM assessments 
WHERE property_id = 42 
ORDER BY created_at DESC;

-- 7. Check for any other potential issues
SELECT 'Checking for other potential issues:' as info;
SELECT 'Assessments without property_id:' as check_type, COUNT(*) as count
FROM assessments WHERE property_id IS NULL
UNION ALL
SELECT 'Assessments without transaction_id:' as check_type, COUNT(*) as count
FROM assessments WHERE transaction_id IS NULL
UNION ALL
SELECT 'Assessments with invalid status:' as check_type, COUNT(*) as count
FROM assessments WHERE status NOT IN ('draft', 'pending_approval', 'approved', 'rejected', 'cancelled');

-- 8. Fix any NULL values that might cause issues
UPDATE assessments 
SET status = 'draft' 
WHERE status IS NULL OR status = '';

UPDATE assessments 
SET assessment_type = 'initial' 
WHERE assessment_type IS NULL OR assessment_type = '';

-- 9. Verify final state
SELECT 'Final verification - all assessments:' as info;
SELECT id, property_id, transaction_id, assessment_type, status, created_at
FROM assessments 
ORDER BY property_id, created_at DESC;

