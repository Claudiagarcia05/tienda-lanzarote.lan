<?php

    namespace App\Policies;

    use App\Models\Articulo;
    use App\Models\User;

    class ArticuloPolicy {
        public function viewFechaCompra(User $user, Articulo $articulo = null) {

            return $user->role === 'admin';
        }

        public function before(User $user, $ability) {
            if ($user->role === 'admin') {

                return true;
            }
        }

        public function view(User $user, Articulo $articulo) {

            return true;
        }

        public function create(User $user) {

            return true;
        }

        public function update(User $user, Articulo $articulo) {

            return $user->id === $articulo->user_id || $user->role === 'admin';
        }

        public function delete(User $user, Articulo $articulo) {
            
            return $user->id === $articulo->user_id || $user->role === 'admin';
        }
    }