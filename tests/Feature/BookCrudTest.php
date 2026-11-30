<?php

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use Database\Seeders\BukuSeeder;
use Database\Seeders\KategoriSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('books can be created updated and deleted through the resource routes', function () {
    $kategori = Kategori::create(['nama' => 'Basis Data']);
    $this->actingAs(User::factory()->create());

    $this->get(route('buku.index'))
        ->assertOk()
        ->assertSee('Daftar Buku');

    $this->post(route('buku.store'), [
        'kode' => 'BK003',
        'judul' => 'Pengantar SQL',
        'kategori_id' => $kategori->id,
    ])->assertRedirect(route('buku.index'));

    $buku = Buku::where('kode', 'BK003')->firstOrFail();
    $this->assertSame('Basis Data', $buku->kategori->nama);

    $this->put(route('buku.update', $buku), [
        'kode' => 'BK003',
        'judul' => 'SQL Dasar',
        'kategori_id' => $kategori->id,
    ])->assertRedirect(route('buku.index'));

    $this->assertDatabaseHas('bukus', [
        'id' => $buku->id,
        'judul' => 'SQL Dasar',
    ]);

    $this->delete(route('buku.destroy', $buku))
        ->assertRedirect(route('buku.index'));

    $this->assertDatabaseMissing('bukus', ['id' => $buku->id]);
});

test('book validation rejects duplicate codes and missing required data', function () {
    $kategori = Kategori::create(['nama' => 'Basis Data']);
    $this->actingAs(User::factory()->create());
    Buku::create([
        'kode' => 'BK001',
        'judul' => 'Dasar PHP',
        'kategori_id' => $kategori->id,
    ]);

    $this->from(route('buku.create'))
        ->post(route('buku.store'), [
            'kode' => 'BK001',
            'judul' => '',
            'kategori_id' => 999,
        ])
        ->assertRedirect(route('buku.create'))
        ->assertSessionHasErrors(['kode', 'judul', 'kategori_id']);

    $this->assertDatabaseCount('bukus', 1);
});

test('database seeders create the module sample data safely when rerun', function () {
    $this->seed([KategoriSeeder::class, BukuSeeder::class]);
    $this->seed([KategoriSeeder::class, BukuSeeder::class]);

    $this->assertDatabaseCount('kategoris', 2);
    $this->assertDatabaseCount('bukus', 2);
    $this->assertDatabaseHas('bukus', [
        'kode' => 'BK001',
        'judul' => 'Dasar PHP',
    ]);
});
