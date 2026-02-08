<?php

    namespace App\Http\Controllers;

    use App\Models\Articulo;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Gate;

    class ArticuloController extends Controller {
        public function index() {
            if (!Auth::check()) {

                return redirect()->route('login');
            }

            if (Auth::user()->isAdmin()) {
                $articulos = Articulo::all();
            } else {
                $articulos = Articulo::where('user_id', Auth::id())->get();
            }
            
            return view('articulos.index', compact('articulos'));
        }

        public function create() {
            if (!Auth::check()) {

                return redirect()->route('login');
            }

            $centroTuristicosLanzarote = [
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
            
            return view('articulos.create', compact('centroTuristicosLanzarote'));
        }

        public function store(Request $request) {
            if (!Auth::check()) {

                return redirect()->route('login');
            }

            $request->validate([
                'titulo' => 'required|string|max:100',
                'descripcion' => 'required|string',
                'precio' => 'required|numeric|min:0',
                'lugar_compra' => 'required|string|size:2'
            ]);

            Articulo::create([
                'titulo' => $request->titulo,
                'descripcion' => $request->descripcion,
                'precio' => $request->precio,
                'lugar_compra' => $request->lugar_compra,
                'fecha_compra' => now(),
                'user_id' => Auth::id()
            ]);

            return redirect()->route('articulos.index')
                            ->with('success', 'Artículo creado correctamente');
        }

        public function show(Articulo $articulo) {
            $centroTuristicosLanzarote = [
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
            
            return view('articulos.show', compact('articulo', 'centroTuristicosLanzarote'));
        }

        public function edit(Articulo $articulo) {
            if (!Auth::check()) {

                return redirect()->route('login');
            }

            if (Gate::denies('update', $articulo)) {
                abort(403, 'No tienes permiso para editar este artículo');
            }

            $centroTuristicosLanzarote = [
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
            
            return view('articulos.edit', compact('articulo', 'centroTuristicosLanzarote'));
        }

        public function update(Request $request, Articulo $articulo) {
            if (!Auth::check()) {
                return redirect()->route('login');

            }

            if (Gate::denies('update', $articulo)) {
                abort(403, 'No tienes permiso para editar este artículo');
            }

            $request->validate([
                'titulo' => 'required|string|max:100',
                'descripcion' => 'required|string',
                'precio' => 'required|numeric|min:0',
                'lugar_compra' => 'required|string|size:2'
            ]);

            $articulo->update($request->all());

            return redirect()->route('articulos.index')
                            ->with('success', 'Artículo actualizado correctamente');
        }

        public function destroy(Articulo $articulo) {
            if (!Auth::check()) {

                return redirect()->route('login');
            }

            if (Gate::denies('delete', $articulo)) {
                abort(403, 'No tienes permiso para eliminar este artículo');
            }

            $articulo->delete();
            
            return redirect()->route('articulos.index')
                            ->with('success', 'Artículo eliminado correctamente');
        }
    }