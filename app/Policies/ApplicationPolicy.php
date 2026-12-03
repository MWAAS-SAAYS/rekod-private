<?php
declare(strict_types=1);
namespace App\Policies;
use App\Models\Application;
use App\Models\Opportunity;
use App\Models\User;
class ApplicationPolicy
{
    public function create(User $user, Opportunity $opportunity): bool
    {
        return $user->student !== null && $user->id !== $opportunity->company_id;
    }
    public function viewAny(User $user, Opportunity $opportunity): bool
    {
        return $user->id === $opportunity->company_id;
    }
    public function update(User $user, Application $application): bool
    {
        return $user->id === $application->opportunity->company_id && $user->id !== $application->user_id;
    }
}
