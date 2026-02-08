<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;

    class Articulo extends Model {
        use HasFactory;

        protected $fillable = [
            'titulo',
            'descripcion',
            'precio',
            'lugar_compra',
            'fecha_compra',
            'user_id'
        ];

        protected $casts = [
            'precio' => 'decimal:2',
            'fecha_compra' => 'date'
        ];

        public function getLugarCompraNombreAttribute() {
            $lugares = [
                "01" => "Arrecife",
                "02" => "Puerto del Carmen",
                "03" => "Playa Blanca",
                "04" => "Costa Teguise",
                "05" => "Puerto Calero",
                "06" => "Playa Honda",
                "07" => "Famara",
                "08" => "Orzola",
                "09" => "Yaiza"
            ];

            return $lugares[$this->lugar_compra] ?? 'Desconocido';
        }

        public function getPrecioFormateadoAttribute() {

            return number_format($this->precio, 2) . ' €';
        }

        public function getFechaCompraFormateadaAttribute() {

            return $this->fecha_compra->format('d/m/Y');
        }

        public function scopePorLugar($query, $lugar) {

            return $query->where('lugar_compra', $lugar);
        }

        public function scopePrecioMayorQue($query, $precio) {

            return $query->where('precio', '>', $precio);
        }

        public function scopePrecioMenorQue($query, $precio) {

            return $query->where('precio', '<', $precio);
        }

        public function scopeOrdenarPorPrecioAsc($query) {

            return $query->orderBy('precio', 'asc');
        }

        public function scopeOrdenarPorPrecioDesc($query) {

            return $query->orderBy('precio', 'desc');
        }

        public function scopeOrdenarPorFechaReciente($query) {

            return $query->orderBy('fecha_compra', 'desc');
        }

        public function user() {
            
            return $this->belongsTo(User::class);
        }
    }