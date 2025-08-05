<?php

namespace App\Services;


use App\Models\Organization;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrganizationService
{
    public function getQueryInBuilding(int $buildingId): Builder
    {
        return Organization::query()->select(['id', 'name', 'phones', 'building_id'])
            ->whereHas('building', fn (Builder|HasOne $q) => $q->where('buildings.id', $buildingId));
    }

    public function getQueryByActivity(int $activityId): Builder
    {
        return Organization::query()->select(['id', 'name', 'phones', 'building_id'])
            ->whereHas('activities', fn (Builder|belongsToMany $q) => $q->where('activities.id', $activityId));
    }

    public function byGeo(float $x1, float $y1, float $x2, float|null $y2 = null): Builder
    {
        return Organization::query()->withWhereHas('building', function (Builder|HasOne $query) use ($x1, $x2, $y1, $y2) {
            $query->whereBetween('longitude', [$x1, $x2])->whereBetween('latitude', [$y1, $y2]);
        });
    }

    public function byId(int $id): Organization|null
    {
        return $this->getShowQuery()->find($id);
    }

    public function getQueryByActivityFull(int $activityId): Builder
    {
        return Organization::query()->select(['id', 'name', 'phones', 'building_id'])
            ->whereHas('activities', function (Builder|belongsToMany $q) use ($activityId) {
                $q->where('activities.id', $activityId)
                    ->orWhereHas('parent', fn($p1) => $p1->where('id', $activityId)
                        ->orWhereHas('parent', fn($p2) => $p2->where('id', $activityId)
                            ->orWhereHas('parent', fn($p3) => $p3->where('id', $activityId))
                        )
                    );
            });
    }

    public function byName(string $name): Organization|null
    {
        return $this->getShowQuery()->where('name', $name)->first();
    }

    public function getShowQuery(): Builder
    {
        return Organization::query()->select(['id', 'name', 'phones', 'building_id'])
            ->with('building')
            ->with('activities', function (Builder|BelongsToMany $q) {
                $q->with('parent', fn (Builder|BelongsTo $p1) => $p1->with('parent'));
            });
    }
}
