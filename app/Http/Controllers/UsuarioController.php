<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsuarioRequest;
use App\Models\Permiso;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(): View
    {
        return view('usuarios.index', [
            'usuarios' => User::with('rol')->withCount('permisos')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->formulario((new User)->forceFill(['activo' => true]));
    }

    public function store(UsuarioRequest $request): RedirectResponse
    {
        $this->guardar(new User, $request);

        return redirect()->route('usuarios.index')->with('exito', 'El usuario se creó.');
    }

    public function edit(User $usuario): View
    {
        return $this->formulario($usuario);
    }

    public function update(UsuarioRequest $request, User $usuario): RedirectResponse
    {
        $this->guardar($usuario, $request);

        return redirect()->route('usuarios.index')->with('exito', 'Los cambios se guardaron.');
    }

    private function formulario(User $usuario): View
    {
        return view('usuarios.formulario', [
            'usuario' => $usuario,
            'roles' => Rol::orderBy('nombre')->pluck('nombre', 'id'),
            'permisos' => Permiso::orderBy('descripcion')->get(),
            'asignados' => $usuario->exists ? $usuario->permisos()->pluck('permisos.id')->all() : [],
        ]);
    }

    private function guardar(User $usuario, UsuarioRequest $request): void
    {
        $datos = $request->safe()->only(['name', 'email', 'rol_id', 'activo']);

        if ($request->filled('password')) {
            $datos['password'] = $request->validated('password');
        }

        DB::transaction(function () use ($usuario, $datos, $request): void {
            $usuario->forceFill($datos)->save();
            $usuario->permisos()->sync($request->validated('permisos', []));
        });
    }
}
