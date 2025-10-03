<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            CREATE TABLE IF NOT EXISTS appointments (
                id BIGSERIAL,
                start_time TIMESTAMP NOT NULL,
                end_time TIMESTAMP NOT NULL,

                status VARCHAR(50) DEFAULT 'pending',

                vendor_id BIGSERIAL REFERENCES users (id) NOT NULL,
                client_id BIGINT REFERENCES users (id) NOT NULL,
                service_id BIGINT REFERENCES services (id) NOT NULL,

                comment TEXT DEFAULT NULL,
                vendor_comment TEXT DEFAULT NULL,
                phone VARCHAR(20) DEFAULT NULL,

                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT NULL,
                deleted_at TIMESTAMP DEFAULT NULL,

                PRIMARY KEY (id, start_time)
            ) PARTITION BY RANGE (start_time);
        ");

        DB::statement('CREATE UNIQUE INDEX idx_appointments_staff_time ON appointments (vendor_id, start_time, client_id, status);');

        DB::statement("
            CREATE TABLE IF NOT EXISTS appointments_2025
            PARTITION OF appointments
            FOR VALUES FROM ('2025-01-01') TO ('2025-12-31');
        ");
    }
};
