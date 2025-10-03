<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('
            CREATE TABLE IF NOT EXISTS schedules (
                id BIGSERIAL,

                description VARCHAR(255) DEFAULT NULL,

                start_date DATE NOT NULL,
                end_date DATE NOT NULL,
                start_time TIME NOT NULL,
                end_time TIME NOT NULL,
                break_start TIME DEFAULT NULL,
                break_end TIME DEFAULT NULL,
                days_of_week JSONB NOT NULL,
                quant INT DEFAULT 30,

                auto_confirm BOOLEAN DEFAULT FALSE,
                exclude_days_off BOOLEAN DEFAULT FALSE,

                user_id BIGSERIAL REFERENCES users (id),

                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT NULL,
                deleted_at TIMESTAMP DEFAULT NULL,

                PRIMARY KEY (id, start_date)
            ) PARTITION BY RANGE (start_date);
        ');

        DB::statement("
            CREATE TABLE IF NOT EXISTS schedules_2025
            PARTITION OF schedules
            FOR VALUES FROM ('2025-01-01') TO ('2025-12-31');
        ");

        DB::statement('
            CREATE TABLE IF NOT EXISTS schedule_exceptions (
                id BIGSERIAL,

                start_date DATE NOT NULL,
                end_date DATE NOT NULL,
                start_time TIME NOT NULL,
                end_time TIME NOT NULL,

                description VARCHAR(255) DEFAULT NULL,

                user_id BIGSERIAL REFERENCES users (id),
                schedule_id BIGSERIAL NOT NULL,

                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT NULL,
                deleted_at TIMESTAMP DEFAULT NULL,

                PRIMARY KEY (id, start_date)
            ) PARTITION BY RANGE (start_date);
        ');

        DB::statement('CREATE UNIQUE INDEX idx_schedule_exceptions_start_date ON schedule_exceptions (user_id, start_date, start_time);');
        DB::statement('CREATE UNIQUE INDEX idx_schedule_exceptions_schedule ON schedule_exceptions (schedule_id, start_date, start_time);');

        DB::statement("
            CREATE TABLE IF NOT EXISTS schedule_exceptions_2025
            PARTITION OF schedule_exceptions
            FOR VALUES FROM ('2025-01-01') TO ('2025-12-31');
        ");
    }
};
