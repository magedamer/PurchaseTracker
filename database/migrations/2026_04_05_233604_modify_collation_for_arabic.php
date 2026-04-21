<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Set database default charset to utf8mb4 for full Arabic support
        $this->alterTablesCollation();
    }
    
    private function alterTablesCollation()
    {
        // Alter purchases table
        Schema::table('purchases', function (Blueprint $table) {
            $table->string('item_name')->collation('utf8mb4_unicode_ci')->change();
            $table->text('description')->collation('utf8mb4_unicode_ci')->nullable()->change();
            $table->string('store_name')->collation('utf8mb4_unicode_ci')->nullable()->change();
        });
        
        // Alter categories table
        Schema::table('categories', function (Blueprint $table) {
            $table->string('name')->collation('utf8mb4_unicode_ci')->change();
        });
        
        // Alter users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->collation('utf8mb4_unicode_ci')->change();
        });
    }
    
    public function down()
    {
        // Revert changes if needed
    }
};