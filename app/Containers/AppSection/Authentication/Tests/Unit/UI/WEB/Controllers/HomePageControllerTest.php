<?php

namespace App\Containers\AppSection\Authentication\Tests\Unit\UI\WEB\Controllers;

use App\Containers\AppSection\Authentication\Tests\UnitTestCase;
use App\Containers\AppSection\Authentication\UI\WEB\Controllers\HomePageController;
use App\Containers\AppSection\Project\Data\Repositories\ProjectRepository;
use App\Containers\AppSection\Blog\Data\Repositories\BlogRepository;
use App\Containers\AppSection\Profile\Data\Repositories\ProfileRepository;
use App\Containers\AppSection\Resume\Data\Repositories\ResumeRepository;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(HomePageController::class)]
final class HomePageControllerTest extends UnitTestCase
{
    public function testControllerCallsCorrectView(): void
    {
        $controller = app(HomePageController::class);

        $view = $controller->__invoke(
            app(ProjectRepository::class), app(BlogRepository::class),
            app(ProfileRepository::class), app(ResumeRepository::class),
        );

        $this->assertSame('appSection@authentication::home', $view->name());
    }
}
