<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;


class GlobalModelObserver
{
    public function created(Model $model)
    {
        $this->log('create', $model, $model->getAttributes());
    }

    public function updated(Model $model)
    {
        $changes = $model->getChanges();
        $this->log('update', $model, $changes);
    }

    public function deleted(Model $model)
    {
        $this->log('delete', $model, $model->getOriginal());
    }

protected function log($action, Model $model, array $changes)
{
    if ($model instanceof \App\Models\AuditLog) return;

    AuditLog::create([
        'user_id' => optional(Auth::user())->id ?? 0,
        'action' => $action,
        'table_name' => $model->getTable(),
        'record_id' => $model->getKey(),
        'changes' => json_encode($changes),
        'created_at' => now(),
    ]);
}

}

