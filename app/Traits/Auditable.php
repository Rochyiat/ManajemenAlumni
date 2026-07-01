<?php

namespace App\Traits;

use App\Services\AuditLogService;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function ($model) {
            $model->logAudit('CREATE', 'created', null, $model->toArray());
        });

        static::updated(function ($model) {
            $changes = [];
            foreach ($model->getDirty() as $key => $value) {
                if (in_array($key, $model->getAuditIgnoredFields())) {
                    continue;
                }
                $changes[$key] = [
                    'old' => $model->getOriginal($key),
                    'new' => $value,
                ];
            }
            if (! empty($changes)) {
                $model->logAudit('UPDATE', 'updated', $model->getOriginal(), $model->toArray());
            }
        });

        static::deleted(function ($model) {
            $model->logAudit('DELETE', 'deleted', $model->toArray(), null);
        });
    }

    protected function logAudit(string $action, string $verb, mixed $oldData, mixed $newData): void
    {
        AuditLogService::log(
            $this->getAuditModule(),
            $action,
            $this->getAuditDescription($verb),
            $oldData,
            $newData,
        );
    }

    public function getAuditModule(): string
    {
        $map = [
            'User'              => 'Manajemen Pengguna',
            'Department'        => 'Master Data',
            'GraduationYear'    => 'Master Data',
            'SchoolClass'       => 'Master Data',
            'Alumni'            => 'Alumni',
            'TracerStudy'       => 'Tracer Study',
            'News'              => 'Berita',
            'Achievement'       => 'Prestasi',
            'Job'               => 'Karir',
            'LegalizationRequest' => 'Legalisasi',
        ];
        return $map[class_basename(static::class)] ?? class_basename(static::class);
    }

    public function getAuditDescription(string $verb): string
    {
        $label = $this->getAuditLabel();
        return match ($verb) {
            'created' => "{$label} berhasil dibuat",
            'updated' => "{$label} berhasil diperbarui",
            'deleted' => "{$label} berhasil dihapus",
            default   => "{$label} {$verb}",
        };
    }

    public function getAuditLabel(): string
    {
        return class_basename(static::class);
    }

    public function getAuditIgnoredFields(): array
    {
        return ['updated_at', 'created_at'];
    }
}
