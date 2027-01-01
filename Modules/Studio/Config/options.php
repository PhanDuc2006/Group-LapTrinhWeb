<?php

// Phu trach: Duc

return [
    // Ten truong he thong, khong cho tao trung (MF-01)
    'reserved_fields' => ['id', 'owner_id', 'is_super_admin', 'permissions', 'created_at', 'updated_at', 'deleted_at'],

    // Quyen rieng cua Studio (ngoai 'access Studio')
    'permissions' => ['studio.rollback'],
];
