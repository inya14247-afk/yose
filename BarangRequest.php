<?php


namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;


class BarangRequest extends FormRequest
{
public function authorize(): bool
{
// pastikan route dilindungi middleware auth sehingga cukup true
return true;
}


public function rules(): array
{
$rules = [
'nama' => 'required|string|max:255',
'kode' => 'required|string|max:50',
'harga' => 'required|numeric|min:0',
'qty' => 'required|integer|min:0',
];


// saat update, mungkin abaikan unique pada record sendiri — jika menggunakan unique
if ($this->method() === 'PUT' || $this->method() === 'PATCH') {
$id = $this->route('barang'); // pastikan route parameter name
$rules['kode'] = 'required|string|max:50|unique:barangs,kode,' . $id;
} else {
$rules['kode'] .= '|unique:barangs,kode';
}


return $rules;
}
}