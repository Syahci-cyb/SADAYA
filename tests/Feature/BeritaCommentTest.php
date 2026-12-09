<?php

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createPublishedPost(string $slug = 'berita-test', bool $isPublished = true): Post
{
    return Post::create([
        'title' => 'Berita Test',
        'slug' => $slug,
        'content' => 'Isi berita test',
        'is_published' => $isPublished,
        'published_at' => $isPublished ? now() : null,
    ]);
}

test('detail halaman berita menampilkan jumlah dilihat', function () {
    $post = createPublishedPost();

    $this->get('/berita/berita-test')->assertOk();

    expect($post->refresh()->view_count)->toBe(1);
});

test('guest tidak bisa mengirim komentar', function () {
    createPublishedPost();

    $this->postJson('/berita/berita-test/komentar', [
        'body' => 'Komentar tanpa login',
    ])->assertUnauthorized();
});

test('user yang login dapat mengirim komentar', function () {
    $user = User::factory()->create();
    createPublishedPost();

    $this->actingAs($user)->postJson('/berita/berita-test/komentar', [
        'body' => 'Komentar pertama',
    ])->assertOk()->assertJson([
        'success' => true,
        'message' => 'Komentar berhasil diposting',
        'comment_count' => 1,
    ]);

    expect(Comment::first())
        ->post_id->not->toBeNull()
        ->user_id->toBe($user->id)
        ->body->toBe('Komentar pertama');
});

test('komentar body wajib diisi dan maksimal 1000 karakter', function () {
    $user = User::factory()->create();
    createPublishedPost();

    $this->actingAs($user)
        ->postJson('/berita/berita-test/komentar', ['body' => ''])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('body');

    $this->actingAs($user)
        ->postJson('/berita/berita-test/komentar', ['body' => str_repeat('a', 1001)])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('body');
});

test('komentar hanya bisa dikirim ke berita yang dipublikasikan', function () {
    $user = User::factory()->create();
    createPublishedPost('berita-draf', false);

    $this->actingAs($user)
        ->postJson('/berita/berita-draf/komentar', ['body' => 'Komentar'])
        ->assertNotFound();
});

test('user dengan email belum terverifikasi tidak bisa berkomentar', function () {
    $user = User::factory()->create(['email_verified_at' => null]);
    createPublishedPost();

    $this->actingAs($user)
        ->postJson('/berita/berita-test/komentar', ['body' => 'Komentar'])
        ->assertForbidden()
        ->assertJson([
            'success' => false,
            'message' => 'Mohon verifikasi email terlebih dahulu agar dapat mengirimkan komentar.',
        ]);
});

test('user dapat membalas komentar', function () {
    $user = User::factory()->create();
    $post = createPublishedPost();

    $parent = $post->comments()->create([
        'user_id' => $user->id,
        'body' => 'Komentar utama',
    ]);

    $this->actingAs($user)
        ->postJson('/berita/berita-test/komentar', [
            'body' => 'Balasan saya',
            'parent_id' => $parent->id,
        ])
        ->assertOk()
        ->assertJson([
            'success' => true,
            'comment_count' => 2,
        ]);

    expect(Comment::find(2))
        ->parent_id->toBe($parent->id)
        ->body->toBe('Balasan saya');
});

test('balasan hanya bisa ke komentar pada berita yang sama', function () {
    $user = User::factory()->create();
    $postA = createPublishedPost('berita-a');
    $postB = createPublishedPost('berita-b');

    $commentOnA = $postA->comments()->create([
        'user_id' => $user->id,
        'body' => 'Komentar di berita A',
    ]);

    $this->actingAs($user)
        ->postJson('/berita/berita-b/komentar', [
            'body' => 'Balasan salah berita',
            'parent_id' => $commentOnA->id,
        ])
        ->assertNotFound();
});

test('user dapat menghapus komentarnya sendiri', function () {
    $user = User::factory()->create();
    $post = createPublishedPost();

    $comment = $post->comments()->create([
        'user_id' => $user->id,
        'body' => 'Komentar saya',
    ]);

    $this->actingAs($user)
        ->deleteJson('/komentar/' . $comment->id)
        ->assertOk()
        ->assertJson(['success' => true]);

    expect(Comment::find($comment->id))->toBeNull();
});

test('user tidak bisa menghapus komentar milik orang lain', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $post = createPublishedPost();

    $comment = $post->comments()->create([
        'user_id' => $owner->id,
        'body' => 'Komentar orang lain',
    ]);

    $this->actingAs($other)
        ->deleteJson('/komentar/' . $comment->id)
        ->assertForbidden();

    expect(Comment::find($comment->id))->not->toBeNull();
});