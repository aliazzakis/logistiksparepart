<?php

namespace App\Services;

use App\Models\Location;
use App\Models\Route;

/**
 * Implementasi Algoritma Dijkstra untuk mencari rute tercepat
 * 
 * Dijkstra's Algorithm adalah algoritma graph untuk menemukan
 * jalur terpendek dari satu titik ke semua titik lainnya.
 * 
 * Kompleksitas: O((V + E) log V) dengan priority queue
 * V = jumlah vertex (lokasi)
 * E = jumlah edge (rute)
 */
class DijkstraService
{
    /**
     * Cari rute tercepat dari origin ke destination
     * 
     * @param int $originId ID lokasi asal
     * @param int $destinationId ID lokasi tujuan
     * @param string $weightType 'jarak' atau 'waktu'
     * @return array ['path' => [], 'total_distance' => float, 'total_time' => int]
     */
    public function findShortestPath(int $originId, int $destinationId, string $weightType = 'jarak'): array
    {
        // Ambil semua lokasi
        $locations = Location::all()->pluck('nama', 'id')->toArray();
        
        if (!isset($locations[$originId]) || !isset($locations[$destinationId])) {
            return [
                'success' => false,
                'message' => 'Lokasi tidak ditemukan',
                'path' => [],
                'path_names' => [],
                'total_distance' => 0,
                'total_time' => 0,
            ];
        }

        // Build adjacency list dari tabel routes
        $graph = $this->buildGraph($weightType);

        // Inisialisasi jarak (infinity untuk semua kecuali origin)
        $distances = [];
        $previous = [];
        $unvisited = [];

        foreach ($locations as $id => $name) {
            $distances[$id] = ($id === $originId) ? 0 : PHP_INT_MAX;
            $previous[$id] = null;
            $unvisited[$id] = true;
        }

        // Dijkstra's Algorithm
        while (!empty($unvisited)) {
            // Cari node dengan jarak terkecil dari unvisited
            $current = null;
            $minDistance = PHP_INT_MAX;
            
            foreach ($unvisited as $id => $true) {
                if ($distances[$id] < $minDistance) {
                    $minDistance = $distances[$id];
                    $current = $id;
                }
            }

            // Jika tidak ada node yang bisa dikunjungi, break
            if ($current === null || $minDistance === PHP_INT_MAX) {
                break;
            }

            // Jika sudah sampai di destination, break
            if ($current === $destinationId) {
                break;
            }

            // Hapus dari unvisited
            unset($unvisited[$current]);

            // Update jarak ke neighbors
            if (isset($graph[$current])) {
                foreach ($graph[$current] as $neighbor => $weight) {
                    if (!isset($unvisited[$neighbor])) {
                        continue; // Skip yang sudah visited
                    }

                    $newDistance = $distances[$current] + $weight;
                    
                    if ($newDistance < $distances[$neighbor]) {
                        $distances[$neighbor] = $newDistance;
                        $previous[$neighbor] = $current;
                    }
                }
            }
        }

        // Reconstruct path
        $path = [];
        $pathNames = [];
        $current = $destinationId;

        while ($current !== null) {
            array_unshift($path, $current);
            array_unshift($pathNames, $locations[$current]);
            $current = $previous[$current];
        }

        // Jika path tidak dimulai dari origin, berarti tidak ada rute
        if (empty($path) || $path[0] !== $originId) {
            return [
                'success' => false,
                'message' => 'Tidak ada rute yang tersedia',
                'path' => [],
                'path_names' => [],
                'total_distance' => 0,
                'total_time' => 0,
            ];
        }

        // Hitung total jarak dan waktu
        $totalDistance = 0;
        $totalTime = 0;

        for ($i = 0; $i < count($path) - 1; $i++) {
            $route = Route::where('origin_id', $path[$i])
                         ->where('destination_id', $path[$i + 1])
                         ->first();
            
            if ($route) {
                $totalDistance += $route->jarak_km;
                $totalTime += $route->waktu_tempuh_menit;
            }
        }

        return [
            'success' => true,
            'message' => 'Rute ditemukan',
            'path' => $path,
            'path_names' => $pathNames,
            'total_distance' => round($totalDistance, 2),
            'total_time' => $totalTime,
            'formatted_time' => $this->formatTime($totalTime),
        ];
    }

    /**
     * Build graph dari database
     * 
     * @param string $weightType 'jarak' atau 'waktu'
     * @return array Adjacency list
     */
    private function buildGraph(string $weightType): array
    {
        $graph = [];
        $routes = Route::all();

        foreach ($routes as $route) {
            $weight = ($weightType === 'waktu') 
                ? $route->waktu_tempuh_menit 
                : $route->jarak_km;

            if (!isset($graph[$route->origin_id])) {
                $graph[$route->origin_id] = [];
            }

            $graph[$route->origin_id][$route->destination_id] = $weight;
        }

        return $graph;
    }

    /**
     * Format waktu dari menit ke string yang readable
     */
    private function formatTime(int $minutes): string
    {
        if ($minutes < 60) {
            return $minutes . ' menit';
        }

        $hours = floor($minutes / 60);
        $mins = $minutes % 60;

        if ($mins === 0) {
            return $hours . ' jam';
        }

        return $hours . ' jam ' . $mins . ' menit';
    }

    /**
     * Dapatkan semua rute dari origin ke semua destination
     */
    public function getAllShortestPaths(int $originId, string $weightType = 'jarak'): array
    {
        $locations = Location::where('id', '!=', $originId)->get();
        $results = [];

        foreach ($locations as $location) {
            $result = $this->findShortestPath($originId, $location->id, $weightType);
            $results[$location->id] = $result;
        }

        return $results;
    }
}
