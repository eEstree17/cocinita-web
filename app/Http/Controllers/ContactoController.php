<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactoController extends Controller
{
    public function enviar(Request $request)
    {
        // Validaciones del lado del servidor
        $request->validate([
            'nombre' => 'required|string|min:3|max:100|regex:/^[a-zA-ZáéíóúñÁÉÍÓÚÑ\s]+$/',
            'email' => 'required|email|max:100',
            'telefono' => 'nullable|string|size:10|regex:/^\d+$/',
            'asunto' => 'required|string|in:reservacion,queja,informacion,trabajo,otro',
            'mensaje' => 'required|string|min:10|max:1000',
        ], [
            'nombre.required' => 'El nombre es obligatorio',
            'nombre.regex' => 'El nombre solo puede contener letras y espacios',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres',
            'email.required' => 'El correo electrónico es obligatorio',
            'email.email' => 'Ingresa un correo electrónico válido',
            'telefono.size' => 'El teléfono debe tener exactamente 10 dígitos',
            'telefono.regex' => 'El teléfono solo debe contener números',
            'asunto.required' => 'Debes seleccionar un asunto',
            'mensaje.required' => 'El mensaje es obligatorio',
            'mensaje.min' => 'El mensaje debe tener al menos 10 caracteres',
        ]);

        // Aquí puedes guardar en BD o enviar correo
        // Por ahora solo registramos en log
        Log::info('Mensaje de contacto recibido:', [
            'nombre' => $request->nombre,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'asunto' => $request->asunto,
            'mensaje' => $request->mensaje,
        ]);

        // TODO: Enviar correo electrónico (opcional)
        // Mail::to('info@cocinitatany.com')->send(new ContactoMailable($request->all()));

        return response()->json([
            'success' => true,
            'message' => 'Mensaje enviado correctamente'
        ]);
    }
}