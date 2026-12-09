<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $name = trim((string) $request->input('name'));
        $request->merge(['name' => $name]);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:100'],
        ], [
            'name.required' => 'Nama kategori wajib diisi!',
            'name.max' => 'Nama kategori maksimal 100 karakter!',
        ]);

        $validator->after(function ($v) use ($name) {
            if ($name !== '' && Categorie::whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->exists()) {
                $v->errors()->add('name', 'Kategori tersebut sudah ada!');
            }
        });

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $validator->errors()->first('name'),
                    'errors' => $validator->errors(),
                ], 422);
            }

            return redirect()->to(route('admin.dashboard') . '#produk')
                ->withErrors($validator, 'kategori')
                ->withInput();
        }

        $category = Categorie::create(['name' => $name]);

        if ($request->expectsJson()) {
            return response()->json([
                'category' => ['id' => $category->id, 'name' => $category->name],
                'message' => 'Kategori berhasil ditambahkan.',
            ], 201);
        }

        return redirect()->to(route('admin.dashboard') . '#produk')
            ->with('pesan_produk', 'Kategori "' . $category->name . '" berhasil ditambahkan.');
    }
}
