<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Organization;
use App\Services\OrganizationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;

class OrganizationController extends Controller
{
    protected const ON_PAGE_COUNT = 15;

    /** Список всех организаций находящихся в конкретном здании */
    public function organizationsInBuilding(): JsonResponse
    {
        $buildingId = Arr::get(request()->query(), 'id');

        if (! $buildingId) {
            return response()->json(['status' => 400, 'message' => 'incorrect request data']);
        }

        return $this->index(app(OrganizationService::class)->getQueryInBuilding((int) $buildingId));
    }

    /** Список всех организаций, которые относятся к указанному виду деятельности */
    public function organizationsByActivity(): JsonResponse
    {
        $activityId = Arr::get(request()->query(), 'id');

        if (! $activityId) {
            return response()->json(['status' => 400, 'message' => 'incorrect request data']);
        }

        return $this->index(app(OrganizationService::class)->getQueryByActivity((int) $activityId));
    }

    /** Список организаций, которые находятся в заданной прямоугольной области */
    public function organizationsByGeo(): JsonResponse
    {
        $query = request()->query();

        if (! Arr::has($query, ['x1', 'x2', 'y1', 'y2'])) {
            return response()->json(['status' => 400, 'message' => 'incorrect request data']);
        }

        return $this->index(app(OrganizationService::class)->byGeo($query['x1'], $query['y1'], $query['x2'], $query['y2']));
    }

    /** Вывод информации об организации по её идентификатору */
    public function organizationById(): JsonResponse
    {
        $id = Arr::get(request()->query(), 'id');

        if (! $id) {
            return response()->json(['status' => 400, 'message' => 'incorrect request data']);
        }

        $object = app(OrganizationService::class)->byId((int) $id);

        return $this->show($object);
    }

    /** Искать организации по виду деятельности */
    public function organizationsByActivityFull(): JsonResponse
    {
        $activityId = Arr::get(request()->query(), 'id');

        if (! $activityId) {
            return response()->json(['status' => 400, 'message' => 'incorrect request data']);
        }

        return $this->index(app(OrganizationService::class)->getQueryByActivityFull((int) $activityId));
    }

    /** Поиск организации по названию */
    public function organizationByName(): JsonResponse
    {
        $name = Arr::get(request()->query(), 'name');

        if (! $name) {
            return response()->json(['status' => 400, 'message' => 'incorrect request data']);
        }

        $object = app(OrganizationService::class)->byName($name);

        return $this->show($object);
    }

    public function show(Organization|null $object): JsonResponse
    {
        if (! $object) {
            return response()->json(['status' => 200, 'message' => 'nothing found']);
        }

        return response()->json(['status' => 200, 'data' => $object]);
    }

    public function index(Builder $query): JsonResponse
    {
        $objects = $query->paginate(self::ON_PAGE_COUNT);

        if (! $objects->count()) {
            return response()->json(['status' => 200, 'message' => 'nothing found']);
        }

        return response()->json(['status' => 200, 'data' => $objects]);
    }
}
