<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class RegisterController extends BaseController
{
    public function signUp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'emailPengguna' => 'required|email',
            'passwordPengguna' => 'required',
            'confirmPassword' => 'required|same:passwordPengguna',
            'cekRobot' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $input = $request->all();
        $input['passwordPengguna'] = bcrypt($input['passwordPengguna']);
        $pengguna = Pengguna::create($input);
        $success['token'] =  $pengguna->createToken($request->device_name)->plainTextToken;
        $success['namaPengguna'] =  $pengguna->namaPengguna;

        return $this->sendResponse($success, 'User register successfully.');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'emailPengguna' => 'required|email',
            'passwordPengguna' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $pengguna = Pengguna::where('email', $request->email)->first();

        if (!$pengguna || !Hash::check($request->password, $pengguna->password)) {
            throw ValidationException::withMessages([
                'emailPengguna' => ['The provided credentials are incorrect.'],
            ]);
        }

        $success['token'] =  $pengguna->createToken($request->device_name)->plainTextToken;
        $success['namaPengguna'] =  $pengguna->namaPengguna;

        return $this->sendResponse($success, 'User login successfully.');
    }
}
