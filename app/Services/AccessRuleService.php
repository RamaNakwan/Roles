<?php
namespace App\Services;

use App\Models\AccessRule;

class AccessRuleService
{
   
    public function can($user, $action, $model): bool
    {
        $entityName = class_basename($model);

        $rules = AccessRule::where('entity', $entityName)
                           ->where('action', $action)
                           ->get();

        if ($rules->isEmpty()) {
            return false;
        }

        foreach ($rules as $rule) {
            
            if ($this->evaluate($user, $model, $rule->conditions)) {
                return true;
            }
        }

        return false;
    }
 
private function evaluate($user, $model, array $conditions): bool
{
    foreach ($conditions as $attribute => $value) {
        
        if ($attribute === 'is_owner' && $value === true) {
            if (!$user || $model->user_id !== $user->id) {
                return false;
            }
            continue;
        }


        if (($model->{$attribute} ?? null) !== $value) {
            return false;
        }
        if ($attribute === 'status' && $model->status !== $value) {
            return false;
        }
    }

    return true;
}

}