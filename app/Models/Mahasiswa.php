<?php

namespace App\Models;

class Mahasiswa
{
    public function __construct(
        public string $nama,
        public string $nim
    ) {}

    public function simpanKeSession(): void
    {
        session([
            'nama' => $this->nama,
            'nim'  => $this->nim,
        ]);
    }

    public static function dariSession(): ?self
    {
        if (!session()->has('nama') || !session()->has('nim')) {
            return null;
        }

        return new self(session('nama'), session('nim'));
    }

    public static function hapusDariSession(): void
    {
        session()->forget(['nama', 'nim']);
    }
}
