<?php

declare(strict_types=1);

namespace Agenciafmd\Faqs\Tests\Feature\Axon;

use Agenciafmd\Admix\Database\Factories\UserFactory;
use Agenciafmd\Admix\Models\User;
use Agenciafmd\Axon\Testing\AxonToolCaller;
use Agenciafmd\Faqs\Models\Faq;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

beforeEach(function (): void {
    if (! class_exists(AxonToolCaller::class)) {
        $this->markTestSkipped('agenciafmd/filament-axon não está instalado no projeto.');
    }

    Storage::fake('local');
    Storage::fake('public');

    $user = UserFactory::new()->create()->fresh();
    assert($user instanceof User);
    $this->user = $user;
});

it('creates a question with a slug from it', function (): void {
    $result = AxonToolCaller::call('faqs_create', ['name' => 'Como compro?', 'description' => '<p>Pelo site.</p>'], $this->user);

    expect($result->isError())->toBeFalse()
        ->and(Faq::query()->where('name', 'Como compro?')->value('slug'))->toBe('como-compro');
});
