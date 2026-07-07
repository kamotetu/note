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
        Schema::create('papers', function (Blueprint $table) {
            $table->id();
            $table->integer('local_id')
                ->nullable()
                ->index()
                ->comment('バージョン管理用id');
            $table->foreignId('label_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete()
                ->comment('ラベルid');
            $table->string('title')
                ->nullable()
                ->comment('書類タイトル');
            $table->longText('html')
                ->nullable()
                ->comment('quill用');
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete()
                ->index();
            $table->integer('rank')
                ->comment('順番');
            $table->integer('version')
                ->default(1)
                ->comment('バージョン');
            $table->boolean('is_dirty')
                ->default(true)
                ->comment('前回バージョンからコンテンツの変更があったかどうか');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('papers');
    }
};
