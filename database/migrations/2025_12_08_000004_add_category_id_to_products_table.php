<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            // Add category_id foreign key
            $table->foreignId('category_id')->nullable()->after('id')->constrained()->onDelete('cascade');
            
            // We'll keep the old 'category' column for now for backwards compatibility
            // You can remove it later after data migration
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
    }
};
