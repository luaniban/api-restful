<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserStoreRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return response()->json($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserStoreRequest $request)
    {

        try {

            $data = $request->validated();

            $data['password'] = bcrypt($data['password']);
            $user = User::create($data);

            return response()->json([
                'message' => 'Usuário criado com sucesso',
                'user' => $user
            ]);
        }
        catch (\Exception $ex) {
            return response()->json("Falha ao criar o usuário");
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {

            $user = User::find($id);

            if(!$user) {
                return response()->json("Usuário não encontrado",400);
            }
            return response()->json($user);
        }
        catch (\Exception $ex) {
            return response()->json("Usuário não encontrado", 400);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
