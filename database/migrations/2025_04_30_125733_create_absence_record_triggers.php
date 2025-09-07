<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up(): void
    {
        DB::unprepared('
            CREATE TRIGGER trg_absence_insert
            AFTER INSERT ON absence_record
            FOR EACH ROW
            BEGIN
                INSERT INTO absenceHistorique (
                    absence_id,
                    operation,
                    child_id,
                    teacher_id,
                    performed_at
                )
                VALUES (
                    NEW.id,
                    "insert",
                    NEW.child_id,
                    NEW.teacher_id,
                    NOW()
                );
            END;

            CREATE TRIGGER trg_absence_update
            AFTER UPDATE ON absence_record
            FOR EACH ROW
            BEGIN
                INSERT INTO absenceHistorique (
                    absence_id,
                    operation,
                    child_id,
                    teacher_id,
                    performed_at
                )
                VALUES (
                    NEW.id,
                    "update",
                    NEW.child_id,
                    NEW.teacher_id,
                    NOW()
                );
            END;

            CREATE TRIGGER trg_absence_delete
            AFTER DELETE ON absence_record
            FOR EACH ROW
            BEGIN
                INSERT INTO absenceHistorique (
                    absence_id,
                    operation,
                    child_id,
                    teacher_id,
                    performed_at
                )
                VALUES (
                    OLD.id,
                    "delete",
                    OLD.child_id,
                    OLD.teacher_id,
                    NOW()
                );
            END;
        ');
    }

    public function down(): void
    {
        DB::unprepared('
            DROP TRIGGER IF EXISTS trg_absence_insert;
            DROP TRIGGER IF EXISTS trg_absence_update;
            DROP TRIGGER IF EXISTS trg_absence_delete;
        ');
    }
};


