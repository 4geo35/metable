<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('metas', function (Blueprint $table) {
            $table->unsignedBigInteger("image_id")
                ->nullable()
                ->after("id");

            $table->string("name")->nullable()->change();
            $table->text("content")->nullable()->change();
        });

        DB::table("metas")
            ->where(function ($q) {
                $q->where("name", "empty")->orWhere("content", "empty");
            })
            ->update([
                "name"    => DB::raw("NULLIF(`name`, 'empty')"),
                "content" => DB::raw("NULLIF(`content`, 'empty')"),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table("metas")
            ->where(function ($q) {
                $q->whereNull("name")->orWhereNull("content");
            })
            ->update([
                "name"    => DB::raw("IFNULL(`name`, 'empty')"),
                "content" => DB::raw("IFNULL(`content`, 'empty')"),
            ]);

        Schema::table('metas', function (Blueprint $table) {
            $table->dropColumn("image_id");
            $table->string("name")->nullable(false)->change();
            $table->text("content")->nullable(false)->change();
        });
    }
};
