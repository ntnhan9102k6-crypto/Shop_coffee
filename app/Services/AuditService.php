<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;

class AuditService
{
    /**
     * Ghi nhận nhật ký thao tác quản trị (FR-ADM-03, NFR-LOG-01).
     */
    public function log(
        ?User $actor,
        string $action,
        string $entity,
        ?int $entityId = null,
        array $metadata = []
    ): AuditLog {
        return AuditLog::query()->create([
            'actor_id' => $actor?->id,
            'action' => $action,
            'entity' => $entity,
            'entity_id' => $entityId,
            'metadata' => $metadata,
            'created_at' => now(),
        ]);
    }
}
