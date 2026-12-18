<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE enquiries MODIFY product_id BIGINT UNSIGNED NULL');
        DB::statement('ALTER TABLE enquiries DROP FOREIGN KEY enquiries_product_id_foreign');
        DB::statement('ALTER TABLE enquiries ADD CONSTRAINT enquiries_product_id_foreign FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE enquiries DROP FOREIGN KEY enquiries_product_id_foreign');
        DB::statement('ALTER TABLE enquiries MODIFY product_id BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE enquiries ADD CONSTRAINT enquiries_product_id_foreign FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE');
    }
};
