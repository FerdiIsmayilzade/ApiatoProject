<?php

namespace App\Containers\AppSection\Authorization\Tests\Unit\Data\Seeders;

use App\Containers\AppSection\Authorization\Data\Seeders\SuperAdminSeeder_2;
use App\Containers\AppSection\User\Actions\CreateAdminAction;
use App\Containers\AppSection\Authorization\Tests\UnitTestCase;
use App\Containers\AppSection\User\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(SuperAdminSeeder_2::class)]
final class SuperAdminSeederTest extends UnitTestCase
{
    public function testDoesNotSeedAHardCodedAdminCredential(): void
    {
        $this->assertDatabaseMissing('users', ['email' => 'admin@admin.com']);
    }

    public function testSeedsOnlyWhenExplicitStrongCredentialsAreConfigured(): void
    {
        Config::set('portfolio.admin.name', 'Portfolio Admin');
        Config::set('portfolio.admin.email', 'portfolio-admin@example.test');
        $password = Str::random(32);
        Config::set('portfolio.admin.password', $password);

        app(SuperAdminSeeder_2::class)->run(app(CreateAdminAction::class));

        $user = User::query()->where('email', 'portfolio-admin@example.test')->firstOrFail();
        $this->assertSame('Portfolio Admin', $user->name);
        $this->assertTrue(Hash::check($password, $user->password));
        $this->assertTrue($user->isSuperAdmin());
    }
}
