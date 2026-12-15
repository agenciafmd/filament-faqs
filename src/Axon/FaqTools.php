<?php

declare(strict_types=1);

namespace Agenciafmd\Faqs\Axon;

use Agenciafmd\Axon\Tools\ResourceTools;
use Agenciafmd\Faqs\Resources\Faqs\FaqResource;
use Override;

/**
 * O CRUD de perguntas frequentes no agente (filament-axon).
 */
final class FaqTools extends ResourceTools
{
    public function resource(): string
    {
        return FaqResource::class;
    }

    public function columns(): array
    {
        return ['id', 'is_active', 'name', 'slug'];
    }

    public function writable(): array
    {
        return [
            'name' => ['type' => 'string', 'title' => __('Name'), 'description' => 'A pergunta.', 'minLength' => 3, 'maxLength' => 255],
            'description' => ['type' => 'string', 'title' => __('Description'), 'description' => 'A resposta, em HTML (p, ul, ol, a, strong, em).'],
            'is_active' => ['type' => 'boolean', 'title' => __('Is active')],
        ];
    }

    public function required(): array
    {
        return ['name'];
    }

    public function lookup(): array
    {
        return ['name', 'slug'];
    }

    public function filters(): array
    {
        return ['is_active'];
    }

    public function files(): array
    {
        return [];
    }

    #[Override]
    protected function slugFrom(): string
    {
        return 'name';
    }
}
