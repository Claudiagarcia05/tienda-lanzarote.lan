<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up() {
            Schema::create('articulos', function (Blueprint $table) {
                $table->id();
                $table->string('titulo');
                $table->text('descripcion');
                $table->decimal('precio', 8, 2);
                $table->string('lugar_compra', 2);
                $table->date('fecha_compra')->default(DB::raw('CURRENT_DATE'));
                $table->timestamps();
            });
        }

        public function down(): void {
            Schema::dropIfExists('articulos');
        }
    };