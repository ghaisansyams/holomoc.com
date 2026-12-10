<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** The five AI agents carry their own name in the title. Slugs stay, so links keep working. */
return new class extends Migration
{
    private const NAMES = [
        'ai-admin-agent' => ['AI Admin Agent', 'Ola - AI Admin Agent'],
        'ai-finance-agent' => ['AI Finance Agent', 'Eva - AI Finance Agent'],
        'ai-legal-agent' => ['AI Legal Agent', 'Rea - AI Legal Agent'],
        'ai-marketing-agent' => ['AI Marketing Agent', 'Ray - AI Digital Marketing Agent'],
        'ai-customer-service-agent' => ['AI Customer Service Agent', 'Ona - AI Customer Service Agent'],
    ];

    public function up(): void
    {
        $this->apply(0, 1);
    }

    public function down(): void
    {
        $this->apply(1, 0);
    }

    private function apply(int $from, int $to): void
    {
        // Only a product that still has the previous title, so one typed in the admin is never overwritten.
        foreach (self::NAMES as $slug => $names) {
            DB::table('products')->where('slug', $slug)->where('name', $names[$from])->update(['name' => $names[$to]]);
        }
    }
};
