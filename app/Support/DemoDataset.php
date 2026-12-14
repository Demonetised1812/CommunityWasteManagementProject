<?php

namespace App\Support;

use App\Enums\RecyclingStatus;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\RecyclingRecord;
use App\Models\Report;
use App\Models\User;
use Database\Seeders\GuideItemSeeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Builds the labelled demo dataset used for Demo Day and restores it on request.
 */
class DemoDataset
{
    /**
     * Tables owned by the app's workflows, in delete-safe order.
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
     * The labelled demo accounts shown on the sign-in screen.
     *
     * @return list<array{email: string, name: string, role: UserRole, block: int|null, house: string|null, description: string}>
     */
    public static function accounts(): array
    {
        return [
            ['email' => 'resident@demo.test', 'name' => 'Aisyah Rahman', 'role' => UserRole::Resident, 'block' => 3, 'house' => '12', 'description' => 'Files reports and logs recycling'],
            ['email' => 'cleaner@demo.test', 'name' => 'Rahim Osman', 'role' => UserRole::Cleaner, 'block' => null, 'house' => null, 'description' => 'Resolves waste reports'],
            ['email' => 'verifier@demo.test', 'name' => 'Siti Hajar', 'role' => UserRole::Verifier, 'block' => null, 'house' => null, 'description' => 'Verifies recycling weights'],
            ['email' => 'admin@demo.test', 'name' => 'Nadia Ismail', 'role' => UserRole::Admin, 'block' => null, 'house' => null, 'description' => 'Full access and guide editor'],
        ];
    }

    /**
     * Wipe every workflow table and uploaded photo, then seed the starting dataset again.
     */
    public function reset(): void
    {
        Schema::withoutForeignKeyConstraints(function (): void {
            foreach (self::TABLES as $table) {
                DB::table($table)->delete();
            }
        });

        Storage::disk(config('wastewise.uploads.disk'))->deleteDirectory('uploads');

        $this->seed();
    }

    /**
     * Seed demo accounts, the sample guide list and a believable activity history.
     */
    public function seed(): void
    {
        $password = config('wastewise.demo_password');

        $users = collect(self::accounts())->mapWithKeys(fn (array $account): array => [
            $account['email'] => User::factory()->create([
                'name' => $account['name'],
                'email' => $account['email'],
                'password' => $password,
                'role' => $account['role'],
                'block_number' => $account['block'],
                'house_number' => $account['house'],
            ]),
        ]);

        $neighbours = collect([
            ['Daniel Lim', 5, '7'],
            ['Kavitha Nair', 2, '21'],
            ['Faizal Hamid', 7, '3'],
            ['Mei Ling Tan', 3, '18'],
            ['Hafiz Zulkifli', 9, '30'],
        ])->map(fn (array $neighbour, int $index): User => User::factory()->create([
            'name' => $neighbour[0],
            'email' => 'household'.($index + 2).'@demo.test',
            'password' => $password,
            'block_number' => $neighbour[1],
            'house_number' => $neighbour[2],
        ]));

        (new GuideItemSeeder)->run();

        $resident = $users['resident@demo.test'];
        $cleaner = $users['cleaner@demo.test'];
        $verifier = $users['verifier@demo.test'];

        $this->seedRecycling($resident, $neighbours->all(), $verifier);
        $this->seedReports($resident, $neighbours->all(), $cleaner);
    }

    /**
     * @param  list<User>  $neighbours
     */
    private function seedRecycling(User $resident, array $neighbours, User $verifier): void
    {
        $entries = [
            [$resident, 'paper', 5.20, 5.00, 18],
            [$resident, 'metal', 2.10, 2.00, 12],
            [$resident, 'plastic', 3.40, 3.40, 6],
            [$resident, 'glass', 1.80, null, 1],
            [$neighbours[0], 'paper', 7.50, 7.20, 16],
            [$neighbours[0], 'cooking_oil', 2.00, 2.00, 9],
            [$neighbours[1], 'plastic', 2.60, 2.50, 14],
            [$neighbours[1], 'metal', 1.20, null, 2],
            [$neighbours[2], 'e_waste', 3.00, 3.00, 10],
            [$neighbours[3], 'paper', 4.10, null, 0],
            [$neighbours[4], 'plastic', 1.90, 1.90, 4],
        ];

        foreach ($entries as [$user, $material, $logged, $verified, $daysAgo]) {
            $date = Carbon::now()->subDays($daysAgo)->setTime(9 + $daysAgo % 8, 15);

            $record = $user->recyclingRecords()->make([
                'material_type' => $material,
                'weight_kg' => $logged,
                'status' => $verified === null ? RecyclingStatus::Pending : RecyclingStatus::Verified,
                'verified_weight_kg' => $verified,
                'money_earned' => $verified === null ? 0 : RecyclingRecord::rewardFor($material, $verified),
                'verified_at' => $verified === null ? null : $date->copy()->addHours(5),
                'verified_by' => $verified === null ? null : $verifier->id,
            ]);
            $record->created_at = $date;
            $record->updated_at = $date;
            $record->save();
        }
    }

    /**
     * @param  list<User>  $neighbours
     */
    private function seedReports(User $resident, array $neighbours, User $cleaner): void
    {
        $entries = [
            [$resident, 'overflowing_bin', 3, 'Bin centre beside the playground', 'The communal bins have been overflowing since the weekend and rubbish is spilling onto the walkway.', ReportStatus::InProgress, 3],
            [$resident, 'illegal_dumping', 3, 'Back lane behind houses 10–14', 'Someone dumped an old mattress and several bags of renovation debris in the back lane.', ReportStatus::Resolved, 11],
            [$neighbours[0], 'missed_collection', 5, 'Front of Block 5', 'Tuesday collection was missed for the whole row.', ReportStatus::Resolved, 8],
            [$neighbours[1], 'bulky_waste', 2, 'Near the main gate', 'Broken sofa left next to the guardhouse.', ReportStatus::Pending, 1],
            [$neighbours[2], 'illegal_dumping', 7, 'Empty lot opposite the surau', 'Garden waste and plastic bags piling up on the empty lot.', ReportStatus::Pending, 0],
        ];

        foreach ($entries as [$user, $category, $block, $location, $description, $status, $daysAgo]) {
            $date = Carbon::now()->subDays($daysAgo)->setTime(8 + $daysAgo % 9, 40);

            $report = $user->reports()->make([
                'category' => $category,
                'block_number' => $block,
                'location_detail' => $location,
                'description' => $description,
                'status' => $status,
                'assigned_to' => $status === ReportStatus::Pending ? null : $cleaner->id,
                'resolved_at' => $status === ReportStatus::Resolved ? $date->copy()->addDay() : null,
            ]);
            $report->created_at = $date;
            $report->updated_at = $date;
            $report->save();

            $this->addUpdate($report, null, ReportStatus::Pending, 'Report submitted.', $date);

            if ($status !== ReportStatus::Pending) {
                $this->addUpdate($report, $cleaner, ReportStatus::InProgress, 'Assigned to the cleaning crew.', $date->copy()->addHours(3));
            }

            if ($status === ReportStatus::Resolved) {
                $this->addUpdate($report, $cleaner, ReportStatus::Resolved, 'Area cleared and bins washed.', $date->copy()->addDay());
            }
        }
    }

    private function addUpdate(Report $report, ?User $by, ReportStatus $status, string $note, Carbon $at): void
    {
        $update = $report->statusUpdates()->make([
            'user_id' => $by?->id,
            'status' => $status,
            'note' => $note,
        ]);
        $update->created_at = $at;
        $update->updated_at = $at;
        $update->save();
    }
}
