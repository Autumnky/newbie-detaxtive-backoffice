<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * เปิด RLS โดยไม่มี policy เพื่อปิดการอ่าน/เขียนผ่าน Supabase Data API (role anon, authenticated)
     * Laravel เชื่อมต่อด้วยบัญชีเจ้าของตาราง จึงไม่ถูกจำกัด
     */
    public function up(): void
    {
        $this->setRowLevelSecurity('ENABLE');
    }

    public function down(): void
    {
        $this->setRowLevelSecurity('DISABLE');
    }

    private function setRowLevelSecurity(string $action): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::unprepared(<<<SQL
            DO \$\$
            DECLARE
                target record;
            BEGIN
                FOR target IN
                    SELECT schemaname, tablename
                    FROM pg_tables
                    WHERE schemaname = current_schema() AND tableowner = current_user
                LOOP
                    EXECUTE format('ALTER TABLE %I.%I {$action} ROW LEVEL SECURITY', target.schemaname, target.tablename);
                END LOOP;
            END
            \$\$;
            SQL);
    }
};
