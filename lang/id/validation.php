<?php

return [
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'email' => 'Masukkan alamat email yang valid.',
    'integer' => ':Attribute harus berupa bilangan bulat.',
    'exists' => ':Attribute yang dipilih tidak tersedia.',
    'unique' => ':Attribute sudah digunakan.',
    'regex' => ':Attribute hanya boleh berisi huruf A–Z, angka, dan tanda hubung.',
    'max' => [
        'numeric' => ':Attribute maksimal :max.',
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'min' => ['numeric' => ':Attribute minimal :min.'],
    'attributes' => [
        'category_id' => 'kategori',
        'description' => 'deskripsi',
        'email' => 'email',
        'name' => 'nama',
        'password' => 'kata sandi',
        'price' => 'harga',
        'q' => 'kata kunci',
        'sku' => 'SKU',
        'stock' => 'stok',
    ],
];
