<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEnhancedTaxMappingTables extends Migration
{
    public function up()
    {
        // 1. Administrative Divisions Table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'code' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'unique' => true,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'type' => [
                'type' => 'ENUM',
                'constraint' => ['province', 'municipality', 'barangay', 'section', 'zone', 'subdivision'],
            ],
            'parent_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'geometry' => [
                'type' => 'GEOMETRY',
                'null' => true,
            ],
            'area_sqm' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'null' => true,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default' => 'active',
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
                'on_update' => 'CURRENT_TIMESTAMP',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('code');
        $this->forge->addKey('type');
        $this->forge->addKey('parent_id');
        $this->forge->createTable('administrative_divisions');

        // 2. Property Owners Table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 200,
            ],
            'address' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'contact_number' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
                'null' => true,
            ],
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'id_type' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'id_number' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'tin' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'owner_type' => [
                'type' => 'ENUM',
                'constraint' => ['individual', 'corporation', 'government', 'cooperative', 'association'],
                'default' => 'individual',
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default' => 'active',
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
                'on_update' => 'CURRENT_TIMESTAMP',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('name');
        $this->forge->addKey('owner_type');
        $this->forge->createTable('property_owners');

        // 3. Enhanced Parcels Table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'pin' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'unique' => true,
            ],
            'td_no' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'unique' => true,
                'null' => true,
            ],
            'owner_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'province_code' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
            ],
            'municipality_code' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
            ],
            'barangay_code' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
            ],
            'section_code' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
            ],
            'parcel_number' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
            ],
            'lot_number' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'block_number' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'survey_number' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'title_number' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'geometry' => [
                'type' => 'GEOMETRY',
                'null' => false,
            ],
            'area_sqm' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'perimeter_m' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'null' => true,
            ],
            'land_use' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'zoning_classification' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'property_type' => [
                'type' => 'ENUM',
                'constraint' => ['residential', 'commercial', 'industrial', 'agricultural', 'institutional', 'recreational', 'other'],
            ],
            'market_value' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'assessed_value' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'assessment_level' => [
                'type' => 'DECIMAL',
                'constraint' => '5,2',
            ],
            'tax_amount' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'payment_status' => [
                'type' => 'ENUM',
                'constraint' => ['paid', 'unpaid', 'partial', 'delinquent'],
                'default' => 'unpaid',
            ],
            'last_payment_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'years_unpaid' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'delinquent_amount' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'default' => 0,
            ],
            'street_address' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'boundaries_north' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'boundaries_south' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'boundaries_east' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'boundaries_west' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'year_constructed' => [
                'type' => 'YEAR',
                'null' => true,
            ],
            'building_area_sqm' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'null' => true,
            ],
            'no_of_floors' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
            ],
            'property_images' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'documents' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'remarks' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['active', 'inactive', 'disputed', 'consolidated', 'subdivided'],
                'default' => 'active',
            ],
            'mapped_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'verified_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'verified_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
                'on_update' => 'CURRENT_TIMESTAMP',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('pin');
        $this->forge->addKey('td_no');
        $this->forge->addKey('owner_id');
        $this->forge->addKey(['province_code', 'municipality_code', 'barangay_code']);
        $this->forge->addKey('payment_status');
        $this->forge->addKey('land_use');
        $this->forge->addKey('property_type');
        $this->forge->createTable('parcels');

        // 4. Parcel History Table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'parcel_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'pin' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'td_no' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'owner_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'geometry' => [
                'type' => 'GEOMETRY',
            ],
            'area_sqm' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'market_value' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'assessed_value' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'change_type' => [
                'type' => 'ENUM',
                'constraint' => ['create', 'update', 'delete', 'subdivision', 'consolidation', 'ownership_transfer'],
            ],
            'change_reason' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'changed_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'changed_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
            ],
            'version_number' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 1,
            ],
            'approval_status' => [
                'type' => 'ENUM',
                'constraint' => ['pending', 'approved', 'rejected'],
                'default' => 'pending',
            ],
            'approved_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'approved_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('parcel_id');
        $this->forge->addKey('change_type');
        $this->forge->addKey('changed_at');
        $this->forge->createTable('parcel_history');

        // 5. Tax Payments Table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'parcel_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'pin' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'td_no' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'tax_year' => [
                'type' => 'YEAR',
            ],
            'basic_tax' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'sez_tax' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'default' => 0,
            ],
            'penalty' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'default' => 0,
            ],
            'interest' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'default' => 0,
            ],
            'total_amount' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'payment_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'or_number' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'payment_status' => [
                'type' => 'ENUM',
                'constraint' => ['paid', 'unpaid', 'partial'],
                'default' => 'unpaid',
            ],
            'paid_amount' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'default' => 0,
            ],
            'balance' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'default' => 0,
            ],
            'discount' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'default' => 0,
            ],
            'payment_method' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'collector_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
                'on_update' => 'CURRENT_TIMESTAMP',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('parcel_id');
        $this->forge->addKey('pin');
        $this->forge->addKey('tax_year');
        $this->forge->addKey('payment_status');
        $this->forge->addKey('payment_date');
        $this->forge->createTable('tax_payments');

        // 6. Property Images Table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'parcel_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'image_type' => [
                'type' => 'ENUM',
                'constraint' => ['property_photo', 'building_front', 'building_interior', 'lot_sketch', 'survey_plan', 'title_document', 'tax_declaration', 'other'],
            ],
            'filename' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'original_filename' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'file_path' => [
                'type' => 'VARCHAR',
                'constraint' => 500,
            ],
            'file_size' => [
                'type' => 'BIGINT',
                'constraint' => 20,
            ],
            'file_type' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'file_hash' => [
                'type' => 'VARCHAR',
                'constraint' => 64,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'coordinates' => [
                'type' => 'POINT',
                'null' => true,
            ],
            'taken_date' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'uploaded_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'is_public' => [
                'type' => 'BOOLEAN',
                'default' => false,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['active', 'archived', 'deleted'],
                'default' => 'active',
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
                'on_update' => 'CURRENT_TIMESTAMP',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('parcel_id');
        $this->forge->addKey('image_type');
        $this->forge->addKey('status');
        $this->forge->createTable('property_images');

        // 7. Audit Logs Table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'table_name' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'record_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'action' => [
                'type' => 'ENUM',
                'constraint' => ['create', 'read', 'update', 'delete', 'login', 'logout'],
            ],
            'old_values' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'new_values' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'ip_address' => [
                'type' => 'VARCHAR',
                'constraint' => 45,
                'null' => true,
            ],
            'user_agent' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addKey(['table_name', 'record_id']);
        $this->forge->addKey('action');
        $this->forge->addKey('created_at');
        $this->forge->createTable('audit_logs');

        // 8. Thematic Maps Table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'type' => [
                'type' => 'ENUM',
                'constraint' => ['land_use', 'payment_status', 'assessed_value', 'market_value', 'ownership_type', 'delinquency', 'tax_collection', 'zoning', 'building_type'],
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'legend_config' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'style_config' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'created_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'is_public' => [
                'type' => 'BOOLEAN',
                'default' => false,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default' => 'active',
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
                'on_update' => 'CURRENT_TIMESTAMP',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('type');
        $this->forge->addKey('created_by');
        $this->forge->addKey('status');
        $this->forge->createTable('thematic_maps');

        // Add Foreign Key Constraints
        $this->forge->addForeignKey('owner_id', 'property_owners', 'id', 'CASCADE', 'CASCADE');
        $this->db->query('ALTER TABLE `parcels` ADD CONSTRAINT `fk_parcels_owner` FOREIGN KEY (`owner_id`) REFERENCES `property_owners`(`id`) ON DELETE CASCADE ON UPDATE CASCADE');

        $this->db->query('ALTER TABLE `parcel_history` ADD CONSTRAINT `fk_history_parcel` FOREIGN KEY (`parcel_id`) REFERENCES `parcels`(`id`) ON DELETE CASCADE ON UPDATE CASCADE');
        $this->db->query('ALTER TABLE `parcel_history` ADD CONSTRAINT `fk_history_owner` FOREIGN KEY (`owner_id`) REFERENCES `property_owners`(`id`) ON DELETE CASCADE ON UPDATE CASCADE');
        $this->db->query('ALTER TABLE `parcel_history` ADD CONSTRAINT `fk_history_changed_by` FOREIGN KEY (`changed_by`) REFERENCES `users`(`user_id`) ON DELETE SET NULL ON UPDATE CASCADE');

        $this->db->query('ALTER TABLE `tax_payments` ADD CONSTRAINT `fk_payments_parcel` FOREIGN KEY (`parcel_id`) REFERENCES `parcels`(`id`) ON DELETE CASCADE ON UPDATE CASCADE');

        $this->db->query('ALTER TABLE `property_images` ADD CONSTRAINT `fk_images_parcel` FOREIGN KEY (`parcel_id`) REFERENCES `parcels`(`id`) ON DELETE CASCADE ON UPDATE CASCADE');
        $this->db->query('ALTER TABLE `property_images` ADD CONSTRAINT `fk_images_uploader` FOREIGN KEY (`uploaded_by`) REFERENCES `users`(`user_id`) ON DELETE SET NULL ON UPDATE CASCADE');

        $this->db->query('ALTER TABLE `audit_logs` ADD CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE ON UPDATE CASCADE');

        $this->db->query('ALTER TABLE `thematic_maps` ADD CONSTRAINT `fk_thematic_creator` FOREIGN KEY (`created_by`) REFERENCES `users`(`user_id`) ON DELETE CASCADE ON UPDATE CASCADE');

        // Add Spatial Indexes
        $this->db->query('ALTER TABLE `administrative_divisions` ADD SPATIAL INDEX `idx_admin_geometry` (`geometry`)');
        $this->db->query('ALTER TABLE `parcels` ADD SPATIAL INDEX `idx_parcel_geometry` (`geometry`)');
        $this->db->query('ALTER TABLE `parcel_history` ADD SPATIAL INDEX `idx_history_geometry` (`geometry`)');
        $this->db->query('ALTER TABLE `property_images` ADD SPATIAL INDEX `idx_image_coordinates` (`coordinates`)');

        // Insert Initial Administrative Divisions for Iriga City
        $this->insertIrigaAdministrativeDivisions();
    }

    public function down()
    {
        // Drop tables in reverse order to avoid foreign key conflicts
        $this->forge->dropTable('thematic_maps', true);
        $this->forge->dropTable('audit_logs', true);
        $this->forge->dropTable('property_images', true);
        $this->forge->dropTable('tax_payments', true);
        $this->forge->dropTable('parcel_history', true);
        $this->forge->dropTable('parcels', true);
        $this->forge->dropTable('property_owners', true);
        $this->forge->dropTable('administrative_divisions', true);
    }

    private function insertIrigaAdministrativeDivisions()
    {
        // Insert Province
        $this->db->query("INSERT INTO administrative_divisions (code, name, type, parent_id, description, status) VALUES ('046', 'Camarines Sur', 'province', NULL, 'Province of Camarines Sur', 'active')");

        // Insert Municipality
        $this->db->query("INSERT INTO administrative_divisions (code, name, type, parent_id, description, status) VALUES ('046-20', 'Iriga City', 'municipality', 1, 'Independent Component City of Iriga', 'active')");

        // Insert Barangays with proper codes
        $barangays = [
            ['001', 'Antipolo', '04'],
            ['002', 'Cristo Rey', '04'],
            ['003', 'Del Rosario', '02'],
            ['004', 'Francia', '01'],
            ['005', 'La Anunciacion', '02'],
            ['006', 'La Medalla', '03'],
            ['007', 'La Purisima', '02'],
            ['008', 'La Trinidad', '03'],
            ['009', 'Niño Jesus', '04'],
            ['010', 'Perpetual Help', '04'],
            ['011', 'Sagrada', '04'],
            ['012', 'Salvacion', '03'],
            ['013', 'Santiago', '02'],
            ['014', 'San Agustin', '01'],
            ['015', 'San Andres', '04'],
            ['016', 'San Antonio', '03'],
            ['017', 'San Francisco', '01'],
            ['018', 'San Isidro', '01'],
            ['019', 'San Jose', '01'],
            ['020', 'San Juan', '02'],
            ['021', 'San Miguel', '01'],
            ['022', 'San Nicolas', '01'],
            ['023', 'San Pedro', '04'],
            ['024', 'San Ramon', '04'],
            ['025', 'San Rafael', '04'],
            ['026', 'San Roque', '01'],
            ['027', 'San Vicente Norte', '04'],
            ['028', 'San Vicente Sur', '03'],
            ['029', 'Sta. Cruz Norte', '04'],
            ['030', 'Sta. Cruz Sur', '03'],
            ['031', 'Sta. Elena', '02'],
            ['032', 'Sta. Isabel', '04'],
            ['033', 'Sta. Maria', '04'],
            ['034', 'Sta. Teresita', '04'],
            ['035', 'Sto. Domingo', '02'],
            ['036', 'Sto. Niño', '03']
        ];

        foreach ($barangays as $barangay) {
            $this->db->query("INSERT INTO administrative_divisions (code, name, type, parent_id, description, status) VALUES ('046-20-{$barangay[0]}', '{$barangay[1]}', 'barangay', 2, 'Barangay {$barangay[1]} - District {$barangay[2]}', 'active')");
        }
    }
}