<?php

namespace Tests\Feature;

use App\Models\GaleriAlbum;
use App\Models\GaleriPhoto;
use App\Models\OrangTua;
use App\Models\Pendaftaran;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAuditLogicTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_cannot_access_ppdb_index_but_admin_can(): void
    {
        $editorRole = Role::create([
            'name' => 'editor-test',
            'label' => 'Editor Test',
            'permissions' => ['content.manage'],
        ]);

        $adminRole = Role::create([
            'name' => 'admin-test',
            'label' => 'Admin Test',
            'permissions' => ['cms.manage'],
        ]);

        $editor = User::factory()->create(['role_id' => $editorRole->id]);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        $this->actingAs($editor)
            ->get(route('admin.pendaftaran.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.pendaftaran.index'))
            ->assertOk();
    }

    public function test_csv_export_sanitizes_formula_like_cells(): void
    {
        $role = Role::create([
            'name' => 'ppdb-export-test',
            'label' => 'PPDB Export Test',
            'permissions' => ['cms.manage', 'ppdb.view', 'ppdb.export'],
        ]);

        $user = User::factory()->create(['role_id' => $role->id]);

        $registration = Pendaftaran::create([
            'child_name' => '=2+3',
            'birth_place' => 'Bandung',
            'birth_date' => '2020-01-01',
            'gender' => 'L',
            'address' => 'Alamat Anak',
            'academic_year' => '2026/2027',
            'status' => 'pending',
        ]);

        OrangTua::create([
            'pendaftaran_id' => $registration->id,
            'father_name' => '@BAD',
            'mother_name' => '-MOTHER',
            'phone' => '+628123',
            'father_phone' => '@628111',
            'mother_phone' => '-628222',
            'email' => 'ortu@example.com',
            'address' => 'Alamat Orang Tua',
        ]);

        $response = $this->actingAs($user)
            ->get(route('admin.pendaftaran.export', ['format' => 'csv']));

        $response->assertOk();

        $csv = (string) $response->getContent();
        $this->assertStringContainsString("'=2+3", $csv);
        $this->assertStringContainsString("'+628123", $csv);
        $this->assertStringContainsString("'@628111", $csv);
        $this->assertStringContainsString("'-628222", $csv);
    }

    public function test_docx_export_downloads_word_file_when_no_photo(): void
    {
        $role = Role::create([
            'name' => 'ppdb-export-docx-test',
            'label' => 'PPDB Export DOCX Test',
            'permissions' => ['cms.manage', 'ppdb.view', 'ppdb.export'],
        ]);

        $user = User::factory()->create(['role_id' => $role->id]);

        $registration = Pendaftaran::create([
            'child_name' => 'Anak Test',
            'birth_place' => 'Bandung',
            'birth_date' => '2020-01-01',
            'gender' => 'L',
            'address' => 'Alamat Anak',
            'academic_year' => '2026/2027',
            'status' => 'pending',
        ]);

        OrangTua::create([
            'pendaftaran_id' => $registration->id,
            'phone' => '08123456',
            'father_phone' => '08111111',
            'mother_phone' => '08222222',
        ]);

        $response = $this->actingAs($user)
            ->get(route('admin.pendaftaran.export', ['format' => 'docx']));

        $response->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            (string) $response->headers->get('content-type')
        );
        $this->assertStringContainsString(
            '.docx',
            (string) $response->headers->get('content-disposition')
        );
        $this->assertStringStartsWith('PK', (string) $response->getContent());
    }

    public function test_export_with_photo_returns_two_download_files(): void
    {
        Storage::fake('public');

        $role = Role::create([
            'name' => 'ppdb-export-photo-test',
            'label' => 'PPDB Export Photo Test',
            'permissions' => ['cms.manage', 'ppdb.view', 'ppdb.export'],
        ]);

        $user = User::factory()->create(['role_id' => $role->id]);

        $image = imagecreatetruecolor(20, 20);
        ob_start();
        imagejpeg($image, null, 90);
        $jpegBinary = ob_get_clean();
        imagedestroy($image);
        $this->assertIsString($jpegBinary);

        Storage::disk('public')->put('pendaftaran/photos/child-photo.jpg', $jpegBinary);

        $registration = Pendaftaran::create([
            'child_name' => 'Anak Foto',
            'photo_url' => 'pendaftaran/photos/child-photo.jpg',
            'status' => 'pending',
        ]);

        OrangTua::create([
            'pendaftaran_id' => $registration->id,
            'phone' => '08123456',
            'father_phone' => '08111111',
            'mother_phone' => '08222222',
        ]);

        $response = $this->actingAs($user)
            ->get(route('admin.pendaftaran.export', ['format' => 'csv']));

        $response->assertOk();
        $html = (string) $response->getContent();
        $this->assertStringContainsString('/admin-legacy/pendaftaran/export/file/', $html);
        $this->assertStringContainsString('/main', $html);
        $this->assertStringContainsString('/photo', $html);

        $mainToken = null;
        if (preg_match('~admin-legacy/pendaftaran/export/file/([a-f0-9\-]+)/main~', $html, $matches) === 1) {
            $mainToken = $matches[1];
        }

        $this->assertNotNull($mainToken);

        $mainDownload = $this->actingAs($user)->get(route('admin.pendaftaran.export.file', [
            'token' => $mainToken,
            'type' => 'main',
        ]));
        $mainDownload->assertOk();
        $this->assertStringContainsString('text/csv', (string) $mainDownload->headers->get('content-type'));

        $photoDownload = $this->actingAs($user)->get(route('admin.pendaftaran.export.file', [
            'token' => $mainToken,
            'type' => 'photo',
        ]));
        $photoDownload->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $photoDownload->headers->get('content-type'));
        $photoPath = $photoDownload->baseResponse->getFile()->getPathname();
        $photoBinary = (string) file_get_contents($photoPath);
        $this->assertStringStartsWith('%PDF', $photoBinary);
    }

    public function test_gallery_photo_replaces_old_file_and_deletes_on_remove(): void
    {
        Storage::fake('public');

        $album = GaleriAlbum::create([
            'title' => 'Album Dokumentasi',
            'is_active' => true,
        ]);

        Storage::disk('public')->put('galeri-photos/old.jpg', 'old');
        Storage::disk('public')->put('galeri-photos/new.jpg', 'new');

        $photo = GaleriPhoto::create([
            'album_id' => $album->id,
            'photo_url' => 'galeri-photos/old.jpg',
            'sort_order' => 0,
        ]);

        $photo->update(['photo_url' => 'galeri-photos/new.jpg']);

        Storage::disk('public')->assertMissing('galeri-photos/old.jpg');
        Storage::disk('public')->assertExists('galeri-photos/new.jpg');

        $photo->delete();

        Storage::disk('public')->assertMissing('galeri-photos/new.jpg');
    }

    public function test_gallery_album_delete_cleans_cover_and_photo_files(): void
    {
        Storage::fake('public');

        Storage::disk('public')->put('galeri-covers/cover.jpg', 'cover');
        Storage::disk('public')->put('galeri-photos/photo-1.jpg', 'photo');

        $album = GaleriAlbum::create([
            'title' => 'Album Hapus',
            'cover_url' => 'galeri-covers/cover.jpg',
            'is_active' => true,
        ]);

        GaleriPhoto::create([
            'album_id' => $album->id,
            'photo_url' => 'galeri-photos/photo-1.jpg',
            'sort_order' => 0,
        ]);

        $album->delete();

        Storage::disk('public')->assertMissing('galeri-covers/cover.jpg');
        Storage::disk('public')->assertMissing('galeri-photos/photo-1.jpg');
    }
}
