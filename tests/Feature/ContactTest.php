<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_public_directory_uses_active_contacts_from_the_database(): void
    {
        $contact = Contact::query()->create([
            'name' => 'María Ejemplo',
            'position' => 'Enlace comunitario',
            'phone' => '+57 300 123 4567',
            'sort_order' => 0,
            'is_active' => true,
        ]);
        Contact::query()->create([
            'name' => 'Contacto oculto',
            'position' => 'Cargo inactivo',
            'phone' => '300 000 0000',
            'sort_order' => 1,
            'is_active' => false,
        ]);

        $this->get(route('public.contactos'))
            ->assertOk()
            ->assertSee('María Ejemplo')
            ->assertSee('Enlace comunitario')
            ->assertSee('tel:+573001234567', false)
            ->assertDontSee('Contacto oculto');

        $this->assertSame('ME', $contact->initials);
    }

    public function test_admin_can_add_update_and_hide_contacts_without_deleting_them(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.contacts.index'))
            ->assertOk()
            ->assertSee('Directorio de contactos');

        $this->get(route('admin.panel'))
            ->assertOk()
            ->assertSee('Contactos');

        $this->actingAs($admin)
            ->post(route('admin.contacts.store'), [
                'name' => 'Ana Nuevo',
                'position' => 'Apoyo comunitario',
                'phone' => '300 111 2233',
                'sort_order' => 7,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.contacts.index'));

        $contact = Contact::query()->where('name', 'Ana Nuevo')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.contacts.update', $contact), [
                'name' => 'Ana Actualizada',
                'position' => 'Apoyo territorial',
                'phone' => '300 444 5566',
                'sort_order' => 8,
            ])
            ->assertRedirect(route('admin.contacts.index'));

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'name' => 'Ana Actualizada',
            'position' => 'Apoyo territorial',
            'is_active' => false,
        ]);

        $this->get(route('public.contactos'))
            ->assertDontSee('Ana Actualizada');
    }

    public function test_regular_users_cannot_manage_contacts(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->get(route('admin.contacts.index'))
            ->assertForbidden();
    }

    private function createAdmin(): User
    {
        $role = Role::query()->create(['name' => 'admin']);

        return User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);
    }
}
