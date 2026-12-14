<?php

namespace App\Support;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\GuideItemSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The clean starting point for a live demo: three accounts (one per role)
 * and the recycling guide list. There are no reports or drop-offs, so
 * everything shown on Demo Day is created live.
 */
class DemoDataset
{
    /**
     * Every table the app writes to, in delete-safe order.
     *
     * @var list<string>
     */
    private const TABLES = [
        'report_status_updates',
        'report_photos',
        'reports',
        'recycling_photos',
        'recycling_records',
        'guide_items',
        'sessions',
        'users',
    ];

    /**
     * The demo accounts shown on the sign-in screen.
     *
     * @return list<array{email: string, name: string, role: UserRole, block: int|null, house: string|null}>
     */
    public static function accounts(): array
    {
        return [
            ['email' => 'resident@demo.test', 'name' => 'Douglas Sibert', 'role' => UserRole::Resident, 'block' => 3, 'house' => '12'],
            ['email' => 'cleaner@demo.test', 'name' => 'Aman Basheer', 'role' => UserRole::Cleaner, 'block' => null, 'house' => null],
            ['email' => 'management@demo.test', 'name' => 'Chu Zheng Yao', 'role' => UserRole::Admin, 'block' => null, 'house' => null],
        ];
    }

    /**
     * Delete everything (accounts registered during the demo included) and
     * restore the starting point. Everyone is signed out.
     */
    public function reset(): void
    {
        Schema::withoutForeignKeyConstraints(function (): void {
            foreach (self::TABLES as $table) {
                DB::table($table)->delete();
            }
        });

        $this->seed();
    }

    /**
     * Create the demo accounts and the sample recycling guide list.
     */
    public function seed(): void
    {
        foreach (self::accounts() as $account) {
            // forceCreate because role is deliberately not mass-assignable.
            User::forceCreate([
                'name' => $account['name'],
                'email' => $account['email'],
                'password' => config('wastewise.demo_password'),
                'role' => $account['role'],
                'block_number' => $account['block'],
                'house_number' => $account['house'],
            ]);
        }

        (new GuideItemSeeder)->run();
    }
}
