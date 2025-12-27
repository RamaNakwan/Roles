<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use App\Services\AccessRuleService;
class OrderPolicy
{
    protected $ruleService;



    public function __construct(AccessRuleService $ruleService)
    {
        $this->ruleService = $ruleService;
    }
    
    public function view(User $user, Order $order)
    {
        return $this->ruleService->can($user, 'view', $order);
    }

    public function update(User $user, Order $order): bool
    {
        $_COOKIE['order_id'] = $order->id;
        return $this->ruleService->can($user, 'update', $order);
    }

    public function destroy(User $user, Order $order): bool
    {
        return $this->ruleService->can($user, 'delete', $order);
    }   

  
}
