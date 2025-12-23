<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Depot;
use App\Models\Route;

/**
 * Dijkstra + Nearest Neighbor untuk multi-customer delivery
 */
class DijkstraService
{
    private $graph = [];
    private $distanceMatrix = [];
    private $timeMatrix = [];
    private $locations = [];

    public function findOptimalRoute(int $depotId, array $customerIds, string $weightType = 'jarak'): array
    {
        if (empty($customerIds)) {
            return ['success' => false, 'message' => 'Tidak ada customer yang dipilih', 'path' => [], 'path_names' => [], 'total_distance' => 0, 'total_time' => 0, 'coordinates' => []];
        }

        $this->loadLocations($depotId, $customerIds);
        $this->buildGraph();

        $allNodes = array_merge(["depot_{$depotId}"], array_map(fn($id) => "customer_{$id}", $customerIds));
        $this->buildDistanceMatrix($allNodes, $weightType);

        $optimalPath = $this->nearestNeighborAlgorithm("depot_{$depotId}", $customerIds, $weightType);
        return $this->calculateFullRoute($optimalPath, $depotId, $weightType);
    }

    private function loadLocations(int $depotId, array $customerIds): void
    {
        $depot = Depot::find($depotId);
        if ($depot) {
            $this->locations["depot_{$depotId}"] = ['id' => $depotId, 'type' => 'depot', 'nama' => $depot->nama, 'alamat' => $depot->alamat, 'latitude' => $depot->latitude, 'longitude' => $depot->longitude];
        }

        $customers = Customer::whereIn('id', $customerIds)->get();
        foreach ($customers as $cust) {
            $this->locations["customer_{$cust->id}"] = ['id' => $cust->id, 'type' => 'customer', 'nama' => $cust->nama, 'alamat' => $cust->alamat, 'latitude' => $cust->latitude, 'longitude' => $cust->longitude];
        }
    }

    private function buildGraph(): void
    {
        $routes = Route::all();
        foreach ($routes as $route) {
            $originKey = "{$route->origin_type}_{$route->origin_id}";
            $destKey = "{$route->destination_type}_{$route->destination_id}";
            if (!isset($this->graph[$originKey])) $this->graph[$originKey] = [];
            $this->graph[$originKey][$destKey] = ['distance' => $route->jarak_km, 'time' => $route->waktu_tempuh_menit];
        }
    }

    private function buildDistanceMatrix(array $nodeKeys, string $weightType): void
    {
        foreach ($nodeKeys as $from) {
            foreach ($nodeKeys as $to) {
                if ($from !== $to) {
                    $result = $this->dijkstra($from, $to, $weightType);
                    $this->distanceMatrix[$from][$to] = $result['distance'];
                    $this->timeMatrix[$from][$to] = $result['time'];
                }
            }
        }
    }

    private function dijkstra(string $startKey, string $endKey, string $weightType): array
    {
        $distances = []; $times = []; $previous = []; $unvisited = [];

        foreach ($this->graph as $nodeKey => $neighbors) {
            $distances[$nodeKey] = PHP_INT_MAX; $times[$nodeKey] = PHP_INT_MAX; $previous[$nodeKey] = null; $unvisited[$nodeKey] = true;
        }
        foreach ($this->locations as $key => $loc) {
            if (!isset($distances[$key])) { $distances[$key] = PHP_INT_MAX; $times[$key] = PHP_INT_MAX; $previous[$key] = null; $unvisited[$key] = true; }
        }

        $distances[$startKey] = 0; $times[$startKey] = 0;

        while (!empty($unvisited)) {
            $current = null; $minValue = PHP_INT_MAX;
            foreach ($unvisited as $nodeKey => $true) {
                $value = ($weightType === 'waktu') ? $times[$nodeKey] : $distances[$nodeKey];
                if ($value < $minValue) { $minValue = $value; $current = $nodeKey; }
            }
            if ($current === null || $minValue === PHP_INT_MAX) break;
            if ($current === $endKey) break;
            unset($unvisited[$current]);

            if (isset($this->graph[$current])) {
                foreach ($this->graph[$current] as $neighbor => $data) {
                    if (!isset($unvisited[$neighbor])) continue;
                    $newDistance = $distances[$current] + $data['distance'];
                    $newTime = $times[$current] + $data['time'];
                    $currentValue = ($weightType === 'waktu') ? $times[$neighbor] : $distances[$neighbor];
                    $newValue = ($weightType === 'waktu') ? $newTime : $newDistance;
                    if ($newValue < $currentValue) { $distances[$neighbor] = $newDistance; $times[$neighbor] = $newTime; $previous[$neighbor] = $current; }
                }
            }
        }
        return ['distance' => $distances[$endKey] ?? PHP_INT_MAX, 'time' => $times[$endKey] ?? PHP_INT_MAX, 'previous' => $previous];
    }

    private function nearestNeighborAlgorithm(string $depotKey, array $customerIds, string $weightType): array
    {
        $path = [$depotKey];
        $unvisited = array_map(fn($id) => "customer_{$id}", $customerIds);
        $current = $depotKey;

        while (!empty($unvisited)) {
            $nearest = null; $minDistance = PHP_INT_MAX;
            foreach ($unvisited as $key => $destKey) {
                $distance = $this->getMatrixDistance($current, $destKey, $weightType);
                if ($distance < $minDistance) { $minDistance = $distance; $nearest = $destKey; $nearestKey = $key; }
            }
            if ($nearest !== null) { $path[] = $nearest; $current = $nearest; unset($unvisited[$nearestKey]); } else { break; }
        }
        $path[] = $depotKey;
        return $path;
    }

    private function getMatrixDistance(string $from, string $to, string $weightType): float
    {
        return ($weightType === 'waktu') ? ($this->timeMatrix[$from][$to] ?? PHP_INT_MAX) : ($this->distanceMatrix[$from][$to] ?? PHP_INT_MAX);
    }

    private function calculateFullRoute(array $path, int $depotId, string $weightType): array
    {
        $pathNames = []; $coordinates = []; $segments = []; $totalDistance = 0; $totalTime = 0;

        for ($i = 0; $i < count($path); $i++) {
            $loc = $this->locations[$path[$i]] ?? null;
            if ($loc) {
                $pathNames[] = $loc['nama'];
                $coordinates[] = ['lat' => (float)$loc['latitude'], 'lng' => (float)$loc['longitude'], 'name' => $loc['nama'], 'address' => $loc['alamat']];
            }
            if ($i < count($path) - 1) {
                $segDistance = $this->distanceMatrix[$path[$i]][$path[$i + 1]] ?? 0;
                $segTime = $this->timeMatrix[$path[$i]][$path[$i + 1]] ?? 0;
                $segments[] = ['from' => $this->locations[$path[$i]]['nama'] ?? 'Unknown', 'to' => $this->locations[$path[$i + 1]]['nama'] ?? 'Unknown', 'distance' => round($segDistance, 2), 'time' => $segTime];
                $totalDistance += $segDistance; $totalTime += $segTime;
            }
        }

        return ['success' => true, 'message' => 'Rute optimal ditemukan', 'path' => $path, 'path_names' => $pathNames, 'coordinates' => $coordinates, 'segments' => $segments, 'total_distance' => round($totalDistance, 2), 'total_time' => $totalTime, 'formatted_time' => $this->formatTime($totalTime), 'visit_order' => count($path) - 2];
    }

    private function formatTime(int $minutes): string
    {
        if ($minutes < 60) return $minutes . ' menit';
        $hours = floor($minutes / 60); $mins = $minutes % 60;
        return $mins === 0 ? "{$hours} jam" : "{$hours} jam {$mins} menit";
    }
}
