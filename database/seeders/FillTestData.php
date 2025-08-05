<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Building;
use App\Models\Organization;
use App\Models\OrganizationActivity;
use Illuminate\Database\Seeder;

class FillTestData extends Seeder
{
    private const ACTIVITIES = [
        [
            'name' => 'Еда',
            'parent' => null,
        ],
        [
            'name' => 'Автомобили',
            'parent' => null,
        ],

        // Еда
        [
            'name' => 'Мясная продукция',
            'parent' => 'Еда',
        ],
        [
            'name' => 'Молочная продукция',
            'parent' => 'Еда',
        ],
        [
            'name' => 'Молочная продукция',
            'parent' => 'Еда',
        ],

        // Автомобили
        [
            'name' => 'Грузовые',
            'parent' => 'Автомобили',
        ],
        [
            'name' => 'Легковые',
            'parent' => 'Автомобили',
        ],
        [
            'name' => 'Запчасти',
            'parent' => 'Легковые',
        ],
        [
            'name' => 'Аксессуары',
            'parent' => 'Легковые',
        ],
    ];

    private const BUILDINGS = [
        [
            'address' => [
                'city'         => 'Новосибирск',
                'street'       => 'Блюхера',
                'building_num' => '32/1',
            ],
            'longitude' => '54.989965',
            'latitude' => '82.901253',
        ],
        [
            'address' => [
                'city'         => 'Новосибирск',
                'street'       => 'Блюхера',
                'building_num' => '32',
            ],
            'longitude' => '54.989440',
            'latitude' => '82.900804',
        ],
        [
            'address' => [
                'city'         => 'Новосибирск',
                'street'       => 'Карла Маркса',
                'building_num' => '37',
            ],
            'longitude' => '54.988386',
            'latitude' => '82.904292',
        ],
    ];

    private const ORGANIZATIONS = [
        [
            'name'   => 'Spot&Choos',
            'phones' => ['1-111-111-11-11'],
            'address' => [
                'city'         => 'Новосибирск',
                'street'       => 'Блюхера',
                'building_num' => '32/1',
            ],
            'activities' => ['Мясная продукция'],
        ],
        [
            'name'   => 'Автосалон',
            'phones' => ['1-111-111-11-12'],
            'address' => [
                'city'         => 'Новосибирск',
                'street'       => 'Блюхера',
                'building_num' => '32/1',
            ],
            'activities' => ['Автомобили'],
        ],
        [
            'name'   => 'Газ Деталь',
            'phones' => ['1-111-111-11-12'],
            'address' => [
                'city'         => 'Новосибирск',
                'street'       => 'Карла Маркса',
                'building_num' => '37',
            ],
            'activities' => ['Запчасти'],
        ],
    ];

    public function run(): void
    {
        # ACTIVITIES
        foreach (self::ACTIVITIES as $activity) {
            if ($activity['parent']) {
                $parent = Activity::query()->select(['id'])->where('name', $activity['parent'])->first();

                Activity::query()->updateOrCreate(['name' => $activity['name']], ['parent_id' => $parent->id]);


                continue;
            }

            Activity::query()->firstOrCreate(['name' => $activity['name']]);
        }

        # BUILDINGS
        if (! Building::query()->first()) {
            foreach (self::BUILDINGS as $building) {
                Building::query()->create($building);
            }
        }
        # ORGANIZATIONS
        foreach (self::ORGANIZATIONS as $organization) {
            $building = Building::query()->select(['id'])
                ->whereJsonContains('address', $organization['address'])
                ->first();

            if ($building) {
                $dbOrganization = Organization::query()->updateOrCreate(
                    ['name' => $organization['name']],
                    [
                        'phones' => json_encode($organization['phones']),
                        'building_id' => $building->id,
                    ],
                );

                if ($organization['activities']) {
                    $activities = Activity::query()->select(['name', 'id'])
                        ->whereIn('name', $organization['activities'])
                        ->get()
                        ->pluck('id', 'name')
                        ->toArray();


                    foreach ($organization['activities'] as $orgActivity) {
                        if ($activities[$orgActivity]) {
                            OrganizationActivity::query()->firstOrCreate(['organization_id' => $dbOrganization->id, 'activity_id' => $activities[$orgActivity]]);
                        }
                    }
                }
            }
        }
    }
}
