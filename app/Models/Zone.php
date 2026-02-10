<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Zone extends Model
{
    use HasFactory, SoftDeletes;

	protected $pendingGeometry;

    protected $fillable = [
        'office_id',
        'name',
        'description',
        'is_active',
        'priority',
        'geometry',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'priority' => 'integer',
    ];

    protected $appends = ['geometry'];

    protected static function booted()
    {
        static::saved(function ($zone) {
            if (isset($zone->pendingGeometry)) {
                $geojson = $zone->pendingGeometry;
                
                if (is_string($geojson)) {
                    $geojson = json_decode($geojson, true);
                }
                
                if (is_array($geojson) && isset($geojson['type']) && $geojson['type'] === 'Polygon') {
                    $wkt = $zone->geojsonToWkt($geojson);
                    DB::statement(
                        "UPDATE zones SET geometry = ST_GeomFromText(?, 4326) WHERE id = ?",
                        [$wkt, $zone->id]
                    );
                }
                
                unset($zone->pendingGeometry);
            }
        });
    }

    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function setGeometry($geojson)
    {
        $this->pendingGeometry = is_string($geojson) ? $geojson : json_encode($geojson);
        return $this;
    }

    public function getGeometryAttribute(): ?array
    {
        if (!$this->exists || !$this->id) {
            return null;
        }

        $result = DB::selectOne(
            "SELECT ST_AsGeoJSON(geometry) as geojson FROM zones WHERE id = ?",
            [$this->id]
        );

        return $result && $result->geojson ? json_decode($result->geojson, true) : null;
    }

    public function getGeometryAsGeoJson(): ?array
    {
        return $this->geometry;
    }

    protected function geojsonToWkt(array $geojson): string
    {
        if (!isset($geojson['coordinates'])) {
            throw new \InvalidArgumentException('Invalid GeoJSON: missing coordinates');
        }

        $coordinates = $geojson['coordinates'][0];
        $points = array_map(function ($coord) {
            return "{$coord[0]} {$coord[1]}";
        }, $coordinates);

        return 'POLYGON((' . implode(', ', $points) . '))';
    }

    public static function pointInPolygon(float $lat, float $lng): ?self
    {
        $point = "POINT({$lng} {$lat})";

        return self::where('is_active', true)
            ->whereRaw("ST_Contains(geometry, ST_GeomFromText(?, 4326))", [$point])
            ->orderBy('priority', 'desc')
            ->first();
    }

	public function getContent()
	{
		return;
	}
}

