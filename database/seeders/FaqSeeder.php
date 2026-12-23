<?php

declare(strict_types=1);

namespace Agenciafmd\Faqs\Database\Seeders;

use Agenciafmd\Faqs\Database\Factories\FaqFactory;
use Agenciafmd\Faqs\Models\Faq;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class FaqSeeder extends Seeder
{
    public function run(): void
    {
        Faq::query()
            ->truncate();

        DB::transaction(static fn () => FaqFactory::new()
            ->count(50)
            ->create());
    }
}
